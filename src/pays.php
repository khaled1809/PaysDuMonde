<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations sur le pays</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url('images/background.jpeg'); 
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #fff; 
        }

        h1 {
            text-align: center;
            margin-top: 50px; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            font-size: 36px; 
            font-weight: bold; 
            color: #fff; 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); 
            background: linear-gradient(45deg, #007bff, #00bfff); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent;
            padding: 10px 20px; 
            border: 2px solid #fff;
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        h2 , h3 {
            text-align: center;
            margin-top: 50px; 
            font-size: 36px; 
            font-weight: bold; 
            color: #fff; 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            
            
            padding: 10px 20px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); 
        }

        .infos {
            background-color: #ffffff; 
            color: #000; 
            width: 50%; 
            margin: 0 auto; 
            padding: 20px; 
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4); 
            transition: background-color 0.3s ease; 
        }

        .infos:hover {
            background-color: #E1E5E8;
        }

        img {
            display: block;
            margin: 0 auto;
            width: 200px;
            margin-bottom: 20px;
            transition: transform 0.3s ease; 
        }

        img :hover {
            transform: scale(1.1); 
        }

        p {
            text-align: center;
            margin-bottom: 20px; 
        }

      .retour {

      display: block;
      padding: 10px;
      text-align: center;
      color: #456445;
      text-decoration: none;
      border-radius: 5px;
      
    }

    .retour :hover {
      background-color: #E1E5E8; 
    }

    </style>
</head>
<body>  
<?php
include("navig.php");
?>
<h1>Informations sur le pays</h1>
<br><br>

<div class="infos">
    <?php
    require_once("Lib.php");
    $connection = connecter();
    $idP = isset($_GET['idP']) ? $_GET['idP'] : null;
    if ($idP) {
        include_once("Lib.php"); 
        $requete = "SELECT * FROM PAYS WHERE idP = :idP";
        $query = $connection->prepare($requete);
        $query->bindParam(':idP', $idP);
        $query->execute();
        $pays = $query->fetch(PDO::FETCH_ASSOC);
        $nomPays = $pays['nom'];
        $cheminDrapeau = "images/$nomPays.png";
        $cheminInfo = "infos/$nomPays.txt" ;
        $infoPays = file_get_contents($cheminInfo);
        echo "<img src='$cheminDrapeau' alt='Drapeau de $nomPays'>";
        echo "<h2><b> " . $pays['nom'] . "</b></h2>"; 
        echo "<br> "; 
        echo "<h3> <b>Nom du pays : </b> " . $pays['nom'] . "</h3>";
        echo "<h3> <b>Surface : </b>" . $pays['surface'] . " km2</h3>";
        echo "<h3> <b> Nombre d'habitants : </b> " . $pays['n_habitants'] . "</h3>";
        echo "<br>" ;
        if(empty($infoPays)) {echo "<h4> Pour l'instant , on a pas plus d'information </h4> " ;} else {
        echo "<h4>" . $infoPays. "</h4>" ;
        }
        $connection = null;
    } else {
        echo "<p>Aucun identifiant de pays n'a été spécifié.</p>";
    }
    ?>
</div>

<div class = "retour">
        <a href="index.php?action=afficher">Retour</a>
</div>
</body>
</html>
