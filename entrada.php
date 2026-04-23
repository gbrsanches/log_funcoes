<?php

require_once "biblioteca.php";

use function matematica\Somar;
use function texto\Concatenar;
use function logica\verificaIdade;
use function logica\verificaExercito;

echo "Status: ", verificaExercito("Masculino", 19);
?>