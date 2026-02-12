<?php

declare(strict_types = 1);

ini_set('display_errors', '1');
error_reporting(E_ALL);


function addition(int $w, int $y): int {
            return $w + $y;
        }

        echo addition(66, 77);
      
function division(int $w, int $y): float {
    if ($y === 0) {
        throw new Exception("Division par zéro interdite");
    }
    return $w / $y;
}

try {
    echo division(90, 0);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
require __DIR__ . '/../src/utils.php';
echo bonjour("RIYAD");

spl_autoload_register(function ($class) {
    require __DIR__ . '/../src/' . $class . '.php';
});

$p = new Personne();
echo $p->saluer();

echo $variableNonDefinie;
