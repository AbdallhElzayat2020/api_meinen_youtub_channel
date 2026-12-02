<?php

use App\Mail\AdminForgetPassword;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Spatie\Permission\Models\Role;

test('an admin can reset their password from the emailed link once', function () {
    Mail::fake();

    $admin = User::factory()->create();
    $admin->assignRole(Role::create(['name' => 'admin', 'guard_name' => 'web']));

    $this->from(route('admin.password.request'))
        ->post(route('admin.forget.password'), ['email' => $admin->email])
        ->assertRedirect(route('admin.password.request'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');

    Mail::assertSent(AdminForgetPassword::class, fn (AdminForgetPassword $mail): bool => $mail->hasTo($admin->email));
    $mail = Mail::sent(AdminForgetPassword::class)->sole();
    $link = route('admin.reset.password', ['token' => $mail->token, 'email' => $admin->email]);
    $mail->assertSeeInHtml(e($link));

    $this->get($link)
        ->assertOk()
        ->assertSee('action="'.route('admin.reset.password.update').'"', false)
        ->assertSee('name="token" value="'.$mail->token.'"', false)
        ->assertSee('name="email" value="'.$admin->email.'"', false);

    $credentials = [
        'email' => $admin->email,
        'token' => $mail->token,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ];

    $this->post(route('admin.reset.password.update'), $credentials)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'));
    expect(Hash::check('new-password', $admin->fresh()->password))->toBeTrue();

    $this->from($link)->post(route('admin.reset.password.update'), $credentials)
        ->assertSessionHasErrors('email');
});

test('the admin reset endpoint rejects an invalid token and preserves the password', function () {
    $admin = User::factory()->create();
    $admin->assignRole(Role::create(['name' => 'admin', 'guard_name' => 'web']));

    $this->post(route('admin.reset.password.update'), [
        'email' => $admin->email,
        'token' => 'invalid-token',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertSessionHasErrors('email');

    expect($admin->fresh()->password)->toBe($admin->password);
});

test('a non-admin cannot request an admin reset or reset through the admin endpoint', function () {
    Mail::fake();

    $user = User::factory()->create();

    $this->post(route('admin.forget.password'), ['email' => $user->email])
        ->assertSessionHasErrors('email');
    Mail::assertNothingSent();

    $token = Password::broker('users')->createToken($user);

    $this->post(route('admin.reset.password.update'), [
        'email' => $user->email,
        'token' => $token,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertSessionHasErrors('email');

    expect($user->fresh()->password)->toBe($user->password);
});
