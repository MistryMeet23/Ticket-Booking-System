<?php
$hostname  = 'localhost';
$username = 'root';
$password='meet23';
$dbname = 'train';
$connect =  mysqli_connect($hostname , $username , $password ,$dbname) or die("Error Connecting");
?>