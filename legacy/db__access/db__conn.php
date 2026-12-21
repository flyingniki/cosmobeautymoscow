<?php

// OpenServer
$host = 'localhost';
$db_name = 'elza_cosmetologist';
$login = 'root';
$password = 'root';

$connection = mysqli_connect($host, $login, $password, $db_name);
mysqli_set_charset($connection, 'utf8');
