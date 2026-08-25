<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReinscriptionEDEMail extends Mailable
{
    use Queueable, SerializesModels;

    public $auditeur;
    public $matricule;
    public $plainPassword;
    public $classe;
    public $filiere;
    public $ecole;
    public $ancienMatricule;

    public function __construct(
        $auditeur,
        $matricule,
        $plainPassword,
        $classe,
        $filiere,
        $ecole,
        $ancienMatricule = null
    ) {
        $this->auditeur       = $auditeur;
        $this->matricule      = $matricule;
        $this->plainPassword  = $plainPassword;
        $this->classe         = $classe;
        $this->filiere        = $filiere;
        $this->ecole          = $ecole;
        $this->ancienMatricule = $ancienMatricule;
    }

    public function build()
    {
        $ecoleAbrev = $this->filiere->niveau === 'Master'   ? 'EME' :
                     ($this->filiere->niveau === 'Doctorat' ? 'EDE' :
                     ($this->filiere->niveau === 'Bachelor' ? 'EBE' : $this->filiere->niveau));

        $sujet = "Confirmation de Preinscritpion EDE";

        return $this->subject($sujet)
                     ->cc([
                        'admissions@caf-blearn.net',
                        'ede@caf-blearn.net',
                        'nam@caf-blearn.net',
                      	 'ismparis@blearn.ac',
                        
                    ])
                    ->view('emails.reinscription_ede');
    }
}