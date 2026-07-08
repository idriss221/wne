<?php
require_once "models/Consultation.php";
require_once "models/Medecin.php";

class ConsultationController {

    // SCÉNARIO 1 : Demander une consultation
    public function demander($symptomes) {
        $medecin = new Medecin();
        $medecin->trouverPlusProche(); // Trouve le médecin

        $consultation = new Consultation();
        $consultation->symptomes = $symptomes;
        $prix = $consultation->estimerPrix(); // Estime le prix

        $consultation->changerStatut("EN_ATTENTE"); // Met en attente

        echo "Medecin trouve : " . $medecin->nom . "<br>";
        echo "Prix estime : " . $prix . " EUR<br>";
        echo "Statut : " . $consultation->statut;
    }

    // SCÉNARIO 2 : Démarrer et Terminer
    public function demarrerEtTerminer() {
        $consultation = new Consultation();

        // 1. Démarrer
        $consultation->changerStatut("EN_COURS");
        $consultation->lienVideo = "https://exemple.com";
        echo "Consultation démarree. Lien : " . $consultation->lienVideo . "<br>";

        // 2. Terminer et Payer
        $consultation->changerStatut("TERMINE");
        echo "Consultation terminee. Statut : " . $consultation->statut . "<br>";
        echo "Demande de paiement envoyee a la banque... Ok !";
    }
}
