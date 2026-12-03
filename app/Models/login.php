<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header('Location: mahasiswa.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
<div class="bg-white p-8 rounded shadow w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Login Mahasiswa</h2>
    <?php if(isset($error)) echo "<p class='text-red-500'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" class="w-full p-2 mb-3 border rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-3 border rounded" required>
        <button type="submit" name="login" class="w-full bg-blue-600 text-white p-2 rounded">Login</button>
    </form>
</div>
</body>
</html>
