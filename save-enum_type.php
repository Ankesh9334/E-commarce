
<?php 
session_start(); 
include_once('connection.php'); 

function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 

if(isset($_POST['save-enum_type'])) { 
    $errors=array();
    $name=test_input($_POST['name']);
    $name_alias=test_input($_POST['name_alias']);
    $status=test_input($_POST['status']);

    if(empty($name)) {
        $errors['name']='Name is required.';
    }

    if(empty($status)) {
        $errors['status']='Status is required.';
    }

    $name_alias = str_replace(' ', '', $name);
    $name_alias = preg_replace('/[^A-Za-z0-9]/', '', $name_alias);
    $name_alias=strtoupper($name_alias);

    $query="SELECT *from enum_types where name_alias='".$name_alias."';";
    $result=$conn->query($query);
    if($result->num_rows>0) {
        $errors['name']='Name already exists';
    }

    if(count($errors)) {
        $_SESSION['errors']=$errors;
        header('Location: add-enum_type.php');
        exit;
    } else {
        date_default_timezone_set("UTC");
        $date=date("Y-m-d H:i:s");
        $stmt = $conn->prepare("INSERT INTO enum_types(name,name_alias,status,created_at) VALUES(?,?,?,?)");
        $stmt->bind_param("ssis", $name,$name_alias,$status,$date);
        $result=$stmt->execute();
        $stmt->close();
        $conn->close();
        if($result) {
            $_SESSION['success']="Enum Menu added successfully.";
        } else {
            $_SESSION['error']="Something went wrong.";
        }
        header('Location: enum_types.php');
        exit;
    }
} else {
    header('Location: admin-dashboard.php');
    exit;
}
?>
