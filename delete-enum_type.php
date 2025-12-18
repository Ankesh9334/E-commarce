<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $enum_id=$_GET['id']; 
    $stmt = $conn->prepare("DELETE FROM enum_types where id=?"); 
    $stmt->bind_param("i", $enum_id); 
    $result=$stmt->execute(); 
    $stmt->close(); 
    $conn->close(); 
    if($result) { 
        $_SESSION['success']="Enum Type deleted successfully.."; 
    } else { 
        $_SESSION['error']="Something went wrong."; 
    } 
    header('Location: enum_types.php'); 
} else { 
    $_SESSION['error']="Something went wrong."; 
    header('Location: index.php'); 
} 
?>

