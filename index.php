<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
<!--    <h2>Iniciar sesion</h2> -->   
    <?php
    if(isset($_GET['error'])) {
        echo"<p style='color:red;'>".$_GET['error']."</p>";
    }
    ?>

<!--    <form action="login.php" method="POST">
        <label>usuario:</label>
        <input type="text" name="usuario" required><br><br>

        <label>contraseña:</label>
        <input type="password" name="clave" required><br><br>

        <button type="submit">ingresar</button>
    </form>
-->

<!--login con tailwind-->

<div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-sm">
    <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Iniciar sesion</h2>
  </div>

  <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
    <form action="login.php" method="POST">
      <div>
        <label class="block text-sm/6 font-medium text-gray-900">Usuario</label>
        <div class="mt-2">
          <input id="text" type="text" name="usuario" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm/6 font-medium text-gray-900">Contraseña</label>
          <div class="text-sm">
          </div>
        </div>
        <div class="mb-4">
          <input id="password" type="password" name="clave" required autocomplete="current-password" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
        </div>
      </div>

      <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Ingresar</button>
      </div>
    </form>

  </div>
</div>



</body>
</html>
