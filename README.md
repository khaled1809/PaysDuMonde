# Pays du Monde

Un site web en **HTML/CSS/PHP/MySQL** permettant d’afficher, ajouter, modifier et supprimer des pays.  
Chaque pays contient une **description, un drapeau, une population et une surface**.  

---

##  Structure du projet
####  .
##### ├── index.php (Fichier index principal du site (point d'entrée))
##### ├── acceuil.php (Page d’accueil affichant la liste des pays)
##### ├── apropos.php (Page "À propos")
##### ├── pays.php # (Page d’un pays avec détails)
##### ├── navig.php # (Barre de navigation)
##### ├── Lib.php # (Fonctions utilitaires de connexion à la base de données)
##### ├── config.php # (Configuration base de données)
##### ├── paysDuMonde/
##### │ └── paysDuMonde.php # (Tout les pays du monde)
##### ├── PAYS.sql # (Script SQL de création de la base)
##### ├── images/ # (Drapeaux et images du site)
##### ├── infos/ # (Fichiers textes avec infos des pays)



---

##  Installation et démarrage

1. **Cloner ou extraire** le projet dans le répertoire de votre serveur local.

2. **Créer la base de données** MySQL :  
   - Ouvrir **phpMyAdmin** ou un client MySQL.  
   - Importer le fichier [`PAYS.sql`](./PAYS.sql).  

3. **Configurer la connexion à la base** :  
   - Ouvrir le fichier [`config.php`](./config.php).  
   - Modifier les informations selon votre environnement :  
     ```php
     <?php
     $host = "localhost";      // Hôte
     $dbname = "pays";         // Nom de la base
     $username = "root";       // Utilisateur
     $password = "";           // Mot de passe
     ?>
     ```

4. **Démarrer le serveur local** (XAMPP/WAMP/LAMP).  

5. **Accéder au site** depuis un navigateur : 

##  Fonctionnalités

-  Affichage : liste complète des pays enregistrés.
-  Consultation : description, drapeau, population et surface d’un pays.  
-  Ajout d’un pays : possibilité d’ajouter un nouveau pays. 
-  Modification d’un pays : mise à jour des informations d’un pays existant. 
-  Suppression d’un pays : suppression d’un pays de la base.  

---

##  Ressources

- Les **images** des drapeaux se trouvent dans le dossier [`images/`](./images).  
- Les **descriptions** sont stockées dans le dossier [`infos/`](./infos).  

---

##  Prérequis

-  Serveur local (XAMPP, WAMP, MAMP ou LAMP).  
-  Base de données MySQL.
-  PHP 7.4+ . 

---

##  Auteur : Khaled DJELLALI
