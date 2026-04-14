<?php
echo "<h1>Test de la Stack Docker Compose Par Jean Remy LAMAH</h1>";

// 1. Test PHP
echo "<p>PHP fonctionne (Version " . phpversion() . ")</p>";

// 2. Test Connexion MySQL
// 'db' correspond au nom du service défini dans docker-compose.yml
$servername = "db";
$username = "user"; 
$password = "password";
$dbname = "company";

// Création de la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification
if ($conn->connect_error) {
    die("<p style='color:red'>Echec de la connexion MySQL: " . $conn->connect_error . "</p>");
}
echo "<p style='color:green'>Succès! PHP est connecté à MySQL.</p>";

// Informations système
echo "<hr><p>Nom du serveur hôte : " . gethostname() . "</p>";
?>
