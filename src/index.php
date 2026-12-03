<?php
$host = 'db';
$db   = getenv('MYSQL_DATABASE') ?: 'app_daw';
$user = getenv('MYSQL_USER') ?: 'usuario_daw';
$pass = getenv('MYSQL_PASSWORD') ?: 'ClaveUserSegura2026!';

echo "<h1>Despliegue Reto 2 DAW en OpenNebula</h1>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    echo "<p style='color:green;'><strong>Conexión a MySQL exitosa.</strong></p>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error de conexión: " . $e->getMessage() . "</p>";
}
?>