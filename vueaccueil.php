<?php
require_once "gabarit.php";

class VueAccueil {

    public function afficher($billets) {
        $titre = "Accueil du Blog";

        ob_start();
        ?>
            <h2>Liste des Billets</h2>

            <?php foreach ($billets as $b): ?>
                <article>
                    <h3><?= htmlspecialchars($b["BIL_TITRE"]) ?></h3>
                    <small><?= $b["BIL_DATE"] ?></small>
                    <p><?= nl2br(htmlspecialchars($b["BIL_CONTENU"])) ?></p>
                </article>
                <hr>
            <?php endforeach; ?>
        <?php

        $contenu = ob_get_clean();
        afficherGabarit($titre, $contenu);
    }
}
