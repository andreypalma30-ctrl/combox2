<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit();
}
require('config/database.php');

// Datos que llegan del formulario
$id           = $_POST['id'];
$firstname    = $_POST['firstname'];
$lastname     = $_POST['lastname'];
$email        = $_POST['email'];
$mobile_phone = $_POST['mobile_phone'];

// ---------- PARTE A: actualizar los datos ----------
$sql = 'UPDATE users
        SET firstname = $1, lastname = $2, email = $3, mobile_phone = $4
        WHERE id = $5';
$result = pg_query_params($supabase_conn, $sql, array($firstname, $lastname, $email, $mobile_phone, $id));

if (!$result) {
    echo "<script>alert('Error al actualizar los datos')</script>";
    header("refresh:0;url=edit_user.php?id=$id");
    exit();
}

// ---------- PARTE B: la foto (solo si eligieron una) ----------
if ($_FILES['photo']['name'] != "") {

    // extensión del archivo en minúsculas: jpg, jpeg o png
    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

    if ($ext == "jpg" || $ext == "jpeg" || $ext == "png") {

        // nombre de la foto = número de celular + extensión
        $photo_url = "photos/" . $mobile_phone . "." . $ext;

        // mover la foto de la carpeta temporal a la carpeta photos
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo_url)) {

            // guardar la ruta en la base de datos
            $sql = 'UPDATE users SET photo_url = $1 WHERE id = $2';
            pg_query_params($supabase_conn, $sql, array($photo_url, $id));

        } else {
            echo "<script>alert('No se pudo guardar la foto. Revisa la carpeta photos.')</script>";
            header("refresh:0;url=edit_user.php?id=$id");
            exit();
        }

    } else {
        echo "<script>alert('Solo se permiten fotos JPG o PNG')</script>";
        header("refresh:0;url=edit_user.php?id=$id");
        exit();
    }
}

// Si el usuario se editó a sí mismo, actualizar el nombre de la barra superior
if ($_SESSION['user_id'] == $id) {
    $_SESSION['email'] = $email;
    $_SESSION['firstname'] = $firstname;
    $_SESSION['lastname'] = $lastname;
}

// ---------- PARTE C: volver a la lista ----------
echo "<script>alert('User updated successfully')</script>";
header("refresh:0;url=users.php");
exit();
?>
