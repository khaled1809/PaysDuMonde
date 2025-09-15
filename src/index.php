<?php
include("navig.php");
require('Lib.php');

class Pays {
    private $connection;
    public function __construct($connection) {
        $this->connection = $connection;
    }

    public function afficher() {
        $corps = "<h1>Liste des pays</h1>";
        $requete = "SELECT * FROM PAYS";

        try {
            $query = $this->connection->query($requete);
            $query->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'> N° </div>";
            $corps .= "<div class='item'>Nom</div>";
            $corps .= "<div class='item'>Surface</div>";
            $corps .= "<div class='item'>Nombre d'habitants</div>";
            $corps .= "</div>";

        $i = 1 ;
        while ($enregistrement = $query->fetch()) {
        $corps .= "<div class='grid-container'>";
        $corps .= "<span><u><b>".$i."</b></u></span>";
        $corps .= "<span><a href='pays.php?idP=" . $enregistrement->idP . "'>" . $enregistrement->nom . "</a></span>";
        $corps .= "<span>". $enregistrement->surface.  "</span>";
        $corps .= "<span>". $enregistrement->n_habitants."</span>";
        $corps .= '<div class="actions">';
        $corps .= '<a href="index.php?action=modifier&idP='.$enregistrement->idP.'">                   Modifier                    </a>';
        $corps .= '<a href="index.php?action=delete&idP='.$enregistrement->idP.'">                     Supprimer                    </a>';
        $corps .= '</div>';
        $corps .= "</div>";
        $i = $i + 1;
    }
        } catch (PDOException $e) {
            echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
        } finally {
            $query = null;
            $connection = null;
        }
        return $corps;
    }

    public function confirmationSuppression($idP) {

        $corps = "<h1>Confirmation de suppression du pays $idP</h1>";
        $corps .= "<form action='index.php?action=delete&idP=$idP' method='post'>";
        $corps .= "<input type='hidden' name='idP' value='$idP'>";
        $corps .= "<p>Voulez-vous vraiment supprimer ce pays ?</p>";
        $corps .= "<button type='submit' name='confirmation' value='oui'>Oui</button>";
        $corps .= "<a href='index.php?action=afficher'><button type='button'>Non</button></a>";
        $corps .= "</form>";
        return $corps;

    }
    

    public function supprimer($idP) {
        
        $requeteSupprimer = "DELETE FROM PAYS WHERE idP = :idP";
        $stmt = $this->connection->prepare($requeteSupprimer);
        $stmt->bindParam(':idP', $idP);
        $stmt->execute();
        return "<h1>Pays supprimé avec succès</h1>";
    }

    public function modifier($idP) {
        $requeteInfo = "SELECT * FROM PAYS WHERE idP = :idP";

        $queryInfo = $this->connection->prepare($requeteInfo);
        $queryInfo->bindParam(':idP', $idP);
        $queryInfo->execute();
        $pays = $queryInfo->fetch(PDO::FETCH_ASSOC);

        
        $nom = $pays['nom']; 
        $surface = $pays['surface']; 
        $n_habitants = $pays['n_habitants']; 
        $corps = "<h1>Modification du pays $nom</h1>";
        $corps .= "<form action='index.php?action=update' method='post'>";
        $corps .= "<input type='hidden' name='idP' value='$idP'>";
        $corps .= "<label>Nom:</label> <input type='text' name='nom' value='$nom'><br>";
        $corps .= "<label>Surface:</label> <input type='text' name='surface' value='$surface'><br>";
        $corps .= "<label>Nombre d'habitants:</label> <input type='text' name='n_habitants' value='$n_habitants'><br>";
        $corps .= "<button type='submit'>Enregistrer les modifications</button>";
        $corps .= "</form>";

        return $corps;
    }

    public function update($idP, $nom, $surface, $n_habitants) {
        $requeteUpdate = "UPDATE PAYS SET nom = :nom, surface = :surface, n_habitants = :n_habitants WHERE idP = :idP";

        $stmt = $this->connection->prepare($requeteUpdate);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':surface', $surface);
        $stmt->bindParam(':n_habitants', $n_habitants);
        $stmt->bindParam(':idP', $idP);
        $stmt->execute();

