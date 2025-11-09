<?php 
@include 'dbcon.php';

if(isset($_POST['forget'])){

   $email = $_POST['email'];
   $password = $_POST['password'];
   $retype_pass = $_POST['retype_password'];

   $pass =password_hash($password,PASSWORD_BCRYPT);


   if ($_POST["password"] === $_POST["retype_password"]) {
   
    $email_check = "select * from user_form where email ='$email'";
    $query =mysqli_query($con,$email_check);

    $email_count = mysqli_num_rows($query);

       if($email_count)
      {
        $forget_password = "UPDATE user_form SET password='$pass' WHERE email = '$email'";
        $forget= mysqli_query($con, $forget_password);
  
          ?>
          <script>
            alert("Password Change Successfully");
            header('location:login.php');
          </script>
          
          <?php
      
      }else{

        $message[] ="Email doesn't Exist ";
   
      }
    }
 else{
     $message[]="Password not matched";
 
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
     <script>
      function sp() {
        var x = document.getElementById("pas");
        if (x.type == "password") {
          x.type = "text";
        } else {
          x.type = "password";
        }
      }

      function srp() {
        var x = document.getElementById("rshp");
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
      <h3>Change Password</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
            <input type="email" name="email" id="em" class="box"  placeholder="Enter Your Email" required />
            <input type="password" name="password" id="pas" class="box" placeholder="Enter Your Password" required />
            <i  onclick="sp()" class="fas fa-eye-slash"></i>
            <input type="password" name="retype_password" id="rshp" class="box" placeholder="Retype Your Password" required />
            <i  onclick="srp()" class="fas fa-eye-slash"></i>
            <button type="submit" class="btn" name="forget" >Change</button>
          </form>
         </div>
       </div>

     
</body>
</html>

