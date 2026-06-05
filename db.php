<?php
$host = "localhost";
$user = "root";
$password = ""; 
$dbname = "gplsoft_helpdesk";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}
?>