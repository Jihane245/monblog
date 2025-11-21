<?php
require_once "Modele.php";
require_once "billet.php";
require_once "vueAccueil.php";

try {
    $modele = new Modele();
    $billet = new Billet($modele);

    $billets = $billet->liste();

    $vue = new VueAccueil();
    $vue->afficher($billets);

} catch (Exception $e) {
    require_once "vueErreur.php";
    $vueErr = new VueErreur();
    $vueErr->afficher($e->getMessage());
}