        return "<h1>Modification réussie</h1>";
    }

    public function saisir($nom, $surface, $n_habitants) {
        include 'paysDuMonde/paysDuMonde.php';
        
        $erreurs = [];
    
        if (empty($nom)) {
            $erreurs[] = "Le nom du pays est requis.";
        }
    
        if (empty($surface) || !is_numeric($surface)) {
            $erreurs[] = "La surface doit être un nombre positif.";
        }
    
        if (empty($n_habitants) || !is_numeric($n_habitants)) {
            $erreurs[] = "Le nombre d'habitants doit être un nombre positif.";
        }
    
        $flag = false;
        foreach ($pays_du_monde as $pays_info) {
            if ($pays_info['nom'] === $nom) {
                $flag = true;
                break;
            }
        }
    
        if (!$flag) {
            $erreurs[] = "Le pays \"$nom\" n'existe pas dans la liste des pays du monde.";
        }
    
        if (count($erreurs) > 0) {
            return $erreurs;
        } else {
            $requete = "INSERT INTO PAYS (nom, surface, n_habitants) VALUES (:nom, :surface, :n_habitants)";
    
            try {
                $stmt = $this->connection->prepare($requete);
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':surface', $surface);
                $stmt->bindParam(':n_habitants', $n_habitants);
                $stmt->execute();
                return "Le pays \"$nom\" a été ajouté avec succès.";
            } catch (PDOException $e) {
                return "Erreur lors de l'ajout du pays : " . $e->getMessage();
            }
        }
    }

    public function triSurface() {
        $corps = "<h1>Liste des pays triés selon la surface </h1>";
        $requete = "SELECT * FROM PAYS ORDER BY surface DESC"; // Modification de la requête SQL pour trier par la surface
    
        try {
            $query = $this->connection->query($requete);
            $query->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'> N° </div>";
            $corps .= "<div class='item'>Nom</div>";
            $corps .= "<div class='item'>Surface</div>";
            $corps .= "<div class='item'>Nombre d'habitants</div>";
            $corps .= "</div>";
            $i = 1 ;
            while ($enregistrement = $query->fetch()) {
                $corps .= "<div class='grid-container'>";
                $corps .= "<span><u><b>".$i."</b></u></span>";
                $corps .= "<span><a href='pays.php?idP=" . $enregistrement->idP . "'>" . $enregistrement->nom . "</a></span>";
                $corps .= "<span>". $enregistrement->surface.  "</span>";
                $corps .= "<span>". $enregistrement->n_habitants."</span>";
                $corps .= '<div class="actions">';
                $corps .= '<a href="index.php?action=modifier&idP='.$enregistrement->idP.'">                   Modifier                    </a>';
                $corps .= '<a href="index.php?action=delete&idP='.$enregistrement->idP.'">                     Supprimer                    </a>';
                $corps .= '</div>';
                $corps .= "</div>";
                $i = $i + 1 ;
            }
        } catch (PDOException $e) {
            echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
        } finally {
            $query = null;
            $connection = null;
        }
        return $corps;
    }
    
    public function triPopulation() {
        $corps = "<h1>Liste des pays triés selon la population </h1>";
        $requete = "SELECT * FROM PAYS ORDER BY n_habitants DESC"; // Modification de la requête SQL pour trier par la surface
    
        try {
            $query = $this->connection->query($requete);
            $query->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'> N° </div>";
            $corps .= "<div class='item'>Nom</div>";
            $corps .= "<div class='item'>Surface</div>";
            $corps .= "<div class='item'>Nombre d'habitants</div>";
            $corps .= "</div>";
            $i = 1 ;
            while ($enregistrement = $query->fetch()) {
                $corps .= "<div class='grid-container'>";
                $corps .= "<span><u><b>".$i."</b></u></span>";
                $corps .= "<span><a href='pays.php?idP=" . $enregistrement->idP . "'>" . $enregistrement->nom . "</a></span>";
                $corps .= "<span>". $enregistrement->surface.  "</span>";
                $corps .= "<span>". $enregistrement->n_habitants."</span>";
                $corps .= '<div class="actions">';
                $corps .= '<a href="index.php?action=modifier&idP='.$enregistrement->idP.'">                   Modifier                    </a>';
                $corps .= '<a href="index.php?action=delete&idP='.$enregistrement->idP.'">                     Supprimer                    </a>';
                $corps .= '</div>';
                $corps .= "</div>";
                $i = $i + 1 ;
            }
        } catch (PDOException $e) {
            echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
        } finally {
            $query = null;
            $connection = null;
        }
        return $corps;
    }
    
    public function recherche($mot) {
        $corps = "<h1>Résultats de la recherche pour \"$mot\"</h1>";
        $requete = "SELECT * FROM PAYS WHERE nom LIKE '%$mot%'"; 
    
        try {
            $query = $this->connection->query($requete);
            $query->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'> N° </div>";
            $corps .= "<div class='item'>Nom</div>";
            $corps .= "<div class='item'>Surface</div>";
            $corps .= "<div class='item'>Nombre d'habitants</div>";
            $corps .= "</div>";
            $i = 1 ;
            while ($enregistrement = $query->fetch()) {
                $corps .= "<div class='grid-container'>";
                $corps .= "<span><u><b>".$i."</b></u></span>";
                $corps .= "<span><a href='pays.php?idP=" . $enregistrement->idP . "'>" . $enregistrement->nom . "</a></span>";
                $corps .= "<span>". $enregistrement->surface.  "</span>";
                $corps .= "<span>". $enregistrement->n_habitants."</span>";
                $corps .= '<div class="actions">';
                $corps .= '<a href="index.php?action=modifier&idP='.$enregistrement->idP.'">                   Modifier                    </a>';
                $corps .= '<a href="index.php?action=delete&idP='.$enregistrement->idP.'">                     Supprimer                    </a>';
                $corps .= '</div>';
                $corps .= "</div>";
                $i = $i + 1 ;
            }
        } catch (PDOException $e) {
            echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
        } finally {
            $query = null;
            $connection = null;
        }
        return $corps;
    }

}

