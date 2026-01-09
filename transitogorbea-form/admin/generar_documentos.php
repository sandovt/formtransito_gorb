<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();

require_once('fpdf/fpdf.php');
require_once('fpdi/src/autoload.php');

use setasign\Fpdi\Fpdi;

include("../conexion.php");

function procesar_datos_imagen($data)
{
    if (empty($data)) {
        return false;
    }
    if (preg_match('/^data:([a-zA-Z]+\/[a-zA-Z0-9\-\.]+);base64,(.*)$/', $data, $matches)) {
        $mimeType = $matches[1];
        $dataPura = $matches[2];
        $imageData = base64_decode($dataPura);

        if (strpos($mimeType, 'jpeg') !== false || strpos($mimeType, 'jpg') !== false) {
            $extension = 'jpg';
        } elseif (strpos($mimeType, 'png') !== false) {
            $extension = 'png';
        } elseif (strpos($mimeType, 'gif') !== false) {
            $extension = 'gif';
        } else {
            return false;
        }

    } elseif (strpos($data, "\xFF\xD8") === 0) {
        $imageData = $data;
        $extension = 'jpg';
    } elseif (strpos($data, "\x89PNG") === 0) {
        $imageData = $data;
        $extension = 'png';
    } else {
        return false;
    }

    return ['data' => $imageData, 'ext' => $extension];
}


function insertar_imagen_pdf($pdf, $datos_imagen, $x, $y, $w, $h, $descripcion, $skip_error_cell = false)
{
    if ($datos_imagen === false) {
        if (!$skip_error_cell) {
            $pdf->SetXY($x, $y);
            $pdf->Cell(0, 5, 'El usuario no posee: ' . $descripcion, 0, 1);
        }
        return;
    }

    $tempFile = tempnam(sys_get_temp_dir(), 'img_') . '.' . $datos_imagen['ext'];
    file_put_contents($tempFile, $datos_imagen['data']);

    if (getimagesize($tempFile)) {
        $pdf->Image($tempFile, $x, $y, $w, $h);
    } elseif (!$skip_error_cell) {
        $pdf->SetXY($x, $y);
        $pdf->Cell(0, 5, 'ERROR: Imagen de ' . $descripcion . ' corrupta o inválida.', 0, 1);
    }

    unlink($tempFile);
}


if (!isset($_GET["id"])) {
    echo "ID de usuario no proporcionado";
    exit;
}
$id = intval($_GET["id"]);
$res = $conexion->query("SELECT * FROM usuario WHERE id_usuario = $id");
$u = $res->fetch_assoc();
if (!$u) {
    echo "Usuario no encontrado";
    exit;
}

$resCedula = $conexion->query("SELECT imagen_frontal, imagen_reverso FROM usuario_cedula WHERE id_usuario = $id");
$cedula = $resCedula->fetch_assoc();

$resCarnet = $conexion->query("SELECT carnet_frontal, carnet_reverso FROM usuario_carnet WHERE id_usuario = $id");
$carnet = $resCarnet->fetch_assoc();

// INICIAR PDF
$pdf = new FPDI();
$pdf->setSourceFile('documentos_adjuntos.pdf');

$template1 = $pdf->importPage(1);
$size = $pdf->getTemplateSize($template1);
$pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
$pdf->useTemplate($template1);
$pdf->SetFont('Helvetica', '', 11);


$pdf->SetY(80);

if ($carnet) {
    // Frente del Carnet
    $datos_frente_carnet = procesar_datos_imagen($carnet['carnet_frontal'] ?? null);
    insertar_imagen_pdf($pdf, $datos_frente_carnet, 30, 50, 150, 90, 'Carnet Frontal');

    // Reverso del Carnet
    $datos_reverso_carnet = procesar_datos_imagen($carnet['carnet_reverso'] ?? null);
    insertar_imagen_pdf($pdf, $datos_reverso_carnet, 30, 150, 150, 90, 'Carnet Reverso');
} else {
    $pdf->Cell(0, 5, 'No se encontraron datos de Carnet.', 0, 1);
}


// Página dos
$template2 = $pdf->importPage(2);
$size2 = $pdf->getTemplateSize($template2);

$pdf->AddPage($size2['orientation'], [$size2['width'], $size2['height']]);
$pdf->useTemplate($template2);

if ($cedula) {
    // Frente del Licencia
    $datos_frente_licencia = procesar_datos_imagen($cedula['imagen_frontal'] ?? null);
    insertar_imagen_pdf($pdf, $datos_frente_licencia, 30, 50, 150, 90, 'Licencia Frontal');

    // Reverso del Licencia
    $datos_reverso_licencia = procesar_datos_imagen($cedula['imagen_reverso'] ?? null);
    insertar_imagen_pdf($pdf, $datos_reverso_licencia, 30, 150, 150, 90, 'Licencia Reverso');
} else {
    $pdf->Cell(0, 5, 'No se encontraron datos de Licencia.', 0, 1);
}




ob_clean();
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=formulario_$id.pdf");

$base_archivo_salud = "documentos_adjuntos";
$nombre_usuario = $u["nombre"];
$fecha_archivo = $u["fecha_registro"];

$nombre_archivo_salud = $base_archivo_salud . "_" . $nombre_usuario . "_" . $fecha_archivo . ".pdf";

$pdf->Output($nombre_archivo_salud, "I");
exit;
?>