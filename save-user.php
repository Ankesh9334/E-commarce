<?php 
include_once('connection.php'); 
session_start(); 
$name = $email = $phone = $password = $confirm_password = ""; 
if(isset($_POST['save-user'])) { 
    $errors=array(); 
    $name=trim($_POST['name']); 
    $email=trim($_POST['email']); 
    $phone=trim($_POST['phone']); 
    $password=trim($_POST['password']); 
    $confirm_password=trim($_POST['confirm_password']); 
    $type="customer"; 
    $query="SELECT *from users where email='".$email."' OR phone='".$phone."';"; 
    $result=$conn->query($query); 
    if(empty($name)) { 
        $errors['name']='Name is required.'; 
    } 
    if($result->num_rows>0) { 
        if($result->fetch_object()->email == $email) { 
            $errors['email']='Email already exists'; 
        } else { 
            $errors['phone']='Number already exists'; 
        } 
    } 
    if($password!=$confirm_password) { 
        $errors['password']='Password and confirm password does not matched'; 
    } 
    if(count($errors)) { 
        $_SESSION['errors']=$errors; 
        header('Location: add-user.php'); 
    } else { 
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
        $stmt = $conn->prepare("INSERT INTO users(name,email,phone,password,type) VALUES(?,?,?,?,?)"); 
        $stmt->bind_param("sssss", $name, $email,$phone, $hashed_password,$type); 
        $result=$stmt->execute(); 
        $stmt->close(); 
        $conn->close(); 
        if($result) { 
            $_SESSION['success']="User Registered successfully."; 
        } else { 
            $_SESSION['error']="Something went wrong."; 
        } 
        header('Location: users-list.php'); 
    } 
} else { 
    header('Location: admin-dashboard.php'); 
} 
?>