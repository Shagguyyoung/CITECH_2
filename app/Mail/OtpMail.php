<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $auditeur;
    public $otp;

    public function __construct($auditeur, $otp)
    {
        $this->auditeur = $auditeur;
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->subject('Code de réinitialisation — ' . config('app.name'))
                    ->view('emails.otp_mail');
    }
}
