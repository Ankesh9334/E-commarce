
<?php 
session_start(); 
include_once('connection.php'); 

function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 

if(isset($_POST['save-role'])) { 
    $name = $status = $icon="";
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

    $query="SELECT *from roles where name_alias='".$name_alias."';";
    $result=$conn->query($query);
    if($result->num_rows>0) {
        $errors['name']='Name already exists';
    }

    $image_name=$_FILES["icon"]["name"];
    if($image_name) {
        $extension = substr($image_name,strlen($image_name)-4,strlen($image_name));
        if(!in_array($extension,[".jpg","jpeg",".png",".gif"])) {
            $errors['image']='Only .jpeg, .png, .gif, .jpg.';
        } else {
            $directory="uploads/roles";
            if (!file_exists($directory)) {
                mkdir($directory, 0777, true);
            }
            $icon=time().$image_name;
            if(move_uploaded_file($_FILES["icon"]["tmp_name"],$directory."/".$icon)) {
                // file uploaded successfully
            } else {
                $errors['image']='Failed to upload image.';
            }
        }
    }

    if(count($errors)) {
        $_SESSION['errors']=$errors;
        header('Location: add-role.php');
    } else {
        date_default_timezone_set("UTC");
        $date=date("Y-m-d H:i:s");
        $stmt = $conn->prepare("INSERT INTO roles(name,name_alias,status,icon,created_at) VALUES(?,?,?,?,?)");
        $stmt->bind_param("ssiss", $name,$name_alias,$status,$icon,$date);
        $result=$stmt->execute();
        $stmt->close();
        $conn->close();
        if($result) {
            $_SESSION['success']="Role added successfully.";
        } else {
            $_SESSION['error']="Something went wrong.";
        }
        header('Location: roles.php');
    }
} else {
    header('Location: admin-dashboard.php');
}
?>
