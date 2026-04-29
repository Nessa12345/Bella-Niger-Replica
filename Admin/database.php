<?php
//create connection
$connect = mysqli_connect("localhost","root","");
//check connection
if(!$connect){
     die("Connection failed: ".mysqli_connect_error());
}
//Create database

$_create = mysqli_query($connect,"create database if not exists bella") or
die("could not create bella".mysqli_error($connect));
if($_create){echo "Database created successfully";
}
?>