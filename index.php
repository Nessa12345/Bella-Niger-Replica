<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BellaNaija</title>
    <!-- Boostrap csss-->
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="font/css/fontawesome.min.css">

    <link rel="stylesheet" href="style.css">

<!-- font awesome-->
<link href="font/css/fontawesome.css" rel="stylesheet"> 
<link href="font/css/brands.css" rel="stylesheet">
<link href="font/css/solid.css" rel="stylesheet">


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


<!-- The Modal -->
<div class="modal"  id="myModal">
  <div class="modal-dialog">
    <div class="modal-content " style="height:400px; width:800px; margin-left:-140px; background-color:black;">

      <!-- Modal Header -->
      <div class="modal-header">
        <button type="button" class="close" style="color:white;" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form action="" method="post">
       <input type="text" id="search" placeholder="SEARCH....."
        style=" outline:none; border:transparent; border-bottom:1px solid red;
        margin-top:120px; font-size:30px;  margin-left: 120px; color:white; background:transparent;">
        </form>
      </div>

    </div>
  </div>
</div>
    

    <!-- --------Navbar--------- -->
   
      <!-- ------COLLAPSE------- -->
<nav class="navbar navbar-expand-md navbar-dark mynav">
  <!-- Use any element to open the sidenav -->
  <span onclick="openNav()">
<div class="div"></div>
<div class="div"></div>
<div class="div"></div>
</span>
<!-- ####### -->
  <!-- Toggler/collapsibe Button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  <!-- Brand -->
  <a class="navbar-brand text-dark logo" href="#"><img src="IMG/logo.png" alt=""></a>


<!-- Navbar links -->
  <div class="collapse navbar-collapse nav-ul" id="collapsibleNavbar">
    <ul class="navbar-nav ">
    <li class="nav-item">
      <a class="nav-link text-dark" href="#">NEWS</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-dark" href="#">MUSIC</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-dark" href="#">WEDDINGS</a>
    </li>
     <li class="nav-item">
      <a class="nav-link text-dark" href="#">STYLE</a>
    </li>
     <li class="nav-item">
      <a class="nav-link text-dark" href="#">RELATIONSHIPS</a>
    </li>
     <li class="nav-item">
      <a class="nav-link text-dark" href="#">NOLLYWOOD</a>
    </li>
     <li class="nav-item">
      <a class="nav-link text-dark" href="#">EVENTS</a>
    </li>
    </ul>
  </div>

      <!-- ------COLLAPSE end----- -->



  <ul class="navbar-nav">
    <div class="icn">
     <li class="nav-item">
       <!-- Button to Open the Modal -->
     <button type="button" class="btn btn-primary" style="background:transparent; border:none; outline:none;" data-toggle="modal" data-target="#myModal">
      <i class='fas fa-search icon' style="color: black; "></i>
</button>
    </li>
     <li class="nav-item">
      <a class="nav-link" href="#"><i class='fab fa-facebook-f' style="color: black;"></i></a>
    </li>
     <li class="nav-item">
      <a class="nav-link" href="#"><i class='fab fa-twitter' style="color: black;"></i></a>
    </li>
     <li class="nav-item">
      <a class="nav-link" href="#"><i class='fab fa-instagram' style="color: black;"></i></a>
    </li>
     <li class="nav-item">
      <a class="nav-link" href="#"><i class='fab fa-youtube' style="color: black;"></i></a>
    </li>
  </div>
  </ul>
<!-- sideNav -->
 
<div id="mySidenav" class="sidenav">
    <p class="bella"><img src="IMG/logo.png" alt=""></p>
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <a href="#">NEWS</a>
  <a href="#">MUSIC</a>
  <a href="#">WEDDINGS</a>
  <a href="#">STYLE</a>
  <a href="#">RELATIONSHIPS</a>
  <a href="#">NOLLYWOOD</a>
  <a href="#">EVENTS</a>
  <a href="#">SWEET SPOT</a>
  <a href="#">CAREER</a>


  <div class="connect">
    <p>CONNECT WITH US</p>
</div>
<div class="social">
    <ul>
<li><i class='fab fa-facebook-f' style="color: black; font-size: 12px;"></i></li>
<li><i class='fab fa-twitter' style="color: black; font-size: 12px; "></i></li>
<li><i class='fab fa-pinterest-p' style="color: black; font-size: 12px;"></i></li>
<li><i class='fab fa-instagram' style="color: black; font-size: 12px;"></i></li>
<li><i class='fab fa-youtube' style="color: black; font-size: 12px;"></i></li>
</ul>
</div>

