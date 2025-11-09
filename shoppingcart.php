<?php

@include 'dbcon.php';

if(isset($_POST['update_btn'])){
   $update_value = $_POST['update_quantity'];
   $update_id = $_POST['update_quantity_id'];
   $update_quantity_query = mysqli_query($con, "UPDATE `cart` SET quantity = '$update_value' WHERE id = '$update_id'");
   if($update_quantity_query){
      header('location:shoppingcart.php');
   }
};

if(isset($_GET['remove'])){
   $remove_id = $_GET['remove'];
   mysqli_query($con, "DELETE FROM `cart` WHERE id = '$remove_id'");
   header('location:shoppingcart.php');
};

if(isset($_GET['delete_all'])){
   mysqli_query($con, "DELETE FROM `cart`");
   header('location:shoppingcart.php');
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0,user-scalable=no">
    <title>Gems Bazar</title>
	 <link rel="stylesheet" type="text/css" href="css/design.css">
	 <link href="fontawesome/css/all.css" rel="stylesheet">
	 <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
	 <link href="https://fonts.googleapis.com/css2?family=Akaya+Kanadaka&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	 <link rel="icon" type="image/x-icon" href="images/favicon (2).ico">
	

</head>
<body>
<a href="https://wa.me/923405010109" class="whatsapp_float" target="_blank"> 
		<i class="fa fa-whatsapp whatsapp-icon"></i>	
	</a>


	<header>
		<div class="logo">	
			  <a href="gems.php">  Gems <span style="color: brown;"> Bazar</span> </a>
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
		            
				<div class="profile">

				<a href="user.php"><i class="fas fa-user"> </i></a>
				</div>
	</header>
 


<div class="cart-container">
   <h1 class="shop_head">
       Shopping Cart
       <hr class="bottom_line">
   </h1>
<section class="shopping-cart">

   <table>

      <thead>
         <th>Image</th>
         <th>Name</th>
         <th>Price</th>
         <th>Quantity</th>
         <th>Total price</th>
         <th>Action</th>
      </thead>

      <tbody>

         <?php 
         
         $select_cart = mysqli_query($con, "SELECT * FROM `cart`");
         $grand_total = 0;
         if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
         ?>

         <tr>
            <td><img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" height="100" alt=""></td>
            <td><?php echo $fetch_cart['name']; ?></td>
            <td>PKR<?php echo ((int)$fetch_cart['price']); ?>/-</td>
            <td>
               <form action="" method="post">
                  <input type="hidden" name="update_quantity_id"  value="<?php echo $fetch_cart['id']; ?>" >
                  <input type="number" name="update_quantity" min="1"  value="<?php echo $fetch_cart['quantity']; ?>" >
                  <input type="submit" value="update" name="update_btn">
               </form>   
            </td>
            <td>PKR<?php echo $sub_total = ((int)$fetch_cart['price'] * (int)$fetch_cart['quantity']); ?>/-</td>
            <td><a href="shoppingcart.php?remove=<?php echo $fetch_cart['id']; ?>" onclick="return confirm('Are you sure to remove item from cart?')" class="delete-btn"> <i class="fas fa-trash"></i> remove</a></td>
         </tr>
         <?php
           $grand_total += $sub_total;  
            };
         };
         ?>
         <tr class="table-bottom">
            <td><a href="gems.php" class="option-btn" style="margin-top: 0;">Continue</a></td>
            <td colspan="3">Grand total</td>
            <td>PKR<?php echo $grand_total; ?>/-</td>
            <td><a href="shoppingcart.php?delete_all" onclick="return confirm('Are you sure you want to delete all?');" class="delete-btn"> <i class="fas fa-trash"></i> delete all </a></td>
         </tr>

      </tbody>

   </table>


   <div class="checkout-btn">
      <a href="checkout.php" class="btn <?= ($grand_total > 1)?'':'disabled'; ?>">procced to checkout</a>
   </div>
   
</section>
<footer>
	       
          <div class="row1">
      
             <div class="col">
               <h1>Gems<Span style="color: brown;">&nbsp; Bazar</Span></h1><br>
               <p>Gems Bazar is an e-commerce website. 
              It is a platform where sellers can 
              sell their products and clients/ customers 
              get his/her desired products like Raw Gems ,Gemstone,Dried Fruit</p> 
            </div>
         <div class="col"  id="row_office">
            <h3>Office</h3><br>
            <a href="" ><i class="fas fa-gem"></i>&nbsp;&nbsp; Gems Bazar</a><br>
             <a href="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fas fa-map-marker-alt"></i>&nbsp;&nbsp;&nbsp; Gilgit baltistan</a><br>
            <a href="">&nbsp;&nbsp;&nbsp;<i class="fas fa-envelope"></i>&nbsp; &nbsp;&nbsp;g@gmail.com </a><br>
            <a href="">&nbsp;&nbsp;&nbsp;<i class="fas fa-phone"></i>&nbsp;&nbsp;&nbsp; 03089380709</a> 
         </div>
         <div  class="col" id="row_cont">
              <h2>Contact us</h2><br>
                  <div class="social-icon">
                 <i onclick="facb()" class="fab fa-facebook"></i>
                 <i onclick="twet()" class="fab fa-twitter"></i>
                 <i onclick="insta()" class="fab fa-instagram-square"></i>
                 <i onclick="ld()" class="fab fa-linkedin"></i>
                 <i onclick="whatsapp()" class="fab fa-whatsapp-square"></i>
             </div>
        </div>
                    
         
     </div> 
 
   
</footer>
</div>
   

</body>
</html>