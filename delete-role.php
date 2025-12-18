<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $role_id=$_GET['id']; 
    $stmt = $conn->prepare("DELETE FROM roles where id=?"); 
    $stmt->bind_param("i", $role_id); 
    $result=$stmt->execute(); 
    $stmt->close(); 
    $conn->close(); 
    if($result) { 
        $_SESSION['success']="Role deleted successfully.."; 
    } else { 
        $_SESSION['error']="Something went wrong."; 
    } 
    header('Location: roles.php'); 
} else { 
    $_SESSION['error']="Something went wrong."; 
    header('Location: index.php'); 
} 
?>

