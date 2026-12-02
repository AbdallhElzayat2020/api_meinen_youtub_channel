<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f9; padding: 32px 16px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 560px; background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb;">
                <!-- Header -->
                <tr>
                    <td style="padding: 24px 32px; background-color: #111827; text-align: center;">
                        <span style="color: #ffffff; font-size: 20px; font-weight: bold; letter-spacing: 0.3px;">Laravel Api</span>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding: 32px;">
                        <h1 style="margin: 0 0 16px; font-size: 22px; line-height: 1.3; color: #111827;">Reset your password</h1>
                        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
                            Hello, {{ $name }}
                        </p>
                        <p style="margin: 0 0 24px; font-size: 15px; line-height: 1.6; color: #374151;">
                            We received a request to reset the password for your account. Click the button below to choose a new password:
                        </p>

                        <!-- CTA Button -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 24px;">
                            <tr>
                                <td align="center" style="border-radius: 6px; background-color: #2563eb;">
                                    <a href="{{ $url }}" target="_blank" style="display: inline-block; padding: 12px 24px; font-size: 15px; font-weight: bold; color: #ffffff; text-decoration: none; border-radius: 6px;">
                                        Reset Password
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin: 0 0 12px; font-size: 14px; line-height: 1.6; color: #4b5563;">
                            This link will expire in <strong>30 minutes</strong>. If you did not request a password reset, you can safely ignore this email—your password will remain unchanged.
                        </p>

                        <!-- Fallback Link -->
                        <p style="margin: 20px 0 0; padding-top: 16px; border-top: 1px solid #e5e7eb; font-size: 12px; line-height: 1.5; color: #6b7280; word-break: break-all;">
                            If the button doesn't work, copy and paste this URL into your browser:<br>
                            <a href="{{ $url }}" target="_blank" style="color: #2563eb; text-decoration: underline;">{{ $url }}</a>
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding: 20px 32px; background-color: #f9fafb; border-top: 1px solid #e5e7eb; text-align: center; font-size: 12px; line-height: 1.5; color: #6b7280;">
                        Need help? Contact <a href="mailto:support@example.com" style="color: #4b5563; text-decoration: underline;">support@example.com</a>.<br>
                        &copy; 2026 Abdallah Elzayat. All rights reserved.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
