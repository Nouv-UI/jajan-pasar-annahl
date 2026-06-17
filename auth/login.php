<?php

session_start();

require_once '../includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = "
        SELECT *
        FROM users
        WHERE username='$username'
        AND password='$password'
    ";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_pemesan'] = $user['nama_pemesan'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        }else{
            header("Location: ../index.php");
        }

        exit;

    } else {

        $error = "Username atau password salah.";

    }

}
?>

<?php require_once '../includes/header.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow border-0 rounded-4">

<div class="card-body p-4">

<h2 class="text-center mb-4">

Masuk ke An-NaHL

</h2>

<?php if($error): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
class="btn btn-annahl w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>