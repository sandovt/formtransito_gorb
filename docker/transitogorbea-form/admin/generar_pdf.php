<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();

require_once('fpdf/fpdf.php');
require_once('fpdi/src/autoload.php');

use setasign\Fpdi\Fpdi;

include("../conexion.php");

//Obtener usuario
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

// Consultar datos de licencia
$resLicencia = $conexion->query("SELECT * FROM licencia WHERE id_usuario = $id");
$lic = $resLicencia->fetch_assoc();
if (!$lic) {
    echo "Licencia no encontrado";
    exit;
}

$resCedula = $conexion->query("SELECT imagen_frontal, imagen_reverso FROM usuario_cedula WHERE id_usuario = $id");
$cedula = $resCedula->fetch_assoc();

// Consultar datos de laboral
$resLaboral = $conexion->query("SELECT * FROM laboral WHERE id_usuario = $id");
$laboral = $resLaboral->fetch_assoc();
if (!$laboral) {
    echo "Datos laborales no encontrados";
    exit;
}

// Consultar datos de salud
$resSalud = $conexion->query("SELECT * FROM salud WHERE id_usuario = $id");
$sal = $resSalud->fetch_assoc();
if (!$sal) {
    echo "Salud no encontrada";
    exit;
}

// Consultar datos de hábitos
$resHabitos = $conexion->query("SELECT * FROM habitos WHERE id_usuario = $id");
$hab = $resHabitos->fetch_assoc();
if (!$hab) {
    echo "Hábitos no encontrados";
    exit;
}
function ajustarTexto($pdf, $texto, $x, $y, $maxWidth, $fontSizeBase = 12, $fontName = 'Times', $minFontSize = 7)
{
    $pdf->SetFont($fontName, 'I', $fontSizeBase);
    $texto = iconv('UTF-8', 'windows-1252//IGNORE', $texto);

    $width = $pdf->GetStringWidth($texto);

    if ($width > $maxWidth) {
        $nuevoTamaño = max($minFontSize, $fontSizeBase * ($maxWidth / $width));
        $pdf->SetFont($fontName, 'I', $nuevoTamaño);
    }

    $pdf->SetXY($x, $y);
    $pdf->Write(8, $texto);
    $pdf->SetFont($fontName, 'I', $fontSizeBase);
}



// Crear FPDI
$pdf = new FPDI();
// Importar la plantilla PDF
$pdf->setSourceFile('formulario-salud.pdf');

// Importar primera página
$template1 = $pdf->importPage(1);
$size = $pdf->getTemplateSize($template1);
$pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
$pdf->useTemplate($template1);
$pdf->SetFont('Helvetica', '', 11);

ajustarTexto($pdf, $u["nombre"], 40, 86.5, 70);

$pdf->SetXY(145, 86.5);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["run"]));


// Firma
if (!empty($u["firma"])) {
    $imageData = $u["firma"];

    $tempFile = tempnam(sys_get_temp_dir(), 'firma_') . '.png';
    file_put_contents($tempFile, $imageData);

    if (!getimagesize($tempFile)) {
        unlink($tempFile);
        throw new Exception("La firma guardada no es una imagen válida");
    }

    $pdf->Image($tempFile, 89, 123, 44, 16); // X, Y, Ancho, Alto

    unlink($tempFile);
}


//Fecha
$pdf->SetXY(163, 144.7);
$fechaCompleta = $u["fecha_registro"];
$soloFecha = date('d-m-Y', strtotime($fechaCompleta));
$pdf->Write(8, $soloFecha);


//Campos de datos personales
//Nombre
ajustarTexto($pdf, $u["nombre"], 40, 168, 104);

//Correo
$pdf->SetXY(82, 178);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["correo"]));

//Celular
$pdf->SetXY(36, 178);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["celular"]));

//Edad
$pdf->SetXY(150, 172);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["edad"]));

//Sexo
$pdf->SetXY(170, 171);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["sexo"]));

//Peso
$pdf->SetXY(150, 182);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["peso"]));

//Estatura
$pdf->SetXY(177, 182);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["estatura"]));

// Campos de datos de licencia conductor
function marcarX($pdf, $x, $y)
{
    $pdf->SetFont('Helvetica', 'B', 12);
    $pdf->SetXY($x, $y);
    $pdf->Cell(5, 5, 'X', 0, 0, 'C');
}

$posee = strtolower(trim($lic["posee_licencia"]));

