<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestAdmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $messageContent;
    public $auditeurNom;

    public function __construct($messageContent, $auditeurNom)
    {
        $this->messageContent = $messageContent;
        $this->auditeurNom = $auditeurNom;
    }

    public function build()
    {
        return $this->subject('Test d\'admission - ISAE-ISM Paris')
                    ->view('emails.test_admission');
    }
}
