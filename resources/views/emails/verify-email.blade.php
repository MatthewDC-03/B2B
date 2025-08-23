<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Email Verification - OTP Code</title>
    <style>
        /* Reset styles */
        body, table, td, p, a, li, blockquote {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }
        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, Helvetica, sans-serif;">
    <!-- Email Container -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f4f4;">
        <tr>
            <td style="padding: 40px 20px;">
                <!-- Main Email Content -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #2563eb; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: bold; letter-spacing: -0.5px;">
                                B2B SYSTEM
                            </h1>
                            <p style="color: #e5e7eb; margin: 8px 0 0 0; font-size: 16px;">
                                Email Verification
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #1f2937; margin: 0 0 20px 0; font-size: 24px; font-weight: 600; text-align: center;">
                                Verify Your Email Address
                            </h2>
                            
                            <p style="color: #4b5563; margin: 0 0 25px 0; font-size: 16px; line-height: 1.6; text-align: center;">
                                Thank you for signing up! To complete your registration and secure your account, please verify your email address using the One-Time Password below.
                            </p>
                            
                            <!-- OTP Code Container -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 30px 0;">
                                <tr>
                                    <td style="text-align: center;">
                                        <div style="background-color: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 8px; padding: 25px; display: inline-block; margin: 0 auto;">
                                            <p style="color: #64748b; margin: 0 0 10px 0; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">
                                                Your Verification Code
                                            </p>
                                            <div style="background-color: #ffffff; border: 2px solid #e2e8f0; border-radius: 6px; padding: 15px 25px; display: inline-block;">
                                                <span style="color: #1f2937; font-size: 32px; font-weight: bold; letter-spacing: 8px; font-family: 'Courier New', monospace;">
                                                    {{$validToken}}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Instructions -->
                            <div style="background-color: #eff6ff; border-left: 4px solid #3b82f6; padding: 20px; margin: 30px 0; border-radius: 0 6px 6px 0;">
                                <h3 style="color: #1e40af; margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">
                                    How to use this code:
                                </h3>
                                <ol style="color: #1e40af; margin: 0; padding-left: 20px; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;">Return to the verification page in your browser</li>
                                    <li style="margin-bottom: 8px;">Enter the 6-digit code shown above</li>
                                    <li style="margin-bottom: 8px;">Click "Verify Email" to complete the process</li>
                                </ol>
                            </div>
                            
                            <!-- Expiration Notice -->
                            <div style="text-align: center; margin: 30px 0;">
                                <p style="color: #dc2626; margin: 0; font-size: 14px; font-weight: 600;">
                                    ⚠️ This code expires in 10 minutes
                                </p>
                                <p style="color: #6b7280; margin: 10px 0 0 0; font-size: 14px;">
                                    For security reasons, this verification code will only work once and expires at <strong>[EXPIRY_TIME]</strong>
                                </p>
                            </div>
                            

                        </td>
                    </tr>
                    
                    <!-- Security Notice -->
                    <tr>
                        <td style="background-color: #fef2f2; padding: 25px 30px; border-top: 1px solid #fecaca;">
                            <div style="text-align: center;">
                                <h3 style="color: #dc2626; margin: 0 0 15px 0; font-size: 18px; font-weight: 600;">
                                    🔒 Security Notice
                                </h3>
                                <p style="color: #7f1d1d; margin: 0; font-size: 14px; line-height: 1.6;">
                                    <strong>Never share this code with anyone.</strong> Our team will never ask for your verification code. 
                                    If you didn't request this verification, please ignore this email or contact our support team immediately.
                                </p>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-radius: 0 0 8px 8px; border-top: 1px solid #e5e7eb;">
                            <p style="color: #6b7280; margin: 0 0 15px 0; font-size: 14px;">
                                This email was sent to <strong>[USER_EMAIL]</strong>
                            </p>
                            <p style="color: #6b7280; margin: 0 0 20px 0; font-size: 12px; line-height: 1.5;">
                                SecureApp Inc. • 1234 Tech Street, Suite 100 • San Francisco, CA 94105
                            </p>
                            
                            <!-- Contact Links -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="padding: 0 10px;">
                                        <a href="[SUPPORT_URL]" style="color: #2563eb; text-decoration: none; font-size: 12px;">Support</a>
                                    </td>
                                    <td style="color: #d1d5db; font-size: 12px;">|</td>
                                    <td style="padding: 0 10px;">
                                        <a href="[PRIVACY_URL]" style="color: #2563eb; text-decoration: none; font-size: 12px;">Privacy Policy</a>
                                    </td>
                                    <td style="color: #d1d5db; font-size: 12px;">|</td>
                                    <td style="padding: 0 10px;">
                                        <a href="[UNSUBSCRIBE_URL]" style="color: #6b7280; text-decoration: none; font-size: 12px;">Unsubscribe</a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="color: #9ca3af; margin: 20px 0 0 0; font-size: 11px;">
                                © 2024 SecureApp Inc. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>