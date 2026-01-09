<?php
session_start();
include("../conexion.php");

if ($_GET["action"] == "login") {
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (!is_array($data) || $data === null) {
        echo json_encode(["success" => false, "mensaje" => "Error: Datos de entrada JSON inválidos o faltantes."]);
        exit;
    }

    if (!isset($data["correo"]) || !isset($data["contrasena"])) {
        echo json_encode(["success" => false, "mensaje" => "Error: Faltan campos obligatorios (correo o contrasena)."]);
        exit;
    }
    
    $correo = $data["correo"];
    $contrasena = $data["contrasena"];

    $sql = "SELECT * FROM administrador WHERE correo = ?";
    $stmt = $conexion->prepare($sql);
    
    if (!$stmt) {
        echo json_encode(["success" => false, "mensaje" => "Error de preparación de la consulta: " . $conexion->error]);
        exit;
    }
    
    $stmt->bind_Param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();

        if (password_verify($contrasena, $row["contrasena"])) {
            $_SESSION["usuario"] = $row["correo"];
            $_SESSION["rol"] = $row["rol"];

            echo json_encode([
                "success"=> true,
                "rol"=> $row["rol"],
                "usuario"=> $row["usuario"],
            ]);
        } else {
            echo json_encode(["success" => false, "mensaje" => "Contraseña Incorrecta"]);
        }
    } else {
        echo json_encode(["success" => false, "mensaje" => "Usuario no encontrado"]);
    }
    
    $stmt->close();
    
    exit;
}
?>