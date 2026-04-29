<?php
 include ("connectdb.php");


$query1= "create table if not exists admin(
id int primary key not null auto_increment,
username varchar (255) not null,
password varchar (255) not null
)";

 mysqli_query($connect,"$query1") or die("could not create profile".mysqli_error($connect));
 if ($query1){
     echo "Profile successfully created.<br>";
 }
 $a= mysqli_query($connect,"insert into admin values(1,'admin','venessa')") 
  or die("could not create insert".mysqli_error($connect));
if ($a){
     echo "Profile successfully created.<br>";
 }

?> 