<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

/*
 Étape 2 
*/
function addition( $a, $b) {
    return $a + $b;
}

echo "Addition : " . addition(10, 17) . "<br>";

 //Étape 3 

function division( $a, $b) {
    if ($b === 0) {
        throw new Exception("Division par zéro interdite");
    }
    return $a / $b;
}

try {
    echo "Division : " . division(20, 2) . "<br>";
    echo "Division avec erreur : " . division(10, 0) . "<br>";
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage() . "<br>";
}


//Étape 4 

require __DIR__ . '/../src/utils.php';

echo bonjour("Étudiant") . "<br>";

///Étape 5
spl_autoload_register(function ($class) {
    require __DIR__ . '/../src/' . $class . '.php';
});

$p = new Personne();
echo $p->saluer() . "<br>";

///Étape 6
// Décommente la ligne suivante pour voir une erreur
// echo $variableNonDefinie;
