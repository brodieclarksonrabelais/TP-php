<!DOCTYPE html>
<html lang="fr">

<head>
  <title>Titre de la page</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="phpBrodie.css"/>
</head>

<body>
    <?php
    $n = $_GET['nombre'];
    echo"<table border = '2'>" ;
    for ($i = 1 ; $i <= 10 ; $i++) {
        echo "<tr> <td>" . $i ." x " . $_GET['nombre'] . " = </td> <td>". $n * $i ."</td> </tr>" ;
        }
    echo "</table>" ;
    echo "<h2>Voicie la table de" . $n . "</h2>"
    ?>
</body>

</html>     