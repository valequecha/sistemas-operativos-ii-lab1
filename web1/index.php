<?php
$host = 'mariadb';
$dbname = 'lab1';
$user = 'usuario';
$pass = 'password';

echo "<h1>Servidor WEB 1</h1>";
echo "<p><strong>Contenedor:</strong> " . gethostname() . "</p>";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    echo "<p style='color:green;'><strong>Conexión exitosa a MariaDB</strong></p>";

    $sql = "SELECT * FROM usuarios";
    $stmt = $pdo->query($sql);

    echo "<h2>Usuarios registrados</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Correo</th></tr>";

    foreach ($stmt as $row) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        echo "<td>" . htmlspecialchars($row['correo']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} catch (PDOException $e) {
    echo "<p style='color:red;'><strong>Error de conexión o consulta:</strong> " . $e->getMessage() . "</p>";
}
?>
