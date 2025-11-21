<?php

function afficherGabarit($titre, $contenu) {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= $titre ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1 id="titreBlog">Mon Blog - MVC1</h1>
</header>

<div id="global">
    <?= $contenu ?>
</div>

<footer id="piedBlog">
    <p>Version MVC1 du blog — Structure simple</p>
</footer>

</body>
</html>
<?php
}
