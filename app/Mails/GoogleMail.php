<?php
/**
 * ---------------------------------------------------------------------
 *  AUTOR: JESSÉ OLIVEIRA <jesseh.oliv@gmail.com>
 *  DATA.: 17/09/2025
 * --------------------------------------------------------------------- 
 */

namespace App\Mails;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Mails\AbstractMail;
use Illuminate\Support\Facades\Log;

class GoogleMail extends AbstractMail
{

    public function __construct()
    {
        parent::__construct();
        $this->mail = new PHPMailer(true);
        $this->mail->isSMTP();
        $this->mail->Host = config('mail.mailers.smtp.host');
        $this->mail->SMTPAuth = true;
        $this->mail->SMTPSecure = config('mail.mailers.smtp.encryption');
        $this->mail->Port = config('mail.mailers.smtp.port');
        $this->mail->Username = config('mail.mailers.smtp.username');
        $this->mail->Password = config('mail.mailers.smtp.password');
        $this->mail->setLanguage('pt_br', base_path('vendor/phpmailer/phpmailer/language'));
        $this->mail->isHTML(true);
        $this->mail->CharSet = 'utf-8';
    }

    public function setFrom(string $email, string $name): void
    {
        $this->mail->setFrom($email, $name);
    }

    public function setSubject(string $subject): void
    {
        $this->mail->Subject = $subject;
    }

    public function addTo(string $email, string $name): void
    {
        $this->mail->addAddress($email, $name);
    }

    public function addCc(string $email, string $name): void
    {
        $this->mail->addCC($email, $name);
    }

    public function addBcc(string $email, string $name): void
    {
        $this->mail->addBCC($email, $name);
    }

    public function addContent(string $content): void
    {
        $this->mail->Body = $content;
    }

    public function addAttachment(string $filePath, string $name): void
    {
        if (!file_exists($filePath)) {
            Log::channel('mail')->warning('Anexo não encontrado, ignorado.', [
                'filePath' => $filePath,
                'name' => $name,
            ]);
            return;
        }

        $this->mail->addAttachment($filePath, $name);
    }

    public function send(): bool
    {
        try {
            if (app()->environment('local')) {
                return true;
            }

            return $this->mail->send();
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar email via GoogleMail.', [
                'exception' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
