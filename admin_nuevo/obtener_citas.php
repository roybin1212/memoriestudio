<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once 'includes/db.php';

    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Error de conexión a la base de datos.");
    }

    // AUTO-DELETE: Limpieza automática de citas con más de 30 días de antigüedad
    $conn->query("DELETE FROM citas WHERE fecha < DATE_SUB(CURDATE(), INTERVAL 30 DAY)");

    // Mapeo de colores oscuros para el texto según el fondo pastel
    $textColors = [
        '#E0F2FE' => '#0369A1',
        '#DCFCE7' => '#15803D',
        '#F3E8FF' => '#7E22CE',
        '#FEF3C7' => '#B45309',
        '#FFE4E6' => '#BE123C'
    ];

    // Consultar citas activas
    $sql = "SELECT * FROM citas WHERE estado != 'Cancelado'";
    $resultado = $conn->query($sql);

    $eventos = [];

    if ($resultado) {
        while ($row = $resultado->fetch_assoc()) {
            $bgColor = !empty($row['color']) ? $row['color'] : '#E0F2FE';
            $textColor = $textColors[$bgColor] ?? '#1E293B';

            $horaInicioRaw = !empty($row['hora_inicio']) ? $row['hora_inicio'] : (!empty($row['hora']) ? $row['hora'] : '09:00:00');
            $tsInicio = strtotime($horaInicioRaw) ?: strtotime('09:00:00');
            $horaInicioFormateada = date('H:i:s', $tsInicio);
            
            if (!empty($row['hora_fin'])) {
                $tsFin = strtotime($row['hora_fin']);
            } else {
                $tsFin = strtotime('+1 hour', $tsInicio);
            }
            $horaFinFormateada = date('H:i:s', $tsFin);

            $startISO = $row['fecha'] . 'T' . $horaInicioFormateada;
            $endISO   = $row['fecha'] . 'T' . $horaFinFormateada;

            $eventos[] = [
                'id'              => (string)$row['id'],
                'title'           => $row['cliente'] . ' - ' . $row['servicio'],
                'start'           => $startISO,
                'end'             => $endISO,
                'backgroundColor' => $bgColor,
                'borderColor'     => $bgColor,
                'textColor'       => $textColor,
                'extendedProps'   => [
                    'cliente'     => $row['cliente'],
                    'servicio'    => $row['servicio'],
                    'ubicacion'   => $row['ubicacion'],
                    'telefono'    => $row['telefono'] ?? '',
                    'correo'      => $row['correo'] ?? '',
                    'fecha'       => $row['fecha'],
                    'hora_inicio' => date('H:i', $tsInicio),
                    'hora_fin'    => date('H:i', $tsFin),
                    'hora'        => date('H:i', $tsInicio),
                    'precio'      => $row['precio'],
                    'estado'      => $row['estado'],
                    'color'       => $bgColor,
                    'notas'       => $row['notas'] ?? ''
                ]
            ];
        }
    }

    ob_end_clean();
    echo json_encode($eventos);

} catch (Throwable $e) {
    ob_end_clean();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit;
?>