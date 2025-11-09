<?php
@include 'dbcon.php'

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
			  <a href="admin_page.php">  Gems <span style="color: brown;"> Bazar</span> </a>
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

				<li><a href="admin_page.php"><i class="fas fa-user"></i></i>&nbsp;&nbsp;Admin</a></li>
        <li><a href="ladmin.php" >&nbsp;Add Latest</a></li>
        <li><a href="orderdetail.php">&nbsp;Orders</a></li>
			</ul>
		
</header>
 <?php 
 
 if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($con, "DELETE FROM `order` WHERE id=$id");
   header('orderdetail.php');

};
 
 ?>


    <div class="order_container">
    <div class="heading"> Received Order </div>
    <table class="order_detail">
      <thead>
        <tr>
          
        <th>Order Id</th>
        <th>Name </th>
        <th>Number </th>
        <th>Email</th>
        <th>Method</th>
        <th>Flat </th>
        <th>Street </th>
        <th>City</th>
        <th>Country </th>
        <th>Pin Code</th>
        <th>Total Product</th>
        <th>Total Price</th>
        <th>Action</th>        
  
        </tr>
      
      </thead> 
      <?php 
         
         $select= mysqli_query($con, "SELECT * FROM `order`");
         
         if(mysqli_num_rows($select) > 0){
            while($row = mysqli_fetch_assoc($select)){
         ?>
         <tr>
          <td><?php echo $row['id'];?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['number']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['method']; ?></td>
          <td><?php echo $row['flat']; ?></td>
          <td><?php echo $row['street']; ?></td>
          <td><?php echo $row['city']; ?></td>
          <td><?php echo $row['country']; ?></td>
          <td><?php echo $row['pin_code']; ?></td>
          <td><?php echo $row['total_products']; ?></td>
          <td><?php echo $row['total_price']; ?></td>
    
          <td> <a href="orderdetail.php?delete=<?php echo $row['id']; ?>" class="clear_btn" id="d_btn"> <i class="fas fa-trash"></i> Clear</a></td>

         </tr>
    
     <?php 
           };
         };
      ?>
    
    </table>

    </div>
</body>
</html>