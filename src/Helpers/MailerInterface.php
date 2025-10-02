<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Interface MailerInterface
 *
 * Defines a contract for mailer services used to send emails.
 * This allows different implementations (e.g., Gmail, SMTP, Mailgun, SendGrid) to be swapped easily.
 */
interface MailerInterface
{
    /**
     * Sets the sender's email address and name.
     *
     * @param string $email The sender's email address.
     * @param string $name  The sender's name.
     * @return self
     */
    public function setFrom(string $email, string $name): self;

    /**
     * Adds a recipient to the email.
     *
     * @param string $email The recipient's email address.
     * @param string $name  The recipient's name.
     * @return self
     */
    public function addRecipient(string $email, string $name): self;

    /**
     * Sets the subject of the email.
     *
     * @param string $subject The email subject.
     * @return self
     */
    public function setSubject(string $subject): self;

    /**
     * Sets the body of the email.
     *
     * @param string $body   The content of the email.
     * @param bool   $isHtml Whether the body is HTML or plain text. Defaults to true.
     * @return self
     */
    public function setBody(string $body, bool $isHtml = true): self;

    /**
     * Sends the email.
     *
     * @return bool True if the email was sent successfully, false otherwise.
     */
    public function send(): bool;
}
