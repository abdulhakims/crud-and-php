<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "testes";

//Create Connection
$conn = new mysqli($host, $user, $pass, $db);

//Check connection
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}
?>