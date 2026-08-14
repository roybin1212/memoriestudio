<?php
require_once 'includes/db.php';

// AUTO-DELETE: Limpieza automática de citas de más de 30 días
$conn->query("DELETE FROM citas WHERE fecha < DATE_SUB(CURDATE(), INTERVAL 30 DAY)");

// Capturar filtros
$filtro_categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
$filtro_estado    = isset($_GET['estado']) ? trim($_GET['estado']) : '';
$filtro_desde     = isset($_GET['fecha_desde']) ? trim($_GET['fecha_desde']) : '';
$filtro_hasta     = isset($_GET['fecha_hasta']) ? trim($_GET['fecha_hasta']) : '';

// Construcción de la consulta SQL dinámica
$where = ["estado != 'Cancelado'"];
$params = [];
$types = "";

if (empty($filtro_desde) && empty($filtro_hasta)) {
    $where[] = "fecha >= CURDATE()";
}

if (!empty($filtro_categoria) && $filtro_categoria !== 'Todas las categorías') {
    $where[] = "servicio = ?";
    $params[] = $filtro_categoria;
    $types .= "s";
}

if (!empty($filtro_estado) && $filtro_estado !== 'Todos') {
    $where[] = "estado = ?";
    $params[] = $filtro_estado;
    $types .= "s";
}

if (!empty($filtro_desde) && !empty($filtro_hasta)) {
    $where[] = "fecha BETWEEN ? AND ?";
    $params[] = $filtro_desde;
    $params[] = $filtro_hasta;
    $types .= "ss";
} elseif (!empty($filtro_desde)) {
    $where[] = "fecha >= ?";
    $params[] = $filtro_desde;
    $types .= "s";
} elseif (!empty($filtro_hasta)) {
    $where[] = "fecha <= ?";
    $params[] = $filtro_hasta;
    $types .= "s";
}

$sql_where = implode(" AND ", $where);
$query = "SELECT * FROM citas WHERE $sql_where ORDER BY fecha ASC, hora ASC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result_citas = $stmt->get_result();

