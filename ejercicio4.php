<?php
echo "<h1>Ejercicio 4: Bucle Anidado - Pirámide de Asteriscos</h1>\n";

// Función principal: Pirámide normal
function imprimirPiramide($altura) {
    echo "Pirámide de $altura niveles:\n";
    echo "<pre>\n";
    
    for ($i = 1; $i <= $altura; $i++) {
        // Imprimir espacios para centrar la pirámide
        for ($j = 1; $j <= $altura - $i; $j++) {
            echo " ";
        }
        
        // Imprimir asteriscos (fórmula: 2*i - 1)
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        
        // Nueva línea para el siguiente nivel
        echo "\n";
    }
    
    echo "</pre>\n";
}

// Función adicional: Pirámide invertida
function imprimirPiramideInvertida($altura) {
    echo "Pirámide invertida de $altura niveles:\n";
    echo "<pre>\n";
    
    for ($i = $altura; $i >= 1; $i--) {
        // Imprimir espacios para centrar
        for ($j = 1; $j <= $altura - $i; $j++) {
            echo " ";
        }
        
        // Imprimir asteriscos
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        
        // Nueva línea
        echo "\n";
    }
    
    echo "</pre>\n";
}

// Función adicional: Pirámide hueca
function imprimirPiramideHueca($altura) {
    echo "Pirámide hueca de $altura niveles:\n";
    echo "<pre>\n";
    
    for ($i = 1; $i <= $altura; $i++) {
        // Imprimir espacios para centrar
        for ($j = 1; $j <= $altura - $i; $j++) {
            echo " ";
        }
        
        // Imprimir asteriscos (solo bordes, excepto la base)
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            if ($k == 1 || $k == (2 * $i - 1) || $i == $altura) {
                echo "*";
            } else {
                echo " ";
            }
        }
        
        // Nueva línea
        echo "\n";
    }
    
    echo "</pre>\n";
}

// Función adicional: Triángulo rectángulo
function imprimirTrianguloRectangulo($altura) {
    echo "Triángulo rectángulo de $altura niveles:\n";
    echo "<pre>\n";
    
    for ($i = 1; $i <= $altura; $i++) {
        // Imprimir asteriscos (uno por cada nivel)
        for ($j = 1; $j <= $i; $j++) {
            echo "*";
        }
        
        // Nueva línea
        echo "\n";
    }
    
    echo "</pre>\n";
}

// Pruebas del ejercicio
echo "<h2>Pruebas:</h2>\n";

// Pirámide básica (requerida)
echo "<h3>1. Pirámide Normal:</h3>\n";
imprimirPiramide(5);

echo "<br>\n";

// Variaciones adicionales
echo "<h3>2. Pirámide Invertida:</h3>\n";
imprimirPiramideInvertida(5);

echo "<br>\n";

echo "<h3>3. Pirámide Hueca:</h3>\n";
imprimirPiramideHueca(6);

echo "<br>\n";

echo "<h3>4. Triángulo Rectángulo:</h3>\n";
imprimirTrianguloRectangulo(5);

echo "<br>\n";

// Diferentes tamaños
echo "<h2>Diferentes tamaños de pirámide:</h2>\n";

$tamaños = [3, 7, 10];
foreach ($tamaños as $tamaño) {
    echo "<h3>Pirámide de $tamaño niveles:</h3>\n";
    imprimirPiramide($tamaño);
    echo "<br>\n";
}

// Explicación del algoritmo
echo "<h2>Explicación del algoritmo:</h2>\n";
echo "<p><strong>Para cada nivel i (de 1 a altura):</strong></p>\n";
echo "<ul>\n";
echo "<li>Espacios en blanco: (altura - i)</li>\n";
echo "<li>Asteriscos: (2 * i - 1)</li>\n";
echo "<li>Total de caracteres por línea: altura + (2 * i - 1)</li>\n";
echo "</ul>\n";

echo "<p><strong>Ejemplo para altura = 5:</strong></p>\n";
echo "<ul>\n";
echo "<li>Nivel 1: 4 espacios + 1 asterisco</li>\n";
echo "<li>Nivel 2: 3 espacios + 3 asteriscos</li>\n";
echo "<li>Nivel 3: 2 espacios + 5 asteriscos</li>\n";
echo "<li>Nivel 4: 1 espacio + 7 asteriscos</li>\n";
echo "<li>Nivel 5: 0 espacios + 9 asteriscos</li>\n";
echo "</ul>\n";

?>