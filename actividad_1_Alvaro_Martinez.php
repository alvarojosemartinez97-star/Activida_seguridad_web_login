<?php
session_start();

// 1. GENERAR TOKEN DE TIEMPO Y CAPTCHA (Puntos 3 y 4)
if (!isset($_SESSION['token_time']) || (time() - $_SESSION['token_time'] > 300)) {
    $_SESSION['token_time'] = time();
    $_SESSION['captcha_code'] = substr(str_shuffle("0123456789ABCDEF"), 0, 6);
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['usuario'];
    $password = $_POST['password'];
    $user_captcha = $_POST['captcha'];

    // Cálculo del tiempo del token
    $tiempo_transcurrido = time() - $_SESSION['token_time'];
    
    // --- PROCESO DE VALIDACIÓN ---

    // VALIDACIÓN 4: Token de tiempo (5 minutos máximo)
    if ($tiempo_transcurrido > 300) {
        $mensaje = "❌ El formulario ha expirado (Token de tiempo agotado).";
    } 
    // VALIDACIÓN 1: Usuario específico (AMARTINEZ)
    elseif ($user !== "AMARTINEZ") {
        $mensaje = "❌ Contraseña/Usuario incorrecto o no cumple el formato.";
    } 
    // VALIDACIÓN 2: Contraseña específica (Alvaro97*) 
    // Nota: Cumple con 8-12 caracteres, mayúsculas y minúsculas
    elseif ($password !== "Alvaro97*") {
        $mensaje = "❌ Contraseña/Usuario incorrecto o no cumple el formato.";
    } 
    // VALIDACIÓN 3: CAPTCHA
    elseif ($user_captcha !== $_SESSION['captcha_code']) {
        $mensaje = "❌ El código CAPTCHA es incorrecto.";
    } 
    else {
        // ÉXITO
        $mensaje = "<span style='color: green;'>✅ ¡Bienvenido AMARTINEZ! Datos validados.</span>";
        unset($_SESSION['captcha_code']); 
        unset($_SESSION['token_time']);
    }

    // Si falló algo, generamos nuevo captcha por seguridad
    if (!isset($_SESSION['captcha_code'])) {
        $_SESSION['captcha_code'] = substr(str_shuffle("0123456789ABCDEF"), 0, 6);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Actividad - 20 de Abril</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-color: #f0f2f5; }
        .login-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); width: 340px; }
        h2 { text-align: center; color: #1a73e8; margin-bottom: 25px; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; font-weight: bold; font-size: 14px; background: #fee; color: #d93025; }
        label { display: block; margin-bottom: 8px; font-size: 13px; color: #5f6368; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #dadce0; border-radius: 4px; box-sizing: border-box; }
        .captcha-display { background: #3c4043; color: #fff; text-align: center; font-size: 1.6rem; padding: 10px; letter-spacing: 6px; font-family: 'Courier New', Courier, monospace; border-radius: 4px; margin-bottom: 10px; user-select: none; }
        button { width: 100%; padding: 12px; background-color: #1a73e8; color: white; border: none; border-radius: 4px; font-size: 15px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: #1557b0; }
        .footer-info { font-size: 11px; color: #70757a; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Iniciar Sesión</h2>

    <?php if($mensaje): ?>
        <div class="alert"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Usuario:</label>
        <input type="text" name="usuario" placeholder="Ej: USUARIO" required>

        <label>Contraseña:</label>
        <input type="password" name="password" placeholder="8-12 caracteres" required>

        <label>Validación Humana (CAPTCHA):</label>
        <div class="captcha-display"><?php echo $_SESSION['captcha_code'] ?? '------'; ?></div>
        <input type="text" name="captcha" placeholder="Escribe el código" required autocomplete="off">

        <button type="submit">ENTRAR</button>
    </form>

    <div class="footer-info">
        Sesión activa iniciada hace: <strong><?php echo (time() - $_SESSION['token_time']); ?>s</strong>
    </div>
</div>

</body>
</html>