if ($posee == "si" || $posee == "sí") {

    // PROFESIONAL
    $profesional = strtoupper(trim($lic["profesional"]));
    $coordenadas_profesional = [
        "A-1" => [67, 197],
        "A-2" => [67, 204.5],
        "A-3" => [67, 211.5],
        "A-4" => [67, 219],
        "A-5" => [67, 227],
    ];
    if (!empty($profesional)) {
        $profesional_array = explode(",", $profesional);
        foreach ($profesional_array as $p) {
            $p = strtoupper(trim($p));
            if (isset($coordenadas_profesional[$p])) {
                list($x, $y) = $coordenadas_profesional[$p];
                marcarX($pdf, $x, $y);
            }
        }
    }

    // NO PROFESIONAL
    $no_profesional = strtoupper(trim($lic["no_profesional"]));
    $coordenadas_no_profesional = [
        "B" => [99, 197],
        "C" => [99, 204.5],
    ];
    if (!empty($no_profesional)) {
        $no_profesional_array = explode(",", $no_profesional);
        foreach ($no_profesional_array as $np) {
            $np = strtoupper(trim($np));
            if (isset($coordenadas_no_profesional[$np])) {
                list($x, $y) = $coordenadas_no_profesional[$np];
                marcarX($pdf, $x, $y);
            }
        }
    }

    // ESPECIALES 
    $especiales = strtoupper(trim($lic["especiales"]));
    $coordenadas_especiales = [
        "D" => [134, 197],
        "E" => [134, 204.5],
        "F" => [134, 211.5],
    ];
    if (!empty($especiales)) {
        $especiales_array = explode(",", $especiales);
        foreach ($especiales_array as $esp) {
            $esp = strtoupper(trim($esp));
            if (isset($coordenadas_especiales[$esp])) {
                list($x, $y) = $coordenadas_especiales[$esp];
                marcarX($pdf, $x, $y);
            }
        }
    }

    // ANTES FECHA
    $antes_fecha = strtoupper(trim($lic["antes_fecha"]));
    $coordenadas_antes_fecha = [
        "A-1" => [171, 202],
        "A-2" => [171, 209.5],
    ];
    if (!empty($antes_fecha)) {
        $antes_fecha_array = explode(",", $antes_fecha);
        foreach ($antes_fecha_array as $af) {
            $af = strtoupper(trim($af));
            if (isset($coordenadas_antes_fecha[$af])) {
                list($x, $y) = $coordenadas_antes_fecha[$af];
                marcarX($pdf, $x, $y);
            }
        }
    }

} elseif ($posee == "no") {
    // NO posee licencia
    marcarX($pdf, 50.5, 229.5);
}

// === Campos de Estudios ===
$estudios = strtoupper(trim($laboral["estudios"]));
$coordenadas_estudios = [
    "E. BASICA INCOMPLETA" => [80, 253],
    "E. BASICA COMPLETA" => [125.5, 253],
    "E. MEDIA" => [152.5, 253],
    "E. SUPERIOR" => [183.5, 253],
];
if (!empty($estudios) && isset($coordenadas_estudios[$estudios])) {
    list($x, $y) = $coordenadas_estudios[$estudios];
    marcarX($pdf, $x, $y);
}

// === Campos de Situación Laboral ===
$situacion = strtoupper(trim($laboral["situacion"]));
$coordenadas_situacion = [
    "ACTIVO(A)" => [86, 264],
    "ESTUDIANTE" => [86, 274.5],
    "DESEMPLEADO(A)" => [143.4, 264],
    "LABORES DE CASA" => [143.4, 274.5],
    "JUBILADO(A)" => [184.3, 264],
    "PENSIONADO(A)" => [185.5, 274.5],
];
if (!empty($situacion) && isset($coordenadas_situacion[$situacion])) {
    list($x, $y) = $coordenadas_situacion[$situacion];
    marcarX($pdf, $x, $y);
}

$pdf->SetFont('Helvetica', '', 11);
// Campos de Oficio
ajustarTexto($pdf, $laboral["oficio"], 55, 283, 180);

//Campos de Jornada
$jornada = strtoupper(trim($laboral["jornada"]));
$coordenadas_jornada = [
    "DIURNA" => [75, 297],
    "TURNO" => [101, 297],
];
if (!empty($jornada) && isset($coordenadas_jornada[$jornada])) {
    list($x, $y) = $coordenadas_jornada[$jornada];
    marcarX($pdf, $x, $y);
}
//Campos de  Horario
$horario = strtoupper(trim($laboral["horario"]));
$coordenadas_horario = [
    "FIJO" => [141.5, 297],
    "ROTATIVO" => [172.5, 297],
];
if (!empty($horario) && isset($coordenadas_horario[$horario])) {
    list($x, $y) = $coordenadas_horario[$horario];
    marcarX($pdf, $x, $y);
}

