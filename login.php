<?php

include 'dbcon.php';
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($con, $_POST['email']);
   $pass = mysqli_real_escape_string($con, md5($_POST['password']));

   $select = mysqli_query($con, "SELECT * FROM `user_form` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['id'];
      header('location:indext.php');
   }else{
      $message[] = 'incorrect email or password!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0,user-scalable=no">
    <title>Gems Bazar</title>
	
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
<script>

function sp() {
        var x = document.getElementById("pas");
        if (x.type == "password") {
          x.type = "text";
        } else {
          x.type = "password";
        }
      }
</script>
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
      <h3>login now</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
      <input type="email" id="em" name="email" placeholder="enter email" class="box" required>
      <input type="password" id="pas" name="password" placeholder="enter password" class="box" required>
      <i  onclick="sp()" class="fas fa-eye-slash"></i>
      <input type="submit" name="submit" value="login now" class="btn">
      <a href="frget.php"> Forget Password</a>
      <p>don't have an account? <a href="register.php">regiser now</a></p>
   </form>

</div>

</body>
</html>