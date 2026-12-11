<?php
/**
 * ---------------------------------------------------------------------
 *  AUTOR: JESSÉ OLIVEIRA <jesseh.oliv@gmail.com>
 *  DATA.: 17/09/2025
 * --------------------------------------------------------------------- 
 */

namespace App\Mails;

abstract class AbstractMail
{

	/**
	 * Instância do client de email (PHPMailer, SendGrid\Mail\Mail, etc.)
	 * @var mixed
	 */
	public $mail;

	/**
	 * Nome do provider de email
	 * @var string
	 */
	protected string $provider = '';

	public function __construct() {}

	public function setMailProvider(string $provider): void
	{
		$this->provider = $provider;
	}

	public function getMailProvider(): string
	{
		return $this->provider;
	}

	abstract public function setFrom(string $email, string $name): void;

	abstract public function setSubject(string $subject): void;

	abstract public function addTo(string $email, string $name): void;

	abstract public function addCc(string $email, string $name): void;

	abstract public function addBcc(string $email, string $name): void;

	abstract public function addContent(string $content): void;

	abstract public function addAttachment(string $filePath, string $name): void;

	abstract public function send(): bool;

	public static function emailsToArray(string $emailString): array
    {
        $emailString = strtolower($emailString);
        return array_values(
            array_filter(
                array_map(
                    'trim',
                    explode(';', $emailString)
                ),
                fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL)
            )
        );
    }
}
