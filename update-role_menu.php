<?php 
include_once('connection.php'); 
session_start(); 
$name = $name_alias = $status = ""; 
if(isset($_POST['update-role_menu'])) { 
    $errors=array(); 
    $role_menu_id=test_input($_POST['role_menu_id']); 
    $name=test_input($_POST['name']); 
    $name_alias=test_input($_POST['name_alias']); 
    $status=test_input($_POST['status']); 

    $stmt = $conn->prepare("SELECT *from roles_menu where id=?"); 
    $stmt->bind_param("i", $role_menu_id); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    if($result->num_rows) { 
        $stmt = $conn->prepare("SELECT *from roles_menu where name=? and id!=? "); 
        $stmt->bind_param("si", $name,$role_menu_id); 
        $stmt->execute(); 
        $result = $stmt->get_result(); 
        if($result->num_rows>0) { 
            $errors['name']='Role menu already exists'; 
        } 
        if(is_null($name)) { 
            $errors['name']='Role menu name is required.'; 
        } 
        if(count($errors)) { 
            $_SESSION['errors']=$errors; 
            header("Location: edit-role_menu.php?id=$role_menu_id"); 
        } else { 
            $stmt = $conn->prepare("UPDATE roles_menu SET name = ?, name_alias = ?, status = ? where id=?"); 
            $stmt->bind_param("ssii", $name, $name_alias, $status, $role_menu_id); 
            $result=$stmt->execute(); 
            $stmt->close(); 
            $conn->close(); 
            if($result) { 
                $_SESSION['success']="Role menu updated successfully."; 
            } else { 
                $_SESSION['error']="Something went wrong."; 
            } 
            header('Location: roles_menu.php'); 
        } 
    } else { 
        $_SESSION['error']="Role menu does not exists."; 
        header('Location: roles_menu.php'); 
    } 
} else { 
    header('Location: roles_menu.php'); 
} 

function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 
?>