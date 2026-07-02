<?php
session_start();

// Control de acceso: Si no hay sesión activa, redirige al login
if (!isset($_SESSION['radar_sesion'])) {
    header("Location: index.php");
    exit();
}

// Captura de datos enviados desde el formulario anterior
$dirigido_a      = isset($_POST['dirigido_a']) ? htmlspecialchars($_POST['dirigido_a']) : 'Autoridades Correspondientes';
$remitente        = isset($_POST['remitente']) ? htmlspecialchars($_POST['remitente']) : 'Juventud Socialista';
$fecha_limite     = isset($_POST['fecha_limite']) ? $_POST['fecha_limite'] : '';
$tipo_solicitud   = isset($_POST['tipo_solicitud']) ? $_POST['tipo_solicitud'] : 'Material';
$cuerpo_solicitud = isset($_POST['cuerpo_solicitud']) ? nl2br(htmlspecialchars($_POST['cuerpo_solicitud'])) : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud Oficial - Radar Joven</title>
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
                <span class="text-sm font-black tracking-wider">VISTA PREVIA DE LA SOLICITUD</span>
            </div>
            <div>
                <button onclick="window.print()" class="bg-indigo-700 hover:bg-indigo-600 px-4 py-2 rounded text-xs font-bold transition">
                    IMPRIMIR / GUARDAR PDF
                </button>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto bg-white p-8 md:p-12 shadow-sm border border-gray-200 print-container">

        <div class="text-center mb-6">
            <img src="encabezado.jpeg" class="w-full h-auto max-h-28 object-contain mx-auto mb-3">
        </div>

        <div class="text-center space-y-0.5 border-b pb-4 mb-5 uppercase text-[11px] font-bold text-gray-700 tracking-wide">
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

        <div class="text-sm text-gray-800 space-y-2 mb-8 leading-relaxed">
            <p><strong>CIUDADANO:</strong> <?php echo $dirigido_a; ?></p>
            <p><strong>REMITE:</strong> <?php echo $remitente; ?></p>
            <p><strong>ASUNTO:</strong> Tramitación de Solicitud de Tipo [<?php echo $tipo_solicitud; ?>]</p>
            
            <?php if(!empty($fecha_limite)): ?>
                <p><strong>FECHA DEL EVENTO:</strong> <span class="text-red-600 font-bold"><?php echo date('d/m/Y', strtotime($fecha_limite)); ?></span></p>
            <?php endif; ?>
        </div>

        <div class="text-sm text-gray-800 space-y-2 mb-12 leading-relaxed text-justify">
            <p class="font-bold text-gray-900">Estimado(a) camarada,</p>
            <p>
                Ante todo, reciba un saludo fraterno, revolucionario, socialista y profundamente chavista. 
                Por medio de la presente comunicación generada desde nuestra plataforma tecnológica <strong>Radar Joven</strong>, 
                solicitamos su valioso apoyo con el requerimiento correspondiente a la siguiente especificación:
            </p>
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-300 font-mono text-xs text-gray-900  leading-relaxed my-2">
                <?php echo $cuerpo_solicitud; ?>
            </div>

            <p>
                Sin más a qué hacer referencia, esperando su valioso apoyo y oportuna respuesta en favor del fortalecimiento 
                del desarrollo integral del sector juvenil de nuestro Municipio Peña.
            </p>
        </div>
        <div class="mt-12">
            <p class="text-center text-xs font-bold text-gray-600 uppercase tracking-wider mb-14">¡Chávez Vive, la Patria Sigue!</p>
            <div class="grid grid-cols-3 md:grid-cols-3 gap-12 text-center text-xs text-gray-700">
                <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto w-full">
                    <p class="font-bold uppercase"> <b>Johan Valderrama</b></p>
                    <p class="font-bold uppercase"><b> C.I: 23570360</b></p>
                    <p class="font-bold uppercase"> Coord. de la Juventud Socialista</p>
                    <p class="text-gray-500">Municipio Peña</p>
                </div>
                 <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto w-full">
                    <p class="font-bold uppercase"><b>Alexander Cauro</b></p>
                    <p class="font-bold uppercase"> <b>C.I:30607366</b></p>
                    <p class="font-bold uppercase"> Plan Deportivo Comunal</p>
                    <p class="text-gray-500">Comite Organizador</p>
                </div>
                <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto w-full">
                    <p class="font-bold uppercase">Autorizado por:</p>
                    <p class="font-bold uppercase"><b>Marcoly Liscano</b></p>
                    <p class="font-bold uppercase"><b>C.I: 24544102 </b> </p>
                    <p class="text-gray-500">Comisión de Control de Radar Joven</p>
                </div>
               
            </div>
        </div>

    </main>
</body>
</html>