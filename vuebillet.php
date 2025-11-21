<?php
require_once "gabarit.php";

class VueBillet {

    public function afficher($billet, $commentaires) {
        $titre = $billet["BIL_TITRE"];

        ob_start();
        ?>
            <h2><?= htmlspecialchars($billet["BIL_TITRE"]) ?></h2>
            <p><?= nl2br(htmlspecialchars($billet["BIL_CONTENU"])) ?></p>

            <h3>Commentaires</h3>
            <?php foreach ($commentaires as $c): ?>
                <p><strong><?= htmlspecialchars($c["COM_AUTEUR"]) ?></strong></p>
                <p><?= nl2br(htmlspecialchars($c["COM_CONTENU"])) ?></p>
                <hr>
            <?php endforeach; ?>
        <?php

        $contenu = ob_get_clean();
        afficherGabarit($titre, $contenu);
    }
}
