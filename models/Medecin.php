<?php
class Medecin {
    public $id;
    public $nom;
    public $disponible = true;

    // Simule la recherche du médecin le plus proche
    public function trouverPlusProche() {
        $this->nom = "Docteur Dupont";
        return $this;
    }
}
