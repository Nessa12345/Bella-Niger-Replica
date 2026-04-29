<?php
// 
$connect = mysqli_connect("localhost","root","","bella");
if(!$connect){
     die("Connection failed: ".mysqli_error($connect));
}

?>