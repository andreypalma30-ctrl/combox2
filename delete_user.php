<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit();
}
require('config/database.php');

$id = $_GET['id'];
$Action = $_GET['action'];

if ($Action == "Delete") {
    $sql_d = 'DELETE FROM users WHERE id = $1';
    $res = pg_query_params($supabase_conn, $sql_d, array($id));

    if ($res) {
        echo "<script>alert('User deleted successfully')</script>";
    } else {
        echo "<script>alert('Error deleting user')</script>";
    }
} elseif ($Action == "Deactivate") {
    $sql_u = 'UPDATE users SET status = false WHERE id = $1';
    $res_u = pg_query_params($supabase_conn, $sql_u, array($id));

    if ($res_u) {
        echo "<script>alert('User deactivated successfully')</script>";
    } else {
        echo "<script>alert('Error updating user status')</script>";
    }
} else {
    echo "<script>alert('Invalid action')</script>";
}
header("refresh:0;url=users.php");
?>
