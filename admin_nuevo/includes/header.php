<?php
// Tomar ID de usuario de la sesión ya iniciada en la página principal
$header_user_id = $_SESSION['user_id'] ?? 1;
$header_nombre = "Roy";
$header_correo = "roibin.efrain@gmail.com";
$header_foto = "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150";

// Cargar datos reales de la base de datos si la conexión existe
if (isset($conn) && $conn instanceof mysqli) {
    $stmt_hdr = $conn->prepare("SELECT nombre, correo, foto FROM usuarios WHERE id = ?");
    if ($stmt_hdr) {
        $stmt_hdr->bind_param("i", $header_user_id);
        $stmt_hdr->execute();
        $res_hdr = $stmt_hdr->get_result()->fetch_assoc();
        if ($res_hdr) {
            if (!empty($res_hdr['nombre'])) $header_nombre = $res_hdr['nombre'];
            if (!empty($res_hdr['correo'])) $header_correo = $res_hdr['correo'];
            if (!empty($res_hdr['foto']) && file_exists('uploads/' . $res_hdr['foto'])) {
                $header_foto = 'uploads/' . $res_hdr['foto'];
            }
        }
    }
}
?>
<header class="flex justify-between items-center mb-8 relative">
    <div>
        <h2 class="text-3xl font-extrabold tracking-tight text-slate-800">¡Bienvenido de nuevo, <?php echo htmlspecialchars($header_nombre); ?>!</h2>
    </div>
    
    <div class="flex items-center gap-4">
        <!-- Notificaciones -->
        <button class="relative w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 shadow-sm transition-all">
            <i class="fa-regular fa-bell"></i>
            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        <!-- Perfil & Menú Desplegable -->
        <div class="relative">
            <!-- Botón Avatar -->
            <button id="profileMenuBtn" class="flex items-center gap-3 pl-2 focus:outline-none group">
                <img src="<?php echo $header_foto; ?>" 
                     alt="Avatar" 
                     class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm ring-2 ring-transparent group-hover:ring-indigo-500 transition-all">
            </button>

            <!-- Card Desplegable -->
            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white text-slate-800 rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden transform transition-all duration-200">
                
                <!-- Cabecera del Usuario -->
                <div class="p-5 bg-slate-50 text-center border-b border-slate-100">
                    <div class="relative inline-block mb-3">
                        <img src="<?php echo $header_foto; ?>" 
                             alt="Avatar Grande" 
                             class="w-16 h-16 rounded-full object-cover border-2 border-indigo-500 mx-auto shadow-md">
                        <a href="perfil.php" class="absolute bottom-0 right-0 bg-indigo-600 hover:bg-indigo-500 text-white p-1.5 rounded-full text-xs shadow transition-all" title="Cambiar foto">
                            <i class="fa-solid fa-camera"></i>
                        </a>
                    </div>
                    <h3 class="font-bold text-lg text-slate-800"><?php echo htmlspecialchars($header_nombre); ?></h3>
                    <p class="text-xs text-slate-500"><?php echo htmlspecialchars($header_correo); ?></p>
                </div>

                <!-- Opciones del Menú -->
                <div class="p-2 space-y-1 text-sm bg-white">
                    
                    <a href="perfil.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 text-slate-700 hover:text-slate-900 transition-colors">
                        <i class="fa-solid fa-key text-indigo-500 w-5"></i>
                        <span class="font-medium">Contraseña y correo</span>
                    </a>

                    <a href="perfil.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-100 text-slate-700 hover:text-slate-900 transition-colors">
                        <i class="fa-solid fa-user-gear text-indigo-500 w-5"></i>
                        <span class="font-medium">Configuración del perfil</span>
                    </a>

                    <div class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-slate-100 text-slate-700 transition-colors cursor-pointer">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-sync text-emerald-500 w-5"></i>
                            <div>
                                <p class="text-sm font-medium text-slate-800">Google Calendar</p>
                                <p class="text-[11px] text-slate-400">Sincronización activa</p>
                            </div>
                        </div>
                        <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    </div>

                </div>

                <!-- Footer / Cerrar Sesión -->
                <div class="p-2 border-t border-slate-100 bg-slate-50">
                    <a href="logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-red-50 text-red-600 transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-5"></i>
                        <span class="font-medium">Cerrar sesión</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('profileMenuBtn');
        const dropdown = document.getElementById('profileDropdown');

        if (btn && dropdown) {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        }
    });
</script>