<!DOCTYPE html>
<html lang="fr">
<head>
  <title>Titre de la page</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="test_php.css"/>
</head>

<body>
    <form action="formulaire_table.php" method="get">
        Nom :
        <input type="text" name="nom" required>
        Prenom :
        <input type="text" name="prenom" required>
        Adresse :
        <input type="text" name="adresse1" required>
        <input type="submit" value="Envoyer">
    </form>
  <?php
$stmt = $enregistrement->prepare("INSERT INTO agent (nom, prenom, adresse1) VALUES (:nom, :prenom, :dateNaissance, adresse1)");
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$adresse1 = $_POST["adresse1"];
$stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
$stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
$stmt->bindValue(':adresse1', $adresse1, PDO::PARAM_STR);

echo"<table border = '1'>" ;
        while($enregistrement = $stmt->fetch())
        {
            echo '<tr> <td>', $enregistrement->nom, ' </td> <td> ', $enregistrement->prenom, ' </td> <td> ', $enregistrement->adresse1, '</td> </tr>' ;
        }
        echo"</table>"
    ?>

</body>

</html>