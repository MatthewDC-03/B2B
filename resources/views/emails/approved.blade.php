<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Action Required - Email Approval</title>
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
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif;">
    <!-- Email Container -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f1f5f9;">
        <tr>
            <td style="padding: 40px 20px;">
                <!-- Main Email Content -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 650px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); padding: 35px 30px; text-align: center; border-radius: 12px 12px 0 0;">
                            <div style="background-color: rgba(255,255,255,0.2); border-radius: 50px; width: 80px; height: 80px; margin: 0 auto 20px auto; display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 40px;">📋</span>
                            </div>
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: bold; letter-spacing: -0.5px;">
                                ApprovalFlow
                            </h1>
                            <p style="color: #d1fae5; margin: 8px 0 0 0; font-size: 16px;">
                                Action Required
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 40px 35px;">
                            <h2 style="color: #1f2937; margin: 0 0 20px 0; font-size: 26px; font-weight: 700; text-align: center;">
                                Approval Request
                            </h2>
                            
                            <p style="color: #4b5563; margin: 0 0 30px 0; font-size: 16px; line-height: 1.7; text-align: center;">
                                You have received a new request that requires your approval. Please review the details below and take the appropriate action.
                            </p>
                            
                            <!-- Request Details Card -->
                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 25px; margin: 30px 0;">
                                <h3 style="color: #374151; margin: 0 0 20px 0; font-size: 18px; font-weight: 600; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
                                    📄 Request Details
                                </h3>
                                
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                    <tr>
                                        <td style="padding: 8px 0; width: 30%; vertical-align: top;">
                                            <strong style="color: #6b7280; font-size: 14px;">Request Type:</strong>
                                        </td>
                                        <td style="padding: 8px 0; vertical-align: top;">
                                            <span style="color: #1f2937; font-size: 14px;">[REQUEST_TYPE]</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; width: 30%; vertical-align: top;">
                                            <strong style="color: #6b7280; font-size: 14px;">Requested By:</strong>
                                        </td>
                                        <td style="padding: 8px 0; vertical-align: top;">
                                            <span style="color: #1f2937; font-size: 14px;">[REQUESTER_NAME]</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; width: 30%; vertical-align: top;">
                                            <strong style="color: #6b7280; font-size: 14px;">Company ID:</strong>
                                        </td>
                                        <td style="padding: 8px 0; vertical-align: top;">
                                            <span style="color: #1f2937; font-size: 14px;">{{$get_company_id}}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; width: 30%; vertical-align: top;">
                                            <strong style="color: #6b7280; font-size: 14px;">Department:</strong>
                                        </td>
                                        <td style="padding: 8px 0; vertical-align: top;">
                                            <span style="color: #1f2937; font-size: 14px;">[DEPARTMENT]</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; width: 30%; vertical-align: top;">
                                            <strong style="color: #6b7280; font-size: 14px;">Date Submitted:</strong>
                                        </td>
                                        <td style="padding: 8px 0; vertical-align: top;">
                                            <span style="color: #1f2937; font-size: 14px;">[SUBMISSION_DATE]</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; width: 30%; vertical-align: top;">
                                            <strong style="color: #6b7280; font-size: 14px;">Priority:</strong>
                                        </td>
                                        <td style="padding: 8px 0; vertical-align: top;">
                                            <span style="background-color: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                                [PRIORITY_LEVEL]
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                                
                                <!-- Description -->
                                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                                    <strong style="color: #374151; font-size: 14px; display: block; margin-bottom: 10px;">Description:</strong>
                                    <p style="color: #6b7280; font-size: 14px; line-height: 1.6; margin: 0; background-color: #ffffff; padding: 15px; border-radius: 6px; border: 1px solid #e5e7eb;">
                                        [REQUEST_DESCRIPTION]
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div style="text-align: center; margin: 40px 0;">
                                <h3 style="color: #374151; margin: 0 0 25px 0; font-size: 20px; font-weight: 600;">
                                    Take Action
                                </h3>
                                
                                <!-- Approve Button -->
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="display: inline-block; margin: 0 10px 15px 10px;">
                                    <tr>
                                        <td style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border-radius: 8px; box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);">
                                            <a href="[APPROVE_URL]" style="display: inline-block; padding: 15px 35px; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 700; border-radius: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                ✅ APPROVE
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                                
                                <!-- Reject Button -->
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="display: inline-block; margin: 0 10px 15px 10px;">
                                    <tr>
                                        <td style="background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); border-radius: 8px; box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);">
                                            <a href="[REJECT_URL]" style="display: inline-block; padding: 15px 35px; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 700; border-radius: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                ❌ REJECT
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                                
                                <!-- View Details Button -->
                                <div style="margin-top: 20px;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                        <tr>
                                            <td style="background-color: #f3f4f6; border: 2px solid #d1d5db; border-radius: 8px;">
                                                <a href="[DETAILS_URL]" style="display: inline-block; padding: 12px 30px; color: #374151; text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 6px;">
                                                    🔍 View Full Details
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Urgency Notice -->
                            <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 20px; margin: 30px 0; border-radius: 0 8px 8px 0;">
                                <div style="display: flex; align-items: flex-start;">
                                    <span style="font-size: 24px; margin-right: 15px;">⏰</span>
                                    <div>
                                        <h3 style="color: #92400e; margin: 0 0 10px 0; font-size: 16px; font-weight: 600;">
                                            Time Sensitive Request
                                        </h3>
                                        <p style="color: #92400e; margin: 0; font-size: 14px; line-height: 1.5;">
                                            This request requires approval by <strong>[DEADLINE_DATE]</strong>. 
                                            Delayed responses may impact project timelines and team productivity.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Additional Info -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px 35px; border-top: 1px solid #e5e7eb;">
                            <h3 style="color: #374151; margin: 0 0 20px 0; font-size: 18px; font-weight: 600; text-align: center;">
                                💡 Need Help?
                            </h3>
                            <p style="color: #6b7280; margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; text-align: center;">
                                If you have questions about this request or need additional information, 
                                you can contact the requester directly or reach out to our support team.
                            </p>
                            
                            <!-- Contact Options -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="padding: 0 15px; text-align: center;">
                                        <a href="mailto:[REQUESTER_EMAIL]" style="color: #2563eb; text-decoration: none; font-size: 14px; font-weight: 600;">
                                            📧 Contact Requester
                                        </a>
                                    </td>
                                    <td style="color: #d1d5db; font-size: 14px;">|</td>
                                    <td style="padding: 0 15px; text-align: center;">
                                        <a href="[SUPPORT_URL]" style="color: #2563eb; text-decoration: none; font-size: 14px; font-weight: 600;">
                                            🆘 Get Support
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #1f2937; padding: 30px 35px; text-align: center; border-radius: 0 0 12px 12px;">
                            <p style="color: #d1d5db; margin: 0 0 15px 0; font-size: 14px;">
                                This approval request was sent to <strong style="color: #ffffff;">[APPROVER_EMAIL]</strong>
                            </p>
                            <p style="color: #9ca3af; margin: 0 0 20px 0; font-size: 12px; line-height: 1.5;">
                                ApprovalFlow System • CompanyName Inc.<br>
                                1234 Business Ave, Suite 200 • Corporate City, BC 12345
                            </p>
                            
                            <!-- Footer Links -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="padding: 0 12px;">
                                        <a href="[DASHBOARD_URL]" style="color: #60a5fa; text-decoration: none; font-size: 12px;">Dashboard</a>
                                    </td>
                                    <td style="color: #6b7280; font-size: 12px;">|</td>
                                    <td style="padding: 0 12px;">
                                        <a href="[SETTINGS_URL]" style="color: #60a5fa; text-decoration: none; font-size: 12px;">Settings</a>
                                    </td>
                                    <td style="color: #6b7280; font-size: 12px;">|</td>
                                    <td style="padding: 0 12px;">
                                        <a href="[PRIVACY_URL]" style="color: #60a5fa; text-decoration: none; font-size: 12px;">Privacy</a>
                                    </td>
                                    <td style="color: #6b7280; font-size: 12px;">|</td>
                                    <td style="padding: 0 12px;">
                                        <a href="[UNSUBSCRIBE_URL]" style="color: #9ca3af; text-decoration: none; font-size: 12px;">Unsubscribe</a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="color: #6b7280; margin: 25px 0 0 0; font-size: 11px;">
                                © 2024 CompanyName Inc. All rights reserved. | Request ID: [REQUEST_ID]
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>