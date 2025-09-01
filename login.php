<?php
session_start();
require_once 'database.php';
// o si estás en un subdirectorio
// require_once '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    $pdo = Database::connect();
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
    $stmt->execute([$user]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['rol']  = $row['rol'];
        header('Location: index.php');
        exit;
    } else {
        // Login fallido
        echo "<script>alert('Usuario o contraseña incorrectos');window.location='login.html';</script>";
        exit;
    }
}
header('Location: login.html');
exit;
?>