// Segunda página
$template2 = $pdf->importPage(2);
$size2 = $pdf->getTemplateSize($template2);

$pdf->AddPage($size2['orientation'], [$size2['width'], $size2['height']]);
$pdf->useTemplate($template2);

//Campos de valvula cardiaca
$valvula = strtoupper(trim($sal["valvula_cardiaca"]));
$coordenadas_valvula = [
    "SI" => [132.3, 40.5],
    "NO" => [149.2, 40.5],
];
if (!empty($valvula) && isset($coordenadas_valvula[$valvula])) {
    list($x, $y) = $coordenadas_valvula[$valvula];
    marcarX($pdf, $x, $y);
}
//Campos de bypass- coronario
$bypass = strtoupper(trim($sal["bypass_coronario"]));
$coordenadas_bypass = [
    "SI" => [132.3, 49.5],
    "NO" => [149.2, 49.5],
];
if (!empty($bypass) && isset($coordenadas_bypass[$bypass])) {
    list($x, $y) = $coordenadas_bypass[$bypass];
    marcarX($pdf, $x, $y);
}


// Campos de implante marcapasos
$marcapasos = strtoupper(trim($sal["implante_marcapasos"]));
$coordenadas_marcapasos = [
    "SI" => [132.3, 58.5],
    "NO" => [149.2, 58.5],
];
if (!empty($marcapasos) && isset($coordenadas_marcapasos[$marcapasos])) {
    list($x, $y) = $coordenadas_marcapasos[$marcapasos];
    marcarX($pdf, $x, $y);
}

// Campos de cataratas
$raw_cataratas = strtoupper(trim($sal["cataratas"]));
$partes = explode("-", $raw_cataratas);

$cataratas = trim($partes[0]);
$ojo_cataratas = isset($partes[1]) ? trim($partes[1]) : null;

$coordenadas_cataratas = [
    "SI" => [132.3, 67.7],
    "NO" => [149.2, 67.7],
];
if (!empty($cataratas) && isset($coordenadas_cataratas[$cataratas])) {
    list($x, $y) = $coordenadas_cataratas[$cataratas];
    marcarX($pdf, $x, $y);
}

if ($cataratas === "SI" && !empty($ojo_cataratas)) {
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetXY(169, 69.5);
    $pdf->Cell(60, 5, $ojo_cataratas, 0, 1);
}

// Campos de glaucoma
$raw_glaucoma = strtoupper(trim($sal["glaucoma"]));
$partes_glaucoma = explode("-", $raw_glaucoma);

$glaucoma = trim($partes_glaucoma[0]);
$ojo_glaucoma = isset($partes_glaucoma[1]) ? trim($partes_glaucoma[1]) : null;

$coordenadas_glaucoma = [
    "SI" => [132.3, 76.7],
    "NO" => [149.2, 76.7],
];
if (!empty($glaucoma) && isset($coordenadas_glaucoma[$glaucoma])) {
    list($x, $y) = $coordenadas_glaucoma[$glaucoma];
    marcarX($pdf, $x, $y);
}
if ($glaucoma === "SI" && !empty($ojo_glaucoma)) {
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetXY(169, 79);
    $pdf->Cell(60, 5, $ojo_glaucoma, 0, 1);
}
// Campos de enfermedad retina
$raw_retina = strtoupper(trim($sal["enfermedad_retina"]));
$partes_retina = explode("-", $raw_retina);

$retina = trim($partes_retina[0]);
$ojo_retina = isset($partes_retina[1]) ? trim($partes_retina[1]) : null;

$coordenadas_retina = [
    "SI" => [132.3, 86.3],
    "NO" => [149.2, 86.3],
];
if (!empty($retina) && isset($coordenadas_retina[$retina])) {
    list($x, $y) = $coordenadas_retina[$retina];
    marcarX($pdf, $x, $y);
}
if ($retina === "SI" && !empty($ojo_retina)) {
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetXY(169, 89);
    $pdf->Cell(60, 5, $ojo_retina, 0, 1);
}

// Campos de operación ojos
$ojos = strtoupper(trim($sal["operacion_ojos"]));
$coordenadas_ojos = [
    "SI" => [132.3, 96],
    "NO" => [149.2, 96],
];
if (!empty($ojos) && isset($coordenadas_ojos[$ojos])) {
    list($x, $y) = $coordenadas_ojos[$ojos];
    marcarX($pdf, $x, $y);
}

