<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Acceuil </title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-image: url('images/background.jpeg'); 
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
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

    hr {
      border: none;
      border-top: 2px solid #ccc;
      margin: 20px 0;
    }

    .Ycontainer {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .Ymain {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      width: 70%;
    }

    .Ysidebar {
      background-color: #f0f0f0;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      width: 30%;
    }

    .Ysidebar p {
      margin: 0;
    }

    .Ysidebar a {
      display: block;
      margin-bottom: 10px;
      color: #333;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .Ysidebar a:hover {
      color: #555;
    }

    .grid-container {
    display: grid;
    grid-template-columns: repeat(5, 1fr); 
    grid-gap: 10px; 
    }

    .item {
        padding: 10px; 
    }

    .Ysidebar {
      display: flex;
      justify-content: space-between;
    }

    .sidebar-button {
      width: calc(50% - 5px); 
    }

    .left-button {
      margin-right: 5px; 
    }

    .right-button {
      margin-left: 5px; 
    }

    .sidebar-button a {
      display: block;
      width: 100%;
      padding: 10px;
      text-align: center;
      background-color: #0a8c9e;
      color: #fff;
      text-decoration: none;
      border: none;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .sidebar-button a:hover {
      background-color: #E1E5E8; 
    }
  </style>
</head>
<body>
  <h1>Un site pour les pays du monde</h1>
  <div class="Ycontainer">
  <div class="Ymain">
    <?php echo $zonePrincipale; ?>
  </div>
  <div class="Ysidebar">
    <button class="sidebar-button right-button">
      <a href="index.php?action=afficher">Affichage des pays</a>
    </button>
    <button class="sidebar-button right-button">
      <a href="index.php?action=triS">Tri selon surface</a>
    </button>
    <button class="sidebar-button right-button">
      <a href="index.php?action=triP">Tri selon population</a>
    </button>
    <button class="sidebar-button right-button">
      <a href="index.php?action=recherche">recherche</a>
    </button>
    <button class="sidebar-button left-button">
      <a href="index.php?action=saisir">Ajouter un pays</a>
    </button>
  </div>
</div>



</body>
</html>
