<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        header('Location: index.php?error=Todos los campos son obligatorios');
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_email'] = $user['email'];
            
            header('Location: index.php?success=Sesión iniciada correctamente');
        } else {
            header('Location: index.php?error=Email o contraseña incorrectos');
        }
    } catch (PDOException $e) {
        error_log("Error en login: " . $e->getMessage());
        header('Location: index.php?error=Error del sistema. Intenta nuevamente.');
    }
} else {
    header('Location: ../index.php');
}
exit;
?>