// Campos de lentes cerca
$lentes_cerca = strtoupper(trim($sal["usa_lentes_cerca"]));
$coordenadas_lentes_cerca = [
    "SI" => [132.3, 105],
    "NO" => [149.2, 105],
];
if (!empty($lentes_cerca) && isset($coordenadas_lentes_cerca[$lentes_cerca])) {
    list($x, $y) = $coordenadas_lentes_cerca[$lentes_cerca];
    marcarX($pdf, $x, $y);
}

// Campos de lentes lejos
$lentes_lejos = strtoupper(trim($sal["usa_lentes_lejos"]));
$coordenadas_lentes_lejos = [
    "SI" => [132.3, 114],
    "NO" => [149.2, 114],
];
if (!empty($lentes_lejos) && isset($coordenadas_lentes_lejos[$lentes_lejos])) {
    list($x, $y) = $coordenadas_lentes_lejos[$lentes_lejos];
    marcarX($pdf, $x, $y);
}

// Campos de enfermedad de oídos
$oidos = strtoupper(trim($sal["enfermedad_oidos"]));
$coordenadas_oidos = [
    "SI" => [132.3, 123],
    "NO" => [149.2, 123],
];
if (!empty($oidos) && isset($coordenadas_oidos[$oidos])) {
    list($x, $y) = $coordenadas_oidos[$oidos];
    marcarX($pdf, $x, $y);
}

// Campos de mareos o vértigo
$mareos = strtoupper(trim($sal["mareos_vertigo"]));
$coordenadas_mareos = [
    "SI" => [132.3, 131.7],
    "NO" => [149.2, 131.7],
];
if (!empty($mareos) && isset($coordenadas_mareos[$mareos])) {
    list($x, $y) = $coordenadas_mareos[$mareos];
    marcarX($pdf, $x, $y);
}

// Campos de uso de audífonos
$audifonos = strtoupper(trim($sal["usa_audifonos"]));
$coordenadas_audifonos = [
    "SI" => [132.3, 141.2],
    "NO" => [149.2, 141.2],
];
if (!empty($audifonos) && isset($coordenadas_audifonos[$audifonos])) {
    list($x, $y) = $coordenadas_audifonos[$audifonos];
    marcarX($pdf, $x, $y);
}

// Campos de desmayo o pérdida de conciencia
$desmayo = strtoupper(trim($sal["desmayo_conciencia"]));
$coordenadas_desmayo = [
    "SI" => [132.3, 150.2],
    "NO" => [149.2, 150.2],
];
if (!empty($desmayo) && isset($coordenadas_desmayo[$desmayo])) {
    list($x, $y) = $coordenadas_desmayo[$desmayo];
    marcarX($pdf, $x, $y);
}

// Campos de epilepsia o convulsiones
$epilepsia = strtoupper(trim($sal["epilepsia_convulsiones"]));
$coordenadas_epilepsia = [
    "SI" => [132.3, 159],
    "NO" => [149.2, 159],
];
if (!empty($epilepsia) && isset($coordenadas_epilepsia[$epilepsia])) {
    list($x, $y) = $coordenadas_epilepsia[$epilepsia];
    marcarX($pdf, $x, $y);
}

// Campos de pérdida de fuerza
$perdida_fuerza = strtoupper(trim($sal["perdida_fuerza"]));
$coordenadas_perdida_fuerza = [
    "SI" => [132.3, 169.5],
    "NO" => [149.2, 169.5],
];
if (!empty($perdida_fuerza) && isset($coordenadas_perdida_fuerza[$perdida_fuerza])) {
    list($x, $y) = $coordenadas_perdida_fuerza[$perdida_fuerza];
    marcarX($pdf, $x, $y);
}

// Campos de esclerosis múltiple
$esclerosis = strtoupper(trim($sal["esclerosis_multiple"]));
$coordenadas_esclerosis = [
    "SI" => [132.3, 178.2],
    "NO" => [149.2, 178.2],
];
if (!empty($esclerosis) && isset($coordenadas_esclerosis[$esclerosis])) {
    list($x, $y) = $coordenadas_esclerosis[$esclerosis];
    marcarX($pdf, $x, $y);
}

// Campos de parkinson
$parkinson = strtoupper(trim($sal["parkinson"]));
$coordenadas_parkinson = [
    "SI" => [132.3, 187],
    "NO" => [149.2, 187],
];
if (!empty($parkinson) && isset($coordenadas_parkinson[$parkinson])) {
    list($x, $y) = $coordenadas_parkinson[$parkinson];
    marcarX($pdf, $x, $y);
}

// Campos de T.E.C. (traumatismo encéfalo craneano)
$tec = strtoupper(trim($sal["tec"]));
$coordenadas_tec = [
    "SI" => [132.3, 196],
    "NO" => [149.2, 196],
];
if (!empty($tec) && isset($coordenadas_tec[$tec])) {
    list($x, $y) = $coordenadas_tec[$tec];
    marcarX($pdf, $x, $y);
}

