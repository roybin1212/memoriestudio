<?php
// Detectar la página actual para activar el enlace activo
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-64 bg-white h-screen fixed left-0 top-0 flex flex-col justify-between p-6 border-r border-slate-100 z-50">
    <!-- Logo -->
    <div>
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-extrabold text-blue-600 tracking-tight">Memories<span class="text-slate-400">.</span></h1>
            <button class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
        </div>

        <!-- Sección: General -->
        <div class="mb-6">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">General</p>
            <nav class="space-y-1">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium <?php echo ($pagina_actual == 'index.php') ? 'text-blue-600 bg-blue-50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'; ?> rounded-xl transition-all">
                    <i class="fa-solid fa-chart-pie text-base"></i>
                    <span>Dashboard</span>
                </a>
                <a href="citas.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium <?php echo ($pagina_actual == 'citas.php') ? 'text-blue-600 bg-blue-50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'; ?> rounded-xl transition-all">
                    <i class="fa-regular fa-calendar-days text-base"></i>
                    <span>Calendario / Citas</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-500 hover:bg-slate-50 hover:text-slate-800 rounded-xl transition-all">
                    <i class="fa-regular fa-images text-base"></i>
                    <span>Portafolio</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-500 hover:bg-slate-50 hover:text-slate-800 rounded-xl transition-all">
                    <i class="fa-regular fa-file-lines text-base"></i>
                    <span>Servicios</span>
                </a>
            </nav>
        </div>

        <!-- Sección: Herramientas -->
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Herramientas</p>
            <nav class="space-y-1">
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-500 hover:bg-slate-50 hover:text-slate-800 rounded-xl transition-all">
                    <i class="fa-regular fa-comment-dots text-base"></i>
                    <span>Mensajes</span>
                </a>

                <!-- Ajustes vinculado a perfil.php -->
                <a href="perfil.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium <?php echo ($pagina_actual == 'perfil.php') ? 'text-blue-600 bg-blue-50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'; ?> rounded-xl transition-all">
                    <i class="fa-regular fa-gear text-base"></i>
                    <span>Ajustes</span>
                </a>

                <a href="historial.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium <?php echo ($pagina_actual == 'historial.php') ? 'text-blue-600 bg-blue-50' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'; ?> rounded-xl transition-all">
                    <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    <span>Historial</span>
                </a>

            </nav>
        </div>
    </div>

    <!-- Botón Salir -->
    <div>
        <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-500 hover:text-red-600 transition-all">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>