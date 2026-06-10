<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $query = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', '$role')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Bengkel Service</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        input, select, button { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center">Register</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Masukkan Email" required>
            <input type="password" name="password" placeholder="Masukkan Password" required>
            <select name="role">
                <option value="pelanggan">Pelanggan</option>
                <option value="mekanik">Mekanik</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="register">Daftar Sekarang</button>
        </form>
        <p style="font-size: 12px; text-align: center;">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>