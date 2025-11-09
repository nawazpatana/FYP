<?php 

@include 'dbcon.php';

if(isset($_POST['add_to_cart'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   $select_cart = mysqli_query($con, "SELECT * FROM `cart` WHERE name = '$product_name'");

   if(mysqli_num_rows($select_cart) > 0){
      ?>
    <script> 
     alert("This Product is Al ready in the Cart");
     header('location:gems.php'); 
    </script>

      <?php
   }else{
      $insert_product = mysqli_query($con, "INSERT INTO `cart`(name, price, image, quantity) VALUES('$product_name', '$product_price', '$product_image', '$product_quantity')");
    ?>
    <script> 
    alert("Product Add to the Cart Successful");
   </script>
    <?php 

   }

}
?>

<!DOCTYPE html>

<html>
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
	
	
	<script >
	                     function facb(){
		                 window.open("https://www.facebook.com/me/");
		                }

                         function twet(){
							 window.open("https://twitter.com/SayedYasirMehdi");
						 } 

						function insta(){
							window.open("https://www.instagram.com/sayed.yasirmehdi.3/");
						}

						function ld(){
							window.open("https://www.linkedin.com/in/sayed-yasir-7a370b189");
						}

						function whatsapp(){
							window.open("https://wa.me/923089380709");
						}

				
		
	</script>

				  
	</head>
<body>

     
	<a href="https://wa.me/923089380709" class="whatsapp_float" target="_blank"> 
		<i class="fa fa-whatsapp whatsapp-icon"></i>	
	</a>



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
		            
				<div class="profile">

				<a href="user.php"><i class="fas fa-user"> </i></a>
				</div>
	</header>
 
	
	<div class="featured">
         <img src='images/bgimage/gb.png'>
		 </div>	
		<div class="feature">
		<a href="gems.php" > <button>See More<i class="fas fa-arrow-circle-right"></i></button></a>
		<h1>Gems <span style="color: brown;"> Bazar</h1></span>
		
	</div>
	 


	
	 <div class="container">
	 <section class="products">

		<h1 class="heading">Latest Gemstone</h1>
		
		<div class="box-container">
		<?php
   
   $select_products = mysqli_query($con, "SELECT * FROM lproducts");
   if(mysqli_num_rows($select_products) > 0){
	  while($fetch_product = mysqli_fetch_assoc($select_products)){
   ?>

   <form action="" method="post">
	  <div class="box">
		 <img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="">
		 <h3><?php echo $fetch_product['name']; ?></h3>
		 <div class="price">PKR <?php echo $fetch_product['price']; ?>/gm</div>
		 <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
		 <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
		 <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
		 <input type="submit" class="btn" value="Add to cart" name="add_to_cart">
	  </div>
   </form>
   <script>document.querySelector('.search input').addEventListener('keyup', function(e) {
    document.querySelectorAll('.products .box-container .box h3').forEach((val) => val.parentElement.parentElement.style.display = "none")
    document.querySelectorAll('.products .box-container .box h3').forEach((val) => {
        if (val.textContent.includes(e.target.value)) {
            val.parentElement.parentElement.style.display = "block"
        }
    })
})</script>
   <?php
	  };
   };
   ?>
		
	</div>
	 </section>


	  <section class="products">

		<h1 class="heading">Latest Raw gems</h1>
		
		<div class="box-container">
		<?php
      
      $select_products = mysqli_query($con, "SELECT * FROM lraw_products");
      if(mysqli_num_rows($select_products) > 0){
         while($fetch_product = mysqli_fetch_assoc($select_products)){
      ?>

       <form action="" method="post">
         <div class="box">
            <img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="">
            <h3><?php echo $fetch_product['name']; ?></h3>
            <div class="price">PKR <?php echo $fetch_product['price']; ?>/gm</div>
            <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
            <input type="submit" class="btn" value="Add to cart" name="add_to_cart">
         </div>
       </form> 
 
      <?php
         };
      };
      ?>
		  
		</div>
	</section>
	
	  <section class="products">

<h1 class="heading">Latest Dried Fruit</h1>

<div class="box-container">
<?php

$select_products = mysqli_query($con, "SELECT * FROM ldried_fruit");
if(mysqli_num_rows($select_products) > 0){
 while($fetch_product = mysqli_fetch_assoc($select_products)){
?>

<form action="" method="post">
 <div class="box">
	<img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="">
	<h3><?php echo $fetch_product['name']; ?></h3>
	<div class="price">PKR <?php echo $fetch_product['price']; ?>/gm</div>
	<input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
	<input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
	<input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
	<input type="submit" class="btn" value="Add to cart" name="add_to_cart">
 </div>
</form> 

<?php
 };
};
?>
  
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