<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once 'includes/db.php';

    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Error de conexión a la base de datos.");
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método de solicitud no permitido.");
    }

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        ob_end_clean();
        echo json_encode(['status' => 'error', 'message' => 'ID de cita no válido.']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM citas WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        ob_end_clean();
        echo json_encode(['status' => 'success', 'message' => 'Cita eliminada correctamente.']);
    } else {
        throw new Exception('Error al eliminar la cita: ' . $stmt->error);
    }

    $stmt->close();

} catch (Throwable $e) {
    ob_end_clean();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit;
?>