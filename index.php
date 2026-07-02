<?php

session_start();



$mensaje_login = "";

$mensaje_persona = "";

$mensaje_actividad = "";



// ==================== LÓGICA DE CONTROL DE ACCESO ====================

if (isset($_POST['ingresar'])) {

    $usuario = $_POST['usuario'];

    $password = $_POST['password'];

    if ($usuario === "jpsuvyaritagua" && $password === "1234") {

        $_SESSION['radar_sesion'] = true;

    } else {

        $mensaje_login = "<p class='text-red-500 text-xs font-bold mb-4 text-center'>Usuario o contraseña incorrectos.</p>";

    }

}



if (isset($_GET['salir'])) {

    session_destroy();

    header("Location: index.php");

    exit();

}



// ==================== CONEXIÓN Y DATOS ====================

$resultado_personas = null;

$resultado_actividades = null;




if (isset($_SESSION['radar_sesion'])) {
    $conexion = new mysqli("localhost", "root", "", "sistema_radarjoven");
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

   

    // Configurar caracteres correctos (acentos, Ñ, etc.)
    $conexion->set_charset("utf8mb4");
    // Procesar Registro Persona
    if (isset($_POST['reg_persona'])) {
        $cedula = $conexion->real_escape_string($_POST['cedula']);
        $nombre = $conexion->real_escape_string($_POST['nombre']);
        $apellido = $conexion->real_escape_string($_POST['apellido']);
        $telefono = $conexion->real_escape_string($_POST['telefono']);
        $edad = intval($_POST['edad']);
        $correo = $conexion->real_escape_string($_POST['correo']);
        $comuna = $conexion->real_escape_string($_POST['comuna']);
        $comunidad = $conexion->real_escape_string($_POST['comunidad']);
        $direccion = $conexion->real_escape_string($_POST['direccion']);
        $movimiento = $conexion->real_escape_string($_POST['movimiento']);



        $sql = "INSERT INTO personas (cedula, nombre, apellido, telefono, edad, correo, comuna, comunidad, direccion, movimiento)
                VALUES ('$cedula', '$nombre', '$apellido', '$telefono', $edad, '$correo', '$comuna', '$comunidad', '$direccion', '$movimiento')";
       

        if ($conexion->query($sql)) {

            $_SESSION['msg_persona'] = "<div class='bg-green-100 text-green-700 p-2 rounded text-xs mb-3'>¡Registrado con éxito!</div>";

        } else {

            $_SESSION['msg_persona'] = "<div class='bg-red-100 text-red-700 p-2 rounded text-xs mb-3'>Error o Cédula duplicada.</div>";

        }

        header("Location: index.php");

        exit();

    }

   

    // Procesar Registro Actividad

    if (isset($_POST['reg_actividad'])) {
        $nom_act = $conexion->real_escape_string($_POST['nombre_actividad']);
        $lug_act = $conexion->real_escape_string($_POST['lugar_actividad']);
        $fec_act = $_POST['fecha_actividad'];


        $sql_act = "INSERT INTO actividades (nombre_actividad, lugar_actividad, fecha_actividad) VALUES ('$nom_act', '$lug_act', '$fec_act')";

       

        if ($conexion->query($sql_act)) {
            $_SESSION['msg_actividad'] = "<div class='bg-green-100 text-green-700 p-2 rounded text-xs mb-3'>Actividad guardada con éxito.</div>";
        } else {
            $_SESSION['msg_actividad'] = "<div class='bg-red-100 text-red-700 p-2 rounded text-xs mb-3'>Error al guardar actividad.</div>";
        }
        
        header("Location: index.php");

        exit();

    }



    // --- Recuperar mensajes de la sesión si existen ---

    if (isset($_SESSION['msg_persona'])) {

        $mensaje_persona = $_SESSION['msg_persona'];

        unset($_SESSION['msg_persona']);

    }

    if (isset($_SESSION['msg_actividad'])) {

        $mensaje_actividad = $_SESSION['msg_actividad'];

        unset($_SESSION['msg_actividad']);

    }



    // === CONSULTAS PARA CARGAR LOS DATOS EN LAS TABLAS ===

    $resultado_personas = $conexion->query("SELECT * FROM personas ORDER BY cedula DESC");

    $resultado_actividades = $conexion->query("SELECT * FROM actividades ORDER BY id DESC");

}

