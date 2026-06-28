<?php
$host = "db";
$user = "root";
$pass = "root";
$dbname = "testdb";

// Conexión a MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "Hola Mundo desde PHP + Docker 🚀 <br>";

// Crear tabla si no existe
$sql = "CREATE TABLE IF NOT EXISTS mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texto VARCHAR(255)
)";
$conn->query($sql);

// Insertar dato
$conn->query("INSERT INTO mensajes (texto) VALUES ('Hola desde MySQL')");

// Leer datos
$result = $conn->query("SELECT * FROM mensajes");

echo "<h3>Mensajes en BD:</h3>";
while ($row = $result->fetch_assoc()) {
    echo $row["id"] . " - " . $row["texto"] . "<br>";
}

$conn->close();
?>