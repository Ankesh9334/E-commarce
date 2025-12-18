<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $role_menu_id=$_GET['id']; 
    $stmt = $conn->prepare("SELECT *from roles_menu where id=?"); 
    $stmt->bind_param("i", $role_menu_id); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    if($result->num_rows) { 
        $role_menu=$result->fetch_object(); 
        $status=$role_menu->status ? 0 : 1; 
        $message=$role_menu->status ? 'deactivated' : 'activated'; 
        $stmt = $conn->prepare("UPDATE roles_menu set status= ? where id=?"); 
        $stmt->bind_param("ii", $status, $role_menu_id); 
        $result=$stmt->execute(); 
        $stmt->close(); 
        $conn->close(); 
        if($result) { 
            $_SESSION['success']="Role Menu $message successfully.."; 
        } else { 
            $_SESSION['error']="Something went wrong."; 
        } 
        header('Location: roles_menu.php'); 
    } else { 
        $_SESSION['error']="Something went wrong."; 
        header('Location: roles_menu.php'); 
    } 
} else { 
    $_SESSION['error']="Something went wrong."; 
    header('Location: index.php'); 
} 
?>