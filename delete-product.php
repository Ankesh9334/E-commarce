<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $product_id=$_GET['id']; 
    $stmt = $conn->prepare("DELETE FROM products where id=?"); 
    $stmt->bind_param("i", $product_id); 
    $result=$stmt->execute(); 
    $stmt->close(); 
    $conn->close(); 
    if($result) { 
        $_SESSION['success']="Product deleted successfully.."; 
    } else { 
        $_SESSION['error']="Something went wrong."; 
    } 
    header('Location: product-list.php'); 
} else { 
    $_SESSION['error']="Something went wrong."; 
    header('Location: index.php'); 
} 
?>