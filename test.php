<?php
require 'config.php';
echo " Connexion OK ";
require 'src/plantes.php';
var_dump(getAllPlantes($pdo));