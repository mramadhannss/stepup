<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi - StepUp Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh">
  <div class="card mx-auto p-4 shadow" style="width:400px">
    <h3 class="text-center mb-3">Registrasi</h3>
    <form method="POST" action="koneksi/add_registrasi.php">
      <input type="text" name="nama" class="form-control mb-3" placeholder="Nama Lengkap" required>
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
      <input type="tel" name="no_hp" class="form-control mb-3" placeholder="No. HP (contoh 081234567890)" maxlength="15" pattern="\+?[0-9]{8,15}" required>
      <textarea name="alamat" class="form-control mb-3" placeholder="Alamat" required></textarea>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password (min. 6 karakter)" minlength="6" required>
      <button type="submit" class="btn btn-dark w-100">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0"><a href="login.php">Sudah punya akun? Login</a></p>
  </div>
</body>
</html>
