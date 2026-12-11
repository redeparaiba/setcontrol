<?php
/**
 * ---------------------------------------------------------------------
 *  AUTOR: JESSÉ OLIVEIRA <jesseh.oliv@gmail.com>
 *  DATA.: 17/09/2025
 * --------------------------------------------------------------------- 
 */

namespace App\Mails;

use App\Mails\AbstractMail;
use SendGrid\Mail\Attachment;
use SendGrid\Mail\Mail;
use Illuminate\Support\Facades\Log;
use SendGrid;

class SendGridMail extends AbstractMail
{

    private $sendgrid;
    private int $statusCode = 202;

    public function __construct()
    {
        parent::__construct();
        $this->mail = new Mail();
        $this->sendgrid = new SendGrid(config('mail.sendgrid_api_key'));
    }

    public function setFrom(string $email, string $name): void
    {
        $this->mail->setFrom($email, $name);
    }

    public function setSubject(string $subject): void
    {
        $this->mail->setSubject($subject);
    }

    public function addTo(string $email, string $name): void
    {
        $this->mail->addTo($email, $name);
    }

    public function addCc(string $email, string $name): void
    {
        $this->mail->addCc($email, $name);
    }

    public function addBcc(string $email, string $name): void
    {
        $this->mail->addBcc($email, $name);
    }

    public function addContent(string $content): void
    {
        $this->mail->addContent("text/html", $content);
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

        $fileContent = base64_encode(file_get_contents($filePath));
        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';

        $fileAttachment = new Attachment();
        $fileAttachment->setContent($fileContent);
        $fileAttachment->setType($mimeType);
        $fileAttachment->setFilename($name);
        $fileAttachment->setDisposition("attachment");
        $this->mail->addAttachment($fileAttachment);
    }

    public function send(): bool
    {
        try {
            if (app()->environment('local')) {
                return true;
            }

            $response = $this->sendgrid->send($this->mail);

            if ($response->statusCode() == $this->statusCode) {
                return true;
            }

            throw new \Exception(json_encode($response->body()));
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar email via SendGrid.', [
                'exception' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
