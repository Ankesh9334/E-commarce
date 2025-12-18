<?php 
include_once('connection.php'); 
session_start(); 
$name = $name_alias = $status = ""; 
if(isset($_POST['update-role'])) { 
    $errors=array(); 
    $role_id=test_input($_POST['role_id']); 
    $name=test_input($_POST['name']); 
    $name_alias=test_input($_POST['name_alias']); 
    $status=test_input($_POST['status']); 
    $stmt = $conn->prepare("SELECT *from roles where id=?"); 
    $stmt->bind_param("i", $role_id); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    if($result->num_rows) { 
        $stmt = $conn->prepare("SELECT *from roles where name=? and id!=? "); 
        $stmt->bind_param("si", $name,$role_id); 
        $stmt->execute(); 
        $result = $stmt->get_result(); 
        if($result->num_rows>0) { 
            $errors['name']='Role already exists'; 
        } 
        if(empty($name)) { 
            $errors['name']='Role name is required.'; 
        } 
        if(empty($name_alias)) { 
            $errors['name_alias']='Role alias is required.'; 
        } 
        if(empty($status)) { 
            $errors['status']='Status is required.'; 
        } 
        if(count($errors)) { 
            $_SESSION['errors']=$errors; 
            header("Location: edit-role.php?id=$role_id"); 
        } else { 
            $stmt = $conn->prepare("UPDATE roles SET name = ?, name_alias = ?, status = ? where id=?"); 
            $stmt->bind_param("ssii", $name, $name_alias, $status, $role_id); 
            $result=$stmt->execute(); 
            $stmt->close(); 
            $conn->close(); 
            if($result) { 
                $_SESSION['success']="Role updated successfully."; 
            } else { 
                $_SESSION['error']="Something went wrong."; 
            } 
            header('Location: roles.php'); 
        } 
    } else { 
        $_SESSION['error']="Role does not exists."; 
        header('Location: roles.php'); 
    } 
} else { 
    header('Location: roles.php'); 
} 
function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 
?>