// Campos de pérdida de extremidad
$perdida_extremidad = strtoupper(trim($sal["perdida_extremidad"]));
$coordenadas_perdida_extremidad = [
    "SI" => [132.3, 206.6],
    "NO" => [149.2, 206.6],
];
if (!empty($perdida_extremidad) && isset($coordenadas_perdida_extremidad[$perdida_extremidad])) {
    list($x, $y) = $coordenadas_perdida_extremidad[$perdida_extremidad];
    marcarX($pdf, $x, $y);
}

// Campos de dificultad para hablar o escribir
$dificultad_hablar = strtoupper(trim($sal["dificultad_hablar_escribir"]));
$coordenadas_dificultad_hablar = [
    "SI" => [132.3, 216.2],
    "NO" => [149.2, 216.2],
];
if (!empty($dificultad_hablar) && isset($coordenadas_dificultad_hablar[$dificultad_hablar])) {
    list($x, $y) = $coordenadas_dificultad_hablar[$dificultad_hablar];
    marcarX($pdf, $x, $y);
}

// Campos de hipertensión
$hipertension = strtoupper(trim($sal["hipertension"]));
$coordenadas_hipertension = [
    "SI" => [132.3, 226],
    "NO" => [149.2, 226],
];
if (!empty($hipertension) && isset($coordenadas_hipertension[$hipertension])) {
    list($x, $y) = $coordenadas_hipertension[$hipertension];
    marcarX($pdf, $x, $y);
}

// Campos de cansancio diurno
$cansancio = strtoupper(trim($sal["cansancio_diurno"]));
$coordenadas_cansancio = [
    "SI" => [132.3, 235.5],
    "NO" => [149.2, 235.5],
];
if (!empty($cansancio) && isset($coordenadas_cansancio[$cansancio])) {
    list($x, $y) = $coordenadas_cansancio[$cansancio];
    marcarX($pdf, $x, $y);
}

// Campos de diabetes
$diabetes = strtoupper(trim($sal["diabetes"]));
$coordenadas_diabetes = [
    "SI" => [132.3, 247],
    "NO" => [149.2, 247],
];
if (!empty($diabetes) && isset($coordenadas_diabetes[$diabetes])) {
    list($x, $y) = $coordenadas_diabetes[$diabetes];
    marcarX($pdf, $x, $y);
}

// Campos de dificultad para respirar
$dificultad_respirar = strtoupper(trim($sal["dificultad_respirar"]));
$coordenadas_dificultad_respirar = [
    "SI" => [132.3, 254.5],
    "NO" => [149.2, 254.5],
];
if (!empty($dificultad_respirar) && isset($coordenadas_dificultad_respirar[$dificultad_respirar])) {
    list($x, $y) = $coordenadas_dificultad_respirar[$dificultad_respirar];
    marcarX($pdf, $x, $y);
}

// Campos de palpitaciones
$palpitaciones = strtoupper(trim($sal["palpitaciones"]));
$coordenadas_palpitaciones = [
    "SI" => [132.3, 264.8],
    "NO" => [149.2, 264.8],
];
if (!empty($palpitaciones) && isset($coordenadas_palpitaciones[$palpitaciones])) {
    list($x, $y) = $coordenadas_palpitaciones[$palpitaciones];
    marcarX($pdf, $x, $y);
}

// Campos de dolor de pecho con esfuerzo
$dolor_pecho = strtoupper(trim($sal["dolor_pecho_esfuerzo"]));
$coordenadas_dolor_pecho = [
    "SI" => [132.3, 275],
    "NO" => [149.2, 275],
];
if (!empty($dolor_pecho) && isset($coordenadas_dolor_pecho[$dolor_pecho])) {
    list($x, $y) = $coordenadas_dolor_pecho[$dolor_pecho];
    marcarX($pdf, $x, $y);
}

// Campos de enfermedad renal
$enfermedad_renal = strtoupper(trim($sal["enfermedad_renal"]));
$coordenadas_enfermedad_renal = [
    "SI" => [132.3, 283.2],
    "NO" => [149.2, 283.2],
];
if (!empty($enfermedad_renal) && isset($coordenadas_enfermedad_renal[$enfermedad_renal])) {
    list($x, $y) = $coordenadas_enfermedad_renal[$enfermedad_renal];
    marcarX($pdf, $x, $y);
}

