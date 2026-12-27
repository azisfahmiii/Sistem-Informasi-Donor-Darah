<?php require 'config.php';
// Logout hanya lewat POST (token CSRF dicek di config.php), supaya tautan dari situs lain tidak bisa mengeluarkan pengguna
if(!post())kembali('index.php');
$_SESSION=[];session_regenerate_id(true);session_destroy();
header('Location: login.php');
