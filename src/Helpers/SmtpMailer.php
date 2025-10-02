<?php
declare(strict_types=1);

namespace Modular\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Class SmtpMailer
 *
 * A concrete implementation of MailerInterface using generic SMTP via PHPMailer (e.g., Hostinger).
 *
 * @package Modular\Helpers
 */
class SmtpMailer implements MailerInterface
{
    /**
     * PHPMailer instance used to configure and send emails.
     *
     * @var PHPMailer
     */
    private PHPMailer $mailer;

    /**
     * SmtpMailer constructor.
     *
     * Initializes the PHPMailer instance and sets up SMTP config using .env values.
     *
     * @throws Exception
     */
    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->setup();
    }

    /**
     * Configures the PHPMailer instance using environment variables.
     *
     * @return void
     */
    private function setup(): void
    {
        $this->mailer->isSMTP();
        $this->mailer->Host       = $_ENV['SMTP_HOST'];
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = $_ENV['SMTP_USERNAME'];
        $this->mailer->Password   = $_ENV['SMTP_PASSWORD'];
        $this->mailer->SMTPSecure = ($_ENV['SMTP_ENCRYPTION']) === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = (int) ($_ENV['SMTP_PORT']);
        $this->mailer->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];
    }

    /**
     * Sets the sender email and name.
     *
     * @param string $email Sender email address.
     * @param string $name  Sender name.
     * @return $this
     */
    public function setFrom(string $email, string $name): self
    {
        $this->mailer->setFrom($email, $name);
        return $this;
    }

    /**
     * Adds a recipient to the email.
     *
     * @param string $email Recipient email address.
     * @param string|null $name  Recipient name (optional).
     * @return $this
     */
    public function addRecipient(string $email, ?string $name = null): self
    {
        $this->mailer->addAddress($email, $name ?? '');
        return $this;
    }

    /**
     * Sets the email subject.
     *
     * @param string $subject Subject line of the email.
     * @return $this
     */
    public function setSubject(string $subject): self
    {
        $this->mailer->Subject = $subject;
        return $this;
    }

    /**
     * Sets the email body.
     *
     * @param string $body   Email body content.
     * @param bool   $isHtml Whether to treat the body as HTML. Default is true.
     * @return $this
     */
    public function setBody(string $body, bool $isHtml = true): self
    {
        $this->mailer->isHTML($isHtml);
        $this->mailer->Body = $body;
        return $this;
    }

    /**
     * Sends the email.
     *
     * @return bool True if sent successfully, false otherwise.
     */
    public function send(): bool
    {
        try {
            return $this->mailer->send();
        } catch (\Exception $e) {
            error_log("Mail error: " . $e->getMessage());
            return false;
        }
    }
}
