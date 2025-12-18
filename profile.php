<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $authuser = (object)$_SESSION['auth_user']; 
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?"); 
    $stmt->bind_param("i", $authuser->id); 
    $stmt->execute(); 
    $user_result = $stmt->get_result(); 
    $user = $user_result->fetch_object(); 
    $name = explode(' ', $user->name);
    $first_name = $name[0];
    $last_name = implode(' ', array_slice($name, 1));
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
                <div class="container-fluid"> 
                    <div class="row"> 
                        <div class="col-lg-4 col-xl-4"> 
                            <div class="card text-center"> 
                                <div class="card-body"> 
                                    <?php if (!empty($user->profile_image)) { 
                                        echo '<img src="uploads/' . htmlspecialchars($user->profile_image) . '" class="rounded-circle img-thumbnail profile-image" alt="profile-image" id="imagePreview">'; 
                                    } else { 
                                        echo '<img src="assets/images/default-avatar.png" class="rounded-circle img-thumbnail profile-image" alt="profile-image" id="imagePreview">'; 
                                    } ?> 
                                    <h4 class="mb-0"><?php echo $user->name; ?></h4> 
                                    <p class="text-muted"><?php echo $user->email; ?></p> 
                                    <div class="text-start mt-3"> 
                                        <p class="text-muted mb-2 font-13"><strong>Mobile :</strong><span class="ms-2"><?php echo isset($user->phone) ? $user->phone : '-'; ?></span></p> 
                                        <p class="text-muted mb-2 font-13"><strong>Email :</strong> <span class="ms-2"><?php echo $user->email; ?></span></p> 
                                        <p class="text-muted mb-1 font-13"><strong>Date Of Birth :</strong> <span class="ms-2"><?php echo isset($user->date_of_birth) ? $user->date_of_birth : '-'; ?></span></p> 
                                        <p class="text-muted mb-1 font-13"><strong>Gender :</strong> <span class="ms-2"><?php echo isset($user->gender) ? ucfirst($user->gender) : '-'; ?></span></p> 
                                    </div> 
                                </div> 
                            </div> 
                        </div> 
                        <div class="col-lg-8 col-xl-8"> 
                            <div class="card"> 
                                <div class="card-body"> 
                                    <form action="update-profile.php" method="POST" enctype="multipart/form-data"> 
                                        <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Personal Info</h5> 
                                        <div class="row"> 
                                            <div class="col-md-6"> 
                                                <div class="mb-3"> 
                                                    <label class="form-label">Full Name</label> 
                                                    <input type="text" class="form-control" name="name" value="<?php echo $user->name; ?>"> 
                                                    <?php if(isset($_SESSION['errors']['name'])) { echo '<span class="text-danger">'.$_SESSION['errors']['name'].'</span>'; unset($_SESSION['errors']['name']); } ?> 
                                                </div> 
                                            </div> 
                                            
                                            <div class="col-md-6"> 
                                                <div class="mb-3"> 
                                                    <label class="form-label">Email Address</label> 
                                                    <input type="email" class="form-control" value="<?php echo $user->email; ?>" disabled> 
                                                </div> 
                                            </div> 
                                            <div class="col-md-6"> 
                                                <div class="mb-3"> 
                                                    <label class="form-label">Mobile</label> 
                                                    <input type="number" class="form-control" name="phone" value="<?php echo isset($user->phone) ? $user->phone : ''; ?>"> 
                                                    <?php if(isset($_SESSION['errors']['phone'])) { echo '<span class="text-danger">'.$_SESSION['errors']['phone'].'</span>'; unset($_SESSION['errors']['phone']); } ?> 
                                                </div> 
                                            </div> 
                                            <div class="col-md-6"> 
                                                <div class="mb-3"> 
                                                    <label class="form-label">Date Of Birth</label> 
                                                    <input type="date" id="example-date" class="form-control" name="date_of_birth" value="<?php echo isset($user->date_of_birth) ? $user->date_of_birth : ''; ?>"> 
                                                    <?php if(isset($_SESSION['errors']['date_of_birth'])) { echo '<span class="text-danger">'.$_SESSION['errors']['date_of_birth'].'</span>'; unset($_SESSION['errors']['date_of_birth']); } ?> 
                                                </div> 
                                            </div> 
                                            <div class="col-md-6"> 
                                                <div class="mb-3"> 
                                                    <label class="form-label">Gender</label> 
                                                    <select class="form-control" name="gender"> 
                                                        <option value="">--Select--</option> 
                                                        <option value="male" <?php echo isset($user->gender) && $user->gender=='male' ? 'selected' : ''; ?>>Male</option> 
                                                        <option value="female" <?php echo isset($user->gender) && $user->gender=='female' ? 'selected' : ''; ?>>Female</option> 
                                                        <option value="other" <?php echo isset($user->gender) && $user->gender=='other' ? 'selected' : ''; ?>>Other</option> 
                                                    </select> 
                                                    <?php if(isset($_SESSION['errors']['gender'])) { echo '<span class="text-danger">'.$_SESSION['errors']['gender'].'</span>'; unset($_SESSION['errors']['gender']); } ?> 
                                                </div> 
                                            </div> 
                                            <div class="col-md-12"> 
                                                <div class="mb-1"> 
                                                    <label class="form-label">Profile Image</label> 
                                                    <input type="file" class="form-control" name="profile_image" id="imageInput"> 
                                                </div> 
                                            </div> 
                                        </div> 
                                        <div class="text-end"> 
                                            <button type="submit" class="btn btn-success waves-effect waves-light my-3" name="update_profile" value="update_profile"><i class="mdi mdi-content-save"></i> Update</button> 
                                        </div> 
                                    </form> 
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
<?php } else { header('Location: index.php'); } ?>