?>



<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Radar Joven - Sistema de Gestión</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        @media print {

            .no-print { display: none !important; }

            .print-only { display: block !important; }

            body { background: white; }

        }

        .dropdown:hover .dropdown-menu { display: block; }

    </style>

</head>

<body class="bg-gray-100 font-sans min-h-screen relative">



    <?php if (!isset($_SESSION['radar_sesion'])): ?>

        <div class="flex items-center justify-center min-h-screen px-3 bg-cover bg-center" style="background-image: url('fondo.jpg'); background-size: 20% 90%;">

            <div class="bg-blue-200 bg-opacity-95 p-5 rounded-xl shadow-lg w-full max-w-md border border-gray-300">

                <h2 class="text-3xl font-extrabold text-center tracking-tight mb-4">RADAR JOVEN</h2>

                <?php echo $mensaje_login; ?>

                <form action="" method="POST" class="space-y-4">

                    <input type="text" name="usuario" class="w-full px-3 py-2 border rounded-lg" required placeholder="Usuario">

                    <input type="password" name="password" class="w-full px-3 py-2 border rounded-lg" required placeholder="Contraseña">

                    <button type="submit" name="ingresar" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-bold transition">INGRESAR</button>

                </form>

            </div>

        </div>

    <?php else: ?>

        <div class="fixed top-20 right-2 z-50 no-print">

            <img src="fondo.jpg" alt="Logo GMVJ" class="h-20 w-auto opacity-80">

        </div>



        <!-- Navbar  -->

   

        <nav class="bg-black text-white p-4 shadow-md sticky top-0 z-40 no-print">

           

            <div class="max-w-7xl mx-auto flex justify-between items-center">

                <div class="flex items-center space-x-6">

                   

                    <span class="text-2xl font-black tracking-wider">RADAR JOVEN</span>

                    <div class="relative dropdown">

                        <button class="bg-gray-900 hover:bg-gray-800 px-3 py-2 rounded text-xs font-bold uppercase tracking-wider transition">

                    Menú Opciones ▼

                </button>

                        <div class="dropdown-menu absolute left-0 hidden bg-white text-gray-800 mt-1 shadow-xl rounded-lg w-56 overflow-hidden">

                            <a href="#modulo-solicitud" class="block px-4 py-3 hover:bg-indigo-50 bg-indigo-50/50 border-b text-xs font-bold text-indigo-700">CREAR SOLICITUD</a>

                           

                        </div>

                    </div>

                </div>

                <div class="flex space-x-2">

                    <a href="reporte_actividades.php" class="bg-yellow-500 hover:bg-yellow-400 px-4 py-2 rounded text-xs font-bold transition text-white">VER INFORME ACT.</a>

                    <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-400 px-4 py-2 rounded text-xs font-bold transition text-white">DESCARGAR PDF</button>

                    <a href="index.php?salir=true" class="bg-red-600 text-white-600 hover:bg-red-400 px-4 py-2 rounded text-xs font-bold transition">SALIR</a>

                </div>

            </div>

            </div>

        </nav>

       



        <!-- Contenedor Principal -->

        <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

           

            <!-- Registro de Jóvenes -->

            <div id="seccion-personas" class="bg-white p-6 rounded-xl shadow-sm border no-print h-fit">

                <h3 class="text-blue-700 font-bold uppercase mb-4 border-b pb-2">Registro de Jóvenes</h3>

                <?php echo $mensaje_persona; ?>

                <form action="" method="POST" class="space-y-3">

                    <div class="grid grid-cols-2 gap-2">

                        <input type="text" name="cedula" placeholder="Cédula" class="p-2 border rounded text-sm w-full" required>

                        <input type="number" name="edad" placeholder="Edad" class="p-2 border rounded text-sm w-full" required>

                    </div>

                    <input type="text" name="nombre" placeholder="Nombres" class="p-2 border rounded text-sm w-full" required>

                    <input type="text" name="apellido" placeholder="Apellidos" class="p-2 border rounded text-sm w-full" required>

                    <input type="text" name="telefono" placeholder="Teléfono" class="p-2 border rounded text-sm w-full" required>

                    <input type="email" name="correo" placeholder="Correo" class="p-2 border rounded text-sm w-full" required>

                    <input type="text" name="comuna" placeholder="Comuna" class="p-2 border rounded text-sm w-full" required>

                    <input type="text" name="comunidad" placeholder="Comunidad" class="p-2 border rounded text-sm w-full" required>

                    <textarea name="direccion" placeholder="Dirección" class="p-2 border rounded text-sm w-full" required></textarea>

                    <select name="movimiento" class="p-2 border rounded text-sm w-full bg-white">

                        <option>Gran Misión Venezuela Joven</option>

                        <option>Equipo Político Municipal</option>

                        <option>Equipo Político Parroquial</option>

                        <option>Equipo Político Comunal</option>

                        <option>Comunidad</option>

                        <option>Otros</option>

                    </select>

                    <button type="submit" name="reg_persona" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded font-bold uppercase text-xs transition">Guardar</button>

                </form>

            </div>



            <div class="lg:col-span-2 space-y-5">

               

                <!-- Registro de Actividades -->

                <div id="seccion-actividades" class="bg-white p-7 rounded-xl shadow-sm border no-print">

                    <h3 class="text-purple-700 font-bold uppercase mb-4 border-b pb-2">Registro de Actividades</h3>

                    <?php echo $mensaje_actividad; ?>

                    <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3">

                        <input type="text" name="nombre_actividad" placeholder="Nombre de Actividad" class="p-2 border rounded text-sm shadow-sm" required>

                        <input type="text" name="lugar_actividad" placeholder="Lugar de Actividad" class="p-2 border rounded text-sm shadow-sm" required>

                        <input type="date" name="fecha_actividad" class="p-2 border rounded text-sm shadow-sm" required>

                        <button type="submit" name="reg_actividad" class="bg-purple-600 hover:bg-purple-700 text-white rounded font-bold text-xs uppercase transition py-2 md:py-0">Cargar</button>

                    </form>

                </div>



                <!-- Historial de Actividades -->

                <div id="tabla-actividades" class="bg-white p-6 rounded-xl shadow-sm border">

                    <h3 class="font-bold uppercase text-gray-700 mb-4">Historial de Actividades</h3>

                    <div class="overflow-x-auto">

                        <table class="w-full text-left text-[11px] border-collapse border">

                            <thead>

                                <tr class="bg-purple-200 uppercase border-b">

                                    <th class="p-2 border">ID</th>

                                    <th class="p-2 border">Nombre de la Actividad</th>

                                    <th class="p-2 border">Lugar de Actividad</th>

                                    <th class="p-2 border">Fecha de Realización</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php if ($resultado_actividades && $resultado_actividades->num_rows > 0): ?>

                                    <?php while($act = $resultado_actividades->fetch_assoc()): ?>

                                    <tr class="border-b hover:bg-gray-50">

                                        <td class="p-2 font-bold text-gray-500"><?php echo $act['id']; ?></td>

                                        <td class="p-2 font-medium text-purple-900"><?php echo htmlspecialchars($act['nombre_actividad']); ?></td>

                                        <td class="p-2 font-medium text-purple-900"><?php echo htmlspecialchars($act['lugar_actividad']); ?></td>

                                        <td class="p-2 text-gray-600"><?php echo date('d/m/Y', strtotime($act['fecha_actividad'])); ?></td>

                                    </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr><td colspan="4" class="p-4 text-center text-gray-500">No se han registrado actividades aún.</td></tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

               

                <!-- Listado Radar Joven -->

                <div id="seccion-tabla" class="bg-white p-6 rounded-xl shadow-sm border">

                    <div class="flex justify-between items-center mb-4">

                        <h3 class="font-bold uppercase text-gray-700">Listado Radar Joven</h3>

                        <span class="print-only hidden font-bold text-xs">Reporte Generado: <?php echo date('d/m/Y'); ?></span>

                    </div>



                    <div class="overflow-x-auto">

                        <table class="w-full text-left text-[10px] border-collapse border">

                            <thead>

                                <tr class="bg-purple-200 uppercase border-b">

                                    <th class="p-2 border">Cédula</th>

                                    <th class="p-2 border">Nombre</th>

                                    <th class="p-2 border">Contacto</th>

                                    <th class="p-2 border">Ubicación</th>

                                    <th class="p-2 border">Organización</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php if ($resultado_personas && $resultado_personas->num_rows > 0): ?>

                                    <?php while($row = $resultado_personas->fetch_assoc()): ?>

                                    <tr class="border-b hover:bg-gray-50">

                                        <td class="p-2 font-bold"><?php echo htmlspecialchars($row['cedula']); ?></td>

                                        <td class="p-2"><?php echo htmlspecialchars($row['nombre'] . " " . $row['apellido']); ?></td>

                                        <td class="p-2"><?php echo htmlspecialchars($row['telefono']); ?></td>

                                        <td class="p-2"><?php echo htmlspecialchars($row['comunidad']); ?></td>

                                        <td class="p-2"><span class="bg-blue-100 text-blue-800 px-1.5 py-0.5 rounded text-[9px] font-semibold uppercase"><?php echo htmlspecialchars($row['movimiento']); ?></span></td>

                                    </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr><td colspan="5" class="p-4 text-center text-gray-500">Sin registros de jóvenes actualmente.</td></tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>



            </div>

        </div>



