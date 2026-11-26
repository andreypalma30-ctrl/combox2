<?php

require('config/database.php');

session_start();

//Get dat from html from (client)
$e_mail = $_POST ['email'];
$p_asseword = $_POST ['pswd'];
$pass_enc = md5($p_asseword);

$sql = "SELECT * FROM users WHERE email = '$e_mail'";
$res = pg_query($supabase_conn, $sql);

if(pg_num_rows($res) >0){
    $row = pg_fetch_assoc($res);

    if($row['password'] === $pass_enc){

        $_SESSION['email'] = $row['email'];
        $_SESSION['firstname'] = $row['firstname'];
        $_SESSION['lastname'] = $row['lastname'];

        header('refresh:0;url=index.php');
        exit();
    }else{
        echo "<script>alert('La contraseña es incorrecta')</script>";
        header('refresh:0;url=login.html');
        exit();
    }
}else{
    echo "<script>alert('El correo es incorrecto')</script>";
    header('refresh:0;url=login.html');
    exit();
}

?>