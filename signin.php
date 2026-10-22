<?php


require('config/database.php');

$e_mail = $_POST['email'] ?? '';
$p_asseword = $_POST['pswd'] ?? '';
$pass_enc = md5($p_asseword);

if (trim($e_mail) === "" || trim($p_asseword) === "") {
    echo "<script>alert('Faltan datos');</script>";
    header("refresh:0;url=login.html");
    exit();
}

$sql = "SELECT * FROM users WHERE email = $1 AND password = $2 LIMIT 1"; 
$supa_res = pg_query_params($supa_conn, $sql, array($e_mail, $pass_enc));

if ($supa_res && pg_num_rows($supa_res) > 0) {
    $user = pg_fetch_assoc($supa_res);

  
    $_SESSION['email'] = $user['email'];
    $_SESSION['firstname'] = $user['firstname'];
    $_SESSION['lastname'] = $user['lastname'];

    header('Location: dashboard.php');
    exit();

} else {
    echo "Incorrect email or password.<br>";
    header("refresh:0;url=login.html");
}

?>