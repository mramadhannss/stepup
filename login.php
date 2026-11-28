<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - StepUp Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height:100vh">
  <div class="card mx-auto p-4 shadow" style="width:360px">
    <h3 class="text-center mb-3">Login</h3>
    <form method="POST" action="koneksi/ceklogin.php">
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button type="submit" class="btn btn-dark w-100">Login</button>
    </form>
    <p class="text-center mt-3 mb-0"><a href="registrasi.php">Belum punya akun? Registrasi</a></p>
  </div>
</body>
</html>
