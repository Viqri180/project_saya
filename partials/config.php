<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'upcube-php');

/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$gmailid = 'morpich.work@gmail.com'; // YOUR gmail email
$gmailpassword = 'erqnxbjalliprxpi'; // YOUR gmail App password
$gmailusername = 'morpich.work@gmail.com'; // YOUR gmail Username

?>