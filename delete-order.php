<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user']) && isset($_GET['id'])) { 
    $id = test_input($_GET['id']); 
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?"); 
    $stmt->bind_param("i", $id); 
    if($stmt->execute()) { 
        $_SESSION['success'] = "Order deleted successfully."; 
    } else { 
        $_SESSION['error'] = "Something went wrong."; 
    } 
    header("Location: orders.php"); 
} else { 
    header("Location: index.php"); 
} 

function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 
?>