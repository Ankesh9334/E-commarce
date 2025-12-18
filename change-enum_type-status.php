<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $enum_id=$_GET['id']; 
    $stmt = $conn->prepare("SELECT *from enum_types where id=?"); 
    $stmt->bind_param("i", $enum_id); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    if($result->num_rows) { 
        $enum=$result->fetch_object(); 
        $status=$enum->status ? 0 : 1; 
        $message=$enum->status ? 'deactivated' : 'activated'; 
        $stmt = $conn->prepare("UPDATE enum_types set status= ? where id=?"); 
        $stmt->bind_param("ii", $status, $enum_id); 
        $result=$stmt->execute(); 
        $stmt->close(); 
        $conn->close(); 
        if($result) { 
            $_SESSION['success']="Enum Type $message successfully.."; 
        } else { 
            $_SESSION['error']="Something went wrong."; 
        } 
        header('Location: enum_types.php'); 
    } else { 
        $_SESSION['error']="Something went wrong."; 
        header('Location: enum_types.php'); 
    } 
} else { 
    $_SESSION['error']="Something went wrong."; 
    header('Location: index.php'); 
} 
?>