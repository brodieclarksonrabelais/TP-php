<!DOCTYPE html>
<html lang="fr">
<head>
  <title>Titre de la page</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="phpBrodie.css"/>
  +
</head>

<body>
  <?php
        require_once('connexion.php');
        $stmt = $connexion->prepare("SELECT * FROM agent where codePostal=:codePostal");
        $codePostal = "33000" ;
        $stmt->bindValue(":codePostal", $codePostal);
        $stmt->setFetchMode(PDO::FETCH_OBJ);
        $stmt->execute();
        echo"<table border = '1'>" ;
        while($enregistrement = $stmt->fetch())
        {
            echo '<tr> <td>', $enregistrement->nom, ' </td> <td> ', $enregistrement->prenom, ' </td> <td> ', $enregistrement->adresse1, '</td> </tr>' ;
        }
        echo"</table>"    
    ?>
</body>

</html>