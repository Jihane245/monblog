<?php
require_once "gabarit.php";

class VueErreur {

    public function afficher($message) {
        $titre = "Erreur";

        ob_start();
        ?>
            <h2 style="color:red;">Erreur : <?= htmlspecialchars($message) ?></h2>
        <?php

        $contenu = ob_get_clean();
        afficherGabarit($titre, $contenu);
    }
}
