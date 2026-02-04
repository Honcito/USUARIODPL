<?php
// --------------------------------------------------------
// CÓDIGO DE PRUEBA RÁPIDA
// --------------------------------------------------------

echo "<h1>¡Mi Servidor PHP Funciona!</h1>";

// 1. VERIFICAR LA VERSIÓN DE PHP
echo "<h2>1. Versión de PHP en Uso:</h2>";
echo "<p>El servidor está usando la versión: <strong>" . phpversion() . "</strong></p>";

// 2. VERIFICAR EL USUARIO DEL PROCESO (Aislamiento)
echo "<h2>2. Usuario que ejecuta el código:</h2>";

// Preguntamos al sistema: "¿Quién soy yo?"
$usuario_actual = exec('whoami');

echo "<p>El código PHP se está ejecutando como: <strong><code>" . $usuario_actual . "</code></strong></p>";

// Confirmamos que el aislamiento funciona
if ($usuario_actual === 'usuariodpl') {
    echo "<p style='color: green; font-weight: bold;'>✅ ¡Correcto! El código se ejecuta con los permisos del usuario <code>usuariodpl</code>.</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ ¡ALERTA! El usuario es <code>" . $usuario_actual . "</code>. Debería ser <code>usuariodpl</code>.</p>";
}

// 3. ENLACE A INFORMACIÓN DETALLADA (phpinfo)
echo "<h2>3. Detalles Técnicos:</h2>";
echo "<p>Si necesitas ver todos los detalles técnicos y configuraciones de PHP, haz clic en el siguiente enlace:</p>";
echo "<a href='#' onclick='document.getElementById(\"detalles\").style.display=\"block\";'>Mostrar Configuración Completa (phpinfo)</a>";

echo "<div id='detalles' style='display: none;'>";
phpinfo();
echo "</div>";

?>
