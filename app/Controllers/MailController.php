<?php

namespace App\Controllers;

class MailController extends BaseController
{
    public function sendMail(string $to, string $subject, string $message)
    {
        $email = \Config\Services::email();

        $email->setTo($to);
        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send(false)) {
            echo 'E-mail envoyé avec succès.';
        } else {
            log_message('error', 'Échec de l\'envoi de l\'e-mail : {debug}', [
                'debug' => $email->printDebugger(['headers']),
            ]);
            echo 'Échec de l\'envoi de l\'e-mail. Veuillez réessayer plus tard.';
        }
    }
}
