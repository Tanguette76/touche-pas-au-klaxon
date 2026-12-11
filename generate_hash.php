<?php 

for ($i = 1; $i <= 1; $i++) {

// Génération d'un mot de passe haché pour alimenter les données de test.
    echo password_hash ('admin123!', PASSWORD_DEFAULT);
    echo PHP_EOL; 
} 