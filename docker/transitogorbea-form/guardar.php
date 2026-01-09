<?php
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// INICIAR CONEXIÓN
include("conexion.php");
session_start();


function getPost($campo)
{
    return trim(htmlspecialchars($_POST[$campo] ?? ''));
}

// FUNCION CODIFICACION FIRMA
function procesarBase64($base64)
{
    if (empty($base64)) {
        return null;
    }

    if (!preg_match('/^data:image\/(png|jpeg);base64,/', $base64)) {
        throw new Exception("La imagen debe estar en formato PNG o JPEG.");
    }
    $partes = explode(',', $base64);
    return base64_decode(end($partes));
}

// FUNCION CODIFICAR IMAGENES CARNET/LICENCIA
function obtenerBase64DeArchivo($nombre_campo)
{
    if (isset($_FILES[$nombre_campo]) && $_FILES[$nombre_campo]['error'] === UPLOAD_ERR_OK) {

        $archivo_temporal = $_FILES[$nombre_campo]['tmp_name'];
        $tipo_mime = mime_content_type($archivo_temporal);

        if (!in_array($tipo_mime, ['image/jpeg', 'image/png', 'image/gif'])) {
            return '';
        }

        $contenido_binario = file_get_contents($archivo_temporal);
        $base64_data = "data:$tipo_mime;base64," . base64_encode($contenido_binario);

        return $base64_data;
    }
    return '';
}

$conexion->begin_transaction();

