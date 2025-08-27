<?php
echo "<h1>Ejercicio 1: Lista Invertida</h1>\n";

// Método 1: Usando array_reverse (más simple)
function invertirLista($array) {
    return array_reverse($array);
}

// Método 2: Implementación manual (más educativo)
function invertirListaManual($array) {
    $resultado = [];
    $longitud = count($array);
    
    for ($i = $longitud - 1; $i >= 0; $i--) {
        $resultado[] = $array[$i];
    }
    
    return $resultado;
}

// Pruebas del ejercicio
echo "<h2>Pruebas:</h2>\n";

// Prueba 1: Array de números
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
echo "<h3>Array de números:</h3>\n";
echo "Array original: [" . implode(", ", $numeros) . "]\n";
echo "Array invertido (método 1): [" . implode(", ", invertirLista($numeros)) . "]\n";
echo "Array invertido (método 2): [" . implode(", ", invertirListaManual($numeros)) . "]\n\n";

// Prueba 2: Array de strings
$frutas = ["manzana", "banana", "naranja", "uva", "pera"];
echo "<h3>Array de strings:</h3>\n";
echo "Array original: [" . implode(", ", $frutas) . "]\n";
echo "Array invertido: [" . implode(", ", invertirLista($frutas)) . "]\n\n";

// Prueba 3: Array con un solo elemento
$unitario = [42];
echo "<h3>Array unitario:</h3>\n";
echo "Array original: [" . implode(", ", $unitario) . "]\n";
echo "Array invertido: [" . implode(", ", invertirLista($unitario)) . "]\n\n";

// Prueba 4: Array vacío
$vacio = [];
echo "<h3>Array vacío:</h3>\n";
echo "Array original: " . (empty($vacio) ? "[]" : "[" . implode(", ", $vacio) . "]") . "\n";
echo "Array invertido: " . (empty(invertirLista($vacio)) ? "[]" : "[" . implode(", ", invertirLista($vacio)) . "]") . "\n";

?>
