<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon site</title>
  <link rel="stylesheet" href="style.css">
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  
  <style>
    .navigation {
      background-color: #000000; 
      border-color: #ffffffff;
      color: #ffffff; 
    }
    .navigation:hover {
    background-color: #000000; 
    color: #ffffff; 
    .droit {
      text-align : center ;
    }
  }
  </style>
</head>
<body>

  <nav class="navbar navbar-inverse navigation"> 
    <div class="container-fluid">
      <div class="navbar-header">
        <a class="navbar-brand" >MON SITE</a>
      </div>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="index.php?action=afficher">Accueil</a></li>
        <li><a href="apropos.php">À propos</a></li>
      </ul>
    </div>
  </nav>

</body>
</html>