</div>

</nav>
    <!-- --------Navbar--------- -->

<!--1ST --------rows & cols-------- -->
<div class="container mt-4">
    <div class="row">
        <!-- col0 -->
        <div class="col-sm-12 col-md-12 col-lg-12">
<img style="width: 100%; height: 140px; padding: 20px; margin-bottom: 30px;" src="IMG/adv bella.png" alt="">
        </div>
        <!-- col1 -->
         <a href="#" class="hover">
        <div class="col-sm-4 col-md-4 col-lg-3 mt-4">
<div  class="t"> <div class="td"></div><i class='fas fa-chart-line' style="color: orangered;"></i><p class="head text-center">TRENDING</p><div class="td"></div></div>
<img class="col-sm-12 mt-4" style="width: 210px; height: 180px; border-radius:50%;" src="IMG/2pics bella.png" alt="">
<p>Tomike Adeoye’s 30th Birthday Looks
     Are Giving Both Party and Boardroom Vibes</p>
     </a>
<hr>
     <img class="col-sm-12 " style="width: 210px; height: 190px; border-radius: 50%;" src="IMG/1pic bella.jpg" alt="">
<p>Tomike Adeoye’s 30th Birthday Looks
     Are Giving Both Party and Boardroom Vibes</p>
<hr>
     <img class="col-sm-12 " style="width: 210px; height: 190px; border-radius: 50%;" src="IMG/couple bella.jpg" alt="">
<p>Tomike Adeoye’s 30th Birthday Looks
     Are Giving Both Party and Boardroom Vibes</p>

     <a style="color: orangered;" href="">MORE TRENDING STORIES <i class='fas fa-arrow-right'></i></a>
        </div>
        <!-- col2 -->
        <div class="col-sm-8 col-md-6 col-lg-6 mt-4">
 <div class="big"><p class="bpic">BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p></div>
<img style="width: 100%; height: 300px; margin-top:50px;" src="IMG/preg bella.jpg" alt="">
        </div>
         <!-- col3 -->
        <div class="col-sm-12 col-md-12 col-lg-3 mt-4">
<div class="l text-center">
  <div class="ld"></div><p class="head">LATEST</p><div class="ld"></div>
</div>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>
<p>Latest
BBNaija10 Week 4 Recap: Nostalgia, Drama, & Double Evictions</p>
<hr>

  <a style="color: orangered;" href="">MORE TRENDING STORIES <i class='fas fa-arrow-right'></i></a>
        </div>
    </div>

</div>
<hr>

<!--1ST ---------rows & cols-------- -->

<!--2ND --------rows & cols-------- -->
<div class="body" style="background-color: orange; height:auto; ">
<div class="container cont" >
    <div class="row">
<!-- col1 -->
<div class="col-sm-4">
    <p class="col-sm-12 text-center wrds">SWEET SPOT</p>
    <div class="card" style="width:100%; height: 450px;">
  <img class="card-img-top" style="width: 100%;" src="IMG/couple bella.jpg" alt="Card image">
  <div class="card-body">
    <h5 class="card-title" style="font-family: 'Times New Roman', Times, serif; font-size: medium;">He’s Here! Priscilla Ojo & Juma Jux Welcome Baby Boy Prince Rakeem Mkambala</h5>
  </div>
</div>
<div  class="more text-center">
<a href="">MORE SWEET SPOT <i class='fas fa-arrow-right'></i></a>
</div>
</div>
<!-- col2 -->
<div class="col-sm-4">
    <p class="col-sm-12 text-center wrds">EVENTS</p>
     <div class="card" style="width:100%; height: 450px;">
  <img class="card-img-top" style="width: 100%;" src="IMG/woman bella.jpeg" alt="Card image">
  <div class="card-body">
    <h5 class="card-title" style="font-family: 'Times New Roman', Times, serif; font-size: medium;">He’s Here! Priscilla Ojo & Juma Jux Welcome Baby Boy Prince Rakeem Mkambala</h5>
  </div>
</div>
<div  class="more text-center">
<a  href="">MORE EVENTS <i class='fas fa-arrow-right'></i></a>
</div>
</div>
<!-- col3 -->
<div class="col-sm-4">
    <p class="col-sm-12 text-center wrds">NOLLYWOOD</p>
      <div class="card" style="width:100%; height: 450px;">
  <img class="card-img-top" style="width: 100%;" src="IMG//man bella.jpeg" alt="Card image">
  <div class="card-body">
    <h5 class="card-title" style="font-family: 'Times New Roman', Times, serif; font-size: medium;">He’s Here! Priscilla Ojo & Juma Jux Welcome Baby Boy Prince Rakeem Mkambala</h5>
  </div>
