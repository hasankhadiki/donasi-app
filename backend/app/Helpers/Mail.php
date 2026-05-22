<?php 

namespace App\Helpers;

Class Mail
{
    public static function configure()
    {
        config([
            'mail.mailers.smtp.host' => setting('mail_host', 'smtp.mailtrap.io'),
            'mail.mailers.smtp.port' => setting('mail_port', 2525),
            'mail.mailers.smtp.username' => setting('mail_username'),
            'mail.mailers.smtp.password' => setting('mail_password'),
            'mail.mailers.smtp.encryption' => setting('mail_encryption'),
            'mail.default' => setting('mail_mailer', 'smtp'),
        ]);
    }
}