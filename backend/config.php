<?php
$servername='localhost';
$dbname='blog';
$username='root';
$password='';

$conn=new mysqli($servername, $username, $password, $dbname);

if($conn->connect_error){
    die("connection failed:".$conn->connect_error);

}
echo "connection successfully(MySQLi object-oriented)";
//$conn->close();
?>