</div>
<div  class="more text-center">
<a href="">MORE NOLLYWOOD <i class='fas fa-arrow-right'></i></a>
</div>
</div>

    </div>
</div>
</div>
<!--2ND --------rows & cols-------- -->

<!-- 3RD ---------rows & cols-------- -->
<div class="container ">
  <div class="row">
    <!-- COL1 -->
    <div class="col-sm-12">
      <div class="col-sm-12 n ">
        <div class="col-sm-5 nd"></div><h5 class="col-sm-2 text-center">NEXT POSTS</h5><div class="col-sm-5 nd"></div>
      </div>
    </div>
    <!-- COL2 -->
    <div class="col-sm-12 col-md-12 col-lg-8 ">
      <div class="col-sm-12 text-center">
        <button class="btn button">MORE POSTS</button>
      </div>
    </div>
    <!-- COL3 -->
    <div class="col-sm-12 col-md-12 col-lg-4">
      <div class="col-sm-12">
        <img src="IMG/not wide adv bella.png" alt="">
      </div>
      <div class="col-sm-12 r">
        <div class="rd"></div><h5>RECENT COMMENTS</h5><div class="rd"></div>
      </div>
      <div class="col-sm-12 com">
        <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
      </div>
      <!-- Trending  videos-->
<div class="col-sm-12 trend text-center">
<p class="col-sm-6 " style="border-bottom: 1px  solid orangered; border-width: 3px;">TRENDING</p>
<br>
<p class="col-sm-6 ">VIDEOS</p>
</div>


  <div class=" col-sm-12 img-p">
    <img src="IMG/2pics bella.png" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
    <div class=" col-sm-12 img-p">
    <img src="IMG/1pic bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
    <div class=" col-sm-12 img-p">
    <img src="IMG/couple bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
    <div class=" col-sm-12 img-p">
    <img src="IMG/rand bella.webp" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
    <div class=" col-sm-12 img-p">
    <img src="IMG/big bella img.png" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
   <div class=" col-sm-12 img-p">
    <img src="IMG/rand3 bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
   <div class=" col-sm-12 img-p">
    <img src="IMG/rand4 bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
  

<!-- star features -->
<div class="col-sm-12 s">
        <div class="sd"></div><h5>STAR FEATURES</h5><div class="rd"></div>
      </div>

   <div class=" col-sm-12 img-p">
    <img src="IMG/man bella.jpeg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
    <div class=" col-sm-12 img-p">
    <img src="IMG/rand5 bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
   <div class=" col-sm-12 img-p">
    <img src="IMG/rand6 bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>
   <div class=" col-sm-12 img-p">
    <img src="IMG/rand7 bella.jpg" alt=""><p>Tomike Adeoye’s 30th Birthday Looks Are Giving Both Party and Boardroom Vibes</p>
  </div>

<!-- ------ -->
 <!-- Recent posts -->
 <div class="col-sm-12 r">
        <div class="rd"></div><h5>RECENT POSTS</h5><div class="rd"></div>
      </div>
      <div class="col-sm-12 com">
        <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
         <hr>
        <p>Recent CommentsSandra on <span class="span">#BNShareYourHustle: Nominate Your Fave SME for a FREE Post on BellaNaija</span></p>
      </div>
 <!-- --------- -->
    </div>
    
  </div>
</div>

 <!-- 3RD ---------rows & cols-------- -->

 <!-- 4TH ---------ROWS & COLS------------- -->
  <div class="body2" style="background-color: rgb(239, 237, 237); ">
  <div class="container" style="padding-top: 40px;">
    <div class="row">
      <div class="col-sm-12 ex text-center">
<p>EXPLORE</p>
      </div>
<!-- COL1 -->
      <div class="col-sm-3">
        <div class="col-sm-12 corner">
<img src="IMG/rand4 bella.jpg" style="width: 100%; height: 185px;" alt="">
        </div>
        <div class="col-sm-12 sub">
<p>FEATURES</p>
        </div>
      </div>

      <!-- COL2 -->
      <div class="col-sm-3">
        <div class="col-sm-12 corner">
<img src="IMG/couple bella.jpg" style="width: 100%; height: 185px;" alt="">
        </div>
        <div class="col-sm-12 sub">
<p>BN TV</p>
        </div>
      </div>

      <!-- COL3 -->
      <div class="col-sm-3">
        <div class="col-sm-12 corner">
