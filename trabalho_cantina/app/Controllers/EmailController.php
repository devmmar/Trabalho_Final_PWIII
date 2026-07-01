<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class EmailController extends BaseController
{
    public function enviar()
    {
        $email = service('email');

        $email->setFrom(env('email.fromEmail', 'naoresponda@cantina.local'), env('email.fromName', 'Cantina'));
        $email->setTo(env('email.testTo', 'destino@email.com'));
        $email->setSubject('Teste de envio pelo CodeIgniter');
        $email->setMessage('
            <h1>Teste</h1>
            <p>Este e um teste de envio usando CodeIgniter.</p>
        ');

        if ($email->send()) {
            echo 'E-mail enviado com sucesso!';
            return;
        }

        echo '<pre>';
        print_r($email->printDebugger(['headers', 'subject', 'body']));
        echo '</pre>';
    }
}
