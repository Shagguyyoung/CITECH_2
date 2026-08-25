<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NouvelleInscriptionAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $auditeur;
    public $matricule;
    public $classe;
    public $filiere;

    public function __construct($auditeur, $matricule, $classe, $filiere)
    {
        $this->auditeur = $auditeur;
        $this->matricule = $matricule;
        $this->classe = $classe;
        $this->filiere = $filiere;
    }

    public function build()
    {
        // Titre basé sur le nom de la classe et filière
        $sujet = "Nouvelle inscription - " . $this->classe->nom . " " . $this->filiere->nom;
        
        return $this->subject($sujet)
                    ->view('emails.nouvelle_inscription_admin');
    }
}