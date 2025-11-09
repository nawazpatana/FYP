<?php

@include 'dbcon.php';

if(isset($_POST['order_btn'])){

   $name = $_POST['name'];
   $number = $_POST['number'];
   $email = $_POST['email'];
   $method = $_POST['method'];
   $flat = $_POST['flat'];
   $street = $_POST['street'];
   $city = $_POST['city'];
   $country = $_POST['country'];
   $pin_code = $_POST['pin_code'];

   $cart_query = mysqli_query($con, "SELECT * FROM `cart`");
   $price_total = 0;
   if(mysqli_num_rows($cart_query) > 0){
      while($product_item = mysqli_fetch_assoc($cart_query)){
         $product_name[] = $product_item['name'] .' ('. $product_item['quantity'] .') ';
         $product_price = ((int)$product_item['price'] * $product_item['quantity']);
         $price_total += $product_price;
      };
   };

   $total_product = implode(', ',$product_name);
   $detail_query = mysqli_query($con, "INSERT INTO `order`(name, number, email, method, flat, street, city, country, pin_code, total_products, total_price) VALUES('$name','$number','$email','$method','$flat','$street','$city','$country','$pin_code','$total_product','$price_total')") or die('query failed');

   if($cart_query && $detail_query){
      echo "
      <div class='order-message-container' id='slip'>
      <div class='message-container'>
         <h2> Thanks for shopping !</h2>
         <div class='customer-details' id='c_detail'>
            <p> Your Name : <span>".$name."</span> </p>
            <p> Your Number : <span>".$number."</span> </p>
            <p> Your Email : <span>".$email."</span> </p>
            <p> Your Address : <span>".$flat.", ".$street.", ".$city.", ".$country." - ".$pin_code."</span> </p>
            <p> Total Products:<span>".$total_product."</span>
            <p>Your Total Price is :<span>PKR".$price_total."/-
            <p> Your Payment mode : <span>".$method."</span> </p>
            <p>(Your order is diliver with in a week)</p>
         </div>
         <a href='' id='download'>Download Slip</a>
            <p class='btn_c'><a href='gems.php' class='btn'>continue shopping</a></p>

         </div>
      </div>
      ";
   }

}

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
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	 <link rel="icon" type="image/x-icon" href="images/favicon (2).ico">
	
<script src="html2canvas.min.js"></script>
<script> document.getElementById("download").onclick=function() {
   const slipimage=document.getElementById("c_detail");

   html2canvas(slipimage).then((canvas)=>{
     const img= canvas.toDataURL("image/png");
     var anchor = document.createElement('a');
     anchor.setAttribute("href",img);
     anchor.setAttribute("download","Order_slip.png");
     anchor.click();
     anchor.remove();

   });
   
};  </script>

</head>
<body>
<header>
		<div class="logo">	
			  <a href="shoppingcart.php">  Gems <span style="color: brown;"> Bazar</span> </a>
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
<div class="pay">
   <p>If you Pay Online then <a href="payd.html">click here</a></p>
</div>

<div class="container">

<section class="checkout-form">

   <h1 class="heading">Complete your order</h1>

   <form action="" method="post">

   <div class="display-order">
      <?php
         $select_cart = mysqli_query($con, "SELECT * FROM `cart`");
         $total = 0;
         $grand_total = 0;
         if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
            $total_price = ((int)$fetch_cart['price'] * $fetch_cart['quantity']);
            $grand_total = $total += $total_price;
      ?>
      <span><?= $fetch_cart['name']; ?>(<?= $fetch_cart['quantity']; ?>)</span>
      <?php
         }
      }else{
         echo "<div class='display-order'><span>your cart is empty!</span></div>";
      }
      ?>
      <span class="grand-total"> Grand Total : PKR<?= $grand_total; ?>/- </span>
   </div>

      <div class="flex">
         <div class="inputBox">
            <span>Your Name</span>
            <input type="text" placeholder="Enter your name" name="name" required>
         </div>
         <div class="inputBox">
            <span>Your Number</span>
            <input type="number" placeholder="Enter your number" name="number" required>
         </div>
         <div class="inputBox">
            <span>Your Email</span>
            <input type="email" placeholder="Enter your email" name="email" required>
         </div>
         <div class="inputBox">
            <span>Payment Method</span>
            <select name="method" >
               <option value="Cash on delivery" selected>cash on devlivery</option>
               <option value="Online Payment" selected> Online Payment</option>
                 
            
            </select>
         </div>
         <div class="inputBox">
            <span>Address line 1</span>
            <input type="text" placeholder="e.g. Flat no." name="flat" required>
         </div>
         <div class="inputBox">
            <span>Address line 2</span>
            <input type="text" placeholder="e.g. Street name" name="street" required>
         </div>
         <div class="inputBox">
            <span>City</span>
            <input type="text" placeholder="e.g. Rawalpindi" name="city" required>
         </div>
     
         <div class="inputBox">
            <span>Country</span>
            <input type="text" placeholder="e.g. Pakistan" name="country" required>
         </div>
         <div class="inputBox">
            <span>Pin code</span>
            <input type="text" placeholder="e.g. 123456" name="pin_code" required>
         </div>
      </div>
      <input type="submit" value="order now" name="order_btn" class="order_btn">
   </form>

</section>

</div>


   
</body>
</html>