// Campos de olvidos frecuentes
$olvidos = strtoupper(trim($sal["olvidos_frecuentes"]));
$coordenadas_olvidos = [
    "SI" => [132.3, 292],
    "NO" => [149.2, 292],
];
if (!empty($olvidos) && isset($coordenadas_olvidos[$olvidos])) {
    list($x, $y) = $coordenadas_olvidos[$olvidos];
    marcarX($pdf, $x, $y);
}

// Campos de problemas psicológicos
$psicologicos = strtoupper(trim($sal["problemas_psicologicos"]));
$coordenadas_psicologicos = [
    "SI" => [132.3, 300.5],
    "NO" => [149.2, 300.5],
];
if (!empty($psicologicos) && isset($coordenadas_psicologicos[$psicologicos])) {
    list($x, $y) = $coordenadas_psicologicos[$psicologicos];
    marcarX($pdf, $x, $y);
}

// Campos de trastornos psiquiátricos
$psiquiatricos = strtoupper(trim($sal["trastornos_psiquiatricos"]));
$coordenadas_psiquiatricos = [
    "SI" => [132.3, 310.2],
    "NO" => [149.2, 310.2],
];
if (!empty($psiquiatricos) && isset($coordenadas_psiquiatricos[$psiquiatricos])) {
    list($x, $y) = $coordenadas_psiquiatricos[$psiquiatricos];
    marcarX($pdf, $x, $y);
}

// Tercera página
$template3 = $pdf->importPage(3);
$size3 = $pdf->getTemplateSize($template3);

$pdf->AddPage($size3['orientation'], [$size3['width'], $size3['height']]);
$pdf->useTemplate($template3);

// Campos de cáncer
$raw_cancer = strtoupper(trim($sal["cancer"]));
$partes_cancer = explode("-", $raw_cancer);

$cancer = trim($partes_cancer[0]);
$tipo_cancer = isset($partes_cancer[1]) ? trim($partes_cancer[1]) : null;

$coordenadas_cancer = [
    "SI" => [132.7, 32.8],
    "NO" => [149.2, 33],
];

if (!empty($cancer) && isset($coordenadas_cancer[$cancer])) {
    list($x, $y) = $coordenadas_cancer[$cancer];
    marcarX($pdf, $x, $y);
}

if ($cancer === "SI" && !empty($tipo_cancer)) {
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->SetXY(170, 31);
    $pdf->Cell(70, 5, $tipo_cancer, 0, 1);
}

// Campos de enfermedad de hígado
$higado = strtoupper(trim($sal["enfermedad_higado"]));
$coordenadas_higado = [
    "SI" => [140.2, 42],
    "NO" => [157.2, 42],
];
if (!empty($higado) && isset($coordenadas_higado[$higado])) {
    list($x, $y) = $coordenadas_higado[$higado];
    marcarX($pdf, $x, $y);
}

// Campos de accidente cerebrovascular (ACV)
$acv = strtoupper(trim($sal["acv"]));
$coordenadas_acv = [
    "SI" => [140.2, 51.6],
    "NO" => [157.2, 51],
];
if (!empty($acv) && isset($coordenadas_acv[$acv])) {
    list($x, $y) = $coordenadas_acv[$acv];
    marcarX($pdf, $x, $y);
}

// Campos de problemas para dormir
$problemas_dormir = strtoupper(trim($sal["problemas_dormir"]));
$coordenadas_problemas_dormir = [
    "SI" => [140.2, 60.4],
    "NO" => [157.2, 60],
];
if (!empty($problemas_dormir) && isset($coordenadas_problemas_dormir[$problemas_dormir])) {
    list($x, $y) = $coordenadas_problemas_dormir[$problemas_dormir];
    marcarX($pdf, $x, $y);
}

// Campos de ronquidos
$ronquidos = strtoupper(trim($sal["ronquidos"]));
$coordenadas_ronquidos = [
    "SI" => [140.2, 70.3],
    "NO" => [157.2, 70.2],
];
if (!empty($ronquidos) && isset($coordenadas_ronquidos[$ronquidos])) {
    list($x, $y) = $coordenadas_ronquidos[$ronquidos];
    marcarX($pdf, $x, $y);
}

// Campos de apneas del sueño
$apneas = strtoupper(trim($sal["apneas_sueno"]));
$coordenadas_apneas = [
    "SI" => [140.2, 81],
    "NO" => [157.2, 81],
];
if (!empty($apneas) && isset($coordenadas_apneas[$apneas])) {
    list($x, $y) = $coordenadas_apneas[$apneas];
    marcarX($pdf, $x, $y);
}
// Campos de enfermedades del corazón
$enfermedades_corazon = trim($sal["enfermedades_corazon"]);

