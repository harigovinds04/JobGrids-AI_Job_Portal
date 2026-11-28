<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7f6; font-family: Arial, Helvetica, sans-serif;">
    
    <!-- Outer Table for Background -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f7f6;">
        <tr>
            <td align="center" style="padding: 40px 15px;">
                
                <!-- Inner Table for Content Container -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <tr>
                        <td align="center" style="padding: 40px 30px;">
                            
                            <!-- Header -->
                            <h2 style="margin: 0 0 15px 0; font-size: 24px; color: #1e293b;">Email Verification</h2>
                            
                            <!-- Main Text -->
                            <p style="margin: 0 0 25px 0; font-size: 16px; color: #475569; line-height: 1.6;">
                                Please use the One-Time Password (OTP) below to verify your account.
                            </p>
                            
                            <!-- OTP Box (Using Table for Outlook Compatibility) -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="background-color: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 6px; padding: 15px 30px;">
                                        <span style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #2563eb;">
                                            {{ $otp }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Expiry Note -->
                            <p style="margin: 25px 0 0 0; font-size: 14px; color: #64748b;">
                                This OTP will expire in <strong>5 minutes</strong>.
                            </p>

                            <!-- Divider -->
                            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0 20px 0;" />
                            
                            <!-- Security Footer -->
                            <p style="margin: 0; font-size: 12px; color: #94a3b8; line-height: 1.5;">
                                If you did not request this email, please ignore it. Do not share this code with anyone.
                            </p>

                        </td>
                    </tr>
                </table>
                
            </td>
        </tr>
    </table>
    
</body>
</html>