<?php 
//Connexion à la base de données

$conn =New PDO("mysql:host=localhost;dbname=gestionstage","root","");
  
// affichage de la liste

$req=$conn->prepare("SELECT * FROM stagiaire");
$req->execute();
$result=$req->fetchAll(); 

// supprimer
if (isset($_GET['suppr'])) {
	$matricule=$_GET['suppr'];
	$req=$conn->prepare("DELETE FROM stagiaire WHERE matricule =?");
	
	$req->execute([$matricule]);
	if ($req == TRUE) {
		echo "Suppression effectuée avec succès";
	}else{
		echo "echec de Suppression";
	}
}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="">
	<title></title>

<style>

	.sup{
		background-color: darkred;
		color: white;
		text-decoration: underlineS;
		font-family: elephant;

	}

	.mod{
		background-color: lightskyblue;
		color: white;
		text-decoration: underlineS;
		font-family: elephant;

	}
	
	.retour{
		background-color: slategray;
		color: white;
		text-decoration: underlineS;
		font-family: elephant;

	}
	button{
		background-color: red;
		color: white;
		font-family: elephant;
	}
	table{
		font-family: verdana;
		text-align: center;
	}
	h2{
		text-align: center;
		font-size: 40px;
		font-family: Elephent;
		font-display: auto;
	}
	
</style>
</head>
<body>
	<form method="GET">
		<h2>IDENTIFICATION DU STAGIAIRE</h2>
<table border="2" cellspacing="10" cellpadding="10">

	 
	
<tr><td>Matricule</td> <td>Nom</td> <td>Prenom</td> <td>Date et lieu de naissance</td>
<td>Nationalité</td>
<td>Situation Matrimoniale</td>
<td>Nombre enfants</td>
<td>Domicile</td>
<td>Quartier</td>
<td>Téléphone</td>
<td>Email</td>
<td>cycle</td>
<td>Filière</td>
<td>Nom père</td>
<td>Prenom père</td>
<td>Lieu d'habitation père</td>
<td>Nationalité père</td>
<td>Profession père</td>
<td>Nombre d'enfants père</td>
<td>Téléphone père</td>
<td>Nom mère</td>
<td>Prenom mère</td>
<td>Lieu d'habitation mère</td>
<td>Nationalité mère</td>
<td>Profession mère</td>
<td>Nombre d'enfants mère</td>
<td>Téléphone mere</td>
<td>Nom & prenom personne en cas d'urgence</td>
<td>Date et lieu de naissance personne en cas d'urgence</td>
<td>Nationalité personne en cas d'urgence</td>
<td>Profession personne en cas d'urgence</td>
<td>Domicile personne en cas d'urgence</td>
<td>Téléphone personne en cas d'urgence</td>
<td colspan="3">Actions</td></tr>

<?php 
if(!empty($result)){foreach ($result as $key => $value) {
	
 ?>
 <tr>
 	<td><?php echo $value["matricule"]; ?></td>
 	<td><?php echo $value["nom"]; ?></td>
 	<td><?php echo $value["prenom"]; ?></td>
 	<td><?php echo $value["Date_et_lieu_naiss"]; ?></td>
 	<td><?php echo $value["Nationalite"]; ?></td>
 	<td><?php echo $value["sit_matri"]; ?></td>
 	<td><?php echo $value["nbre_enfant"]; ?></td>
 	<td><?php echo $value["domicile"]; ?></td>
 	<td><?php echo $value["quartier"]; ?></td>
 	<td><?php echo $value["tel"]; ?></td>
 	<td><?php echo $value["email"]; ?></td>
 	<td><?php echo $value["cycle"]; ?></td>
 	<td><?php echo $value["filiere"]; ?></td>
 	<td><?php echo $value["nom_pere"]; ?></td>
 	<td><?php echo $value["prenom_pere"]; ?></td>
 	<td><?php echo $value["lieu_hab_pere"]; ?></td>
 	<td><?php echo $value["nat_pere"]; ?></td>
 	<td><?php echo $value["profession_pere"]; ?></td>
 	<td><?php echo $value["nbre_enfants_pere"]; ?></td>
 	<td><?php echo $value["tel_pere"]; ?></td>
 	<td><?php echo $value["nom_mere"]; ?></td>
 	<td><?php echo $value["prenom_mere"]; ?></td>
 	<td><?php echo $value["lieu_hab_mere"]; ?></td>
 	<td><?php echo $value["nat_mere"]; ?></td>
 	<td><?php echo $value["prof_mere"]; ?></td>
 	<td><?php echo $value["nbre_enfants_mere"]; ?></td>
 	<td><?php echo $value["tel_mere"]; ?></td>
 	<td><?php echo $value["nom_prenom"]; ?></td>
 	<td><?php echo $value["date_lieu_naiss_pers"]; ?></td>
 	<td><?php echo $value["nat_pers"]; ?></td>
 	<td><?php echo $value["prof_pers"]; ?></td>
 	<td><?php echo $value["domicile_pers"]; ?></td>
 	<td><?php echo $value["tel_pers"]; ?></td>

 	<td><a href="liste_des_stagiaires.php?suppr=<?php echo $value['matricule']; ?>" class="sup">Supprimer</a></td>
 	<td><a href="http://localhost/gestionstage/exo.php?matricule=<?php echo $value['matricule']; ?>" class="mod">Modifier</a></td>
 	<td><a href="impression.php?matricule=<?php echo $value['matricule']; ?>" class="impression">Imprimer</a></td>
 	
 </tr>
<?php }} ?> 

</table>
</form>  <br>
<a href="exo.php" class="retour">Revenir aux enregistrements</a>
</body>
</html>