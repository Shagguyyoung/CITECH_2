<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdmissionRepechageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $auditeur;

    public function __construct($auditeur)
    {
        $this->auditeur = $auditeur;
    }

    public function build()
    {
        return $this->subject('Admission sous réserve - EME ISM PARIS')
                    ->view('emails.admission_repechage');
    }
}
