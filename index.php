<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Mon Blog</title>
</head>

<body>
<div id="global">

    <header>
        <a href="index.php">
            <h1 id="titreBlog">Mon Blog</h1>
        </a>
        <p>Bienvenue sur ce blog.</p>
    </header>

    <div id="contenu">
        <?php
        $bdd = new PDO('mysql:host=localhost;dbname=blog;charset=utf8','root','');
        $billets = $bdd->query(
            'SELECT BIL_ID as id, BIL_DATE as date, BIL_TITRE as titre, BIL_CONTENU as contenu 
             FROM T_BILLET ORDER BY BIL_ID DESC'
        );

        foreach ($billets as $billet):
        ?>

        <article>
            <header>
                <h1 class="titreBillet"><?= htmlspecialchars($billet['titre']) ?></h1>
                <time><?= $billet['date'] ?></time>
            </header>

            <p><?= nl2br(htmlspecialchars($billet['contenu'])) ?></p>
        </article>

        <hr />

        <?php endforeach; ?>
    </div>

    <footer id="piedBlog">
        Blog réalisé avec PHP, HTML5 et CSS.
    </footer>

</div>
</body>
</html>
