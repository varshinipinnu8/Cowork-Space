<?php
	session_start();
	require 'dbconfig/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Blocks</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Tangerine">
<link rel="stylesheet" type="text/css" href="css/v9.css">

<style>
* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
}

/* Style the header */
.header {

 background-image:url('imagesback.png');
  background-position: center;
  width:100%;
  
  min-height: 100%;
 
  padding: 40px;
  text-align: center;
}

/* Style the top navigation bar */
.topnav {
  overflow: hidden;
  background-color: #333;
}
.tangerine {
  font-family: "Comic Sans MS", cursive, sans-serif;
  font-size:20px;
 

}

/* Style the topnav links */
.topnav  {
  float: left;
  display: block;
  color: #f2f2f2;
  text-align: left;
  padding: 14px 16px;
  text-decoration: none;
  width:100%;
}

/* Change color on hover */


.datas{
	padding:60px;
    text-align:center;
    margin: 0 auto;
    text-align: center;

  
}

div.gallery {
  margin-right:20px;
  border: 1px solid #BFBFBF;
  width: 350px;
  box-shadow: 10px 10px 5px #aaaaaa;
  transition: transform .2s;
  
      display: inline-block;
    vertical-align:top;
  

}

div.gallery:hover {
  transform: scale(1.10); 
}

div.gallery img {
padding:none;
    width:350px;
	 height:290px;
	 
}



div.desc {
  padding: 15px;
  text-align: center;
  background-color:white;
}
img{

     width:200px;
	 height:300px;

}
.choose
{
	background-image:linear-gradient(to bottom right,#9980FA,#D980FA);
	width:40%;
	padding-top:5px;
	padding-bottom:5px;
	padding-left:5px;
	padding-right:1px;
	text-align:center;
	font-size:18px;
	font-weight:bold;
	color:white;
	outline:none;
	border-radius:20px;
}

.dropdown{

background-color: #4CAF50;
  width:40%;
  color: white;
  padding: 8px;
  font-size: 16px;
  border: none;
  cursor: pointer;

}

.dropdown-content{
  color: black;
  padding: 12px 16px;
}



</style>
</head>
<body>

<div class="header" >
  <h1> &nbsp;&nbsp;</h1>
</div>

<div class="topnav">
  <div class="tangerine">VIT AP</div>
  
</div><br><br>
  <form class="halls" action="adminblocks.php" method="post">
    <div class="datas" style="background-image:linear-gradient(to bottom right,#079992,#b8e994);">
        
        <div class="gallery">
            <div class="desc">
                <img src="imgs/AB1.jpeg" width="250px" height="300px" style="text-decoration:none;  " >
                <font style="font-size:20px;font-weight:bold;">AB1</font><br><br>
                &nbsp;&nbsp;
                <input class="choose" type="submit" name="cubicle" value="View" formaction="AB1.php">
            </div>
        </div>

        <div class="gallery">
            <div class="desc">
                <img src="imgs/AB2.jpeg" style="text-decoration:none;" target="_blank">
                <font style="font-size:20px;font-weight:bold;">AB2</font><br><br>
                &nbsp;&nbsp;
                <input class="choose" type="submit" name="meeting" value="View" formaction="AB2.php">
            </div>
        </div>

        <div class="gallery">
            <div class="desc">
                <img src="imgs/CB.jpeg" style="text-decoration:none;" target="_blank">
                <font style="font-size:20px;font-weight:bold;">CB</font><br><br>
                &nbsp;&nbsp;
                <input class="choose" type="submit" name="seminar" value="View" formaction="CB.php">
            </div>
        </div>

    </div>

</form>
<a href="user2.php" target="_blank"><button class="bottom">Live Chat with Admin</button></a>
</body>
</html>
