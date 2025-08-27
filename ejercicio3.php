<?php
echo "<h1>Ejercicio 3: Frecuencia de Caracteres</h1>\n";

// Método 1: Implementación manual (más educativo)
function frecuenciaCaracteres($cadena) {
    $frecuencia = [];
    $longitud = strlen($cadena);
    
    for ($i = 0; $i < $longitud; $i++) {
        $caracter = $cadena[$i];
        
        if (isset($frecuencia[$caracter])) {
            $frecuencia[$caracter]++;
        } else {
            $frecuencia[$caracter] = 1;
        }
    }
    
    return $frecuencia;
}

// Método 2: Usando array_count_values (más simple)
function frecuenciaCaracteresAlternativo($cadena) {
    return array_count_values(str_split($cadena));
}

// Función auxiliar para mostrar resultados de forma legible
function mostrarFrecuencia($cadena, $frecuencia) {
    echo "Texto: '$cadena'\n";
    echo "Frecuencia de caracteres:\n";
    
    foreach ($frecuencia as $caracter => $cantidad) {
        $caracterMostrar = ($caracter == ' ') ? '[espacio]' : $caracter;
        echo "  '$caracterMostrar': $cantidad\n";
    }
    echo "\n";
}

// Pruebas del ejercicio
echo "<h2>Pruebas:</h2>\n";

// Prueba 1: Texto simple
$texto1 = "hola mundo";
echo "<h3>Texto simple:</h3>\n";
$freq1 = frecuenciaCaracteres($texto1);
mostrarFrecuencia($texto1, $freq1);

// Prueba 2: Texto con repeticiones
$texto2 = "programacion en php";
echo "<h3>Texto con repeticiones:</h3>\n";
$freq2 = frecuenciaCaracteres($texto2);
mostrarFrecuencia($texto2, $freq2);

// Prueba 3: Solo una letra repetida
$texto3 = "aaaaa";
echo "<h3>Una letra repetida:</h3>\n";
$freq3 = frecuenciaCaracteres($texto3);
mostrarFrecuencia($texto3, $freq3);

// Prueba 4: Texto con números y símbolos
$texto4 = "abc123!@#";
echo "<h3>Texto con números y símbolos:</h3>\n";
$freq4 = frecuenciaCaracteres($texto4);
mostrarFrecuencia($texto4, $freq4);

// Prueba 5: Texto con mayúsculas y minúsculas
$texto5 = "Hola Mundo";
echo "<h3>Mayúsculas y minúsculas:</h3>\n";
$freq5 = frecuenciaCaracteres($texto5);
mostrarFrecuencia($texto5, $freq5);

// Comparación de métodos
echo "<h2>Comparación de métodos:</h2>\n";
$textoComparacion = "ejemplo";
echo "Texto de prueba: '$textoComparacion'\n\n";

echo "Método 1 (manual):\n";
$freq_manual = frecuenciaCaracteres($textoComparacion);
foreach ($freq_manual as $char => $count) {
    echo "  '$char': $count\n";
}

echo "\nMétodo 2 (array_count_values):\n";
$freq_automatico = frecuenciaCaracteresAlternativo($textoComparacion);
foreach ($freq_automatico as $char => $count) {
    echo "  '$char': $count\n";
}

?>