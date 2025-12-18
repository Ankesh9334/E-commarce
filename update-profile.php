<?php 
include_once('connection.php'); 
session_start(); 

if(isset($_SESSION['auth_user']) && isset($_POST['update_profile'])) { 
    $authuser = (object)$_SESSION['auth_user']; 

    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?"); 
    $stmt->bind_param("i", $authuser->id); 
    $stmt->execute(); 
    $user = $stmt->get_result()->fetch_object(); 

    $errors = array(); 
    $user_id = $user->id; 

    $name = test_input($_POST['name']); 
    $phone = test_input($_POST['phone']); 
    $date_of_birth = test_input($_POST['date_of_birth']); 
    $gender = test_input($_POST['gender']); 

    // Validation
    if (empty($name)) $errors['name'] = 'Name is required.'; 
    if (empty($phone)) $errors['phone'] = 'phone field is required.'; 
    if (empty($date_of_birth)) $errors['date_of_birth'] = 'Date of birth is required.'; 
    if (empty($gender)) $errors['gender'] = 'Gender is required.'; 

    $profile_image = $user->profile_image;

    // Image upload logic
    if (!empty($_FILES["profile_image"]["name"])) {
        $image_name = $_FILES["profile_image"]["name"];
        $extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extension, $allowed_extensions)) {
            $errors['image'] = 'Only JPG, JPEG, PNG, and GIF files are allowed.';
        } else {
            $profile_image = 'user_' . $user_id . '.' . $extension;
            $directory = "uploads";

            if (!file_exists($directory)) {
                mkdir($directory, 0777, true);
            }

            if (!empty($user->profile_image) && file_exists($directory . '/' . $user->profile_image)) {
                unlink($directory . '/' . $user->profile_image);
            }

            move_uploaded_file($_FILES["profile_image"]["tmp_name"], $directory . "/" . $profile_image);
        }
    }

    if (count($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: profile.php");
        exit();
    }

    // Update user data
    $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, date_of_birth=?, gender=?, profile_image=? WHERE id=?"); 
    $stmt->bind_param("sssssi", $name, $phone, $date_of_birth, $gender, $profile_image, $user_id);

    if ($stmt->execute()) { 
        $_SESSION['auth_user'] = (object)['id' => $user_id, 'name' => $name]; 
        $_SESSION['success'] = "Profile updated successfully."; 
    } else { 
        $_SESSION['error'] = "Something went wrong: " . $stmt->error; 
    } 

    header("Location: profile.php"); 
    exit();

} else { 
    header("Location: index.php"); 
    exit();
} 

function test_input($data) { 
    return htmlspecialchars(stripslashes(trim($data))); 
}
?>
