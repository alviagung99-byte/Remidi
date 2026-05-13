<?php
require_once "start.php";
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once "user.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel = new User();

    $id     = (int) $_POST['id'];
    $nama   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $keluhan  = trim($_POST['keluhan']);

    $result = $userModel->update($id, $nama, $email);

    if ($result) {
        header("Location: index.php?success=Pengguna berhasil diupdate");
    } else {
        header("Location: index.php?error=Gagal mengupdate pengguna");
    }
    exit;
}
?>