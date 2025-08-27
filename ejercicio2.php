<?php
echo "<h1>Ejercicio 2: Suma de Números Pares</h1>\n";

// Método 1: Usando bucle foreach (más claro)
function sumarPares($array) {
    $suma = 0;
    
    foreach ($array as $numero) {
        if ($numero % 2 == 0) {
            $suma += $numero;
        }
    }
    
    return $suma;
}

// Método 2: Usando array_filter y array_sum (más funcional)
function sumarParesAlternativo($array) {
    $pares = array_filter($array, function($numero) {
        return $numero % 2 == 0;
    });
    
    return array_sum($pares);
}

// Función auxiliar para mostrar los números pares encontrados
function obtenerPares($array) {
    return array_filter($array, function($numero) {
        return $numero % 2 == 0;
    });
}

// Pruebas del ejercicio
echo "<h2>Pruebas:</h2>\n";

// Prueba 1: Array mixto de números
$numeros1 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
echo "<h3>Array mixto:</h3>\n";
echo "Array: [" . implode(", ", $numeros1) . "]\n";
echo "Números pares: [" . implode(", ", obtenerPares($numeros1)) . "]\n";
echo "Suma de pares (método 1): " . sumarPares($numeros1) . "\n";
echo "Suma de pares (método 2): " . sumarParesAlternativo($numeros1) . "\n\n";

// Prueba 2: Solo números impares
$impares = [1, 3, 5, 7, 9, 11];
echo "<h3>Solo números impares:</h3>\n";
echo "Array: [" . implode(", ", $impares) . "]\n";
echo "Números pares: [" . implode(", ", obtenerPares($impares)) . "]\n";
echo "Suma de pares: " . sumarPares($impares) . "\n\n";

// Prueba 3: Solo números pares
$pares = [2, 4, 6, 8, 10, 12];
echo "<h3>Solo números pares:</h3>\n";
echo "Array: [" . implode(", ", $pares) . "]\n";
echo "Números pares: [" . implode(", ", obtenerPares($pares)) . "]\n";
echo "Suma de pares: " . sumarPares($pares) . "\n\n";

// Prueba 4: Con números negativos
$conNegativos = [-4, -3, -2, -1, 0, 1, 2, 3, 4];
echo "<h3>Con números negativos:</h3>\n";
echo "Array: [" . implode(", ", $conNegativos) . "]\n";
echo "Números pares: [" . implode(", ", obtenerPares($conNegativos)) . "]\n";
echo "Suma de pares: " . sumarPares($conNegativos) . "\n\n";

// Prueba 5: Array vacío
$vacio = [];
echo "<h3>Array vacío:</h3>\n";
echo "Array: []\n";
echo "Suma de pares: " . sumarPares($vacio) . "\n";

?>