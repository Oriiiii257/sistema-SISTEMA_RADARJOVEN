<?php
session_start();

// Control de acceso: Si no hay sesión activa, redirige al login
if (!isset($_SESSION['radar_sesion'])) {
    header("Location: index.php");
    exit();
}

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "sistema_radarjoven");
if ($conexion->connect_error) { 
    die("Error de conexión: " . $conexion->connect_error); 
}
$conexion->set_charset("utf8mb4");

// === CONSULTAS ===
// Total de actividades
$res_total = $conexion->query("SELECT COUNT(*) as total FROM actividades");
$total_actividades = $res_total->fetch_assoc()['total'];

// Listado de actividades ordenadas por fecha de la más reciente a la más antigua
$resultado_actividades = $conexion->query("SELECT * FROM actividades ORDER BY fecha_actividad DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informe de Actividades - JPSUV Peña</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; color: black; padding: 0; }
            .print-container { box-shadow: none !important; border: none !important; max-width: 100% !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans min-h-screen pb-12">

    <nav class="bg-black text-white p-4 shadow-md no-print mb-6">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="index.php" class="text-xs bg-pink-500 hover:bg-pink-600 px-3 py-2 rounded font-bold transition">
                    ← VOLVER AL PANEL
                </a>
                <span class="text-sm font-black tracking-wider">VISTA PREVIA DEL INFORME</span>
            </div>
            <div>
                <button onclick="window.print()" class="bg-purple-700 hover:bg-purple-600 px-3 py-2 rounded text-xs font-bold transition">
                    IMPRIMIR / GUARDAR PDF
                </button>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto bg-white p-5 md:p-11 shadow-sm border border-gray-200 print-container">

        <div class="text-center mb-5">
            <img src="encabezado.jpeg"  class="w-full h-auto max-h-28 object-contain mx-auto mb-2">
        <div class="text-center space-y-0.5 border-b pb-3 mb-6 uppercase text-[11px] font-bold text-gray-700 tracking-wide">
            <p>República Bolivariana de Venezuela</p>
            <p>Ministerio del Poder Popular para la Juventud</p>
            <p class="text-red-600 font-black">Juventud del Partido Socialista Unido de Venezuela</p>
            <p class="text-red-600 font-black">Gran Misión Venezuela Joven</p>
            <p class="text-red-600 font-black">Comuna Joven</p>
            <p class="text-gray-500 font-medium">Yaritagua - Yaracuy</p>
        </div>

        <div class="text-right text-xs text-gray-600 mb-8 font-medium">
            <p>Municipio Peña, <?php echo date('d / m / Y'); ?></p>
        </div>

        <div class="text-sm text-gray-800 space-y-2 mb-8 leading-relaxed text-justify">
            <p class="font-bold text-gray-900">Alcalde Bolivariano del Municipio Peña:<u> Giovanny Parra</u></p>
            <p class="font-bold text-gray-900"> Su Despacho</p>
            <p class="font-bold text-gray-900"> Dirección General</p>

            
            <p>
                Reciban un cordial saludo, Revolucionario, Antiimperialista y profundamente Chavista de la <strong>Juventud Socialista del Municipio Peña</strong>. A continuación, 
                se le presentará el listado consolidado de las actividades ejecutadas en nuestro territorio, las cuales han sido 
                registradas formalmente a través del sistema tecnológico <strong>Radar Joven:</strong>
            </p>
        </div>

        <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 mb-6 flex justify-between items-center text-xs">
            <span class="font-bold text-gray-600 uppercase tracking-wider">Estatus actual de gestión:</span>
            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full font-black"><?php echo $total_actividades; ?> Actividades Ejecutadas</span>
        </div>

        <div class="overflow-x-auto mb-12">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 uppercase text-[10px] border-b-2 border-gray-300">
                        <th class="p-3 font-bold w-16">N°</th>
                        <th class="p-3 font-bold">Actividad Ejecutada</th>
                        <th class="p-3 font-bold">Lugar de Actividad</th>
                        <th class="p-3 font-bold text-center w-40">Fecha de Realización</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_actividades && $resultado_actividades->num_rows > 0): ?>
                        <?php $contador = 1; ?>
                        <?php while($act = $resultado_actividades->fetch_assoc()): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="p-3 font-mono text-gray-500 font-bold"><?php echo $contador++; ?></td>
                                <td class="p-3 font-bold text-gray-900 uppercase tracking-tight text-[11px]"><?php echo htmlspecialchars($act['nombre_actividad']); ?></td>
                                <td class="p-3 font-bold text-gray-900 uppercase tracking-tight text-[11px]"><?php echo htmlspecialchars($act['lugar_actividad']); ?></td>
                                <td class="p-3 text-gray-600 text-center font-medium"><?php echo date('d/m/Y', strtotime($act['fecha_actividad'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="p-6 text-center text-gray-400 italic">No se encuentran actividades registradas hasta la fecha.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-20">
            <p class="text-center text-xs font-bold text-gray-600 uppercase tracking-wider mb-14">¡Chávez Vive, la Patria Sigue!</p>
            
            
            <div class="grid grid-cols-2 md:grid-cols-2 gap-12 text-center text-xs text-gray-700">
                <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto w-full">
                    <p class="font-bold uppercase"> Johan Valderrama</p>
                    <p class="font-bold uppercase"> C.I: 23570360</p>
                    <p class="font-bold uppercase"> Coord. de la Juventud Socialista</p>
                    <p class="text-gray-500">Municipio Peña</p>
                </div>
                <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto w-full">
                    <p class="font-bold uppercase">Elaborado por:</p>
                    <p class="font-bold uppercase"> Oriana Rivero</p>
                    <p class="text-gray-500">Com. Formación</p>
                </div>
            </div>
        </div>

    </main>
</body>
</html>