<?php
require_once('fpdf/fpdf.php');
require_once('fpdi/src/autoload.php');
use setasign\Fpdi\Fpdi;

include("../conexion.php");

// Comprobación de ID
if (!isset($_GET['id'])) {
    die("ID de usuario no especificado.");
}
$id = intval($_GET['id']);

// Inicialización de la clase Fpdi
$pdf = new Fpdi();


// Consultar Cedula de Conducir
$resCedula = $conexion->query("SELECT imagen_frontal, imagen_reverso FROM usuario_cedula WHERE id_usuario = $id");
$cedula = $resCedula->fetch_assoc();


// Consultar datos del usuario
$resUsuario = $conexion->query("SELECT * FROM usuario WHERE id_usuario = $id");
$u = $resUsuario->fetch_assoc();
if (!$u) {
    die("Usuario no encontrado.");
}

// Consultar datos de drogas
$resDrogas = $conexion->query("SELECT * FROM usuario_drogas WHERE id_usuario = $id");
$drogas = $resDrogas->fetch_assoc();
if (!$drogas) {
    die("Datos de Drogas no encontrados.");
}

$pdf->setSourceFile('formulario_declaracion.pdf');

// Página base
$template1 = $pdf->importPage(1);
$size = $pdf->getTemplateSize($template1);
$pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
$pdf->useTemplate($template1);
$pdf->SetFont('Times', 'I', 12);


$pdf->SetXY(60, 35.5);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $drogas["nombre"]));

$pdf->SetXY(60, 43.5);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $drogas["rut"]));

$pdf->SetXY(60, 51.5);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $drogas["direccion"]));

$pdf->SetXY(60, 59.5);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $drogas["ciudad"]));

$pdf->SetXY(44, 173);
$fechaCompleta = $u["fecha_registro"];
$soloFecha = date('d-m-Y', strtotime($fechaCompleta));
$pdf->Write(11, $soloFecha);





if (!empty($u["firma"])) {
    $imageData = $u["firma"];
    $tempFile = tempnam(sys_get_temp_dir(), 'firma_') . '.png';
    file_put_contents($tempFile, $imageData);

    if (!getimagesize($tempFile)) {
        unlink($tempFile);
        die("Firma inválida.");
    }

    $pdf->Image($tempFile, 149, 147, 44, 24);
    unlink($tempFile);
}

ob_clean();




header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=declaracion_$id.pdf");

$base_archivo_declaracion = "declaraciones";
$nombre_usuario = $drogas["nombre"];
$fecha_archivo = $u["fecha_registro"];

$nombre_archivo_declaracion = $base_archivo_declaracion . "_" . $nombre_usuario . "_" . $fecha_archivo . ".pdf";

$pdf->Output($nombre_archivo_declaracion, 'I');
exit;
?>