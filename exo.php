
<?php 
// Connexion à la base de données
    $conn = new PDO("mysql:host=localhost;dbname=gestionstage", "root", "");

// Initialisation des variables
$matricule = $nom = $prenom = $Date_et_lieu_naiss = $Nationalite = $sit_matri = $nbre_enfant = "";
$domicile = $quartier = $tel = $email = $cycle = $filiere = "";
$nom_pere = $prenom_pere = $lieu_hab_pere = $nat_pere = $profession_pere = $nbre_enfants_pere = $tel_pere = "";
$nom_mere = $prenom_mere = $lieu_hab_mere = $nat_mere = $prof_mere = $nbre_enfants_mere = $tel_mere = "";
$nom_prenom = $date_lieu_naiss_pers = $nat_pers = $prof_pers = $domicile_pers = $tel_pers = "";

// Bouton ajouter
if (isset($_POST["btn_ajouter"])) {

            $req = $conn->prepare("INSERT INTO stagiaire(
                matricule, nom, prenom, Date_et_lieu_naiss, Nationalite, sit_matri, nbre_enfant, 
                domicile, quartier, tel, email, cycle, filiere, 
                nom_pere, prenom_pere, lieu_hab_pere, nat_pere, profession_pere, nbre_enfants_pere, tel_pere,
                nom_mere, prenom_mere, lieu_hab_mere, nat_mere, prof_mere, nbre_enfants_mere, tel_mere,
                nom_prenom, date_lieu_naiss_pers, nat_pers, prof_pers, domicile_pers, tel_pers
            ) VALUES(
                :matricule, :nom, :prenom, :Date_et_lieu_naiss, :Nationalite, :sit_matri, :nbre_enfant,
                :domicile, :quartier, :tel, :email, :cycle, :filiere,
                :nom_pere, :prenom_pere, :lieu_hab_pere, :nat_pere, :profession_pere, :nbre_enfants_pere, :tel_pere,
                :nom_mere, :prenom_mere, :lieu_hab_mere, :nat_mere, :prof_mere, :nbre_enfants_mere, :tel_mere,
                :nom_prenom, :date_lieu_naiss_pers, :nat_pers, :prof_pers, :domicile_pers, :tel_pers
            )");

            // Liaison des paramètres
            $req->bindParam(":matricule", $_POST["sai_mat"]);
            $req->bindParam(":nom", $_POST["sai_nom"]);
            $req->bindParam(":prenom", $_POST["sai_prenom"]);
            $req->bindParam(":Date_et_lieu_naiss", $_POST["sai_date"]);
            $req->bindParam(":Nationalite", $_POST["sai_nat"]);
            $req->bindParam(":sit_matri", $_POST["sai_sit"]);
            $req->bindParam(":nbre_enfant", $_POST["sai_nbr"]);
            $req->bindParam(":domicile", $_POST["sai_dom"]);
            $req->bindParam(":quartier", $_POST["sai_q"]);
            $req->bindParam(":tel", $_POST["sai_tel"]);
            $req->bindParam(":email", $_POST["sai_mail"]);
            $req->bindParam(":cycle", $_POST["sai_cycle"]);
            $req->bindParam(":filiere", $_POST["sai_fil"]);

            $req->bindParam(":nom_pere", $_POST["sai_nom_p"]);
            $req->bindParam(":prenom_pere", $_POST["sai_prenom_p"]);
            $req->bindParam(":lieu_hab_pere", $_POST["sai_l_p"]);
            $req->bindParam(":nat_pere", $_POST["sai_nat_p"]);
            $req->bindParam(":profession_pere", $_POST["sai_prof_p"]);
            $req->bindParam(":nbre_enfants_pere", $_POST["sai_enf_p"]);
            $req->bindParam(":tel_pere", $_POST["sai_tel_p"]);

            $req->bindParam(":nom_mere", $_POST["sai_nom_m"]);
            $req->bindParam(":prenom_mere", $_POST["sai_prenom_m"]);
            $req->bindParam(":lieu_hab_mere", $_POST["sai_l_m"]);
            $req->bindParam(":nat_mere", $_POST["sai_nat_m"]);
            $req->bindParam(":prof_mere", $_POST["sai_prof_m"]);
            $req->bindParam(":nbre_enfants_mere", $_POST["sai_nbr_m"]);
            $req->bindParam(":tel_mere", $_POST["sai_tel_m"]);

            $req->bindParam(":nom_prenom", $_POST["sai_c"]);
            $req->bindParam(":date_lieu_naiss_pers", $_POST["sai_dt"]);
            $req->bindParam(":nat_pers", $_POST["sai_n_a"]);
            $req->bindParam(":prof_pers", $_POST["sai_p_a"]);
            $req->bindParam(":domicile_pers", $_POST["sai_d_a"]);
            $req->bindParam(":tel_pers", $_POST["sai_nm_a"]);

            $result = $req->execute();

            if ($result) {
                $message = "Enregistrement effectué avec succès";
                // Réinitialisation des champs après ajout réussi
                $_POST = array();
            } else {
                $message = "Erreur d'enregistrement";
            }
        } 

        // bouton modifier

        if (isset($_POST["btn_modifier"])) {

            $req = $conn->prepare("UPDATE stagiaire SET 
                 nom=:nom, prenom=:prenom, Date_et_lieu_naiss=:Date_et_lieu_naiss, Nationalite=:Nationalite, sit_matri=:sit_matri, nbre_enfant=:nbre_enfant, 
                domicile=:domicile, quartier=:quartier, tel=:tel, email=:email, cycle=:cycle, filiere=:filiere, 
                nom_pere=:nom_pere, prenom_pere=:prenom_pere, lieu_hab_pere=:lieu_hab_pere, nat_pere=:nat_pere, profession_pere=:profession_pere, nbre_enfants_pere=:nbre_enfants_pere, tel_pere=:tel_pere,
                nom_mere=:nom_mere, prenom_mere=:prenom_mere, lieu_hab_mere=:lieu_hab_mere, nat_mere=:nat_mere, prof_mere=:prof_mere, nbre_enfants_mere=:nbre_enfants_mere, tel_mere=:tel_mere,
                nom_prenom=:nom_prenom, date_lieu_naiss_pers=:date_lieu_naiss_pers, nat_pers=:nat_pers, prof_pers=:prof_pers, domicile_pers=:domicile_pers, tel_pers=:tel_pers
             WHERE matricule=:matricule ");

            // Liaison des paramètres
            $req->bindParam(":matricule", $_POST["sai_mat"]);
            $req->bindParam(":nom", $_POST["sai_nom"]);
            $req->bindParam(":prenom", $_POST["sai_prenom"]);
            $req->bindParam(":Date_et_lieu_naiss", $_POST["sai_date"]);
            $req->bindParam(":Nationalite", $_POST["sai_nat"]);
            $req->bindParam(":sit_matri", $_POST["sai_sit"]);
            $req->bindParam(":nbre_enfant", $_POST["sai_nbr"]);
            $req->bindParam(":domicile", $_POST["sai_dom"]);
            $req->bindParam(":quartier", $_POST["sai_q"]);
            $req->bindParam(":tel", $_POST["sai_tel"]);
            $req->bindParam(":email", $_POST["sai_mail"]);
            $req->bindParam(":cycle", $_POST["sai_cycle"]);
            $req->bindParam(":filiere", $_POST["sai_fil"]);

            $req->bindParam(":nom_pere", $_POST["sai_nom_p"]);
            $req->bindParam(":prenom_pere", $_POST["sai_prenom_p"]);
            $req->bindParam(":lieu_hab_pere", $_POST["sai_l_p"]);
            $req->bindParam(":nat_pere", $_POST["sai_nat_p"]);
            $req->bindParam(":profession_pere", $_POST["sai_prof_p"]);
            $req->bindParam(":nbre_enfants_pere", $_POST["sai_enf_p"]);
            $req->bindParam(":tel_pere", $_POST["sai_tel_p"]);

            $req->bindParam(":nom_mere", $_POST["sai_nom_m"]);
            $req->bindParam(":prenom_mere", $_POST["sai_prenom_m"]);
            $req->bindParam(":lieu_hab_mere", $_POST["sai_l_m"]);
            $req->bindParam(":nat_mere", $_POST["sai_nat_m"]);
            $req->bindParam(":prof_mere", $_POST["sai_prof_m"]);
            $req->bindParam(":nbre_enfants_mere", $_POST["sai_nbr_m"]);
            $req->bindParam(":tel_mere", $_POST["sai_tel_m"]);

            $req->bindParam(":nom_prenom", $_POST["sai_c"]);
            $req->bindParam(":date_lieu_naiss_pers", $_POST["sai_dt"]);
            $req->bindParam(":nat_pers", $_POST["sai_n_a"]);
            $req->bindParam(":prof_pers", $_POST["sai_p_a"]);
            $req->bindParam(":domicile_pers", $_POST["sai_d_a"]);
            $req->bindParam(":tel_pers", $_POST["sai_nm_a"]);

            $result = $req->execute();

            if ($result) {
                $message = "Modification effectuée avec succès";
                // Réinitialisation des champs après ajout réussi
                $_POST = array();
            } else {
                $message = "Erreur de modification";
            }
        } 

        // bouton supprimer
        if (isset($_POST['btn_supprimer'])) {
            $req=$conn->prepare("DELETE FROM stagiaire WHERE matricule=:matricule");
            // Liaison des paramètres

            $req->bindParam(":matricule",$_POST['sai_mat']);

            $result = $req->execute();

            if ($result == TRUE) {
                $message = "Suppression effectuée avec succès";
                // Réinitialisation des champs après ajout réussi
                $_POST = array();
            } else {
                $message = "Erreur de Suppression";
            }
        }

        // bouton rechercher

if (isset($_POST['btn_rechercher'])) {
    $req=$conn->prepare("SELECT * FROM stagiaire WHERE matricule=:matricule");
    $req->bindParam(":matricule",$_POST["sai_rechercher"]);
    $result=$req->execute();
    $tab=$req->fetchAll();
    if (!empty($tab)) {

        $matricule=$tab[0]['matricule'];
        $nom=$tab[0]['nom'];
        $prenom=$tab[0]['prenom'];
        $Date_et_lieu_naiss=$tab[0]['Date_et_lieu_naiss'];
        $Nationalite=$tab[0]['Nationalite'];
        $sit_matri=$tab[0]['sit_matri'];
        $nbre_enfant=$tab[0]['nbre_enfant'];
        $domicile=$tab[0]['domicile'];
        $quartier=$tab[0]['quartier'];
        $tel=$tab[0]['tel'];
        $email=$tab[0]['email'];
        $cycle=$tab[0]['cycle'];
        $filiere=$tab[0]['filiere'];
        $nom_pere=$tab[0]['nom_pere'];
        $prenom_pere=$tab[0]['prenom_pere'];
        $lieu_hab_pere=$tab[0]['lieu_hab_pere'];
        $nat_pere=$tab[0]['nat_pere'];
        $profession_pere=$tab[0]['profession_pere'];
        $nbre_enfants_pere=$tab[0]['nbre_enfants_pere'];
        $tel_pere=$tab[0]['tel_pere'];
        $nom_mere=$tab[0]['nom_mere'];
        $prenom_mere=$tab[0]['prenom_mere'];
        $lieu_hab_mere=$tab[0]['lieu_hab_mere'];
        $nat_mere=$tab[0]['nat_mere'];
        $prof_mere=$tab[0]['prof_mere'];
        $nbre_enfants_mere=$tab[0]['nbre_enfants_mere'];
        $tel_mere=$tab[0]['tel_mere'];
        $nom_prenom=$tab[0]['nom_prenom'];
        $date_lieu_naiss_pers=$tab[0]['date_lieu_naiss_pers'];
        $nat_pers=$tab[0]['nat_pers'];
        $prof_pers=$tab[0]['prof_pers'];
        $domicile_pers=$tab[0]['domicile_pers'];
        $tel_pers=$tab[0]['tel_pers'];
        
    } else {
        $message = "Erreur de Recherche";
    }
    
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Stagiaires</title>
    <style>
        body {
            background-color: aliceblue;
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
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="text"] {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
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
       th {
            height: 10px;
            width: 10px;
            border-radius: 10px;
            text-align: left;
        }
        .aphoto {
    
            padding: 3px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="" method="POST">
            <h2>IDENTIFICATION DU STAGIAIRE</h2> <br><br>
            
            <?php if (isset($message)): ?>
                <div class="message <?php echo strpos($message, 'succès') !== false ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <input type="text" name="sai_rechercher" placeholder="Saisir le matricule">
            <button type="submit" name="btn_rechercher" class="rechercher">Rechercher</button>
            <br> <br> <br> 


            <table>
                <tr>
                    <th colspan="3" class="stagiaire">INFORMATION STAGIAIRE</th> <th class="aphoto" colspan="2"><div style="border: 2px solid #555; padding: 3px; display: inline-block; height: 200px; width: 300px; "> <img src="photo.jpg" alt="cadre photo"> </div></th>
                </tr>
                <tr>
                    <td>Matricule : *</td>
                    <td><input type="text" name="sai_mat" placeholder="Saisir le matricule" value="<?php echo $matricule ?>" ></td>
                    <td>Nom : *</td>
                    <td><input type="text" name="sai_nom" placeholder="Saisir le nom" value="<?php echo $nom ?>" ></td>
                </tr>
                <tr>
                    <td>Prénom : *</td>
                    <td><input type="text" name="sai_prenom" placeholder="Saisir le prénom" value="<?php echo $prenom ?>" ></td>
                    <td>Date et lieu de naissance :</td>
                    <td><input type="text" name="sai_date" placeholder="Date et lieu de naissance" value="<?php echo $Date_et_lieu_naiss ?>"></td>
                </tr>
                <tr>
                    <td>Nationalité :</td>
                    <td><input type="text" name="sai_nat" placeholder="Saisir la nationalité" value="<?php echo $Nationalite ?>"></td>
                    <td>Situation matrimoniale :</td>
                    <td><input type="text" name="sai_sit" placeholder="Situation matrimoniale" value="<?php echo $sit_matri ?>"></td>
                </tr>
                <tr>
                    <td>Nombre d'enfants :</td>
                    <td><input type="text" name="sai_nbr" placeholder="Nombre d'enfants" value="<?php echo $nbre_enfant ?>"></td>
                    <td>Domicile :</td>
                    <td><input type="text" name="sai_dom" placeholder="Entrez le domicile" value="<?php echo $domicile ?>"></td>
                </tr>
                <tr>
                    <td>Quartier :</td>
                    <td><input type="text" name="sai_q" placeholder="Saisir le quartier" value="<?php echo $quartier ?>"></td>
                    <td>Téléphone :</td>
                    <td><input type="text" name="sai_tel" placeholder="Numéro de téléphone" value="<?php echo $tel ?>"></td>
                </tr>
                <tr>
                    <td>E-mail :</td>
                    <td><input type="text" name="sai_mail" placeholder="Adresse e-mail" value="<?php echo $email ?>"></td>
                    <td>Cycle :</td>
                    <td><input type="text" name="sai_cycle" placeholder="Cycle" value="<?php echo $cycle ?>"></td>
                </tr>
                <tr>
                    <td>Filière :</td>
                    <td colspan="3"><input type="text" name="sai_fil" placeholder="Filière" value="<?php echo $filiere ?>"></td>
                </tr>
            </table>

            <table>
                <tr>
                    <th colspan="4">INFORMATION SUR LE PÈRE</th>
                </tr>
                <tr>
                    <td>Nom :</td>
                    <td><input type="text" name="sai_nom_p" placeholder="Nom du père" value="<?php echo $nom_pere ?>"></td>
                    <td>Prénom :</td>
                    <td><input type="text" name="sai_prenom_p" placeholder="Prénom du père" value="<?php echo $prenom_pere ?>"></td>
                </tr>
                <tr>
                    <td>Lieu d'habitation :</td>
                    <td><input type="text" name="sai_l_p" placeholder="Lieu d'habitation" value="<?php echo $lieu_hab_pere ?>"></td>
                    <td>Nationalité :</td>
                    <td><input type="text" name="sai_nat_p" placeholder="Nationalité" value="<?php echo $nat_pere ?>"></td>
                </tr>
                <tr>
                    <td>Profession :</td>
                    <td><input type="text" name="sai_prof_p" placeholder="Profession" value="<?php echo $profession_pere ?>"></td>
                    <td>Nombre d'enfants :</td>
                    <td><input type="text" name="sai_enf_p" placeholder="Nombre d'enfants" value="<?php echo $nbre_enfants_pere ?>"></td>
                </tr>
                <tr>
                    <td>Téléphone :</td>
                    <td colspan="3"><input type="text" name="sai_tel_p" placeholder="Numéro de téléphone" value="<?php echo $tel_pere ?>"></td>
                </tr>
            </table>

            <table>
                <tr>
                    <th colspan="4">INFORMATION SUR LA MÈRE</th>
                </tr>
                <tr>
                    <td>Nom :</td>
                    <td><input type="text" name="sai_nom_m" placeholder="Nom de la mère" value="<?php echo $nom_mere ?>"></td>
                    <td>Prénom :</td>
                    <td><input type="text" name="sai_prenom_m" placeholder="Prénom de la mère" value="<?php echo $prenom_mere ?>"></td>
                </tr>
                <tr>
                    <td>Lieu d'habitation :</td>
                    <td><input type="text" name="sai_l_m" placeholder="Lieu d'habitation" value="<?php echo $lieu_hab_mere ?>"></td>
                    <td>Nationalité :</td>
                    <td><input type="text" name="sai_nat_m" placeholder="Nationalité" vvalue="<?php echo $nat_mere ?>"></td>
                </tr>
                <tr>
                    <td>Profession :</td>
                    <td><input type="text" name="sai_prof_m" placeholder="Profession" value="<?php echo $prof_mere ?>"></td>
                    <td>Nombre d'enfants :</td>
                    <td><input type="text" name="sai_nbr_m" placeholder="Nombre d'enfants" value="<?php echo $nbre_enfants_mere ?>"></td>
                </tr>
                <tr>
                    <td>Téléphone :</td>
                    <td colspan="3"><input type="text" name="sai_tel_m" placeholder="Numéro de téléphone" value="<?php echo $tel_mere ?>"></td>
                </tr>
            </table>

            <table>
                <tr>
                    <th colspan="4">PERSONNE À CONTACTER EN CAS D'URGENCE</th>
                </tr>
                <tr>
                    <td>Nom & Prénom :</td>
                    <td><input type="text" name="sai_c" placeholder="Nom et prénom" value="<?php echo $nom_prenom ?>"></td>
                    <td>Date et lieu de naissance :</td>
                    <td><input type="text" name="sai_dt" placeholder="Date et lieu de naissance" value="<?php echo $date_lieu_naiss_pers ?>"></td>
                </tr>
                <tr>
                    <td>Nationalité :</td>
                    <td><input type="text" name="sai_n_a" placeholder="Nationalité" value="<?php echo $nat_pers  ?>"></td>
                    <td>Profession :</td>
                    <td><input type="text" name="sai_p_a" placeholder="Profession" value="<?php echo $prof_pers ?>"></td>
                </tr>
                <tr>
                    <td>Domicile :</td>
                    <td><input type="text" name="sai_d_a" placeholder="Domicile" value="<?php echo $domicile_pers ?>"></td>
                    <td>Téléphone :</td>
                    <td><input type="text" name="sai_nm_a" placeholder="Numéro de téléphone" value="<?php echo $tel_pers ?>"></td>
                </tr>
            </table>

            <br>
            <button type="submit" name="btn_ajouter" class="ajouter">AJOUTER</button>
            <button type="submit" name="btn_modifier" class="modifier">MODIFIER</button>
            <button type="submit" name="btn_supprimer" class="supprimer">SUPPRIMER</button>
            <a href="liste_des_stagiaires.php">Liste des stagiaires</a>
        </form>
    </div>
</body>
</html>
