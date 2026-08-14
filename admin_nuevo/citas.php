<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda y Citas - Memories</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FullCalendar CSS & JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core/locales/es.global.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        
        .fc {
            --fc-border-color: #f1f5f9;
            --fc-daygrid-day-bg: #ffffff;
            --fc-today-bg-color: #eff6ff;
        }

        .fc-header-toolbar {
            margin-bottom: 1.5rem !important;
            padding: 0.25rem 0;
        }

        .fc .fc-toolbar-title {
            font-size: 1.35rem !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            text-transform: capitalize;
            letter-spacing: -0.02em;
        }

        .fc .fc-button-primary {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03) !important;
            font-weight: 600 !important;
            font-size: 0.85rem !important;
            padding: 0.45rem 0.9rem !important;
            transition: all 0.2s ease !important;
            border-radius: 0.75rem !important;
            text-transform: capitalize !important;
        }

        .fc .fc-button-primary:hover {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active,
        .fc .fc-button-primary:not(:disabled):active {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px -2px rgba(37, 99, 235, 0.3) !important;
        }

        .fc .fc-col-header-cell {
            padding: 12px 0 !important;
            background-color: #f8fafc;
            border-bottom: 1px solid #f1f5f9 !important;
            border-top: none !important;
        }
        .fc .fc-col-header-cell-cushion {
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em;
            color: #64748b !important;
            text-decoration: none !important;
        }

        .fc-daygrid-day-number {
            font-size: 0.825rem !important;
            font-weight: 600 !important;
            color: #64748b !important;
            text-decoration: none !important;
            padding: 8px 12px !important;
        }

        .fc-event {
            border-radius: 0.6rem !important;
            padding: 4px 8px !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            border: none !important;
            margin-top: 3px !important;
            cursor: pointer;
            box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05) !important;
            transition: all 0.15s ease !important;
        }
        .fc-event:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -1px rgba(0,0,0,0.1) !important;
        }

        /* Personalización de la barra de desplazamiento del dropdown */
        .time-dropdown::-webkit-scrollbar {
            width: 6px;
        }
        .time-dropdown::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 8px;
        }
        .time-dropdown::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 8px;
        }
        .time-dropdown::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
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
                <h3 class="text-2xl font-extrabold text-slate-800 tracking-tight">Agenda de Citas</h3>
                <p class="text-slate-400 text-sm font-medium">Haz clic o arrastra en un horario para agendar o en una cita para editar/eliminar.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="bg-white border border-slate-200/80 text-slate-700 hover:bg-slate-50 hover:border-slate-300 text-xs font-semibold py-2.5 px-4 rounded-xl shadow-sm transition-all flex items-center gap-2">
                    <i class="fa-brands fa-google text-red-500"></i>
                    <span>Sincronizar Google Calendar</span>
                </button>
            </div>
        </div>

        <!-- Contenedor del Calendario -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100/80">
            <div id="calendar"></div>
        </div>

    </main>

    <!-- ============================================================
         MODAL 1: VER DETALLES DE LA CITA
         ============================================================ -->
    <div id="verCitaModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden transition-all">
        <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden border border-slate-100 relative">
            
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 h-24 p-4 flex justify-end items-start gap-2 relative">
                <button onclick="editarCitaDesdeDetalle()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-md flex items-center justify-center transition-all" title="Editar Cita">
                    <i class="fa-solid fa-pen text-xs"></i>
                </button>
                <button onclick="eliminarCita()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-red-500/80 text-white backdrop-blur-md flex items-center justify-center transition-all" title="Eliminar Cita">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
                <button onclick="cerrarVerModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-md flex items-center justify-center transition-all" title="Cerrar">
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

                    <!-- Contacto Directo: WhatsApp / Email -->
                    <div id="viewContactoContainer" class="flex items-center gap-2 pt-1 pb-1">
                        <a id="btnViewWa" href="#" target="_blank" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold py-2 px-3 rounded-xl flex items-center justify-center gap-2 transition-all shadow-sm">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span id="txtViewWa">WhatsApp</span>
                        </a>
                        <a id="btnViewEmail" href="#" target="_blank" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold py-2 px-3 rounded-xl flex items-center justify-center gap-2 transition-all">
                            <i class="fa-regular fa-envelope text-sm"></i>
                            <span id="txtViewEmail">Correo</span>
                        </a>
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

                    <!-- Sección de Notas en Vista Detallada -->
                    <div id="viewNotasContainer" class="flex items-start gap-3 hidden">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 shrink-0">
                            <i class="fa-solid fa-align-left text-xs"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-semibold uppercase">Notas / Descripción</p>
                            <p id="viewNotas" class="text-slate-700 text-xs font-medium whitespace-pre-line mt-0.5 bg-slate-50 p-2.5 rounded-xl border border-slate-100"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
         MODAL 2: FORMULARIO CREAR / EDITAR CITA
         ============================================================ -->
    <div id="citaModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden transition-all">
        <div class="bg-white rounded-3xl p-6 w-full max-w-lg shadow-xl border border-slate-100 relative">
            <button onclick="closeModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <h3 id="modalFormTitulo" class="text-xl font-bold text-slate-800 mb-1">Agendar Nueva Cita</h3>
            
            <div class="flex items-center gap-2 mb-4 text-xs font-medium text-slate-500">
                <i class="fa-regular fa-calendar-check text-blue-600 text-sm"></i>
                <span>Fecha seleccionada:</span>
                <span id="textoFechaSeleccionada" class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-lg font-bold"></span>
            </div>

            <form id="formNuevaCita" class="space-y-4" autocomplete="off">
                <input type="hidden" id="inputId" name="id">
                <input type="hidden" id="inputFecha" name="fecha">
                <input type="hidden" id="inputNotas" name="notas" value="">

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Nombre del Cliente *</label>
                    <input type="text" id="inputCliente" name="cliente" placeholder="Ej: Carlos Mendoza" required class="w-full bg-slate-50 border-0 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- CAMPOS OPCIONALES DE CONTACTO -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Teléfono / WhatsApp <span class="text-slate-400 font-normal">(Opcional)</span></label>
                        <input type="tel" id="inputTelefono" name="telefono" placeholder="Ej: 8091234567" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Correo Electrónico <span class="text-slate-400 font-normal">(Opcional)</span></label>
                        <input type="email" id="inputCorreo" name="correo" placeholder="cliente@correo.com" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Tipo de Servicio</label>
                        <select id="selectServicio" name="servicio" class="w-full bg-slate-50 border-0 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Sesión de Retrato">Sesión de Retrato</option>
                            <option value="Boda / Evento">Boda / Evento</option>
                            <option value="Fotografía de Producto">Fotografía de Producto</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Ubicación</label>
                        <select id="selectUbicacion" name="ubicacion" class="w-full bg-slate-50 border-0 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Exterior">Exterior</option>
                            <option value="Estudio">Estudio</option>
                        </select>
                    </div>
                </div>

                <!-- SELECTORES EDITABLES E HÍBRIDOS (CON HORAS LIBRES Y MINUTOS EXACTOS) -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Hora Inicio -->
                    <div class="relative">
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Hora Inicio *</label>
                        <div class="relative flex items-center">
                            <input type="text" id="inputHoraInicioText" placeholder="9:00am" required 
                                   class="w-full bg-slate-50 border-0 rounded-xl pl-3 pr-8 py-2.5 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                            <i class="fa-regular fa-clock absolute right-3 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                        <input type="hidden" id="inputHoraInicio" name="hora_inicio" value="09:00">
                        
                        <div id="dropdownHoraInicio" class="time-dropdown absolute left-0 top-full mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-xl max-h-48 overflow-y-auto z-50 hidden py-1">
                        </div>
                    </div>

                    <!-- Hora Fin -->
                    <div class="relative">
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Hora Fin *</label>
                        <div class="relative flex items-center">
                            <input type="text" id="inputHoraFinText" placeholder="10:00am" required 
                                   class="w-full bg-slate-50 border-0 rounded-xl pl-3 pr-8 py-2.5 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                            <i class="fa-regular fa-clock absolute right-3 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                        <input type="hidden" id="inputHoraFin" name="hora_fin" value="10:00">
                        
                        <div id="dropdownHoraFin" class="time-dropdown absolute left-0 top-full mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-xl max-h-48 overflow-y-auto z-50 hidden py-1">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Precio ($ USD) <span class="text-slate-400 font-normal">(Opcional)</span></label>
                        <input type="number" id="inputPrecio" name="precio" placeholder="Por WhatsApp" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Estado</label>
                        <select id="selectEstado" name="estado" class="w-full bg-slate-50 border-0 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Confirmado">Confirmado</option>
                            <option value="Pendiente">Pendiente</option>
                        </select>
                    </div>
                </div>

                <!-- OPCIÓN EMERGENTE PARA DESCRIPCIÓN / NOTAS -->
                <div>
                    <button type="button" onclick="abrirModalNotas()" class="w-full bg-slate-50 hover:bg-slate-100 border border-slate-200/80 rounded-xl px-4 py-2.5 text-left flex items-center justify-between text-slate-600 transition-all group">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-align-left text-slate-400 group-hover:text-blue-600 transition-colors"></i>
                            <span id="textoBotonNotas" class="text-xs font-semibold text-slate-500 transition-colors">Añadir descripción o notas</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </div>

                <div class="col-span-2 mt-2">
                    <label class="block text-xs font-semibold text-slate-500 mb-2">Color de Identificación</label>
                    <div class="flex items-center gap-3" id="colorPickerContainer">
                        <input type="hidden" name="color" id="inputColor" value="#E0F2FE">
                        
                        <button type="button" onclick="seleccionarColor('#E0F2FE')" class="color-btn w-8 h-8 rounded-full bg-[#E0F2FE] border-2 border-[#0284C7] ring-2 ring-slate-700 scale-110 transition-all" data-color="#E0F2FE" title="Azul Cielo"></button>
                        <button type="button" onclick="seleccionarColor('#DCFCE7')" class="color-btn w-8 h-8 rounded-full bg-[#DCFCE7] border-2 border-[#16A34A] transition-all hover:scale-105" data-color="#DCFCE7" title="Verde Menta"></button>
                        <button type="button" onclick="seleccionarColor('#F3E8FF')" class="color-btn w-8 h-8 rounded-full bg-[#F3E8FF] border-2 border-[#9333EA] transition-all hover:scale-105" data-color="#F3E8FF" title="Púrpura Lavanda"></button>
                        <button type="button" onclick="seleccionarColor('#FEF3C7')" class="color-btn w-8 h-8 rounded-full bg-[#FEF3C7] border-2 border-[#D97706] transition-all hover:scale-105" data-color="#FEF3C7" title="Ámbar Melocotón"></button>
                        <button type="button" onclick="seleccionarColor('#FFE4E6')" class="color-btn w-8 h-8 rounded-full bg-[#FFE4E6] border-2 border-[#E11D48] transition-all hover:scale-105" data-color="#FFE4E6" title="Rosa Pastel"></button>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-500 hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-md shadow-blue-500/20 transition-all">Guardar Cita</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================
         MODAL 3: NOTAS Y DESCRIPCIÓN EMERGENTE EXCLUSIVA
         ============================================================ -->
    <div id="notasModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[60] flex items-center justify-center hidden transition-all">
        <div class="bg-white rounded-3xl p-6 w-full max-w-lg shadow-2xl border border-slate-100 relative">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-align-left text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Notas / Descripción</h3>
                        <p class="text-xs text-slate-400 font-medium">Agrega detalles adicionales sobre esta cita</p>
                    </div>
                </div>
                <button type="button" onclick="cerrarModalNotas()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <textarea id="modalNotasTextarea" rows="6" placeholder="Escribe aquí los detalles del cliente, requisitos especiales o notas para el evento..." class="w-full bg-slate-50 border border-slate-200/80 rounded-2xl p-4 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none resize-none"></textarea>

            <div class="pt-4 flex justify-end gap-3">
                <button type="button" onclick="cerrarModalNotas()" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:bg-slate-100 transition-all">Cancelar</button>
                <button type="button" onclick="guardarNotasModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2.5 px-5 rounded-xl shadow-md transition-all">Guardar Notas</button>
            </div>
        </div>
    </div>

    <!-- Script de FullCalendar e Interacciones -->
    <script>
    var calendar;
    var citaSeleccionada = null;
    var setHoraInicioVal, setHoraFinVal;

    /* ============================================================
       SISTEMA DE SELECCIÓN DE HORA CON PRECISIÓN EXACTA DE MINUTOS
       ============================================================ */
    const TIME_OPTIONS = [];
    for (let h = 0; h < 24; h++) {
        for (let m = 0; m < 60; m += 15) {
            let hh = String(h).padStart(2, '0');
            let mm = String(m).padStart(2, '0');
            let val24 = `${hh}:${mm}`;
            let h12 = h % 12 === 0 ? 12 : h % 12;
            let ampm = h >= 12 ? 'pm' : 'am';
            let text12 = `${h12}:${mm}${ampm}`;
            TIME_OPTIONS.push({ val24, text12 });
        }
    }

    function timeToMins(val24) {
        if (!val24 || typeof val24 !== 'string' || !val24.includes(':')) return 0;
        let parts = val24.split(':');
        let h = parseInt(parts[0], 10) || 0;
        let m = parseInt(parts[1], 10) || 0;
        return h * 60 + m;
    }

    function minsTo24(mins) {
        mins = Math.min(1425, Math.max(0, mins));
        let h = Math.floor(mins / 60);
        let m = mins % 60;
        return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
    }

    function parseTo24(str) {
        if (!str) return '09:00';
        let clean = str.trim().toLowerCase();
        let isPm = clean.includes('pm') || clean.includes('p.m.');
        let isAm = clean.includes('am') || clean.includes('a.m.');
        
        clean = clean.replace(/[^0-9:]/g, '');
        if (!clean) return '09:00';

        let h = 9, m = 0;
        if (clean.includes(':')) {
            let parts = clean.split(':');
            h = parseInt(parts[0], 10) || 0;
            m = parseInt(parts[1], 10) || 0;
        } else {
            if (clean.length <= 2) {
                h = parseInt(clean, 10) || 0;
                m = 0;
            } else if (clean.length === 3) {
                h = parseInt(clean.substring(0, 1), 10) || 0;
                m = parseInt(clean.substring(1, 3), 10) || 0;
            } else if (clean.length >= 4) {
                h = parseInt(clean.substring(0, 2), 10) || 0;
                m = parseInt(clean.substring(2, 4), 10) || 0;
            }
        }

        if (isPm && h < 12) h += 12;
        if (isAm && h === 12) h = 0;

        h = Math.min(23, Math.max(0, h));
        m = Math.min(59, Math.max(0, m));

        let hh = String(h).padStart(2, '0');
        let mm = String(m).padStart(2, '0');
        return `${hh}:${mm}`;
    }

    function formatTo12(val24) {
        if (!val24) return '9:00am';
        let parts = val24.split(':');
        let h = parseInt(parts[0], 10);
        let m = parts[1] || '00';
        if (isNaN(h)) return '9:00am';
        let ampm = h >= 12 ? 'pm' : 'am';
        let h12 = h % 12 === 0 ? 12 : h % 12;
        return `${h12}:${m}${ampm}`;
    }

    function renderDropdownHoraFin() {
        const dropdown = document.getElementById('dropdownHoraFin');
        if (!dropdown) return;

        const startInput = document.getElementById('inputHoraInicio');
        const startMins = startInput ? timeToMins(startInput.value || '09:00') : 540;

        dropdown.innerHTML = '';
        const opcionesValidas = TIME_OPTIONS.filter(opt => timeToMins(opt.val24) > startMins);

        opcionesValidas.forEach(opt => {
            let item = document.createElement('div');
            item.className = 'px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 cursor-pointer flex items-center justify-between transition-colors item-time-option';
            item.dataset.val24 = opt.val24;
            item.dataset.text12 = opt.text12;
            item.textContent = opt.text12;

            item.addEventListener('mousedown', function(e) {
                e.preventDefault();
                if (typeof setHoraFinVal === 'function') setHoraFinVal(opt.val24, opt.text12);
                dropdown.classList.add('hidden');
            });

            dropdown.appendChild(item);
        });
    }

    function setupGoogleStyleTimePicker(inputIdText, inputIdHidden, dropdownId, isHoraFin = false) {
        const inputText = document.getElementById(inputIdText);
        const inputHidden = document.getElementById(inputIdHidden);
        const dropdown = document.getElementById(dropdownId);

        if (!inputText || !inputHidden || !dropdown) return function(){};

        function renderDefaultDropdown() {
            dropdown.innerHTML = '';
            TIME_OPTIONS.forEach(opt => {
                let item = document.createElement('div');
                item.className = 'px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 cursor-pointer flex items-center justify-between transition-colors item-time-option';
                item.dataset.val24 = opt.val24;
                item.dataset.text12 = opt.text12;
                item.textContent = opt.text12;

                item.addEventListener('mousedown', function(e) {
                    e.preventDefault();
                    setVal(opt.val24, opt.text12);
                    dropdown.classList.add('hidden');
                });

                dropdown.appendChild(item);
            });
        }

        if (!isHoraFin) {
            renderDefaultDropdown();
        }

        function setVal(val24, text12 = null) {
            inputHidden.value = val24;
            inputText.value = text12 || formatTo12(val24);

            if (!isHoraFin && typeof setHoraFinVal === 'function') {
                const startMins = timeToMins(val24);
                const finElem = document.getElementById('inputHoraFin');
                const currentEndMins = finElem ? timeToMins(finElem.value) : 0;
                
                if (currentEndMins <= startMins) {
                    const newEndMins = Math.min(1425, startMins + 60);
                    setHoraFinVal(minsTo24(newEndMins));
                }
            }
        }

        function validateAndSetCustom(typedText) {
            let parsed24 = parseTo24(typedText);
            
            if (isHoraFin) {
                const startInput = document.getElementById('inputHoraInicio');
                const startMins = startInput ? timeToMins(startInput.value) : 0;
                let parsedMins = timeToMins(parsed24);
                
                if (parsedMins <= startMins) {
                    parsed24 = minsTo24(Math.min(1425, startMins + 60));
                }
            }
            
            setVal(parsed24);
        }

        function scrollToCurrent() {
            const currentVal = inputHidden.value;
            const items = dropdown.querySelectorAll('.item-time-option');
            items.forEach(item => {
                if (item.dataset.val24 === currentVal) {
                    item.classList.add('bg-blue-50', 'text-blue-600');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('bg-blue-50', 'text-blue-600');
                }
            });
        }

        inputText.addEventListener('input', function() {
            inputHidden.value = parseTo24(inputText.value);
        });

        inputText.addEventListener('focus', function() {
            document.querySelectorAll('.time-dropdown').forEach(d => d.classList.add('hidden'));
            if (isHoraFin) renderDropdownHoraFin();
            dropdown.classList.remove('hidden');
            scrollToCurrent();
        });

        inputText.addEventListener('click', function() {
            if (isHoraFin) renderDropdownHoraFin();
            dropdown.classList.remove('hidden');
            scrollToCurrent();
        });

        inputText.addEventListener('blur', function() {
            validateAndSetCustom(inputText.value);
            setTimeout(() => {
                dropdown.classList.add('hidden');
            }, 150);
        });

        inputText.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                validateAndSetCustom(inputText.value);
                dropdown.classList.add('hidden');
                inputText.blur();
            }
        });

        return setVal;
    }

    function abrirModalNotas() {
        var currentNotas = document.getElementById('inputNotas').value;
        document.getElementById('modalNotasTextarea').value = currentNotas;
        document.getElementById('notasModal').classList.remove('hidden');
        document.getElementById('modalNotasTextarea').focus();
    }

    function cerrarModalNotas() {
        document.getElementById('notasModal').classList.add('hidden');
    }

    function guardarNotasModal() {
        var val = document.getElementById('modalNotasTextarea').value;
        document.getElementById('inputNotas').value = val;
        actualizarBotonNotasUI(val);
        cerrarModalNotas();
    }

    function actualizarBotonNotasUI(val) {
        var btnTexto = document.getElementById('textoBotonNotas');
        if (!btnTexto) return;
        if (val && val.trim() !== '') {
            btnTexto.textContent = " Descripción añadida (Haz clic para editar)";
            btnTexto.classList.add('text-blue-600', 'font-bold');
            btnTexto.classList.remove('text-slate-500');
        } else {
            btnTexto.textContent = "Añadir descripción o notas";
            btnTexto.classList.remove('text-blue-600', 'font-bold');
            btnTexto.classList.add('text-slate-500');
        }
    }

    function obtenerFechaHoy() {
        var today = new Date();
        var year = today.getFullYear();
        var month = String(today.getMonth() + 1).padStart(2, '0');
        var day = String(today.getDate()).padStart(2, '0');
        return year + '-' + month + '-' + day;
    }

    document.addEventListener('DOMContentLoaded', function() {
        setHoraInicioVal = setupGoogleStyleTimePicker('inputHoraInicioText', 'inputHoraInicio', 'dropdownHoraInicio', false);
        setHoraFinVal = setupGoogleStyleTimePicker('inputHoraFinText', 'inputHoraFin', 'dropdownHoraFin', true);

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.relative')) {
                document.querySelectorAll('.time-dropdown').forEach(d => d.classList.add('hidden'));
            }
        });

        var calendarEl = document.getElementById('calendar');
        const hoyStr = obtenerFechaHoy();

        var inputFecha = document.getElementById('inputFecha');
        if (inputFecha) {
            inputFecha.min = hoyStr;
        }

        const urlParams = new URLSearchParams(window.location.search);
        const fechaParam  = urlParams.get('fecha');
        const idParam     = urlParams.get('id');
        const actionParam = urlParams.get('action'); // Detecta si es 'edit'

        let modalAutoAbierto = false;

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialDate: fechaParam ? fechaParam : undefined, 
            initialView: 'dayGridMonth',
            locale: 'es',
            selectable: true,
            selectMirror: true,
            slotDuration: '00:30:00',
            
            slotLabelFormat: {
                hour: 'numeric',
                minute: '2-digit',
                omitZeroMinute: true,
                meridiem: 'short',
                hour12: true
            },

            eventTimeFormat: {
                hour: 'numeric',
                minute: '2-digit',
                meridiem: 'short',
                hour12: true
            },

            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week:  'Semana',
                day:   'Día'
            },
            
            datesSet: function(info) {
                var titleEl = document.querySelector('.fc-toolbar-title');
                if (!titleEl) return;

                var currentDate = calendar.getDate();
                var currentMonth = currentDate.getMonth();
                var currentYear = currentDate.getFullYear();

                var meses = [
                    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ];

                var monthOptions = meses.map((mes, index) => {
                    return `<option value="${index}" ${index === currentMonth ? 'selected' : ''}>${mes}</option>`;
                }).join('');

                var yearOptions = '';
                var startYear = new Date().getFullYear();
                for (var y = startYear; y <= startYear + 5; y++) {
                    yearOptions += `<option value="${y}" ${y === currentYear ? 'selected' : ''}>${y}</option>`;
                }

                titleEl.innerHTML = `
                    <div class="flex items-center gap-1 bg-slate-100/80 hover:bg-slate-200/60 p-1.5 px-3 rounded-2xl transition-all cursor-pointer border border-slate-200/60">
                        <select id="selectMesHeader" class="bg-transparent font-extrabold text-slate-800 text-lg border-0 focus:ring-0 cursor-pointer outline-none capitalize py-0 pl-1 pr-6">
                            ${monthOptions}
                        </select>
                        <span class="text-slate-400 font-bold text-sm">de</span>
                        <select id="selectAnioHeader" class="bg-transparent font-extrabold text-slate-800 text-lg border-0 focus:ring-0 cursor-pointer outline-none py-0 pl-1 pr-6">
                            ${yearOptions}
                        </select>
                    </div>
                `;

                document.getElementById('selectMesHeader').addEventListener('change', function() {
                    var m = parseInt(this.value);
                    var y = parseInt(document.getElementById('selectAnioHeader').value);
                    calendar.gotoDate(new Date(y, m, 1));
                });

                document.getElementById('selectAnioHeader').addEventListener('change', function() {
                    var y = parseInt(this.value);
                    var m = parseInt(document.getElementById('selectMesHeader').value);
                    calendar.gotoDate(new Date(y, m, 1));
                });
            },
            
            events: function(fetchInfo, successCallback, failureCallback) {
                fetch('obtener_citas.php')
                    .then(response => response.json())
                    .then(events => {
                        successCallback(events);

                        if (idParam && !modalAutoAbierto) {
                            var ev = calendar.getEventById(idParam);
                            if (ev) {
                                modalAutoAbierto = true;
                                window.history.replaceState({}, document.title, window.location.pathname);
                                
                                // SI VIENE CON ?action=edit ABRE DIRECTO EL MODAL DE EDICIÓN
                                if (actionParam === 'edit') {
                                    cargarDatosObjetoCita(ev);
                                    editarCitaDesdeDetalle();
                                } else {
                                    mostrarDetalleCita(ev);
                                }
                            }
                        }
                    })
                    .catch(error => failureCallback(error));
            },
            
            select: function(info) {
                var fechaSeleccionada = info.startStr.split('T')[0];

                if (fechaSeleccionada < hoyStr) {
                    alert('⚠️ No puedes agendar citas en fechas pasadas.');
                    calendar.unselect();
                    return;
                }

                resetForm();

                var horaInicio = "09:00";
                var horaFin = "10:00";

                if (info.startStr.includes('T')) {
                    horaInicio = info.startStr.split('T')[1].substring(0, 5);
                    if (info.endStr && info.endStr.includes('T')) {
                        horaFin = info.endStr.split('T')[1].substring(0, 5);
                    }
                }

                openModal(fechaSeleccionada, horaInicio, horaFin);
                calendar.unselect();
            },

            eventClick: function(info) {
                mostrarDetalleCita(info.event);
            }
        });

        calendar.render();

        /* ENVÍO DEL FORMULARIO */
        document.getElementById('formNuevaCita').addEventListener('submit', function(e) {
            e.preventDefault();

            var startText = document.getElementById('inputHoraInicioText').value;
            var endText = document.getElementById('inputHoraFinText').value;
            document.getElementById('inputHoraInicio').value = parseTo24(startText);
            document.getElementById('inputHoraFin').value = parseTo24(endText);

            var fechaSeleccionada = document.getElementById('inputFecha').value;
            if (fechaSeleccionada < hoyStr) {
                alert('⚠️ Seleccionaste una fecha pasada. Por favor, elige la fecha de hoy o posterior.');
                return;
            }

            var formData = new FormData(this);

            fetch('guardar_cita.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    closeModal();
                    resetForm();
                    calendar.refetchEvents();
                } else {
                    alert(data.message);
                }
            });
        });
    });

    function cargarDatosObjetoCita(event) {
        citaSeleccionada = {
            id: event.id,
            cliente: event.extendedProps.cliente,
            servicio: event.extendedProps.servicio,
            ubicacion: event.extendedProps.ubicacion,
            telefono: event.extendedProps.telefono || '',
            correo: event.extendedProps.correo || '',
            fecha: event.extendedProps.fecha,
            hora_inicio: event.extendedProps.hora_inicio || event.extendedProps.hora || '09:00',
            hora_fin: event.extendedProps.hora_fin || '',
            precio: event.extendedProps.precio,
            estado: event.extendedProps.estado,
            color: event.extendedProps.color || '#E0F2FE',
            notas: event.extendedProps.notas || ''
        };
    }

    /* --- VISTA DETALLE DE CITA --- */
    function mostrarDetalleCita(event) {
        cargarDatosObjetoCita(event);

        document.getElementById('viewTitulo').innerText = citaSeleccionada.servicio + " - " + citaSeleccionada.cliente;
        document.getElementById('viewCliente').innerText = citaSeleccionada.cliente;
        document.getElementById('viewServicio').innerText = citaSeleccionada.servicio;
        document.getElementById('viewUbicacion').innerText = citaSeleccionada.ubicacion;

        // BOTONES DE WHATSAPP Y EMAIL
        var btnWa = document.getElementById('btnViewWa');
        var btnEmail = document.getElementById('btnViewEmail');

        if (citaSeleccionada.telefono && citaSeleccionada.telefono.trim() !== '') {
            var numLimpio = citaSeleccionada.telefono.replace(/[^0-9]/g, '');
            var msjWa = encodeURIComponent(`¡Hola ${citaSeleccionada.cliente}! Te escribo de Memories Studio sobre tu cita de ${citaSeleccionada.servicio}.`);
            btnWa.href = `https://wa.me/${numLimpio}?text=${msjWa}`;
            btnWa.classList.remove('opacity-50', 'pointer-events-none');
        } else {
            btnWa.href = '#';
            btnWa.classList.add('opacity-50', 'pointer-events-none');
        }

        if (citaSeleccionada.correo && citaSeleccionada.correo.trim() !== '') {
            var asuntoEmail = encodeURIComponent(`Cita en Memories Studio - ${citaSeleccionada.servicio}`);
            btnEmail.href = `mailto:${citaSeleccionada.correo}?subject=${asuntoEmail}`;
            btnEmail.classList.remove('opacity-50', 'pointer-events-none');
        } else {
            btnEmail.href = '#';
            btnEmail.classList.add('opacity-50', 'pointer-events-none');
        }

        var fechaPartes = citaSeleccionada.fecha.split('-');
        var fechaFormateada = fechaPartes[2] + '/' + fechaPartes[1] + '/' + fechaPartes[0];

        var textoRangoHora = formatTo12(citaSeleccionada.hora_inicio);
        if (citaSeleccionada.hora_fin) {
            textoRangoHora += ' – ' + formatTo12(citaSeleccionada.hora_fin);
        }

        document.getElementById('viewFechaHora').querySelector('span').innerText = fechaFormateada + ' · ' + textoRangoHora;

        if (citaSeleccionada.precio && parseFloat(citaSeleccionada.precio) > 0) {
            document.getElementById('viewPrecio').innerText = '$' + parseFloat(citaSeleccionada.precio).toFixed(2) + ' USD';
        } else {
            document.getElementById('viewPrecio').innerText = 'Cotización por WhatsApp';
        }

        var notasCont = document.getElementById('viewNotasContainer');
        var notasElem = document.getElementById('viewNotas');
        if (citaSeleccionada.notas && citaSeleccionada.notas.trim() !== '') {
            notasElem.innerText = citaSeleccionada.notas;
            notasCont.classList.remove('hidden');
        } else {
            notasCont.classList.add('hidden');
        }

        var badge = document.getElementById('viewEstadoBadge');
        badge.innerText = citaSeleccionada.estado;
        if (citaSeleccionada.estado === 'Confirmado') {
            badge.className = "inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-2 bg-blue-100 text-blue-700";
        } else {
            badge.className = "inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider mb-2 bg-amber-100 text-amber-700";
        }

        document.getElementById('verCitaModal').classList.remove('hidden');
    }

    function cerrarVerModal() {
        document.getElementById('verCitaModal').classList.add('hidden');
    }

    function eliminarCita() {
        if (!citaSeleccionada) return;

        if (confirm('¿Estás seguro de que deseas eliminar la cita de ' + citaSeleccionada.cliente + '?')) {
            var formData = new FormData();
            formData.append('id', citaSeleccionada.id);

            fetch('eliminar_cita.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    cerrarVerModal();
                    calendar.refetchEvents();
                } else {
                    alert(data.message);
                }
            });
        }
    }

    /* --- EDITAR CITA --- */
    function editarCitaDesdeDetalle() {
        if (!citaSeleccionada) return;

        cerrarVerModal();

        document.getElementById('modalFormTitulo').innerText = "Editar Cita";
        document.getElementById('inputId').value = citaSeleccionada.id;
        document.getElementById('inputFecha').value = citaSeleccionada.fecha;
        document.getElementById('inputCliente').value = citaSeleccionada.cliente;
        document.getElementById('inputTelefono').value = citaSeleccionada.telefono || '';
        document.getElementById('inputCorreo').value = citaSeleccionada.correo || '';
        document.getElementById('selectServicio').value = citaSeleccionada.servicio;
        document.getElementById('selectUbicacion').value = citaSeleccionada.ubicacion;
        
        if (typeof setHoraInicioVal === 'function') setHoraInicioVal(citaSeleccionada.hora_inicio);
        if (typeof setHoraFinVal === 'function') setHoraFinVal(citaSeleccionada.hora_fin || citaSeleccionada.hora_inicio);
        
        document.getElementById('inputPrecio').value = citaSeleccionada.precio || '';
        document.getElementById('selectEstado').value = citaSeleccionada.estado;
        document.getElementById('inputNotas').value = citaSeleccionada.notas || '';
        actualizarBotonNotasUI(citaSeleccionada.notas || '');

        var partes = citaSeleccionada.fecha.split('-');
        document.getElementById('textoFechaSeleccionada').innerText = partes[2] + '/' + partes[1] + '/' + partes[0];

        seleccionarColor(citaSeleccionada.color || '#E0F2FE');

        document.getElementById('citaModal').classList.remove('hidden');
    }

    function openModal(fechaStr, horaInicioStr, horaFinStr) {
        if (fechaStr) {
            document.getElementById('inputFecha').value = fechaStr;
            var partes = fechaStr.split('-');
            document.getElementById('textoFechaSeleccionada').innerText = partes[2] + '/' + partes[1] + '/' + partes[0];
        }
        
        if (horaInicioStr && typeof setHoraInicioVal === 'function') {
            setHoraInicioVal(horaInicioStr);
        }

        if (horaFinStr && typeof setHoraFinVal === 'function') {
            setHoraFinVal(horaFinStr);
        }

        document.getElementById('citaModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('citaModal').classList.add('hidden');
        resetForm();
    }

    function resetForm() {
        document.getElementById('formNuevaCita').reset();
        document.getElementById('inputId').value = '';
        document.getElementById('inputTelefono').value = '';
        document.getElementById('inputCorreo').value = '';
        document.getElementById('inputNotas').value = '';
        actualizarBotonNotasUI('');
        if (typeof setHoraInicioVal === 'function') setHoraInicioVal('09:00');
        if (typeof setHoraFinVal === 'function') setHoraFinVal('10:00');
        seleccionarColor('#E0F2FE');
        document.getElementById('modalFormTitulo').innerText = "Agendar Nueva Cita";
    }

    function seleccionarColor(hexColor) {
        document.getElementById('inputColor').value = hexColor;

        document.querySelectorAll('.color-btn').forEach(btn => {
            if (btn.getAttribute('data-color') === hexColor) {
                btn.classList.add('ring-2', 'ring-slate-700', 'scale-110');
            } else {
                btn.classList.remove('ring-2', 'ring-slate-700', 'scale-110');
            }
        });
    }
</script>
</body>
</html>