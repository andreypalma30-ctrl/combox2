<?php

require('config/database.php');

session_start();

//Get dat from html from (client)
$e_mail = $_POST ['email'];
$p_asseword = $_POST ['pswd'];
$pass_enc = md5($p_asseword);

if (trim($e_mail) === '' || $p_asseword === '') {
    echo "<script>alert('Debes escribir el correo y la contrasena')</script>";
    header('refresh:0;url=login.html');
    exit();
}

$sql = 'SELECT * FROM users WHERE email = $1';
$res = pg_query_params($supabase_conn, $sql, [$e_mail]);

if(pg_num_rows($res) >0){
    $row = pg_fetch_assoc($res);

    if($row['password'] === $pass_enc){

        // Los usuarios desactivados no pueden entrar
        if (isset($row['status']) && $row['status'] === 'f') {
            echo "<script>alert('Tu usuario esta inactivo')</script>";
            header('refresh:0;url=login.html');
            exit();
        }

        $_SESSION['user_id'] = $row['id'];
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