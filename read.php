<?php
require_once "user.php";

$userModel = new User();
$result    = $userModel->readAll();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $id     = $row['id'];
        $nama   = htmlspecialchars($row['nama']);
        $email  = htmlspecialchars($row['email']);
        echo "
        <tr>
            <td>{$id}</td>
            <td>{$nama}</td>
            <td>{$email}</td>
        </tr>";
    }
} else {
    echo "<tr>
            <td colspan='5' style='text-align:center;color:#94a3b8;padding:40px;'>
                Tidak ada data pengguna.
            </td>
          </tr>";
}
?>