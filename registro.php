<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($usuario === "" || $correo === "" || $password === "") {
        die("Todos los campos son obligatorios. <a href='index.html#acceso'>Volver</a>");
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        die("El formato del correo no es válido. <a href='index.html#acceso'>Volver</a>");
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, correo, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $usuario, $correo, $password_hash);

    if ($stmt->execute()) {
        session_regenerate_id(true);
        $_SESSION["usuario"] = $usuario;
        $_SESSION["correo"] = $correo;
        header("Location: panel.php");
        exit;
    } else {
        echo "No se pudo registrar el usuario (es posible que el usuario o correo ya existan). <a href='index.html#acceso'>Volver</a>";
    }

    $stmt->close();
}

$conexion->close();