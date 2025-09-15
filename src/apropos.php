<!DOCTYPE html>
<html style="font-size: 16px;" lang="fr">
<head>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-image: url('images/background.jpeg');
      border-radius: 10px; 
    }
    .container {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .photo {
      flex: 1;
      padding-right: 20px;
      border-radius: 10px; 
      overflow: hidden; 
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.2); 
    }
    .photo img {
      width: 100%;
      height: auto; 
      transition: transform 0.3s ease; 
    }
    .photo:hover img {
      transform: scale(1.2); 
    }
    .text {
      flex: 2;
      padding-left: 20px;
      background-color: #fff; 
      border-radius: 10px; 
      padding: 20px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.2); 
    }
    .text h1 {
      margin-bottom: 20px;
      color: #12D0EA; 
    }
    .text h2 {
      margin-bottom: 20px;
      color: #333; 
    }
    .text h3 {
      margin-bottom: 10px;
      color: #666; 
    }
    .droit {
    width: 100%;
    background-color: #fff;
    padding: 20px;
    text-align: center;
    font-style: italic;
    border-top: 2px solid #12D0EA;
    box-shadow: 0px -5px 15px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>
  <?php include("navig.php"); ?>
  <section>
    <div class="container">
      <div class="photo">
        <img src="images/log.jpeg" alt="Photo">
      </div>
      <div class="text">
        <h1>Khaled DJELLA​LI 4A</h1>
        <h2>Points réalisés :</h2>
        <h3>Organisation du Code&nbsp;</h3>
        <h3>Affichage de la Liste des Pays</h3>
        <h3>Suppression d'un ​Pays <span style="font-weight: 700;"></span></h3>
        <h3>Modification d'un Pays</h3>
        <h3>Mise à Jour des Informations d'un Pays</h3>
        <h3>Ajout d'un Nouveau Pays avec gestion des erreurs</h3>
        <h3>Affichage de chaque pays avec la photo du Pays et plus de details.</h3>
        <h3> Tri selon la Surface ou Population </h3> 
        <h3> Recherche des pays </h3> 
        <br>
        <h2><span style="color: red; font-weight: bold; background-color: yellow;"> REMARQUE :</span></h2>
        <h3> Il faut que les pays commencent pas une "MAJUSCULE"</h3>
        <br><br><br>
      </div>
    </div>
  </section>
  <div class="droit">
    <p>&copy; <?php echo date('Y'); ?> - Droit d'auteur : </p>
    <p>Toutes les informations sont disponibles sur "Wikipedia" . Les images sont téléchargées de  "Pinterest", "Wikipedia". </p>
    <p class="creator">Créé par <b> Khaled Djellali </b></p>
  </div>
</body>
</html>
