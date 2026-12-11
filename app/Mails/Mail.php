<?php
/**
 * ---------------------------------------------------------------------
 *  AUTOR: JESSÉ OLIVEIRA <jesseh.oliv@gmail.com>
 *  DATA.: 30/09/2023
 * --------------------------------------------------------------------- 
 */

namespace App\Mails;

use App\Models\Setting;

class Mail
{
    private static ?array $providers = null;

    public static function factory(string $provider = ''): AbstractMail
    {
        if (empty($provider)) {
            $provider = Setting::get('mail_provider', 'GoogleMail');
        }

        $providers = self::getAvailableProviders();

        if (!isset($providers[$provider])) {
            throw new \InvalidArgumentException("Provider de email '{$provider}' não é suportado.");
        }

        $mail = new $providers[$provider];
        $mail->setMailProvider($provider);

        return $mail;
    }

    /**
     * Descobre automaticamente todas as classes concretas que estendem AbstractMail
     * dentro do diretório app/Mails.
     *
     * @return array<string, class-string<AbstractMail>>
     */
    public static function getAvailableProviders(): array
    {
        if (self::$providers !== null) {
            return self::$providers;
        }

        self::$providers = [];
        $directory = new \DirectoryIterator(app_path('Mails'));

        foreach ($directory as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $className = 'App\\Mails\\' . $file->getBasename('.php');

            if (!class_exists($className)) {
                continue;
            }

            if (!is_subclass_of($className, AbstractMail::class)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);
            if ($reflection->isAbstract()) {
                continue;
            }

            self::$providers[$file->getBasename('.php')] = $className;
        }

        return self::$providers;
    }
}
