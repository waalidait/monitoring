<?php
session_start();

include_once 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id_dev'];

    $Query = "DELETE FROM Device WHERE id_device = ?";

    $result = mysqli_prepare($con, $Query);

    mysqli_stmt_bind_param($result, "i", $id);

    if (mysqli_stmt_execute($result)) {
        header('Location:index.php');
        exit();
    } else {
        echo "Erreur de suppression";
    }

    mysqli_stmt_close($result);
}
?>