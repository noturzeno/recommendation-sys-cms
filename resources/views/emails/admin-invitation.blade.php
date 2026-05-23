<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account Invitation</title>
    <style>
        body, p {
            margin: 0 !important;
        }
    </style>
</head>
<body>
    <table cellpadding="0" cellspacing="0" border="0" width="640px" style="margin: 0 auto; border-collapse: separate; border-spacing: 0;">
    <tbody>
        <tr style="padding: 0">
            <td style="background-color: #FFF7E3;padding: 0;margin: 0; mso-padding-alt: 0;">
                <p style="padding: 0 40px;margin: 0;">
                    </p><table cellpadding="0" cellspacing="0" border="0" style="width: 100%;border-collapse: separate; border-spacing: 0;">
                    <tbody><tr>
                        <td style="padding: 0; margin: 0;text-align: center;">
                            <!-- Logo placeholder - replace with actual logo path -->
                            <div style="margin: 0 auto;padding-top: 36px;padding-bottom: 24px;font-size: 24px;font-weight: 700;color: #151F28;">{{ $appName }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0; margin: 0;width: 560px;border: 0; mso-padding-alt: 0;">
                            <table cellpadding="0" cellspacing="0" border="0" bgcolor="#fff" width="560px" style="width: 560px; margin: 0 auto; padding: 0; border-top-left-radius: 24px; border-top-right-radius: 24px;background: white;border-collapse: separate; border-spacing: 0;">
                                <tbody>
                                    <tr style="padding: 0; margin: 0;">
                                        <td style="padding: 0; margin: 0;background-color: white; border-top-left-radius: 24px; border-top-right-radius: 24px">
                                            <p style="text-align: center; padding: 50px 0 20px;background: white;border-top-left-radius: 24px; border-top-right-radius: 24px;">
                                                <span style="font-size: 98px; line-height: 1;">🔐</span>
                                            </p>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody></table>
                <p></p>
                
            </td>
        </tr>
        <tr style="padding: 0; margin: 0;">
            <td style="padding: 0; margin: 0;background-color: #54BAB9; mso-padding-alt: 0;">
                <p style="padding: 0 40px;margin: 0">
                    </p><table cellpadding="0" cellspacing="0" border="0" style="width: 100%;border-collapse: separate; border-spacing: 0;">
                        <tbody><tr>
                            <td cellpadding="0" cellspacing="0" border="0" style="padding: 0;margin: 0;width: 560px;border: 0; mso-padding-alt: 0;">
                                <table bgcolor="#fff" width="560px" style="width: 560px; margin: 0 auto; padding: 0; border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;background: white;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 0;margin: 0;background: white;">
                                                <p style="font-size:18px;font-weight: 700;line-height: normal; padding-bottom: 36px;padding-left: 36px;padding-right: 36px;padding-top: 36px;color: #151F28;background-color: white;text-align: center;font-family: inherit;">
                                                     Admin Account Invitation
                                                </p>
                                               
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="line-height: normal; padding-bottom: 20px;padding-left: 36px;padding-right: 36px;color: #151F28;background: white;">
                                                <p>
                                                    <span style="font-size: 16px;color:#151F28;font-weight: 700;">Welcome to the Team,</span>
                                                    <span style="font-size: 16px;color:#151F28;font-weight: 700;"> {{ $userName }}!</span>
                                                </p>
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-bottom: 20px;padding-left: 36px;padding-right: 36px;font-size: 16px;font-weight: 400;color: #444c53;line-height: 150%; background: white;">
                                                You have been invited to join <strong>{{ $appName }}</strong> as an administrator.
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-bottom: 20px;padding-left: 36px;padding-right: 36px;font-size: 16px;font-weight: 400;color: #444c53;line-height: 150%; background: white;">
                                                <p style="font-weight: 700;color: #151F28;margin: 0 0 12px 0;">Your account has been created with the following details:</p>
                                                <ul style="font-size: 16px;font-weight: 400;color: #444c53;margin: 0;padding-left: 20px;line-height: 150%;">
                                                    <li style="margin-bottom: 8px;"><strong>Name:</strong> {{ $userName }}</li>
                                                    <li style="margin-bottom: 8px;"><strong>Email:</strong> {{ $userEmail }}</li>
                                                    <li style="margin-bottom: 0;"><strong>Role:</strong> Administrator</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-bottom: 20px;padding-left: 36px;padding-right: 36px;background:white;">
                                                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color: #f0f9ff; border: 1px solid #bae6fd; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 20px;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding: 0;">
                                                                <p style="font-size: 16px;font-weight: 700;color: #1e40af;margin: 0 0 12px 0;text-align: center;">
                                                                    🔐 Set Up Your Password
                                                                </p>
                                                                <p style="font-size: 16px;font-weight: 400;color: #444c53;margin: 0 0 20px 0;line-height: 150%;text-align: center;">
                                                                    Click the button below to set up your password and activate your admin account:
                                                                </p>
                                                                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="margin-bottom: 20px;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="text-align: center;">
                                                                                <a href="{{ $invitationUrl }}" style="display: inline-block;padding: 12px 32px;background-color: #3b82f6;color: white;text-decoration: none;border-radius: 6px;font-weight: 500;font-size: 16px;">Set Up Password</a>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                <p style="font-size: 14px;font-weight: 400;color: #6b7280;margin: 0 0 12px 0;line-height: 150%;text-align: center;">
                                                                    Or copy and paste this link into your browser:
                                                                </p>
                                                                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 6px; padding: 12px;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="padding: 0;">
                                                                                <p style="font-family: 'Courier New', monospace;font-size: 14px;font-weight: 400;color: #444c53;margin: 0;line-height: 150%;word-break: break-all;">
                                                                                    {{ $invitationUrl }}
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                <p style="font-size: 12px;font-weight: 400;color: #9ca3af;margin: 20px 0 0 0;line-height: 150%;text-align: center;">
                                                                    This invitation link will expire in 24 hours. If you didn't request this invitation, please ignore this email.
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-bottom: 20px;padding-left: 36px;padding-right: 36px;font-size: 16px;font-weight: 400;color: #444c53;line-height: 150%; background: white;">
                                                <p style="font-weight: 700;color: #151F28;margin: 0 0 12px 0;">Once you've set up your password, you'll be able to:</p>
                                                <ul style="font-size: 16px;font-weight: 400;color: #444c53;margin: 0;padding-left: 20px;line-height: 150%;">
                                                    <li style="margin-bottom: 8px;">Access the admin dashboard</li>
                                                    <li style="margin-bottom: 8px;">Manage system settings</li>
                                                    <li style="margin-bottom: 8px;">View and manage users</li>
                                                    <li style="margin-bottom: 0;">Monitor system health</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-bottom: 20px;padding-left: 36px;padding-right: 36px;font-size: 16px;font-weight: 400;color: #444c53;line-height: 150%; background: white;">
                                                <p style="margin: 0 0 12px 0;">If you have any questions or need assistance, please contact the system administrator.</p>
                                            </td>
                                        </tr>
                                       
                                        <tr>
                                            <td style="font-size: 16px;font-weight: 700;line-height: normal;background: white;border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;padding-bottom: 50px;padding-left: 36px;padding-right: 36px;">
                                                Best regards,<br>
                                                {{ $appName }} Administration Team
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 48px 36px;text-align: center;color: white;font-size: 16px;">
                                <span style="font-weight: 700;padding-bottom: 8px;">Email Address</span><br>
                                <a href="mailto:info@classconnect.com.hk" style="text-decoration: none;outline: 0;border: 0;color: white!important;">info@classconnect.com.hk</a><br><br>
                                <span style="font-weight: 700;padding-bottom: 8px;">Location</span><br>
                               <p style="color:white;font-size: 16px;max-width: 360px;margin: 0 auto !important;">Unit 608, 6/F, Fotan Industrial Centre, 26-28 Au Pui Wan Street, Fo Tan, Hong Kong</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <table style="width: 233px;margin: 0 auto;">
                                    <tbody><tr>
                                        <td>
                                            <a href="#" target="_blank" style="text-decoration: none;outline: 0;border: 0;color: white;">
                                                <img src="{{ asset('/images/email/fb.png') }}" alt="Facebook">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" target="_blank" style="text-decoration: none;outline: 0;border: 0;color: white;">
                                                <img src="{{ asset('/images/email/linkin.png') }}" alt="LinkedIn">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" target="_blank" style="text-decoration: none;outline: 0;border: 0;color: white;">
                                                <img src="{{ asset('/images/email/youtube.png') }}" alt="YouTube">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" target="_blank" style="text-decoration: none;outline: 0;border: 0;color: white;">
                                                <img src="{{ asset('/images/email/x.png') }}" alt="X">
                                            </a>
                                        </td>
                                    </tr>
                                </tbody></table>
                            </td>

                        </tr>
                        <tr>
                            <td style="padding: 24px 36px;">
                                <hr style="border-color:white;border-collapse: collapse;opacity: 0.2;">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;padding: 0px 36px 60px;">
                                <span style="font-size: 14px; font-weight: 400;color: white; padding-right: 12px;">Privacy
                                    Policy</span>
                            </td>
                        </tr>
                    </tbody></table>
                <p></p>

            </td>
        </tr>
    </tbody>
</table>


</body></html>
