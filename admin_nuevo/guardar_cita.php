<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Santo_Domingo');

try {
    require_once 'includes/db.php';

    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Error de conexión a la base de datos.");
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método de solicitud no permitido.");
    }

    $id          = !empty($_POST['id']) ? intval($_POST['id']) : null;
    $cliente     = trim($_POST['cliente'] ?? '');
    $servicio    = trim($_POST['servicio'] ?? '');
    $ubicacion   = trim($_POST['ubicacion'] ?? '');
    $telefono    = trim($_POST['telefono'] ?? '');
    $correo      = trim($_POST['correo'] ?? '');
    $fecha       = trim($_POST['fecha'] ?? '');
    
    // Captura de horas de inicio y fin
    $hora_inicio_raw = trim($_POST['hora_inicio'] ?? $_POST['hora'] ?? '');
    $hora_fin_raw    = trim($_POST['hora_fin'] ?? '');
    $notas           = trim($_POST['notas'] ?? '');

    $hoy = date('Y-m-d');

    // Validación de fecha pasada para citas nuevas
    if (empty($id) && !empty($fecha) && $fecha < $hoy) {
        ob_end_clean();
        echo json_encode(['status' => 'error', 'message' => 'No es posible agendar citas en fechas pasadas.']);
        exit;
    }

    if (empty($cliente) || empty($fecha) || empty($hora_inicio_raw)) {
        ob_end_clean();
        echo json_encode(['status' => 'error', 'message' => 'Por favor completa los campos requeridos.']);
        exit;
    }

    // Normalización de horas a HH:MM:SS
    $tsInicio = strtotime($hora_inicio_raw);
    if (!$tsInicio) {
        throw new Exception("La hora de inicio proporcionada no es válida.");
    }
    $hora_inicio = date('H:i:s', $tsInicio);

    if (!empty($hora_fin_raw)) {
        $tsFin = strtotime($hora_fin_raw);
        $hora_fin = $tsFin ? date('H:i:s', $tsFin) : date('H:i:s', strtotime('+1 hour', $tsInicio));
    } else {
        $hora_fin = date('H:i:s', strtotime('+1 hour', $tsInicio));
    }

    $precio = (isset($_POST['precio']) && $_POST['precio'] !== '') ? floatval($_POST['precio']) : null;
    $estado = trim($_POST['estado'] ?? 'Confirmado');
    $color  = trim($_POST['color'] ?? '#E0F2FE');

    // ============================================================
    // VALIDACIÓN DE TRASLAPE DE HORARIOS
    // ============================================================
    if ($id) {
        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM citas WHERE fecha = ? AND (hora < ? AND hora_fin > ?) AND id != ?");
        $stmtCheck->bind_param("sssi", $fecha, $hora_fin, $hora_inicio, $id);
    } else {
        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM citas WHERE fecha = ? AND (hora < ? AND hora_fin > ?)");
        $stmtCheck->bind_param("sss", $fecha, $hora_fin, $hora_inicio);
    }

    if ($stmtCheck) {
        $stmtCheck->execute();
        $stmtCheck->bind_result($citasSolapadas);
        $stmtCheck->fetch();
        $stmtCheck->close();

        if ($citasSolapadas > 0) {
            ob_end_clean();
            echo json_encode([
                'status'  => 'error', 
                'message' => '⚠️ Horario no disponible: Ya tienes una sesión agendada que coincide con este rango de tiempo.'
            ]);
            exit;
        }
    }

    // ============================================================
    // GUARDAR O ACTUALIZAR EN BASE DE DATOS
    // ============================================================
    if ($id) {
        // Actualizar cita existente incluyendo telefono y correo
        $stmt = $conn->prepare("UPDATE citas SET cliente = ?, servicio = ?, ubicacion = ?, telefono = ?, correo = ?, fecha = ?, hora = ?, hora_fin = ?, precio = ?, estado = ?, color = ?, notas = ? WHERE id = ?");
        $stmt->bind_param("ssssssssdsssi", $cliente, $servicio, $ubicacion, $telefono, $correo, $fecha, $hora_inicio, $hora_fin, $precio, $estado, $color, $notas, $id);
    } else {
        // Crear nueva cita incluyendo telefono y correo
        $stmt = $conn->prepare("INSERT INTO citas (cliente, servicio, ubicacion, telefono, correo, fecha, hora, hora_fin, precio, estado, color, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssdsss", $cliente, $servicio, $ubicacion, $telefono, $correo, $fecha, $hora_inicio, $hora_fin, $precio, $estado, $color, $notas);
    }

    if ($stmt->execute()) {
        ob_end_clean();
        echo json_encode(['status' => 'success', 'message' => 'Operación realizada con éxito']);
    } else {
        throw new Exception('Error en la base de datos: ' . $stmt->error);
    }

    $stmt->close();

} catch (Throwable $e) {
    ob_end_clean();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit;
?>