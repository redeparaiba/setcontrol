<?php

/**
 * ---------------------------------------------------------------------
 *  AUTOR: JESSÉ OLIVEIRA <jesseh.oliv@gmail.com>
 *  DATA.: 10/01/2025
 * --------------------------------------------------------------------- 
 */

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Mails\Mail;

class SendMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $params = [];
    private $emailFrom;
    private $emailName;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 60;

    /**
     * Indicate if the job should be marked as failed on timeout.
     *
     * @var bool
     */
    public $failOnTimeout = true;

    /**
     * Create a new job instance.
     */
    public function __construct(array $params)
    {
        $this->params = $params;
        $this->params['mailReply'] = config('mail.from.reply');
        $this->emailFrom = config('mail.from.address');
        $this->emailName = $this->params['from'] ?? config('mail.from.name');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            if (empty($this->params['to']) || empty($this->params['message'])) {
                throw new \Exception('Parametros invalidos');
            }

            $mail = Mail::factory();
            $mail->setFrom($this->emailFrom, $this->emailName);
            $mail->setSubject($this->params['title']);
            $mail->addContent($this->params['message']);

            $tos = $mail->emailsToArray($this->params['to']);
            $ccos = $mail->emailsToArray($this->params['cco'] ?? '');

            foreach ($tos as $to) {
                $mail->addTo($to, $this->params['name']);
            }

            foreach ($ccos as $cco) {
                $mail->addBcc($cco, $this->params['name']);
            }

            if (!$mail->send()) {
                throw new \Exception('Erro ao enviar email');
            }

            Log::channel('mail')->info('Email enviado com sucesso.', [
                'to' => $this->params['name'],
                'subject' => $this->params['title'],
            ]);
        } catch (\Exception $e) {
            Log::channel('mail')->error('Falha ao enviar email.', [
                'to' => $this->params['name'] ?? 'N/A',
                'subject' => $this->params['title'] ?? 'N/A',
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