<!-- VENTANA EMERGENTE (MODAL) PARA GENERAR SOLICITUDES -->

<div id="modulo-solicitud" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden target:flex items-center justify-center p-4 no-print">

   

    <!-- Tarjeta del Formulario -->

    <div class="bg-white p-7 rounded-xl shadow-2xl border max-w-2xl w-full relative">

       

        <!-- Botón de esquina para cerrar el formulario -->

        <a href="#" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-lg font-bold">✕</a>



        <h3 class="text-indigo-700 font-bold uppercase mb-4 border-b pb-2 flex items-center gap-2">

            <span>📝</span> Generar Nueva Solicitud Oficial

        </h3>

       

        <form action="solicitud_actividades.php" method="POST" target="_blank" class="space-y-4">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>

                    <label class="block text-xs font-bold uppercase text-gray-600 mb-1">¿A quién va dirigido?</label>

                    <input type="text" name="dirigido_a" placeholder="Ej: Camarada Gobernador Julio León Heredia" class="p-2 border rounded text-sm w-full shadow-sm" required>

                </div>

                <div>

                    <label class="block text-xs font-bold uppercase text-gray-600 mb-1">¿De quién va dirigido?</label>

                    <input type="text" name="remitente" placeholder="Ej: Juventud Socialista de Peña / Comuna Joven" class="p-2 border rounded text-sm w-full shadow-sm" required>

                </div>

            </div>



            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>

                    <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Fecha Requerida (Opcional - Materiales)</label>

                    <input type="date" name="fecha_limite" class="p-2 border rounded text-sm w-full shadow-sm">

                </div>

                <div>

                    <label class="block text-xs font-bold uppercase text-gray-600 mb-1">¿Qué tipo de solicitud es?</label>

                    <select name="tipo_solicitud" class="p-2 border rounded text-sm w-full bg-white shadow-sm">

                        <option value="Material">Solicitud de Apoyo Material / Logístico</option>

                        <option value="Institucional">Requerimiento Institucional / Permisología</option>

                        <option value="Espacio">Uso de Espacios / Infraestructura</option>

                    </select>

                </div>

            </div>



            <div>

                <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Especificación Detallada de lo que se Solicita</label>

                <textarea name="cuerpo_solicitud" rows="5" placeholder="Escriba de forma clara y detallada el requerimiento, cantidades (si aplica) y la justificación política o social del evento/actividad..." class="p-2 border rounded text-sm w-full shadow-sm" required></textarea>

            </div>



            <div class="flex justify-end space-x-2 pt-2">

               

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase px-6 py-2.5 rounded-lg shadow transition">

                    ⚙️ PROCESAR DOCUMENTO

                </button>

            </div>

        </form>

    </div>

</div>



<!-- AQUÍ TERMINA TU ARCHIVO INDEX -->



    <?php endif; ?>


</body>

</html> 

