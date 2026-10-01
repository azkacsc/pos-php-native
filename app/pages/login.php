<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="../../public/css/login.css?v=3" />
  </head>
  <body class="login-page">
    <form id="loginForm" class="login-form">
      <div id="error-message" role="alert" hidden></div>
      <h2>Login</h2>
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required />
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required />
      <input type="submit" value="Login" />
    </form>

    <script src="../../public/js/login.js?v=4"></script>
  </body>
</html>