<?php
include("connectdb.php");
?>




<!-- How to make te admin login without registering admin -->
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <!-- Boostrap csss-->
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="font/css/fontawesome.min.css">


<!-- font awesome-->
<link href="font/css/fontawesome.css" rel="stylesheet"> 
<link href="font/css/brands.css" rel="stylesheet">
<link href="font/css/solid.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" 
integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">



<!-- jQuery library -->
<script src="js/jquery.min.js"></script>
<!-- Popper JS -->
<script src="js/popper.min.js"></script>
<!-- Latest compiled JavaScript -->
<script src="js/bootstrap.min.js"></script>
<script src="script.js"></script>


 </head>
 <body>




     <!-- login -->
      <form method="post">

<div class="box">
  <p style="color:red;"> <?php  

include("connectdb.php");


if(isset($_POST["submit"])){
    $user = $_POST["username"];
    $pass =$_POST["password"];


    $select = mysqli_query($connect,"select * from admin where binary username='$user' and binary password='$pass'")
    or die("could not login".mysqli_error($connect));
    $num = mysqli_num_rows($select);
    if(mysqli_num_rows($select)){
        while($rows = mysqli_fetch_assoc($select)){
            $id = $rows["id"];
            $name = $rows["username"];
            $key = $rows["password"];
        }

      
            if($num>0){
                setcookie("liv",$id,time()+3600);
                header("location:page.php");
              }
            
   
}
 else{
        echo "Wrong Username  or password";
    }
}

?></p>
  <div class="form-group ">
    <label for="name">Username:</label>
    <input type="text" class="form-control input" name="username" id="username">
  </div>

  <div class="form-group">
    <label for="pwd">Password:</label>
    <input type="password" class="form-control input" name="password" id="password">
  </div>

  <!-- <div class="form-group form-check">
    <label class="form-check-label">
      <input class="form-check-input " type="checkbox"> Remember me
    </label>
  </div> -->

  <button type="submit" id="submit" name="submit" class="btn btn-danger">login</button>

  </div>
  
</form>
 </body>
 </html>
