<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $test;
    public $auditeur;
    public $customMessage;
    public $dateLimite;
    public $testUrl;

    public function __construct($test, $auditeur, $customMessage = null, $dateLimite = null)
    {
        $this->test = $test;
        $this->auditeur = $auditeur;
        $this->customMessage = $customMessage;
        $this->dateLimite = $dateLimite;
        $this->testUrl = url('/auditeur/test');
    }

    public function build()
    {
        return $this->subject('Invitation Test d\'Admission')
                    ->view('emails.test_invitation');
    }
}