if (!empty($enfermedades_corazon)) {
    $items = preg_split('/\s*,\s*/', $enfermedades_corazon);

    $coordenadas_y = [
        "INSUFICIENCIA CARDIACA" => 90.7,
        "INFARTOS" => 99,
        "ANGINAS DE PECHO" => 109,
        "ARRITMIAS" => 118,
    ];

    foreach ($items as $item) {
        $partes = explode(":", $item);
        if (count($partes) === 2) {
            $nombre = mb_strtoupper(trim($partes[0]));
            $respuesta = mb_strtoupper(trim($partes[1]));

            if (isset($coordenadas_y[$nombre])) {
                $y = $coordenadas_y[$nombre];

                if ($nombre === "ARRITMIAS") {
                    $x = $respuesta === "SI" ? 140.2 : 157;
                } else {
                    $x = $respuesta === "SI" ? 140.2 : 157;
                }

                marcarX($pdf, $x, $y);
            }
        }
    }
}

// Campos de operado
$raw_operado = strtoupper(trim($sal["operado"]));
$partes_operado = explode("-", $raw_operado);

$operado = trim($partes_operado[0]);
$tipo_operado = isset($partes_operado[1]) ? trim($partes_operado[1]) : null;

$coordenadas_operado = [
    "SI" => [85.5, 126.8],
    "NO" => [102.5, 126.5],
];

if (!empty($operado) && isset($coordenadas_operado[$operado])) {
    list($x, $y) = $coordenadas_operado[$operado];
    marcarX($pdf, $x, $y);
}

if ($operado === "SI" && !empty($tipo_operado)) {
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->SetXY(148, 127);
    $pdf->Cell(70, 5, $tipo_operado, 0, 1);
}


// Campos de otra_enfermedad
$raw_otra_enfermedad = strtoupper(trim($sal["otra_enfermedad"]));
$partes_otra_enfermedad = explode("-", $raw_otra_enfermedad);

$otra_enfermedad = trim($partes_otra_enfermedad[0]);
$detalle_otra_enfermedad = isset($partes_otra_enfermedad[1]) ? trim($partes_otra_enfermedad[1]) : null;

$coordenadas_otra_enfermedad = [
    "SI" => [85.5, 135.8],
    "NO" => [102.5, 135.5],
];

if (!empty($otra_enfermedad) && isset($coordenadas_otra_enfermedad[$otra_enfermedad])) {
    list($x, $y) = $coordenadas_otra_enfermedad[$otra_enfermedad];
    marcarX($pdf, $x, $y);
}

if ($otra_enfermedad === "SI" && !empty($detalle_otra_enfermedad)) {
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->SetXY(132, 140);
    $pdf->Cell(70, 5, $detalle_otra_enfermedad, 0, 1);
}


// Campos de licencia_mas
$raw_licencia_mas = strtoupper(trim($sal["licencia_mas"]));
$partes_licencia_mas = explode("-", $raw_licencia_mas);

$licencia_mas = trim($partes_licencia_mas[0]);
$detalle_licencia_mas = isset($partes_licencia_mas[1]) ? trim($partes_licencia_mas[1]) : null;

$coordenadas_licencia_mas = [
    "SI" => [85.5, 159],
    "NO" => [102.4, 159],
];

if (!empty($licencia_mas) && isset($coordenadas_licencia_mas[$licencia_mas])) {
    list($x, $y) = $coordenadas_licencia_mas[$licencia_mas];
    marcarX($pdf, $x, $y);
}

if ($licencia_mas === "SI" && !empty($detalle_licencia_mas)) {
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->SetXY(132, 167);
    $pdf->Cell(70, 5, $detalle_licencia_mas, 0, 1);
}


// Campos de uso de medicamento
$uso_medicamento = strtoupper(trim($sal["uso_medicamento"]));
$coordenadas_uso_medicamento = [
    "SI" => [140.1, 175.3],
    "NO" => [157, 175],
];
if (!empty($uso_medicamento) && isset($coordenadas_uso_medicamento[$uso_medicamento])) {
    list($x, $y) = $coordenadas_uso_medicamento[$uso_medicamento];
    marcarX($pdf, $x, $y);
}

