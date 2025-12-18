<?php 
include_once('connection.php'); 
session_start(); 
$name = $name_alias = $status = ""; 
if(isset($_POST['update-enum_type'])) { 
    $errors=array(); 
    $enum_id=test_input($_POST['id']); 
    $name=test_input($_POST['name']); 
    $name_alias=test_input($_POST['name_alias']); 
    $status=test_input($_POST['status']); 
    $stmt = $conn->prepare("SELECT *from enum_types where id=?"); 
    $stmt->bind_param("i", $enum_id); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    if($result->num_rows) { 
        $stmt = $conn->prepare("SELECT *from enum_types where name=? and id!=? "); 
        $stmt->bind_param("si", $name,$enum_id); 
        $stmt->execute(); 
        $result = $stmt->get_result(); 
        if($result->num_rows>0) { 
            $errors['name']='Enum Type already exists'; 
        } 
        if(empty($name)) { 
            $errors['name']='Enum Type name is required.'; 
        } 
        if(count($errors)) { 
            $_SESSION['errors']=$errors; 
            header("Location: edit-enum_type.php?id=$enum_id"); 
        } else { 
            $stmt = $conn->prepare("UPDATE enum_types SET name = ?, name_alias = ?, status = ? where id=?"); 
            $stmt->bind_param("ssii", $name, $name_alias, $status, $enum_id); 
            $result=$stmt->execute(); 
            $stmt->close(); 
            $conn->close(); 
            if($result) { 
                $_SESSION['success']="Enum Type updated successfully."; 
            } else { 
                $_SESSION['error']="Something went wrong."; 
            } 
            header('Location: enum_types.php'); 
        } 
    } else { 
        $_SESSION['error']="Enum Type does not exists."; 
        header('Location: enum_types.php'); 
    } 
} else { 
    header('Location: enum_types.php'); 
} 
function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 
?>