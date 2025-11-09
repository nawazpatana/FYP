<?php

@include 'dbcon.php';

if(isset($_POST['add_product'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_FILES['product_image']['name'];
   $product_type  =$_POST['product_type'];
   $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
   $product_image_folder = 'uploaded_img/'.$product_image;

   if(empty($product_name) || empty($product_price) || empty($product_image) || empty($product_type) ){
      ?>
      <script>
      alert("Please fill out all input");
     
     </script>
     <?php
   }else{
      
         
       if($product_type=="gems"){
             
        $insert = "INSERT INTO products(name, price, image) VALUES('$product_name', '$product_price', '$product_image')";
        $upload = mysqli_query($con,$insert);
        if($upload){
        move_uploaded_file($product_image_tmp_name, $product_image_folder);
        ?>
        <script>
        alert("New product added");
       
       </script>
       <?php
        }else{
         ?>
         <script>
         alert("Product could not add");
        
        </script>
        <?php
            }


       }elseif($product_type =="raw"){
        $insert = "INSERT INTO raw_product(name, price, image) VALUES('$product_name', '$product_price', '$product_image')";
        $upload = mysqli_query($con,$insert);
        if($upload){
        move_uploaded_file($product_image_tmp_name, $product_image_folder);
        ?>
        <script>
        alert("New product added");
       
       </script>
       <?php
        }else{
         ?>
         <script>
         alert("Product could not add");
        
        </script>
        <?php
            }

       }else{

        $insert = "INSERT INTO dried_fruit(name, price, image) VALUES('$product_name', '$product_price', '$product_image')";
        $upload = mysqli_query($con,$insert);
        if($upload){
        move_uploaded_file($product_image_tmp_name, $product_image_folder);
        ?>
        <script>
        alert("New product added");
       
       </script>
       <?php
        }else{
         ?>
         <script>
         alert("Product could not add");
        
        </script>
        <?php
            }
        }  
 
   }



};

if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($con, "DELETE FROM products WHERE id=$id");
   header('location:admin_page.php');
   
   mysqli_query($con,"DELETE FROM raw_product WHERE id=$id");
   header('location:admin_page.php');
   
   mysqli_query($con, "DELETE FROM dried_fruit WHERE id=$id");
   header('location:admin_page.php');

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
<header>
		<div class="logo">	
			  <a href="indext.php">  Gems <span style="color: brown;"> Bazar</span> </a>
		</div>   
			
	
			
			<ul class="nav">
				<li><a href="indext.php"><i class="fas fa-home"></i>&nbsp;&nbsp;Home</a></li>
				<li><a href="gems.php"><i class="fa fa-product-hunt"></i>&nbsp;&nbsp;Product</a></li>
			
				
				<li><a href="#"><i class="fa fa-list-alt" ></i>&nbsp;&nbsp;Category<i class="fas fa-caret-down"></i></a>
				 <ul class="nav1">
					 <li><a href="gems.php"><i class="fas fa-gem"></i>&nbsp;Gemstone</a></li>
					 <li><a href="raw gems.php"><i class="fas fa-registered">&nbsp;</i>Raw Gems</a></li>
					 <li><a href="dried.php"><i class="fas fa-apple-alt"></i>&nbsp;Dried Fruits</a></li>
				 </ul>
			   
				</li>

				<li><a href="admin_login.php"><i class="fas fa-user"></i></i>&nbsp;&nbsp;Admin</a></li>
            <li><a href="ladmin.php" >&nbsp;Add Latest</a></li>
            <li><a href="orderdetail.php">&nbsp;Orders</a></li>
			</ul>
		
</header>
     

<div class="admin_container" style="background-image: url(images/bgimage/db.png);">
    
   <div class="admin-product-form-container">

      <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
         <h3>add a new product</h3>
         <input type="text" placeholder="Enter product name" name="product_name" class="box">
         <input type="number" placeholder="Enter product price" name="product_price" class="box">
         <input type="file"   accept="image/png, image/jpeg, image/jpg" name="product_image" class="box">
         
         <div class="box">
         <p>Category<p> 
         <label>
            <input type="radio" name="product_type" value="gems">gems
           </label>
        <label>
            <input type="radio" name="product_type" value="raw" >raw
        </label>
       <label>
          <input type="radio" name="product_type" value="dried" >dried
        </label> 
    
    </div>

        <input type="submit" class="admin_btn" name="add_product" value="Add product">
      </form>

   </div>

   <?php

   $select = mysqli_query($con, "SELECT * FROM products");

   ?>
    

     
   <div class="product-display">
     <h3 style="color:#fba500;font-size:2em;text-align: center;margin-top:2em;"> Gems Stone </h3> 
      <table class="product-display-table">
         <thead>
         <tr>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Product Price</th>
            <th>Action</th>
         </tr>
         </thead>
         <?php while($row = mysqli_fetch_assoc($select)){ ?>
         <tr>
            <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="60px" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>Pkr &nbsp;&nbsp;<?php echo $row['price']; ?>/gm</td>
            <td>
                <a href="gems_update.php?edit=<?php echo $row['id']; ?>" class="admin_btn"> <i class="fas fa-edit"></i> edit </a>
                <a href="admin_page.php?delete=<?php echo $row['id']; ?>" class="admin_btn" id="d_btn"> <i class="fas fa-trash"></i> delete </a>
            </td>
         </tr>
         <?php } ?>
      </table>
   </div>

   <?php

   $select_raw = mysqli_query($con, "SELECT * FROM raw_product");

   ?>


    
<div class="product-display">

   <h3 style="color:#fba500;font-size:2em;text-align: center;">Raw Stone</h3>
      <table class="product-display-table">
         <thead>
         <tr>
            <th>product image</th>
            <th>product name</th>
            <th>product price</th>
            <th>action</th>
         </tr>
         </thead>
         <?php while($row = mysqli_fetch_assoc($select_raw)){ ?>
         <tr>
            <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="60px" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>Pkr &nbsp;&nbsp;<?php echo $row['price']; ?>/gm</td>
            <td>
                <a href="raw_update.php?edit=<?php echo $row['id']; ?>" class="admin_btn"> <i class="fas fa-edit"></i> edit </a>
                <a href="admin_page.php?delete=<?php echo $row['id']; ?>" class="admin_btn" id="d_btn"> <i class="fas fa-trash"></i> delete </a>
            </td>
         </tr>
         <?php } ?>
      </table>
   </div>

   <?php

$select_dried = mysqli_query($con, "SELECT * FROM dried_fruit");

?>


<div class="product-display">

<h3 style="color:#fba500;font-size:2em;text-align: center; top:10px;">Dried Fruit</h3>
   <table class="product-display-table">
      <thead>
      <tr>
         <th>product image</th>
         <th>product name</th>
         <th>product price</th>
         <th>action</th>
      </tr>
      </thead>
      <?php while($row = mysqli_fetch_assoc($select_dried)){ ?>
      <tr>
         <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="60px" alt=""></td>
         <td><?php echo $row['name']; ?></td>
         <td>Pkr &nbsp;&nbsp;<?php echo $row['price']; ?>/kg</td>
         <td>
             <a href="dried_update.php?edit=<?php echo $row['id']; ?>" class="admin_btn"> <i class="fas fa-edit"></i> edit </a>
             <a href="admin_page.php?delete=<?php echo $row['id']; ?>" class="admin_btn" id="d_btn"> <i class="fas fa-trash"></i> delete </a>
         </td>
      </tr>
      <?php } ?>
   </table>
</div>



</div>


</body>
</html>