<?php
/**
 * Point d’entrée de l’application (Front Controller)
 * Version personnalisée par Hiba
 */

require 'Controleur/Routeur.php';

try {
    // Création du routeur principal
    $routeur = new Routeur();

    // Traitement de la requête
    $routeur->routerRequete();

} catch (Exception $e) {
    // Gestion simple des erreurs
    echo "<h2>Erreur</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
