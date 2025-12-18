<?php 
session_start(); 
include_once('connection.php'); 
include 'layouts/head.php'; 

if(isset($_SESSION['auth_user'])) { 
    $query = "SELECT * FROM products"; 
    $result = mysqli_query($conn, $query); 
?>
    <div class="row">
        <?php 
        while($row = mysqli_fetch_assoc($result)) { 
        ?>
            <div class="card my-0" style="width: 21rem;">
                <img src="<?php echo $row['file']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">

                
               <!-- <img src="<?php echo $row['file']; ?>" style="width: 100px; height: 100px; object-fit: cover;" class="card-img-top" alt="<?php echo $row['name']; ?>">   -->



                <div class="card-body">
                    <h5 class="card-title"><?php echo $row['name']; ?></h5>
                  <p class="card-text">Price: ₹<?php echo $row['unit_price']; ?></p>
                    <p class="card-text">Discount: <?php echo $row['discount']; ?>%</p>
                    <p class="card-text">Quantity: <?php echo $row['quantity']; ?></p>
                    <p class="card-text">Rating: 
                        <?php 
                        if(isset($row['rating'])) { 
                            $rating = $row['rating']; 
                            for($i=1; $i<=5; $i++) { 
                                if($i <= $rating) { 
                                    echo '<i class="fa fa-star" style="color: #FFD700;"></i>'; 
                                } else { 
                                    echo '<i class="fa fa-star-o" style="color: #ccc;"></i>'; 
                                } 
                            } 
                        } else { 
                        echo 'No Rating'; 
                        } 
                        ?>
                    </p>
                    <p class="card-text"><?php echo $row['description']; ?></p>
                    <a href="<?php echo $row['file']; ?>" class="btn btn-primary">View Product</a>
                </div>
            </div>
        <?php 
        } 
        ?>
    </div>
<?php 
include 'layouts/script.php'; 
} else { 
    header('Location: index.php'); 
} 
?>
