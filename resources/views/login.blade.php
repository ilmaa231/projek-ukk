<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">

 <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

 <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">




  <style>
    /* FULLSCREEN BACKGROUND IMAGE */
    body {
      background: url('{{ asset('img/bc.jpeg') }}') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* FORM CONTAINER STYLING */
    .login-box {
      background: rgba(255, 255, 255, 0.9); /* semi transparan */
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
      font-weight: bold;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-primary {
      border-radius: 8px;
      background-color: #5c6bc0;
      border: none;
      font-weight: bold;
    }

    .btn-primary:hover {
      background-color: #3f51b5;
    }

    .text-muted a {
      text-decoration: none;
    }

    .text-muted a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>Login</h2>
    <form action="login" method="POST">
      
      @csrf 
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
      </div>

      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Ingat saya</label>
      </div>

      <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
   
      <p class="text-center text-muted">
        Belum punya akun? <a href="/register">Daftar</a>
      </p>
    </form>
  </div>

</body>
</html>
