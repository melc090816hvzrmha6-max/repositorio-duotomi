
<?php
session_start();

require_once 'conexion.php';

header('Content-Type: application/json; charset=utf-8');

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode([
        'success' => false,
        'mensaje' => 'No hay sesión iniciada'
    ]);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Consultar información del perfil
$sql = "
SELECT
    u.id_usuario,
    u.nombre,
    u.email,
    u.foto,
    u.nivel,
    u.pais,
    p.porcentaje,
    p.experiencia,
    p.racha,
    p.fecha_registro,
    p.id_curso
FROM usuario u
LEFT JOIN progreso p
    ON u.id_usuario = p.id_usuario
WHERE u.id_usuario = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if ($fila = $resultado->fetch_assoc()) {

    echo json_encode([
        'success' => true,
        'datos' => [
            'id_usuario' => $fila['id_usuario'],
            'nombre' => $fila['nombre'],
            'email' => $fila['email'],
            'foto' => $fila['foto'],
            'nivel' => $fila['nivel'],
            'pais' => $fila['pais'],
            'experiencia' => $fila['experiencia'],
            'porcentaje' => $fila['porcentaje'],
            'racha' => $fila['racha'],
            'fecha_ingreso' => $fila['fecha_registro'],
            'id_curso' => $fila['id_curso']
        ]
    ]);

} else {

    echo json_encode([
        'success' => false,
        'mensaje' => 'Perfil no encontrado'
    ]);
}

$stmt->close();
$conn->close();
?>
