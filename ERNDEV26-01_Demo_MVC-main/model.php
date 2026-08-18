<?php
function getArticle(){
 
$listeArticle = '';

$bdd = connect();

$req = $bdd->prepare('SELECT title, pseudo FROM article JOIN `user` ON  article.user_id = user.id');

$req->execute();

$data = $req->fetchAll(PDO::FETCH_ASSOC);

foreach ($data as $row) {
        $listeArticle .= "<li>Pseudo : " . $row['pseudo'] . " - article : " . $row['title'] . "</li>";
    }

    
    return $listeArticle;
}