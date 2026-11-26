<?php
// Cerrar la sesión y volver al login
session_start();

session_destroy();
header('Location: login.html');
exit();
