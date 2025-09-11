<?php
$host = "localhost"; 
$user = "root";    
$pass = "";          
$db   = "PartidoPolitico"; // base de datos

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS partido_politico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    eslogan VARCHAR(150) DEFAULT NULL,
    presidente VARCHAR(100) NOT NULL,
    secretario VARCHAR(100) NOT NULL,
    tesorero VARCHAR(100) NOT NULL,
    pais VARCHAR(50) NOT NULL,
    num_presidentes INT DEFAULT 0,
    num_gobernadores INT DEFAULT 0,
    num_alcaldes INT DEFAULT 0,
    num_concejales INT DEFAULT 0,
    num_congresistas INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Tabla 'partido_politico' creada correctamente";
} else {
    echo "❌ Error al crear la tabla: " . $conn->error;
}

$conn->close();
