<?php 
include_once('connection.php'); 
session_start(); 
if(isset($_GET['id'])) { 
    $id = $_GET['id']; 
    $query = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
?>
        <div class="product-details">
            <img src="<?php echo $row['file']; ?>" alt="<?php echo $row['name']; ?>">
            <h2><?php echo $row['name']; ?></h2>
            <p>Price: ₹<?php echo $row['unit_price']; ?></p>
            <p>Discount: <?php echo $row['discount']; ?>%</p>           
             <p>Quantity: <?php echo $row['quantity']; ?></p>
            <p>Status: <?php echo $row['status']; ?></p>
          <p>Rating: <?php echo $row['rating']; ?></p>

            <p>Description: <?php echo $row['description']; ?></p>
        </div>
<?php 
    
    } else {
        echo "Product not found.";
    }
} else {
    echo "Product ID not provided.";
    
}
?>