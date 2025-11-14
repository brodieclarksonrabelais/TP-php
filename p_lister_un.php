<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT * FROM agent where nom=:nom AND prenom=:prenom");
$nom = "Haquet";
$prenom = "Benoit";
$stmt->bindValue(":nom", $nom); // pas de troisième paramètre STR par défaut
$stmt->bindValue(":prenom", $prenom); // idem
$stmt->setFetchMode(PDO::FETCH_OBJ);
// Les résultats retournés par la requête seront traités en 'mode' objet
$stmt->execute();
$enregistrement = $stmt->fetch(); // boucle while inutile
echo '<h1>', $enregistrement->nom, ' ', $enregistrement->prenom,'</h1>';
?>
</body>
</html>