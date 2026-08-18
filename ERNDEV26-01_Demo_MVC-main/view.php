<?php

$listeArticle= getArticle();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header></header>
    <main>
        <h1>Liste des Article</h1>
        <ul>
            <?php echo $listeArticle ?>
        </ul>
    </main>
    <footer></footer>
</body>
</html>