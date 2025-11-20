<?php 

//Connexion à la base de données

$conn = New PDO("mysql:host=localhost;dbname=gestionstage","root","");
  
// affichage de la liste

$req=$conn->prepare("SELECT * FROM stagiaire");
$req->execute();
$result=$req->fetchAll(); 


?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Stagiaires</title>
    <style>
        body {
        
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        

         td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .stagiaire {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: justify;
        }
        .pere {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .mere {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .ajouter {
            background-color: green;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        .modifier {
            background-color: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        .supprimer {
            background-color: red;
            color: white;
            padding: 10px 30px;
            border: none;
            cursor: pointer;
            
        }
        .rechercher{
            background-color: lightskyblue;
            color: white;
            padding: 10px 30px;
            border: none;
            cursor: pointer;
            font-family: algerian;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        h2 {
            color: black;
            text-align: justify;
            font-family: Elephant;
            font-size: 30px;
        } 
        a{
          background-color: slategray;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;  
        }
        {
            height: 300px;
            width: 300px;
            border-radius: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="" method="">
            <h2>IDENTIFICATION DU STAGIAIRE</h2> <br>

            <table>
                <tr class="aphoto">    
                    <th colspan="3" class="stagiaire">INFORMATION STAGIAIRE</th> 
                </tr>
                
               
                <?php 
if(!empty($result)){foreach ($result as $key => $value) {
    
 ?>
                <tr>
                    <td>Matricule : </td>
                    <td><label><?php echo $value["matricule"]; ?></label></td>
                    <td>Nom : </td>
                    <td><label><?php echo $value["nom"]; ?></label></td>
                </tr>
                <tr>
                    <td>Prénom : </td>
                    <td><label><?php echo $value["prenom"]; ?></label></td>
                    <td>Date et lieu de naissance :</td>
                    <td><label><?php echo $value["Date_et_lieu_naiss"]; ?></label></td>
                </tr>
                <tr>
                    <td>Nationalité :</td>
                    <td><label><?php echo $value["Nationalite"]; ?></label></td>
                    <td>Situation matrimoniale :</td>
                    <td><label><?php echo $value["sit_matri"]; ?></label></td>
                </tr>
                <tr>
                    <td>Nombre d'enfants :</td>
                    <td><label><?php echo $value["nbre_enfant"]; ?></label></td>
                    <td>Domicile :</td>
                    <td><label><?php echo $value["domicile"]; ?></label></td>
                </tr>
                <tr>
                    <td>Quartier :</td>
                    <td><label><?php echo $value["quartier"]; ?></label></td>
                    <td>Téléphone :</td>
                    <td><label><?php echo $value["tel"]; ?></label></td>
                </tr>
                <tr>
                    <td>E-mail :</td>
                    <td><label><?php echo $value["email"]; ?></label></td>
                    <td>Cycle :</td>
                    <td><label><?php echo $value["cycle"]; ?></label></td>
                </tr>
                <tr>
                    <td>Filière :</td>
                    <td colspan="3"><label><?php echo $value["filiere"]; ?></label></td>
                </tr>
            </table>

            <table>
                <tr>
                    <th colspan="4" class="mere">INFORMATION SUR LE PÈRE</th>
                </tr>
                <tr>
                    <td>Nom :</td>
                    <td><label><?php echo $value["nom_pere"]; ?></label></td>
                    <td>Prénom :</td>
                    <td><label><?php echo $value["prenom_pere"]; ?></label></td>
                </tr>
                <tr>
                    <td>Lieu d'habitation :</td>
                    <td><label><?php echo $value["lieu_hab_pere"]; ?></label></td>
                    <td>Nationalité :</td>
                    <td><label><?php echo $value["nat_pere"]; ?></label></td>
                </tr>
                <tr>
                    <td>Profession :</td>
                    <td><label><?php echo $value["profession_pere"]; ?></label></td>
                    <td>Nombre d'enfants :</td>
                    <td><label><?php echo $value["nbre_enfants_pere"]; ?></label></td>
                </tr>
                <tr>
                    <td>Téléphone :</td>
                    <td colspan="3"><label><?php echo $value["tel_pere"]; ?></label></td>
                </tr>
            </table>

            <table>
                <tr>
                    <th colspan="4" class="pere">INFORMATION SUR LA MÈRE</th>
                </tr>
                <tr>
                    <td>Nom :</td>
                    <td><label><?php echo $value["nom_mere"]; ?></label></td>
                    <td>Prénom :</td>
                    <td><label><?php echo $value["prenom_mere"]; ?></label> </td>
                </tr>
                <tr>
                    <td>Lieu d'habitation :</td>
                    <td><label><?php echo $value["lieu_hab_mere"]; ?></label></td>
                    <td>Nationalité :</td>
                    <td><label><?php echo $value["nat_mere"]; ?></label></td>
                </tr>
                <tr>
                    <td>Profession :</td>
                    <td><label><?php echo $value["prof_mere"]; ?></label></td>
                    <td>Nombre d'enfants :</td>
                    <td><label><?php echo $value["nbre_enfants_mere"]; ?></label></td>
                </tr>
                <tr>
                    <td>Téléphone :</td>
                    <td colspan="3"><label><?php echo $value["tel_mere"]; ?></label></td>
                </tr>
            </table>

            <table>
                <tr>
                    <th colspan="4" class="urgence">PERSONNE À CONTACTER EN CAS D'URGENCE</th>
                </tr>
                <tr>
                    <td>Nom & Prénom :</td>
                    <td><label><?php echo $value["nom_prenom"]; ?></label></td>
                    <td>Date et lieu de naissance :</td>
                    <td><label><?php echo $value["date_lieu_naiss_pers"]; ?></label></td>
                </tr>
                <tr>
                    <td>Nationalité :</td>
                    <td><label><?php echo $value["nat_pers"]; ?></label></td>
                    <td>Profession :</td>
                    <td><label><?php echo $value["prof_pers"]; ?></label></td>
                </tr>
                <tr>
                    <td>Domicile :</td>
                    <td><label><?php echo $value["domicile_pers"]; ?></label></td>
                    <td>Téléphone :</td>
                    <td><label><?php echo $value["tel_pers"]; ?></label></td>
                </tr>
                <?php }} ?> 
            </table>

            <br>
            
            <a href="liste_des_stagiaires.php">Retour</a> <a href="" style="background-color: green;">Imprimer</a>
        </form>
    </div>
</body>
</html>