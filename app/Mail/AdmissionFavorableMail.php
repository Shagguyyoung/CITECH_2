<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdmissionFavorableMail extends Mailable
{
    use Queueable, SerializesModels;

    public $auditeur;

    /**
     * Create a new message instance.
     */
    public function __construct($auditeur)
    {
        $this->auditeur = $auditeur;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Admission Favorable - ISAE-ISM Paris')
                    ->view('emails.admission_favorable');
    }
}
