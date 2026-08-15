<?php
session_start();
require_once 'includes/db.php';

// Si no hay sesión iniciada aún, forzamos la prueba con el ID 1
$user_id = $_SESSION['user_id'] ?? 1;

$mensaje = '';
$tipo_mensaje = '';

// 1. PROCESAR GUARDADO DE DATOS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $tema_color = $_POST['tema_color'] ?? 'blanco';
    $password_nueva = trim($_POST['password_nueva']);

    // Procesar foto de perfil
    $foto_nombre = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nombre = 'avatar_' . $user_id . '_' . time() . '.' . $extension;
        $ruta_destino = 'uploads/' . $foto_nombre;

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino);
    }

    // Actualizar base de datos
    if (!empty($foto_nombre)) {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, correo=?, tema_color=?, foto=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $correo, $tema_color, $foto_nombre, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, correo=?, tema_color=? WHERE id=?");
        $stmt->bind_param("sssi", $nombre, $correo, $tema_color, $user_id);
    }

    if ($stmt->execute()) {
        $mensaje = "¡Perfil actualizado correctamente!";
        $tipo_mensaje = "exito";
    } else {
        $mensaje = "Error al actualizar el perfil.";
        $tipo_mensaje = "error";
    }

    // Si cambió la contraseña
    if (!empty($password_nueva)) {
        // En producción usa: password_hash($password_nueva, PASSWORD_BCRYPT);
        $stmt_pass = $conn->prepare("UPDATE usuarios SET password=? WHERE id=?");
        $stmt_pass->bind_param("si", $password_nueva, $user_id);
        $stmt_pass->execute();
    }
}

// 2. OBTENER DATOS ACTUALES DEL USUARIO
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

$foto_url = !empty($usuario['foto']) && file_exists('uploads/' . $usuario['foto']) 
    ? 'uploads/' . $usuario['foto'] 
    : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración del Perfil - Memories Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Menú Lateral -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Contenido Principal -->
    <main class="ml-64 p-8">
        
        <!-- Header -->
        <?php include 'includes/header.php'; ?>

        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-extrabold text-slate-800 mb-2">Mi Perfil y Preferencias</h1>
            <p class="text-sm text-slate-500 mb-8">Administra tus datos personales, contraseña y apariencia del sistema.</p>

            <?php if (!empty($mensaje)): ?>
                <div class="mb-6 p-4 rounded-xl text-sm font-medium <?php echo $tipo_mensaje === 'exito' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
                    <i class="fa-solid <?php echo $tipo_mensaje === 'exito' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?> mr-2"></i>
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form action="perfil.php" method="POST" enctype="multipart/form-data" class="space-y-8">
                
                <!-- 🎨 SECCIÓN 1: TEMA Y APARIENCIA (LOS 5 COLORES) -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-800 mb-1">Color del Sistema</h2>
                    <p class="text-xs text-slate-400 mb-4">Selecciona una de las 5 paletas predeterminadas para personalizar tu panel.</p>

                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        <!-- Blanco -->
                        <label class="cursor-pointer border-2 rounded-xl p-3 flex flex-col items-center gap-2 hover:border-blue-500 transition-all <?php echo ($usuario['tema_color'] ?? 'blanco') === 'blanco' ? 'border-blue-600 bg-blue-50/30' : 'border-slate-200'; ?>">
                            <input type="radio" name="tema_color" value="blanco" class="hidden" <?php echo ($usuario['tema_color'] ?? 'blanco') === 'blanco' ? 'checked' : ''; ?>>
                            <span class="w-8 h-8 rounded-full bg-white border border-slate-300 shadow-sm"></span>
                            <span class="text-xs font-semibold text-slate-700">Blanco</span>
                        </label>

                        <!-- Oscuro -->
                        <label class="cursor-pointer border-2 rounded-xl p-3 flex flex-col items-center gap-2 hover:border-blue-500 transition-all <?php echo ($usuario['tema_color'] ?? '') === 'oscuro' ? 'border-blue-600 bg-blue-50/30' : 'border-slate-200'; ?>">
                            <input type="radio" name="tema_color" value="oscuro" class="hidden" <?php echo ($usuario['tema_color'] ?? '') === 'oscuro' ? 'checked' : ''; ?>>
                            <span class="w-8 h-8 rounded-full bg-slate-900 border border-slate-700"></span>
                            <span class="text-xs font-semibold text-slate-700">Oscuro</span>
                        </label>

                        <!-- Azul Studio -->
                        <label class="cursor-pointer border-2 rounded-xl p-3 flex flex-col items-center gap-2 hover:border-blue-500 transition-all <?php echo ($usuario['tema_color'] ?? '') === 'azul' ? 'border-blue-600 bg-blue-50/30' : 'border-slate-200'; ?>">
                            <input type="radio" name="tema_color" value="azul" class="hidden" <?php echo ($usuario['tema_color'] ?? '') === 'azul' ? 'checked' : ''; ?>>
                            <span class="w-8 h-8 rounded-full bg-blue-600"></span>
                            <span class="text-xs font-semibold text-slate-700">Azul Studio</span>
                        </label>

                        <!-- Verde Esmeralda -->
                        <label class="cursor-pointer border-2 rounded-xl p-3 flex flex-col items-center gap-2 hover:border-blue-500 transition-all <?php echo ($usuario['tema_color'] ?? '') === 'verde' ? 'border-blue-600 bg-blue-50/30' : 'border-slate-200'; ?>">
                            <input type="radio" name="tema_color" value="verde" class="hidden" <?php echo ($usuario['tema_color'] ?? '') === 'verde' ? 'checked' : ''; ?>>
                            <span class="w-8 h-8 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-semibold text-slate-700">Esmeralda</span>
                        </label>

                        <!-- Púrpura Soft -->
                        <label class="cursor-pointer border-2 rounded-xl p-3 flex flex-col items-center gap-2 hover:border-blue-500 transition-all <?php echo ($usuario['tema_color'] ?? '') === 'purpura' ? 'border-blue-600 bg-blue-50/30' : 'border-slate-200'; ?>">
                            <input type="radio" name="tema_color" value="purpura" class="hidden" <?php echo ($usuario['tema_color'] ?? '') === 'purpura' ? 'checked' : ''; ?>>
                            <span class="w-8 h-8 rounded-full bg-purple-600"></span>
                            <span class="text-xs font-semibold text-slate-700">Púrpura</span>
                        </label>
                    </div>
                </div>

                <!-- 👤 SECCIÓN 2: DATOS PERSONALES Y FOTO -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-6">
                    <h2 class="text-lg font-bold text-slate-800">Información de la Cuenta</h2>

                    <!-- Foto de Perfil -->
                    <div class="flex items-center gap-6">
                        <img src="<?php echo $foto_url; ?>" alt="Foto de Perfil" class="w-20 h-20 rounded-full object-cover border-2 border-slate-200 shadow-sm">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Cambiar Foto</label>
                            <input type="file" name="foto" accept="image/*" class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 cursor-pointer">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Nombre completo</label>
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Correo electrónico</label>
                            <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario['correo'] ?? ''); ?>" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- 🔑 SECCIÓN 3: CAMBIAR CONTRASEÑA -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-800 mb-1">Seguridad</h2>
                    <p class="text-xs text-slate-400 mb-4">Deja en blanco si no deseas modificar tu contraseña actual.</p>

                    <div class="max-w-md">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Nueva Contraseña</label>
                        <input type="password" name="password_nueva" placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <!-- BOTÓN GUARDAR -->
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition-all">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>
</html>