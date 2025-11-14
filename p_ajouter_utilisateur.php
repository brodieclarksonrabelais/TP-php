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
$stmt = $connexion->prepare("INSERT INTO agent (code, idAdminLieu, civilite, nom, prenom, dateNaissance, dateEmbauche) VALUES (:code, :idAdminLieu, :civilite, :nom, :prenom, :dateNaissance, :dateEmbauche)");
// insertion d'une ligne
$code = 'secretD';
$idAdminLieu = '1' ;
$civilite = 'M';
$nom = 'Dupont';
$prenom = 'Paul';
$dateNaissance = '1975-05-05';
$dateEmbauche = '2000-03-01';
$stmt->bindValue(':code', $code, PDO::PARAM_STR);
$stmt->bindValue(':idAdminLieu', $idAdminLieu, PDO::PARAM_STR);
$stmt->bindValue(':civilite', $civilite, PDO::PARAM_STR);
$stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
$stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
$stmt->bindValue(':dateNaissance', $dateNaissance, PDO::PARAM_STR);
$stmt->bindValue(':dateEmbauche', $dateEmbauche, PDO::PARAM_STR);
/* Nota Bene : PDO::PARAM_STR est le type de la valeur a insérer
Dans le cas d'un entier le type sera PDO::PARAM_INT et on ne mettra pas sa valeur entre 'quote'
Pour les types réels, date... on associe le type PDO::PARAM_STR ... PDO::PARAM_STR est le type par défaut : 
on aurait pu ommettre le troisième paramètre ici.
Le PDO::PARAM_INT est indispensable pour la valeur d'un LIMIT d'un SELECT.
Exemple : $numero = 88; $stmt->bindValue(':numero', $mot_de_passe, PDO::PARAM_INT);
Pour la liste des types : https://www.php.net/manual/en/pdo.constants.php
*/
$stmt->execute();
$nb_ligne_affectees = $stmt->rowCount();
echo $nb_ligne_affectees." ligne() insérée(s).<BR>";
$dernier_numero = $connexion->lastInsertId();
// Optionnel, Nota Bene : sur récup. sur l'objet PDO, connexion
echo "Dernier numéro utilisateur généré : ".$dernier_numero."<BR>";
// insertion d'une autre ligne avec des valeurs différentes
$code = 'secretT';
$idAdminLieu = '2' ;
$civilite = 'M';
$nom = 'Tremblay';
$prenom = 'Robert';
$dateNaissance = '1980-02-03';
$dateEmbauche = '2002-08-04';
$stmt->bindValue(':code', $code, PDO::PARAM_STR);
$stmt->bindValue(':idAdminLieu', $idAdminLieu, PDO::PARAM_STR);
$stmt->bindValue(':civilite', $civilite, PDO::PARAM_STR);
$stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
$stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
$stmt->bindValue(':dateNaissance', $dateNaissance, PDO::PARAM_STR);
$stmt->bindValue(':dateEmbauche', $dateEmbauche, PDO::PARAM_STR);
$stmt->execute();
$nb_ligne_affectees = $stmt->rowCount();
echo $nb_ligne_affectees." ligne() insérée(s).<BR>";
$dernier_numero = $connexion->lastInsertId(); // Optionnel, Nota Bene : sur récup. sur l'objet PDO, connexion
echo "Dernier numéro utilisateur généré : ".$dernier_numero."<BR>";
?>
