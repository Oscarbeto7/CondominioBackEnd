<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificarCorreo extends Mailable
{
    use Queueable, SerializesModels;

    public $nombre;
    public $email;

    public function __construct($nombre, $email)
    {
        $this->nombre = $nombre;
        $this->email = $email;
    }

    public function build()
    {
        // Asunto del correo y la vista (diseño) que usará
        return $this->subject('Confirma tu cuenta en Tu-Condominio')
                    ->view('emails.verificar');
    }
}