try {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    $firmaBin = $_POST['firmaImg'] ?? '';
    if (!preg_match('/^data:image\/(png|jpeg);base64,/', $firmaBin)) {
        throw new Exception("La imagen debe estar en formato PNG o JPEG.");
    }
    $partes = explode(',', $firmaBin);
    $firma = base64_decode(end($partes));

    // === 1.USUARIO ===
    $nombre = getPost('nombre');
    $run = strtoupper(getPost('rut'));
    $correo = getPost("correo");
    $celular = getPost('celular');
    $edad = intval(getPost('edad'));
    $peso = floatval(getPost('peso'));
    $sexo = getPost('sexo');
    $estatura = floatval(getPost('estatura'));
    $fecha = date("Y-m-d H:i:s");
    $acuerdo = getPost("acuerdo_declaracion_salud");


    $celularLimpio = preg_replace("/[^0-9]/", "", $celular);
    if (strlen($celularLimpio) == 8) {
        $celularLimpio = '569' . $celularLimpio;
    }
    $celularFinal = $celularLimpio;

    $stmt = $conexion->prepare("INSERT INTO usuario (nombre, run, correo, celular, edad, peso, sexo, estatura, fecha_registro, acuerdo, firma)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssidsdsss", $nombre, $run, $correo, $celularFinal, $edad, $peso, $sexo, $estatura, $fecha, $acuerdo, $firma);
    $stmt->execute();
    $id_usuario = $stmt->insert_id;
    $stmt->close();

    // === 2.ESTUDIOS/LABORAL ===

    $estudios = getPost("estudios");
    $situacion = getPost("situacion");
    $oficio = getPost("oficio");
    $jornada = getPost("jornada");
    $horario = getPost("horario");

    $stmt = $conexion->prepare("INSERT INTO laboral (id_usuario, estudios, situacion, oficio, jornada, horario)
                                VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $id_usuario, $estudios, $situacion, $oficio, $jornada, $horario);
    $stmt->execute();
    $stmt->close();

    // === 3.LICENCIA ===

    $posee_licencia = getPost('posee_licencia');
    $profesional = getPost('profesional');
    $no_profesional = getPost('no_profesional');
    $especiales = getPost('especiales');
    $antes_fecha = getPost('antes_fecha');

    $stmt = $conexion->prepare("INSERT INTO licencia (id_usuario, posee_licencia, profesional, no_profesional, especiales, antes_fecha)
                                 VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $id_usuario, $posee_licencia, $profesional, $no_profesional, $especiales, $antes_fecha);
    if ($stmt->execute()) {

    } else {
        echo "Error al guardar los datos: (" . $stmt->errno . ") " . $stmt->error;
    }
    $stmt->close();

    // === 4.HÁBITOS ===

    $conduce = getPost('conduce');
    $utiliza_trabajo = getPost('utiliza_trabajo');
    $evaluacion_medica = getPost('evaluacion_medica');
    $conduce_lugar = getPost('conduce_lugar');
    $accidente = getPost('accidente');
    $tenido_accidente = getPost('tenido_accidente');
    if ($accidente === 'No') {
        $tenido_accidente = 'No Aplica';
    }

    $stmt = $conexion->prepare("INSERT INTO habitos (id_usuario, conduce, utiliza_trabajo, evaluacion_medica, conduce_lugar, accidente, tenido_accidente)
                                 VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id_usuario, $conduce, $utiliza_trabajo, $evaluacion_medica, $conduce_lugar, $accidente, $tenido_accidente);
    $stmt->execute();
    $stmt->close();

    // === 5.SALUD ===
    $campos_salud = [
        'valvula_cardiaca',
        'bypass_coronario',
        'implante_marcapasos',
        'cataratas',
        'glaucoma',
        'enfermedad_retina',
        'operacion_ojos',
        'usa_lentes_cerca',
        'usa_lentes_lejos',
        'enfermedad_oidos',
        'mareos_vertigo',
        'usa_audifonos',
        'desmayo_conciencia',
        'epilepsia_convulsiones',
        'perdida_fuerza',
        'esclerosis_multiple',
        'parkinson',
        'tec',
        'perdida_extremidad',
        'dificultad_hablar_escribir',
        'hipertension',
        'diabetes',
        'cansancio_diurno',
        'dificultad_respirar',
        'palpitaciones',
        'dolor_pecho_esfuerzo',
        'enfermedad_renal',
        'olvidos_frecuentes',
        'problemas_psicologicos',
        'trastornos_psiquiatricos',
        'cancer',
        'enfermedad_higado',
        'acv',
        'problemas_dormir',
        'ronquidos',
        'apneas_sueno',
        'enfermedades_corazon',
        'operado',
        'otra_enfermedad',
        'licencia_mas',
        'uso_medicamento',
        'medicamento',
        'cantidad', 
        'motivo'    
    ];

    $valores_salud = [];
    $tipos_base = "";

    foreach ($campos_salud as $campo) {
        $valor = getPost($campo);

        if ($campo === 'cantidad') {
            $valor = empty($valor) ? 0 : $valor;

            $tipos_base .= "i";
        } else {
            $tipos_base .= "s";
        }

        $valores_salud[] = $valor;
    }

    $sql_salud = "INSERT INTO salud (id_usuario, " . implode(", ", $campos_salud) . ")
                  VALUES (?" . str_repeat(", ?", count($campos_salud)) . ")";
    $stmt = $conexion->prepare($sql_salud);

    $types = "i" . $tipos_base;

    array_unshift($valores_salud, $id_usuario);

    $stmt->bind_param($types, ...$valores_salud);
    $stmt->execute();
    $stmt->close();

    // === 6. DROGAS ===
    $nombre_drogas = getPost('nombre_drogas');
    $rut_drogas = getPost('rut_drogas');
    $direccion = getPost('direccion');
    $ciudad = getPost('ciudad');
    $acuerdo_drogas = getPost('acuerdo_declaracion_drogas');

    $stmt = $conexion->prepare("INSERT INTO usuario_drogas (id_usuario, nombre, rut, direccion, ciudad, fecha_registro, acuerdo)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id_usuario, $nombre_drogas, $rut_drogas, $direccion, $ciudad, $fecha, $acuerdo_drogas);
    $stmt->execute();
    $stmt->close();


    // === 7. CARNET ===

    $foto_frente_data = null;
    $foto_reverso_data = null;


    $foto_frente_archivo = obtenerBase64DeArchivo('fotoCarnetFrente');
    $foto_reverso_archivo = obtenerBase64DeArchivo('fotoCarnetReverso');

    if (!empty($foto_frente_archivo) && !empty($foto_reverso_archivo)) {
        $foto_frente_data = $foto_frente_archivo;
        $foto_reverso_data = $foto_reverso_archivo;

    } else {
        $foto_frente_post = $_POST['foto_frente'] ?? null;
        $foto_reverso_post = $_POST['foto_reverso'] ?? null;

        if (!empty($foto_frente_post) && !empty($foto_reverso_post)) {
            $foto_frente_data = $foto_frente_post;
            $foto_reverso_data = $foto_reverso_post;
        }
    }


    if (empty($foto_frente_data) || empty($foto_reverso_data)) {
        throw new Exception("Debe subir o capturar ambas imágenes del carnet antes de guardar. Ningún método proporcionó datos válidos.");
    }

    $imgFrente = procesarBase64($foto_frente_data);
    $imgReverso = procesarBase64($foto_reverso_data);

    $stmt = $conexion->prepare("INSERT INTO usuario_carnet (id_usuario, carnet_frontal, carnet_reverso) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_usuario, $imgFrente, $imgReverso);

    if ($stmt->execute()) {
        // Éxito:
        echo " - ";
    } else {
        // Error:
        echo "Error al ejecutar la consulta: " . $stmt->error;
    }
    $stmt->close();


    // === 8.LICENCIA ===


    $foto_licencia_frente_base64 = null;
    $foto_licencia_reverso_base64 = null;

    if (isset($_POST['foto_frente-licencia']) && !empty($_POST['foto_frente-licencia'])) {
        $foto_frente_raw = $_POST['foto_frente-licencia'];
        $foto_reverso_raw = $_POST['foto_reverso-licencia'];

        $foto_licencia_frente_base64 = $foto_frente_raw;
        $foto_licencia_reverso_base64 = $foto_reverso_raw;
    } elseif (isset($_FILES['fotoLicenciaFrente']) && $_FILES['fotoLicenciaFrente']['error'] === UPLOAD_ERR_OK) {

        $foto_licencia_frente_base64 = obtenerBase64DeArchivo('fotoLicenciaFrente');
        $foto_licencia_reverso_base64 = obtenerBase64DeArchivo('fotoLicenciaReverso');
    }

    $valor_frente = empty($foto_licencia_frente_base64) ? 'No posee' : $foto_licencia_frente_base64;
    $valor_reverso = empty($foto_licencia_reverso_base64) ? 'No posee' : $foto_licencia_reverso_base64;


    $stmt = $conexion->prepare("INSERT INTO usuario_cedula (id_usuario, imagen_frontal, imagen_reverso) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_usuario, $valor_frente, $valor_reverso);

    if ($stmt->execute()) {
        // Éxito
    } else {
        error_log("Error al guardar la licencia: " . $stmt->error);
        echo "Error al ejecutar la consulta: " . $stmt->error;
    }
    $stmt->close();

    // === CORREO DE CONFIRMACIÓN ===

    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';

    try {
        // Configuración del Servidor SMTP
        // Reemplazar con los datos del proveedor de correo (Gmail, Hostinger, cPanel, etc.)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sandovalggizi@gmail.com'; // **ACTUALIZA TU CORREO**
        $mail->Password = 'cuzz jevg mlzz xupu'; // **ACTUALIZA TU CONTRASEÑA DE APP**
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;               // 465 para SMTPS, 587 para STARTTLS


        // Remitente
        $mail->setFrom('sandovalggizi@gmail.com', 'Allan Sandoval');
        $mail->addAddress($correo, $nombre);

        // Opcional: Para enviar una copia al administrador
        // $mail->addAddress('admin@tudominio.cl', 'Administrador'); 

        // Contenido del Correo
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->addEmbeddedImage('logomuni.png', 'logo_cid', 'logomuni.png');
        $mail->Subject = 'Confirmación de Registro y Postulación';

        $mail->Body = '
<html>

<body style="font-family: Arial, Helvetica, sans-serif; line-height: 1.6;">

    <div
        style="border: solid 1px; padding: 40px; max-width: 700px; margin: 0 auto; border-radius: 5px; border-color: darkgray;">

        <img src="cid:logo_cid" alt="municipalidad" style="display: block; width: 100px; height: auto; margin-bottom: 5ch;">

        <h2>Formulario enviado exitosamente.</h2>

        <p>Hola, ' . htmlspecialchars($nombre) . ',</p>

        <p>El proceso de <b>Solicitud de Hora para Licencias de Conducir ha sido completado y enviado con éxito,</b>
            estaremos en contacto con usted.</p>

        <p>Si usted no ha realizado este formulario o tienes alguna consulta, contacta al <a href="tel: 45 2 972122">45 2
                972122</a> o envia un correo a <a
                href="mailto: transito@municipalidadgorbea.cl">transito@municipalidadgorbea.cl</a> del <b>Departamento de Tránsito de Gorbea.</b></p>

        <div style="border-radius: 5px; background-color: aliceblue; padding: 2ch;">
            <p><b>Detalles de la solicitud:</b></p>
            <ul>
                <li><strong>Nombre:</strong> ' . htmlspecialchars($nombre) . '</li>
                <li><strong>Nombre:</strong> ' . htmlspecialchars($run) . '</li>
                <li><strong>Correo de Contacto:</strong> ' . htmlspecialchars($correo) . '</li>
                <li><strong>Celular ingresado:</strong> ' . '+' . htmlspecialchars($celularFinal) . '</li>
                <li><strong>Dirección/Ciudad:</strong> ' . htmlspecialchars($direccion) . ' ' . htmlspecialchars($ciudad) . '</li>
                <li><strong>Fecha de Registro:</strong> ' . date("d/m/Y") . '</li>
            </ul>
            <p>Pronto nos pondremos en contacto contigo para los siguientes pasos.</p>

        </div>

        <p>Atentamente,<br>Equipo Municipal de Gorbea<br>Departamento de Tránsito | Gorbea</p>

    </div>
</body>

</html>
    ';

        $mail->AltBody = 'Hola ' . $nombre . ', tu solicitud ha sido procesada correctamente. Pronto nos pondremos en contacto contigo. Correo: ' . $correo;

        $mail->send();

    } catch (Exception $e) {
        error_log("El mensaje NO pudo ser enviado. Mailer Error: {$mail->ErrorInfo}");
    }

    // ----------------------------------------------------

    $conexion->commit();
    echo "Formulario guardado correctamente";

} catch (Exception $e) {
    $conexion->rollback();
    http_response_code(500);
    die("ERROR GUARDAR: " . $e->getMessage());
}


?>