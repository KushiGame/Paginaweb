<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar sesión</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>

<body class="auth-body">

  <section class="login-container">
    <h2>Iniciar sesión</h2>
    <p>Bienvenida de nuevo 👋</p>

    <form class="login-form">
      <label for="email">Correo electrónico</label>
      <input type="email" id="email" placeholder="correo@email.com" required>

      <label for="password">Contraseña</label>
      <input type="password" id="password" placeholder="••••••••" required>

      <button type="submit">Entrar</button>

      <span class="form-link">¿No tienes cuenta? <a href="#">Regístrate</a></span>
    </form>
  </section>

</body>
</html>