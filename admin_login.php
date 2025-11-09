<?php

@include 'dbcon.php';

if (isset($_POST['login'])){
     $name = $_POST['admin_name'];
     $password = $_POST['password'];
  
   if(empty($name)||empty($password))
   {
     ?>
          <script>
           alert("Please fill out all input");
           </script>
     <?php

   }
   else{     
     $email_check = "SELECT * FROM admin_login WHERE name='$name' AND password='$password'";
     $query = mysqli_query($con,$email_check);
       
     if (mysqli_num_rows($query)==1){
      ?> 
           <script>
           alert("login Sucessful");
           location.replace("admin_page.php");
           </script>
           
         <?php
       
            
     }else{
        ?>
        
        <script>
           alert("Username and Password does not match please try again");
           </script>
        <?php
     }
   }
};

?>


<!DOCTYPE html>
<html lang="en">
<head>

<title>Gems Bazar</title> 
<link rel="stylesheet"href="css/style.css">
<link href="fontawesome/css/all.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<meta name="viewport" content="width=device-width, initial-scale=1.0,user-scalable=no">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Akaya+Kanadaka&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<link rel="icon" type="image/x-icon" href="images/favicon (2).ico">


</head>
<body>

<header>
		<div class="logo">	
			  <a href="indext.php">  Gems <span style="color: brown;"> Bazar</span> </a>
		</div>   
			
	
			
			<ul class="nav">
				<li><a href="indext.php"><i class="fas fa-home"></i>&nbsp;&nbsp;Home</a></li>
				<li><a href="gems.php"><i class="fa fa-product-hunt"></i>&nbsp;&nbsp;Product</a></li>
				<li><a href="login.php" ><i class="fas fa-user-circle"></i>&nbsp;&nbsp;Login</a></li>
				<li><a href="contact.html"><i class="fas fa-id-card-alt"></i>&nbsp;Contact</a></li>
				<li><a href="#"><i class="fa fa-list-alt" ></i>&nbsp;&nbsp;Category<i class="fas fa-caret-down"></i></a>
				 <ul class="nav1">
					 <li><a href="gems.php"><i class="fas fa-gem"></i>&nbsp;Gemstone</a></li>
					 <li><a href="raw gems.php"><i class="fas fa-registered">&nbsp;</i>Raw Gems</a></li>
					 <li><a href="dried.php"><i class="fas fa-apple-alt"></i>&nbsp;Dried Fruits</a></li>
				 </ul>
			   
				</li>

				<li><a href="admin_login.php"><i class="fas fa-user"></i></i>&nbsp;&nbsp;Admin</a></li>
			</ul>
		<form id="search_box">
		<div class="search">
			<label>
			<input type="search">
				<i class="fas fa-search"></i></label>
			</div>
		</form>
				<button class="header_cart">
				<a style="color: black;" href="shoppingcart.php">
					<i class="fas fa-shopping-bag"></i></a>
				</button>
		            
		
</header>

<div class="form-container " style="background-image:url(images/bgimage/db.png);width:100%;" >
   
<form action="" method="post" enctype="multipart/form-data">
      <h3>Admin login</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>

      <input type="text" id="em"  class="box" name="admin_name"  placeholder="Enter Name">
      <input type="password" class="box" name="password" placeholder="Enter Your Password" id="shp">
      <i  onclick="sp()" class="fas fa-eye-slash"></i>
      <input type="submit" value="Login" name="login" class="btn">

   </form>
   
</div>
<script>
   var x = document.getElementById("shp");
   function sp() {
       
        if (x.type == "password") {
          x.type = "text";
        } else {
          x.type = "password";
        }
      }

 </script>  
</body>
</html>