$connection = connecter();
$action = isset($_GET['action']) ? trim($_GET['action']) : null;
$zonePrincipale = "";
$pays = new Pays($connection);

$action = isset($_GET['action']) ? $_GET['action'] : null;

switch ($action) {
    case "afficher":
        $zonePrincipale = $pays->afficher();
        break;

        case "delete":
    if (isset($_POST['confirmation']) && $_POST['confirmation'] === 'oui') {
        $idP = isset($_POST['idP']) ? $_POST['idP'] : null;
        $zonePrincipale = $pays->supprimer($idP);
    } else {
        $idP = isset($_GET['idP']) ? $_GET['idP'] : null;
        $zonePrincipale = $pays->confirmationSuppression($idP);
    }
    break;
        

        case "modifier":
            $idP = isset($_GET['idP']) ? $_GET['idP'] : null;
            $zonePrincipale = $pays->modifier($idP);
            break;
    
        case "update":
            $idP = isset($_POST['idP']) ? $_POST['idP'] : null;
            $nom = isset($_POST['nom']) ? trim($_POST['nom']) : null;
            $surface = isset($_POST['surface']) ? trim($_POST['surface']) : null;
            $n_habitants = isset($_POST['n_habitants']) ? trim($_POST['n_habitants']) : null;
            $zonePrincipale = $pays->update($idP, $nom, $surface, $n_habitants);
            break;
    
        case "saisir":
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nom = isset($_POST['nom']) ? trim($_POST['nom']) : null;
                $surface = isset($_POST['surface']) ? trim($_POST['surface']) : null;
                $n_habitants = isset($_POST['n_habitants']) ? trim($_POST['n_habitants']) : null;
                $resultat = $pays->saisir($nom, $surface, $n_habitants);
                if (is_array($resultat)) {
                    // Il y a des erreurs, afficher les messages d'erreur
                    $zonePrincipale = "<h1>Erreurs lors de la saisie du pays :</h1><ul>";
                    foreach ($resultat as $erreur) {
                        $zonePrincipale .= "<li>$erreur</li>";
                    }
                    $zonePrincipale .= "</ul>";
                } else {
                    $zonePrincipale = "<h1>$resultat</h1>";
                }
            } else {
                $zonePrincipale = "<h1>Saisie d'un nouveau pays</h1>";
                $zonePrincipale .= "<form method='post'>";
                $zonePrincipale .= "<label>Nom:</label> <input type='text' name='nom'><br>";
                $zonePrincipale .= "<label>Surface:</label> <input type='text' name='surface'><br>";
                $zonePrincipale .= "<label>Nombre d'habitants:</label> <input type='text' name='n_habitants'><br>";
                $zonePrincipale .= "<button type='submit'>Ajouter le pays</button>";
                $zonePrincipale .= "</form>";
            }
            break;
    
        case "supprimer":
            $idP = isset($_GET['idP']) ? $_GET['idP'] : null;
            $zonePrincipale = $pays->supprimer($idP);
            break;

        case "triS":
            $zonePrincipale = $pays->triSurface();
            break;

        case "triP":
            $zonePrincipale = $pays->triPopulation();
            break;
        
        case "recherche":
            $zonePrincipale = "<form method='get' action='index.php'>";
            $zonePrincipale .= "<input type='text' name='nom' placeholder='nom'>";
            $zonePrincipale .= "<button type='submit' name='action' value='recherche'>Rechercher</button>"; 
            $zonePrincipale .= "</form>";
            $nom = isset($_GET['nom']) ? $_GET['nom'] : null;
            $zonePrincipale .= $pays->recherche($nom);
            break;
        

    default:
        $zonePrincipale = "";
        break;
}
include("acceuil.php");
?>
