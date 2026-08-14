<?php
require_once 'includes/db.php';

// AUTO-DELETE: Eliminar automáticamente citas de hace más de 30 días
$conn->query("DELETE FROM citas WHERE fecha < DATE_SUB(CURDATE(), INTERVAL 30 DAY)");

// Capturar término de búsqueda
$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';

// Consulta SQL para citas pasadas (fecha < hoy)
if (!empty($busqueda)) {
    $stmt = $conn->prepare("SELECT * FROM citas WHERE fecha < CURDATE() AND (cliente LIKE ? OR servicio LIKE ?) ORDER BY fecha DESC, hora DESC");
    $term = "%$busqueda%";
    $stmt->bind_param("ss", $term, $term);
    $stmt->execute();
    $result_historial = $stmt->get_result();
} else {
    $result_historial = $conn->query("SELECT * FROM citas WHERE fecha < CURDATE() ORDER BY fecha DESC, hora DESC");
}

$count_historial = $result_historial->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Citas - Memories</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] text-slate-700 min-h-screen">

    <!-- Sidebar Incluido -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Contenido Principal -->
    <main class="ml-64 p-8">
        
        <!-- Header Incluido -->
        <?php include 'includes/header.php'; ?>

        <!-- Encabezado de la Sección -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-extrabold text-slate-800 tracking-tight">Historial de Citas Cumplidas</h3>
                <p class="text-slate-400 text-xs font-medium mt-1">
                    <i class="fa-solid fa-circle-info text-blue-500 mr-1"></i>
                    Las citas concluidas se almacenan automáticamente durante 30 días para tu consulta antes de eliminarse.
                </p>
            </div>
            <span class="bg-slate-200/70 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-full self-start md:self-auto">
                <?php echo $count_historial; ?> registradas
            </span>
        </div>

        <!-- Buscador Rápido -->
        <div class="bg-white rounded-3xl p-4 shadow-sm border border-slate-100/80 mb-6 flex items-center justify-between">
            <form method="GET" action="historial.php" class="flex items-center gap-3 w-full max-w-md">
                <div class="relative w-full">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por cliente o servicio..." class="w-full bg-slate-50 border-0 rounded-xl pl-10 pr-4 py-2 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-xl text-xs transition-all">Buscar</button>
                <?php if(!empty($busqueda)): ?>
                    <a href="historial.php" class="bg-slate-100 text-slate-600 p-2 rounded-xl text-xs" title="Limpiar"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tabla Estilo Panel Corporativo -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-4 px-6">Cliente</th>
                            <th class="py-4 px-4">Servicio</th>
                            <th class="py-4 px-4">Ubicación</th>
                            <th class="py-4 px-4">Fecha Cita</th>
                            <th class="py-4 px-4">Estado</th>
                            <th class="py-4 px-6 text-right">Precio</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-600">
                        <?php if ($result_historial && $result_historial->num_rows > 0): ?>
                            <?php while ($row = $result_historial->fetch_assoc()): ?>
                                <?php 
                                    $avatar = "https://ui-avatars.com/api/?name=" . urlencode($row['cliente']) . "&background=0D8ABC&color=fff&bold=true";
                                    $partesF = explode('-', $row['fecha']);
                                    $fechaFormateada = $partesF[2] . '/' . $partesF[1] . '/' . $partesF[0];
                                    $precioStr = ($row['precio'] && $row['precio'] > 0) ? '$' . number_format($row['precio'], 2) . ' USD' : 'Por WhatsApp';
                                ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <img src="<?php echo $avatar; ?>" class="w-9 h-9 rounded-full object-cover">
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm"><?php echo htmlspecialchars($row['cliente']); ?></p>
                                                <p class="text-[11px] text-slate-400">ID: #<?php echo $row['id']; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-slate-700">
                                        <?php echo htmlspecialchars($row['servicio']); ?>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg text-[11px] font-semibold">
                                            <?php echo htmlspecialchars($row['ubicacion']); ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-slate-700">
                                        <i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i>
                                        <?php echo $fechaFormateada; ?>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Cumplida
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right font-bold text-slate-800">
                                        <?php echo $precioStr; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-clock-rotate-left text-3xl mb-2 text-slate-300"></i>
                                    <p class="font-semibold">No hay citas registradas en el historial pasados estos días.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>