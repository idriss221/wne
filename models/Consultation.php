<?php
class Consultation {
    public $id;
    public $symptomes;
    public $prix;
    public $statut;
    public $lienVideo;

    // Calcule le prix estimé
    public function estimerPrix() {
        $this->prix = 50; 
        return $this->prix;
    }

    // Change le statut (En attente, En cours, Terminé)
    public function changerStatut($nouveauStatut) {
        $this->statut = $nouveauStatut;
    }
}
