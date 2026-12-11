<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identificador = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($identificador === "" || $password === "") {
        die("Ingresa tu usuario/correo y contraseña. <a href='index.html#acceso'>Volver</a>");
    }

    $stmt = $conexion->prepare("SELECT id, usuario, correo, password FROM usuarios WHERE usuario = ? OR correo = ? LIMIT 1");
    $stmt->bind_param("ss", $identificador, $identificador);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        if (password_verify($password, $fila["password"])) {
            session_regenerate_id(true);
            $_SESSION["id_usuario"] = $fila["id"];
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["correo"] = $fila["correo"];
            header("Location: panel.php");
            exit;
        }
    }

    echo "Credenciales incorrectas. <a href='index.html#acceso'>Intentar de nuevo</a>";
    $stmt->close();
}

$conexion->close();