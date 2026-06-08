<?php
/**
 * PHPMailer Wrapper
 * Uses SMTP credentials from config.php
 * Requires: composer require phpmailer/phpmailer
 * OR inline vendor folder
 */

require_once dirname(__DIR__) . '/config.php';

// Attempt to load PHPMailer from vendor (Composer) or from inline lib
$vendor_autoload = dirname(__DIR__) . '/vendor/autoload.php';
$inline_loader   = dirname(__DIR__) . '/lib/PHPMailer/src/PHPMailer.php';

if (file_exists($vendor_autoload)) {
    require_once $vendor_autoload;
} elseif (file_exists($inline_loader)) {
    require_once dirname(__DIR__) . '/lib/PHPMailer/src/Exception.php';
    require_once dirname(__DIR__) . '/lib/PHPMailer/src/PHPMailer.php';
    require_once dirname(__DIR__) . '/lib/PHPMailer/src/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer {
    private static function createMailer(): PHPMailer {
        $mail = new PHPMailer(true);
        // $mail->SMTPDebug = 2; // Uncomment this to see the full error log on screen
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        
        // Auto-switch security based on port
        if (SMTP_PORT == 465) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }
        
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        return $mail;
    }

    /**
     * Send contact form notification to admin
     */
    public static function sendContactNotification(array $data): bool {
        try {
            $mail = self::createMailer();
            $mail->addAddress(ADMIN_EMAIL, SITE_OWNER);
            $mail->isHTML(true);
            $mail->Subject = '[Portfolio] New Contact: ' . htmlspecialchars($data['subject']);
            $mail->Body    = self::contactTemplate($data);
            $mail->AltBody = "Name: {$data['name']}\nEmail: {$data['email']}\nSubject: {$data['subject']}\nMessage: {$data['message']}";
            return $mail->send();
        } catch (Exception $e) {
            error_log('Mailer error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send contact confirmation to user
     */
    public static function sendContactConfirmation(array $data): bool {
        try {
            $mail = self::createMailer();
            $mail->addAddress($data['email'], $data['name']);
            $mail->isHTML(true);
            $mail->Subject = 'Thanks for reaching out, ' . $data['name'] . '!';
            $mail->Body    = self::confirmationTemplate($data);
            $mail->AltBody = "Hi {$data['name']},\n\nThank you for your message! I'll get back to you within 24–48 hours.\n\nBest,\nImtiyaz Ahamed";
            return $mail->send();
        } catch (Exception $e) {
            error_log('Mailer error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send hire request notification to admin + confirmation to client
     */
    public static function sendHireNotification(array $data): bool {
        try {
            $mail = self::createMailer();
            $mail->addAddress(ADMIN_EMAIL, SITE_OWNER);
            $mail->isHTML(true);
            $mail->Subject = '[Portfolio] New Hire Request from ' . htmlspecialchars($data['name']);
            $mail->Body    = self::hireTemplate($data);
            return $mail->send();
        } catch (Exception $e) {
            error_log('Mailer error: ' . $e->getMessage());
            return false;
        }
    }

    // ─── Email Templates ──────────────────────────────────────────────────────

    private static function contactTemplate(array $d): string {
        return '
        <div style="font-family:Inter,sans-serif;max-width:600px;margin:auto;background:#0A0F1E;color:#F1F5F9;border-radius:12px;overflow:hidden;">
          <div style="background:linear-gradient(135deg,#6C63FF,#a855f7);padding:30px;text-align:center;">
            <h1 style="margin:0;font-size:24px;">New Contact Message</h1>
            <p style="margin:8px 0 0;opacity:.8;">Luxora Portfolio</p>
          </div>
          <div style="padding:30px;">
            <table style="width:100%;border-collapse:collapse;">
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;width:120px;">Name</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['name']) . '</td></tr>
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;">Email</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);"><a href="mailto:' . htmlspecialchars($d['email']) . '" style="color:#6C63FF;">' . htmlspecialchars($d['email']) . '</a></td></tr>
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;">Subject</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['subject']) . '</td></tr>
              <tr><td style="padding:10px 0;vertical-align:top;color:#94a3b8;">Message</td><td style="padding:10px 0;">' . nl2br(htmlspecialchars($d['message'])) . '</td></tr>
            </table>
          </div>
          <div style="padding:20px 30px;background:rgba(255,255,255,.04);text-align:center;font-size:12px;color:#64748b;">
            Sent from Luxora Portfolio &bull; ' . date('d M Y, H:i') . '
          </div>
        </div>';
    }

    private static function confirmationTemplate(array $d): string {
        return '
        <div style="font-family:Inter,sans-serif;max-width:600px;margin:auto;background:#0A0F1E;color:#F1F5F9;border-radius:12px;overflow:hidden;">
          <div style="background:linear-gradient(135deg,#6C63FF,#a855f7);padding:30px;text-align:center;">
            <h1 style="margin:0;font-size:24px;">Message Received! 🎉</h1>
          </div>
          <div style="padding:30px;">
            <p>Hi <strong>' . htmlspecialchars($d['name']) . '</strong>,</p>
            <p>Thank you for reaching out! I\'ve received your message and will get back to you within <strong>24–48 hours</strong>.</p>
            <p style="color:#94a3b8;font-size:14px;">Your message:<br><em>"' . htmlspecialchars(substr($d['message'], 0, 200)) . '..."</em></p>
            <p>In the meantime, feel free to explore my portfolio or connect with me on social media.</p>
            <div style="text-align:center;margin:30px 0;">
              <a href="' . BASE_URL . '" style="background:linear-gradient(135deg,#6C63FF,#a855f7);color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:600;">Visit Portfolio</a>
            </div>
          </div>
          <div style="padding:20px 30px;text-align:center;font-size:12px;color:#64748b;">Best regards, <strong>Imtiyaz Ahamed</strong></div>
        </div>';
    }

    private static function hireTemplate(array $d): string {
        return '
        <div style="font-family:Inter,sans-serif;max-width:600px;margin:auto;background:#0A0F1E;color:#F1F5F9;border-radius:12px;overflow:hidden;">
          <div style="background:linear-gradient(135deg,#10b981,#059669);padding:30px;text-align:center;">
            <h1 style="margin:0;font-size:24px;">💼 New Hire Request!</h1>
          </div>
          <div style="padding:30px;">
            <table style="width:100%;border-collapse:collapse;">
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;width:140px;">Name</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['name']) . '</td></tr>
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;">Email</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['email']) . '</td></tr>
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;">Company</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['company'] ?? 'N/A') . '</td></tr>
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;">Job Role</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['project_type'] ?? 'N/A') . '</td></tr>
              <tr><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#94a3b8;">Work Model</td><td style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);">' . htmlspecialchars($d['timeline'] ?? 'N/A') . '</td></tr>
              <tr><td style="padding:10px 0;vertical-align:top;color:#94a3b8;">Description</td><td style="padding:10px 0;">' . nl2br(htmlspecialchars($d['description'])) . '</td></tr>
            </table>
            <div style="text-align:center;margin:20px 0;">
              <a href="' . BASE_URL . '/admin/hire.php" style="background:linear-gradient(135deg,#10b981,#059669);color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:600;">View in Admin Panel</a>
            </div>
          </div>
          <div style="padding:20px;text-align:center;font-size:12px;color:#64748b;">Luxora Portfolio &bull; ' . date('d M Y, H:i') . '</div>
        </div>';
    }
}
