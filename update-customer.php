<?php
include_once('connection.php');
session_start();
$name = $email = $password = $confirm_password = "";

if(isset($_POST['update-customer']))
{

	$errors=array();
	$user_id=test_input($_POST['user_id']);
	$name=test_input($_POST['name']);
	$email=test_input($_POST['email']);
	$phone=test_input($_POST['phone']);
	$password=test_input($_POST['password']);
	$confirm_password=test_input($_POST['confirm_password']);


	$stmt = $conn->prepare("SELECT *from users where id=?");
	$stmt->bind_param("i", $user_id);
	$stmt->execute();
	$result = $stmt->get_result();

	if($result->num_rows)
	{
		$stmt = $conn->prepare("SELECT *from users where email=? and id!=? ");
		$stmt->bind_param("si", $email,$user_id);
		$stmt->execute();
		$result = $stmt->get_result();

		if($result->num_rows>0)
		{
			$errors['email']='Email already exists';
		}

		if(is_null($name))
		{
			$errors['name']='Full name is required.';
		}
		if($password!=$confirm_password)
		{
			$errors['password']='Password and confirm password does not matched';
		}

		if(count($errors))
		{
			$_SESSION['errors']=$errors;
			header("Location: edit-customer.php?id=$user_id");
		}
		else
		{
			$stmt = $conn->prepare("UPDATE users SET name=?, phone=?, email=?, password=? where id=?");
			$stmt->bind_param("ssssi", $name, $phone, $email, $password, $user_id);
			$result=$stmt->execute();
			$stmt->close();
			$conn->close();

			if($result)
			{
				$_SESSION['success']="Customer updated successfully.";
			}
			else
			{
				$_SESSION['error']="Something went wrong.";
			}
			header('Location: customers-list.php');
		}
	}
	else
	{
		$_SESSION['error']="User does not exists.";
		header('Location: customers-list.php');
	}

}
else
{
	header('Location: admin-dashboard.php');
}

function test_input($data)
{
	$data = trim($data);
	$data = stripslashes($data);
	$data = htmlspecialchars($data);
	return $data;
}
?>