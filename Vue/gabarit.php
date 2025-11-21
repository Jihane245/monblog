<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../Contenu/style.css">
    <title><?= $titre ?></title>
</head>

<body>

    <header id="header">
        <h1 class="titreBlog">MyDevBlog</h1>
        <p class="slogan">Un mini-blog réalisé en MVC – Version personnalisée</p>
    </header>

    <div id="global">
        <main id="contenu">
            <?= $contenu ?>
        </main>

        <footer id="piedBlog">
            <p>© 2025 – Version personnalisée par Hiba | PHP • MVC • MySQL</p>
        </footer>
    </div>

</body>
</html>
