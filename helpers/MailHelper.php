<?php
/**
 * CyberShield - Mail Helper (PHPMailer-compatible + mail() fallback)
 */

class MailHelper
{
    /**
     * Send an email using mail() with basic headers.
     * Replace with PHPMailer when SMTP is configured.
     */
    public static function send(
        string $to,
        string $subject,
        string $htmlBody,
        string $fromName = 'CyberShield',
        string $fromEmail = ''
    ): bool {
        if (empty($fromEmail)) {
            $fromEmail = setting('smtp_from', 'noreply@cybershield.com');
        }

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$fromName} <{$fromEmail}>\r\n";
        $headers .= "Reply-To: {$fromEmail}\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        return @mail($to, $subject, $htmlBody, $headers);
    }

    /**
     * Send email verification email.
     */
    public static function sendVerification(string $email, string $name, string $token): bool
    {
        $link    = url('verify-email/' . $token);
        $subject = 'Verify Your CyberShield Account';
        $body    = self::wrapTemplate("
            <h2>Welcome to CyberShield, {$name}!</h2>
            <p>Thank you for registering. Please click the button below to verify your email address:</p>
            <p style='text-align:center;margin:30px 0;'>
                <a href='{$link}' style='background:#6366f1;color:#fff;padding:14px 32px;border-radius:8px;text-decoration:none;font-weight:bold;'>Verify Email Address</a>
            </p>
            <p>Or copy this link into your browser:</p>
            <p style='word-break:break-all;color:#6366f1;'>{$link}</p>
            <p>This link expires in 24 hours.</p>
        ");
        return self::send($email, $subject, $body);
    }

    /**
     * Send password reset email.
     */
    public static function sendPasswordReset(string $email, string $name, string $token): bool
    {
        $link    = url('reset-password/' . $token);
        $subject = 'Reset Your CyberShield Password';
        $body    = self::wrapTemplate("
            <h2>Password Reset Request</h2>
            <p>Hi {$name}, we received a request to reset your password.</p>
            <p style='text-align:center;margin:30px 0;'>
                <a href='{$link}' style='background:#ef4444;color:#fff;padding:14px 32px;border-radius:8px;text-decoration:none;font-weight:bold;'>Reset Password</a>
            </p>
            <p>Or copy this link:</p>
            <p style='word-break:break-all;color:#ef4444;'>{$link}</p>
            <p>This link expires in 1 hour. If you did not request this, please ignore this email.</p>
        ");
        return self::send($email, $subject, $body);
    }

    /**
     * Wrap content in a branded email template.
     */
    private static function wrapTemplate(string $body): string
    {
        $siteName = setting('site_name', 'CyberShield');
        return <<<HTML
        <!DOCTYPE html>
        <html>
        <head><meta charset="UTF-8"><title>{$siteName}</title></head>
        <body style="margin:0;padding:0;background:#0f172a;font-family:Arial,sans-serif;">
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#0f172a;">
            <tr><td align="center" style="padding:40px 20px;">
              <table width="600" cellpadding="0" cellspacing="0" style="background:#1e293b;border-radius:16px;overflow:hidden;">
                <tr style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
                  <td style="padding:30px;text-align:center;">
                    <h1 style="color:#fff;margin:0;font-size:28px;">🛡️ {$siteName}</h1>
                    <p style="color:rgba(255,255,255,0.8);margin:8px 0 0;">Cybersecurity Awareness Platform</p>
                  </td>
                </tr>
                <tr><td style="padding:40px;color:#cbd5e1;font-size:16px;line-height:1.6;">{$body}</td></tr>
                <tr style="background:#0f172a;">
                  <td style="padding:20px;text-align:center;color:#64748b;font-size:13px;">
                    © 2024 {$siteName}. All rights reserved.
                  </td>
                </tr>
              </table>
            </td></tr>
          </table>
        </body></html>
        HTML;
    }
}