$count_query = $conn->query("SELECT COUNT(*) as total FROM citas WHERE estado != 'Cancelado' AND fecha >= CURDATE()");
$total_activas = $count_query->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Memories</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-700 min-h-screen">

    <!-- Sidebar Incluido -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Contenido Principal -->
    <main class="ml-64 p-8">
        
        <!-- Header Incluido -->
        <?php include 'includes/header.php'; ?>

        <!-- Panel de Filtros Actualizado -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100/80 mb-8">
            <p class="text-xs font-semibold text-slate-400 mb-3">Filtra tus fotos o citas agendadas rápidamente:</p>
            
            <form method="GET" action="index.php" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Categoría</label>
                    <select name="categoria" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="Todas las categorías" <?php echo ($filtro_categoria == 'Todas las categorías' || empty($filtro_categoria)) ? 'selected' : ''; ?>>Todas las categorías</option>
                        <option value="Sesión de Retrato" <?php echo ($filtro_categoria == 'Sesión de Retrato') ? 'selected' : ''; ?>>Sesión de Retrato</option>
                        <option value="Boda / Evento" <?php echo ($filtro_categoria == 'Boda / Evento') ? 'selected' : ''; ?>>Boda / Evento</option>
                        <option value="Fotografía de Producto" <?php echo ($filtro_categoria == 'Fotografía de Producto') ? 'selected' : ''; ?>>Fotografía de Producto</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Estado</label>
                    <select name="estado" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="Todos" <?php echo ($filtro_estado == 'Todos' || empty($filtro_estado)) ? 'selected' : ''; ?>>Todos</option>
                        <option value="Confirmado" <?php echo ($filtro_estado == 'Confirmado') ? 'selected' : ''; ?>>Confirmado</option>
                        <option value="Pendiente" <?php echo ($filtro_estado == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Desde</label>
                    <input type="date" name="fecha_desde" value="<?php echo htmlspecialchars($filtro_desde); ?>" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Hasta</label>
                    <input type="date" name="fecha_hasta" value="<?php echo htmlspecialchars($filtro_hasta); ?>" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-blue-500/20 transition-all text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Buscar</span>
                    </button>
                    <?php if(!empty($filtro_categoria) || !empty($filtro_estado) || !empty($filtro_desde) || !empty($filtro_hasta)): ?>
                        <a href="index.php" class="bg-slate-100 hover:bg-slate-200 text-slate-600 py-3 px-4 rounded-xl text-xs font-semibold flex items-center justify-center" title="Limpiar filtros">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Header Citas -->
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-800">Citas Recientes / Trabajos</h3>
            <span class="bg-slate-100 text-slate-600 text-xs font-bold px-3 py-1 rounded-full"><?php echo $total_activas; ?> activas</span>
        </div>

        <!-- Grid de Citas en Tiempo Real -->
        <?php if ($result_citas->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($cita = $result_citas->fetch_assoc()): ?>
                    <?php 
                        $badge_estado = ($cita['estado'] == 'Confirmado') 
                            ? 'bg-blue-100/80 text-blue-700' 
                            : 'bg-amber-100/80 text-amber-700';
                        
                        $precio_display = ($cita['precio'] !== null && $cita['precio'] > 0)
                            ? '$' . number_format($cita['precio'], 0) . ' USD'
                            : 'Por WhatsApp';

                        $avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($cita['cliente']) . "&background=0D8ABC&color=fff&bold=true";
                        $card_bg = !empty($cita['color']) ? $cita['color'] : '#FFFFFF';

                        $partes_f = explode('-', $cita['fecha']);
                        $fecha_fmt = $partes_f[2] . '/' . $partes_f[1] . '/' . $partes_f[0];
                        
                        $hora_inicio = date('g:i A', strtotime($cita['hora']));
                        $hora_fin = !empty($cita['hora_fin']) ? date('g:i A', strtotime($cita['hora_fin'])) : '';
                        $horario_str = $hora_fin ? "$hora_inicio - $hora_fin" : $hora_inicio;

                        $msj_wa = urlencode("¡Hola " . $cita['cliente'] . "! Te escribo de Memories Studio en relación a tu cita de " . $cita['servicio'] . " agendada para el " . $fecha_fmt . " a las " . $hora_inicio . ".");
                        
                        // Si la cita tiene un número guardado, la URL apuntará directo a ese número
                        if (!empty($cita['telefono'])) {
                            $tel_limpio = preg_replace('/[^0-9]/', '', $cita['telefono']);
                            $wa_link = "https://wa.me/" . $tel_limpio . "?text=" . $msj_wa;
                        } else {
                            $wa_link = "https://api.whatsapp.com/send?text=" . $msj_wa;
                        }
                    ?>
                    <div class="rounded-3xl p-6 shadow-sm border border-slate-200/60 hover:shadow-md transition-all flex flex-col justify-between relative group" style="background-color: <?php echo $card_bg; ?>;">
                        
                        <button onclick="eliminarCitaDirecta(<?php echo $cita['id']; ?>, '<?php echo addslashes($cita['cliente']); ?>')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/80 hover:bg-red-50 text-slate-400 hover:text-red-500 flex items-center justify-center transition-all shadow-sm" title="Eliminar cita">
                            <i class="fa-regular fa-trash-can text-xs"></i>
                        </button>

                        <div>
                            <div class="flex items-center gap-3 mb-3 pr-8">
                                <img src="<?php echo $avatar_url; ?>" alt="Cliente" class="w-12 h-12 rounded-full object-cover shadow-sm">
                                <div>
                                    <h4 class="font-bold text-slate-800 text-base leading-tight"><?php echo htmlspecialchars($cita['cliente']); ?></h4>
                                    <p class="text-xs font-medium text-slate-500"><?php echo htmlspecialchars($cita['servicio']); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 mb-3 flex-wrap">
                                <span class="<?php echo $badge_estado; ?> text-[11px] font-bold px-3 py-1 rounded-full">
                                    <?php echo htmlspecialchars($cita['estado']); ?>
                                </span>
                                <span class="bg-black/[0.03] backdrop-blur-sm text-slate-600 text-[11px] font-semibold px-3 py-1 rounded-full border border-black/5">
                                    <?php echo htmlspecialchars($cita['ubicacion']); ?>
                                </span>
                            </div>

                            <div class="bg-black/[0.03] backdrop-blur-sm rounded-2xl p-3 mb-2 space-y-1.5 border border-black/5 text-xs font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar text-blue-600 w-4"></i>
                                    <span><?php echo $fecha_fmt; ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-clock text-blue-600 w-4"></i>
                                    <span><?php echo $horario_str; ?></span>
                                </div>
                                <?php if (!empty($cita['notas'])): ?>
                                    <div class="flex items-start gap-2 pt-1.5 border-t border-black/5 text-[11px] text-slate-600 font-normal">
                                        <i class="fa-regular fa-sticky-note text-amber-500 w-4 mt-0.5"></i>
                                        <span class="line-clamp-2"><?php echo htmlspecialchars($cita['notas']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-900/5 flex items-center justify-between mt-2">
                            <span class="text-base font-extrabold text-slate-800"><?php echo $precio_display; ?></span>
                            
                            <div class="flex items-center gap-2">
                                <a href="<?php echo $wa_link; ?>" target="_blank" class="w-9 h-9 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/20 transition-all" title="Contactar por WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-base"></i>
                                </a>

                                <button onclick='verDetalle(<?php echo json_encode($cita); ?>)' class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2 px-3 rounded-xl shadow-md shadow-blue-500/20 transition-all">
                                    Ver Detalles
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-100">
                <i class="fa-regular fa-calendar-xmark text-4xl text-slate-300 mb-3"></i>
                <h4 class="text-base font-bold text-slate-700">No se encontraron citas</h4>
                <p class="text-xs text-slate-400 mt-1">Prueba cambiando los filtros de búsqueda o agrega una nueva cita desde el calendario.</p>
            </div>
        <?php endif; ?>

    </main>

    <!-- ============================================================
         MODAL DETALLES DE CITA
         ============================================================ -->
    <div id="verCitaModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden transition-all">
        <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden border border-slate-100 relative">
            
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 h-20 p-4 flex justify-end items-start relative">
                <button onclick="cerrarVerModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-md flex items-center justify-center transition-all">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="p-6 pt-4 space-y-4">
                <div>
                    <span id="viewEstadoBadge" class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-2"></span>
                    <h3 id="viewTitulo" class="text-xl font-bold text-slate-800 leading-snug"></h3>
                    <p id="viewFechaHora" class="text-xs font-semibold text-slate-500 flex items-center gap-2 mt-1">
                        <i class="fa-regular fa-clock text-blue-600"></i>
                        <span></span>
                    </p>
                </div>

                <hr class="border-slate-100">

                <div class="space-y-3 text-sm font-medium text-slate-600">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-user text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-semibold uppercase">Cliente</p>
                            <p id="viewCliente" class="text-slate-800 font-semibold"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-camera text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-semibold uppercase">Servicio</p>
                            <p id="viewServicio" class="text-slate-800 font-semibold"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-location-dot text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-semibold uppercase">Ubicación</p>
                            <p id="viewUbicacion" class="text-slate-800 font-semibold"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-dollar-sign text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-semibold uppercase">Precio</p>
                            <p id="viewPrecio" class="text-slate-800 font-semibold"></p>
                        </div>
                    </div>

                    <div id="boxNotas" class="flex items-start gap-3 hidden">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 mt-1">
                            <i class="fa-solid fa-note-sticky text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-semibold uppercase">Notas</p>
                            <p id="viewNotas" class="text-slate-800 font-normal text-xs mt-0.5"></p>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <!-- ENLACE ACTUALIZADO CON ACTION=EDIT PARA IR DIRECTO A EDICIÓN -->
                    <a id="btnIrACalendario" href="citas.php" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 rounded-xl text-xs flex items-center justify-center gap-2 transition-all">
                        <i class="fa-regular fa-calendar-days"></i>
                        <span>Ir al Calendario para Editar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts JavaScript -->
    <script>
        function verDetalle(cita) {
            document.getElementById('viewTitulo').innerText = cita.servicio + " - " + cita.cliente;
            document.getElementById('viewCliente').innerText = cita.cliente;
            document.getElementById('viewServicio').innerText = cita.servicio;
            document.getElementById('viewUbicacion').innerText = cita.ubicacion;

            var partes = cita.fecha.split('-');
            var fechaFormateada = partes[2] + '/' + partes[1] + '/' + partes[0];
            var horaStr = cita.hora;
            if (cita.hora_fin) {
                horaStr += ' a ' + cita.hora_fin;
            }
            document.getElementById('viewFechaHora').querySelector('span').innerText = fechaFormateada + ' · ' + horaStr + ' hs';

            var boxNotas = document.getElementById('boxNotas');
            if (cita.notas && cita.notas.trim() !== '') {
                document.getElementById('viewNotas').innerText = cita.notas;
                boxNotas.classList.remove('hidden');
            } else {
                boxNotas.classList.add('hidden');
            }

            if (cita.precio && parseFloat(cita.precio) > 0) {
                document.getElementById('viewPrecio').innerText = '$' + parseFloat(cita.precio).toFixed(2) + ' USD';
            } else {
                document.getElementById('viewPrecio').innerText = 'Cotización por WhatsApp';
            }

            var badge = document.getElementById('viewEstadoBadge');
            badge.innerText = cita.estado;
            if (cita.estado === 'Confirmado') {
                badge.className = "inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-2 bg-blue-100 text-blue-700";
            } else {
                badge.className = "inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-2 bg-amber-100 text-amber-700";
            }

            // REDIRECCIÓN DIRECTA A MODO EDICIÓN EN EL CALENDARIO
            document.getElementById('btnIrACalendario').href = 'citas.php?fecha=' + cita.fecha + '&id=' + cita.id + '&action=edit';

            document.getElementById('verCitaModal').classList.remove('hidden');
        }

        function cerrarVerModal() {
            document.getElementById('verCitaModal').classList.add('hidden');
        }

        async function eliminarCitaDirecta(id, cliente) {
            if (!confirm(`¿Estás seguro de que deseas eliminar la cita de "${cliente}"?`)) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch('eliminar_cita.php', {
                    method: 'POST',
                    body: formData
                });

                const res = await response.json();

                if (res.status === 'success') {
                    window.location.reload();
                } else {
                    alert('Error: ' + res.message);
                }
            } catch (error) {
                alert('Ocurrió un error de red al intentar eliminar la cita.');
            }
        }
    </script>
</body>
</html>