// Medicamento, cantidad y motivo
if (strtoupper(trim($sal["uso_medicamento"])) === "SI") {
    $medicamentos = array_map('trim', explode(",", $sal["medicamento"]));
    $cantidades = array_map('trim', explode(",", $sal["cantidad"]));
    $motivos = array_map('trim', explode(",", $sal["motivo"]));

    $pdf->SetFont('Helvetica', '', 11);
    $pdf->SetXY(33, 194);

    $y = 194.5;
    $x = 32;

    $total_items = min(22, max(count($medicamentos), count($cantidades), count($motivos)));

    for ($i = 0; $i < $total_items; $i++) {
        $med = isset($medicamentos[$i]) ? $medicamentos[$i] : '';
        $cant = isset($cantidades[$i]) ? $cantidades[$i] : '';
        $mot = isset($motivos[$i]) ? $motivos[$i] : '';

        // Medicamento
        ajustarTexto($pdf, $med, 30, $y, 52);

        // Cantidad
        $pdf->SetXY(83, $y);
        $pdf->MultiCell(50, 5, $cant);

        // Motivo
        ajustarTexto($pdf, $mot, 132, $y, 100);


        // Incrementar la posición vertical
        $y += 7;
    }
}

// Cuarta página
$template4 = $pdf->importPage(4);
$size4 = $pdf->getTemplateSize($template4);

$pdf->AddPage($size4['orientation'], [$size4['width'], $size4['height']]);
$pdf->useTemplate($template4);

// === Campos de conduce ===
$conduce = strtoupper(trim(iconv('UTF-8', 'windows-1252//IGNORE', $hab["conduce"])));
$coordenadas_conduce = [
    "TODOS LOS DIAS" => [103.7, 45],
    "ALGUNOS DIAS DE LA SEMANA" => [169.5, 45],
    "ALGUNOS DIAS AL MES" => [103.7, 56.5],
    "ALGUNOS DIAS AL ANO" => [169.5, 56.5],
];
if (!empty($conduce) && isset($coordenadas_conduce[$conduce])) {
    list($x, $y) = $coordenadas_conduce[$conduce];
    marcarX($pdf, $x, $y);
}
// Campos de utiliza_trabajo
$trabajo = strtoupper(trim($hab["utiliza_trabajo"]));
$coordenadas_trabajo = [
    "SI" => [139.4, 68.5],
    "NO" => [173.8, 68.6],
];
if (!empty($trabajo) && isset($coordenadas_trabajo[$trabajo])) {
    list($x, $y) = $coordenadas_trabajo[$trabajo];
    marcarX($pdf, $x, $y);
}
// Campos de evaluacion_medica
$medica = strtoupper(trim($hab["evaluacion_medica"]));
$coordenadas_evaluacion = [
    "SI" => [139.4, 82],
    "NO" => [173.8, 82],
];
if (!empty($coordenadas_evaluacion) && isset($coordenadas_evaluacion[$trabajo])) {
    list($x, $y) = $coordenadas_evaluacion[$medica];
    marcarX($pdf, $x, $y);
}

// === Campos de Conduce algun lugar ===
$lugar = strtoupper(trim($hab["conduce_lugar"]));
$coordenadas_lugar = [
    "CIUDAD" => [107.9, 95.7],
    "CARRETERA" => [148.5, 95.7],
    "AMBAS" => [179, 95.7],
];
if (!empty($lugar) && isset($coordenadas_lugar[$lugar])) {
    list($x, $y) = $coordenadas_lugar[$lugar];
    marcarX($pdf, $x, $y);
}
// Campos de accidente
$accidente = strtoupper(trim($hab["accidente"]));
$coordenadas_accidente = [
    "SI" => [139.4, 108],
    "NO" => [174.5, 108.8],
];
if (!empty($coordenadas_accidente) && isset($coordenadas_accidente[$accidente])) {
    list($x, $y) = $coordenadas_accidente[$accidente];
    marcarX($pdf, $x, $y);
}
$pdf->SetFont('Times', 'I', 11);

//Campos de tenido accidente
$pdf->SetXY(24, 121);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $hab["tenido_accidente"]));

// Firma
if (!empty($u["firma"])) {
    $imageData = $u["firma"];

    $tempFile = tempnam(sys_get_temp_dir(), 'firma_') . '.png';
    file_put_contents($tempFile, $imageData);

    if (!getimagesize($tempFile)) {
        unlink($tempFile);
        throw new Exception("La firma guardada no es una imagen válida");
    }

    $pdf->Image($tempFile, 89, 158, 50, 25); // X, Y, Ancho, Alto

    unlink($tempFile);
}
//Campos de RUN
$pdf->SetXY(100, 180);
$pdf->Write(8, iconv('UTF-8', 'windows-1252//IGNORE', $u["run"]));


ob_clean();
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=formulario_$id.pdf");

$base_archivo_salud = "declaracion_salud";
$nombre_usuario = $u["nombre"];
$fecha_archivo = $u["fecha_registro"];

$nombre_archivo_salud = $base_archivo_salud . "_" . $nombre_usuario . "_" . $fecha_archivo . ".pdf";

$pdf->Output($nombre_archivo_salud, "I");
exit;
?>