<img src="IMG/woman bella.jpeg" style="width: 100%; height: 185px;" alt="">
        </div>
        <div class="col-sm-12 sub">
<p>EVENTS</p>
        </div>
      </div>

      <!-- COL4 -->
      <div class="col-sm-3">
         <div class="col-sm-12 corner">
<img src="IMG/black bella.jpg" style="width: 100%; height: 185px;" alt="">
        </div>
        <div class="col-sm-12 sub">
<p>CAREER</p>
        </div>
      </div>

    </div>
  </div>
  </div>
 <!-- ------------- -->



 <!-- 5TH ---------ROWS & COLS------------- -->
  <div class="body3" style="background-color: rgb(219, 217, 217); margin-top: 120px;">
  <div class="container" style="padding: 40px;">
    <div class="row">
      <div class="col-sm-12 need text-center">
<p>NEED MORE FUN STUFF?</p>
      </div>
      <div class="col-sm-12  text-center">
<p style="color: orange;">Checkout these stories from our network</p>
      </div>
<!-- COL1 -->
      <div class="col-sm-4">
         <div class="card" style="width:100%; height: 400px;">
  <img class="card-img-top" alt="Card image">
  <div class="card-body">
    <h5 class="card-title" style="font-family: 'Times New Roman', Times, serif; font-size: medium;">Nigerian-American Innovator John Imah’s Joins the Billion-Dollar Club With Fashion-Tech Startup, Spree AI</h5>
    <a href="" style="color: black;">TAKE ME THERE <i class="fas fa-caret-square-right" style="color: black;"></i></a>
  </div>
</div>
</div>
      <!-- COL2 -->
      <div class="col-sm-4">
          <div class="card" style="width:100%; height: 400px;">
  <img class="card-img-top" alt="Card image">
  <div class="card-body">
    <h5 class="card-title" style="font-family: 'Times New Roman', Times, serif; font-size: medium;">Nigerian-American Innovator John Imah’s Joins the Billion-Dollar Club With Fashion-Tech Startup, Spree AI</h5>
    <a href="" style="color: black;">TAKE ME THERE <i class="fas fa-caret-square-right" style="color: black;"></i></a>
  </div>
      </div>
</div>
      <!-- COL3 -->
      <div class="col-sm-4">
           <div class="card" style="width:100%; height: 400px;">
  <!-- <img class="card-img-top" src="IMG/" alt="Card image"> -->
   <a href="https://www.bellanaijaweddings.com/"></a>
  <div class="card-body">
    <h5 class="card-title" style="font-family: 'Times New Roman', Times, serif; font-size: medium;">This Outdoor Wedding Decor Was Straight Out of a Fairytale</h5>
    <a href="" style="color: black;">TAKE ME THERE <i class="fas fa-caret-square-right" style="color: black;"></i></a>
  </div>
</div>
</div>

    </div>
  </div>
  </div>
 <!-- ------------ -->


 <footer>

<div class="footer">
  <ul>
<li><a href=""><i class='fab fa-facebook-f' style="color: black; font-size: 18px;"></i></a></li>
<li><a href=""><i class='fab fa-twitter' style="color: black; font-size: 18px; "></i></a></li>
<li><a href=""><i class='fab fa-pinterest-p' style="color: black; font-size: 18px;"></i></a></li>
<li><a href=""><i class='fab fa-instagram' style="color: black; font-size: 18px20px;"></i></a></li>
<li><a href=""><i class='fab fa-youtube' style="color: black; font-size: 18px;"></i></a></li>
<li><a href=""><i class='fab fa-whatsapp' style="color: black; font-size: 18px;"></i></a></li>
<li><a href=""><i class='fab fa-tiktok' style="color: black; font-size: 18px;"></i></a></li>
</ul>
</div>

<div class="down">
  <ul>
    <li><a href="#">HOME</a></li>
    <li><a href="#">ABOUT US</a></li>
    <li><a href="#">TEAM</a></li>
    <li><a href="#">TERMS AND CONDITIONS</a></li>
    <li><a href="#">PRIVACY POLICY</a></li>
    <li><a href="#">COPYRIGHT</a></li>
  </ul>
</div>
<hr class="hr">

<div class="below">

<div class="bn">
  <p>© 2022 BellaNaija. All rights reserved</p>
</div>

<div class="text">
  <p>BellaNaija is not responsible for the content of external sites and news culled therefrom.</p>
</div>

<div class="bnj">
  <img src="IMG/logo.png" alt="">
</div>

</div>


 </footer>


</body>
</html>