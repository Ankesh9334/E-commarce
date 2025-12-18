<?php
session_start();
include_once('connection.php');

if(isset($_SESSION['auth_user']))
{
	?>
	<!DOCTYPE html>
	<html lang="en">

	<?php include 'layouts/admin-head.php'; ?>
	<body class="loading">
		<div id="wrapper">
			<?php include 'layouts/admin-header.php'; ?>
			<?php include 'layouts/admin-side-bar.php'; ?>
			<div class="content-page">
				<div class="content">
					<div class="container-fluid mt-3">
						<div class="row">
							<div class="col-12">
								<?php include 'layouts/admin-flash-message.php'; ?>
								<div class="card">
									<div class="card-header bg-info">
										<div class="row">
											<div class="col-md-6">
												<h3>Add Customer Detail</h3>
											</div>
											<div class="col-md-6">
												<a type="button" class="btn btn-secondary waves-effect waves-light float-end" href="users-list.php"><i class="mdi mdi-plus-circle me-1"></i> Back</a>
											</div>
										</div>
									</div>
									<div class="card-body">
										<div class="row d-flex justify-content-center">
											<div class="col-md-6">
												<form class="px-3" action="save-customer.php" method="POST">
													<div class="mb-3">
														<label for="username" class="form-label">Customer</label>
														<input class="form-control" type="text" name="name" required="" placeholder=" Enter Customer Name ">
														<?php
														if(isset($_SESSION['errors']['name']))
														{
															echo '<span class="text-danger">'.$_SESSION['errors']['name'].'</span>';
															unset($_SESSION['errors']['name']);
														}
														?>
													</div>

													<div class="mb-3">
														<label for="emailaddress" class="form-label">Email address</label>
														<input class="form-control" type="email" name="email" id="emailaddress" required="" placeholder="john@deo.com">
														<?php
														if(isset($_SESSION['errors']['email']))
														{
															echo '<span class="text-danger">'.$_SESSION['errors']['email'].'</span>';
															unset($_SESSION['errors']['email']);
														}
														?>
													</div>

													<div class="mb-3">
														<label for="phone" class="form-label">Mobile </label>
														<input class="form-control" type="number" name="phone" id="phone"  placeholder="+91-XXXXXXXXXX">
														<?php
														if(isset($_SESSION['errors']['phone']))
														{
															echo '<span class="text-danger">'.$_SESSION['errors']['phone'].'</span>';
															unset($_SESSION['errors']['phone']);
														}
														?>
													</div>


													<div class="mb-3">
														<label for="password" class="form-label">Password</label>
														<input class="form-control" type="password" name="password" required="" placeholder="Enter your password">
														<?php
														if(isset($_SESSION['errors']['password']))
														{
															echo '<span class="text-danger">'.$_SESSION['errors']['password'].'</span>';
															unset($_SESSION['errors']['password']);
														}
														?>
													</div>

													<div class="mb-3">
														<label for="password" class="form-label">Confirm Password</label>
														<input class="form-control" type="password" name="confirm_password" required=""placeholder="Enter your password">
													</div>


													


													<div class="mb-3">
														<div class="form-check">
															<input type="checkbox" class="form-check-input" name="remember" id="customCheck1">
															<label class="form-check-label" for="customCheck1">I accept <a href="#">Terms and Conditions</a></label>
														</div>
													</div>

													<div class="mb-3 text-end">
														<button class="btn btn-primary" type="submit" name="save-customer" value="save-customer">Save</button>
													</div>
												</form>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php include 'layouts/admin-footer.php'; ?>
		</div>

		<?php include 'layouts/admin-script.php'; ?>


	</body>
	</html>
	<?php
}
else
{
	header('Location: index.php');
}

?>

