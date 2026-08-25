<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InscriptionEmeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $auditeur;
    public $matricule;
    public $plainPassword;
    public $classe;
    public $filiere;
    public $ecole;

    public function __construct($auditeur, $matricule, $plainPassword, $classe, $filiere, $ecole)
    {
        $this->auditeur = $auditeur;
        $this->matricule = $matricule;
        $this->plainPassword = $plainPassword;
        $this->classe = $classe;
        $this->filiere = $filiere;
        $this->ecole = $ecole;
    }

    public function build()
    {
        $sujet = "Inscription " . $this->classe->nom . " " . $this->filiere->nom . " réussie";
        
        return $this->subject($sujet)
                    ->view('emails.inscription_eme');
    }
}