<?php
session_start();
require 'config.php';
require 'src/plantes.php';
$iddelet = $_POST['iddelet'];
deletePlante($pdo ,$iddelet );
$_SESSION['message'] = "Plante delete avec succès.  ";
header('Location: index.php');
exit;