<?php

class Billet {

    private $modele;

    public function __construct($modele) {
        $this->modele = $modele;
    }

    public function liste() {
        $sql = "SELECT BIL_ID, BIL_DATE, BIL_TITRE, BIL_CONTENU
                FROM T_BILLET ORDER BY BIL_ID DESC";
        return $this->modele->requete($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
