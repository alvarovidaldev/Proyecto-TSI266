<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Sistema Edificio Inteligente'; ?></title>
    <link rel="stylesheet" href="/css/login.css">
</head>

<body>
    <div class="login-container">
        <div class="login-box">
          
            <div class="login-header">
                <h1><strong>EDIFSMART</strong></h1>
                
            </div>

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            
            <form method="POST" action="/process-login" class="login-form">
                <div class="form-group">
                    <label for="email">Usuario:</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="Ingrese su usuario"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Ingrese su contraseña">
                </div>

                
                <div class="form-group captcha-group">
                    <label for="captcha">Verificación de Seguridad:</label>
                    <div class="captcha-question">
                        <span>¿Cuánto es <?php echo $captcha_question; ?>?</span>
                    </div>
                    <input
                        type="number"
                        id="captcha"
                        name="captcha"
                        required
                        placeholder="Respuesta"
                        min="0"
                        max="20">
                </div>

                <button type="submit" class="login-button">
                     Iniciar Sesión
                </button>
            </form>
        </div>
    </div>

    <script src="/js/login.js"></script>
</body>

</html>