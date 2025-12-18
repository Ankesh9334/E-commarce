<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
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
                                            <h3>Edit Role Menu Detail</h3>
                                        </div>
                                        <div class="col-md-6">
                                            <a type="button" class="btn btn-secondary waves-effect waves-light float-end" href="roles-menu-list.php"><i class="mdi mdi-plus-circle me-1"></i> Back</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-md-6">
                                            <?php 
                                            $role_menu_id=$_GET['id']; 
                                            $stmt = $conn->prepare("SELECT *from roles_menu where id=?"); 
                                            $stmt->bind_param("i", $role_menu_id); 
                                            $stmt->execute(); 
                                            $result = $stmt->get_result(); 
                                            $stmt->close(); 
                                            $conn->close(); 
                                            $role_menu=$result->fetch_object(); 
                                            ?>
                                            <form class="px-3" action="update-role_menu.php" method="POST">
                                                <input type="hidden" name="role_menu_id" value="<?php echo $role_menu->id ;?>">
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Name</label>
                                                    <input class="form-control" type="text" name="name" required="" value="<?php echo $role_menu->name ;?>">
                                                    <?php if(isset($_SESSION['errors']['name'])) { echo '<span class="text-danger">'.$_SESSION['errors']['name'].'</span>'; unset($_SESSION['errors']['name']); } ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="name_alias" class="form-label">Name Alias</label>
                                                    <input class="form-control" type="text" name="name_alias" required="" value="<?php echo $role_menu->name_alias ;?>">
                                                    <?php if(isset($_SESSION['errors']['name_alias'])) { echo '<span class="text-danger">'.$_SESSION['errors']['name_alias'].'</span>'; unset($_SESSION['errors']['name_alias']); } ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select class="form-control" name="status">
                                                        <option value="1" <?php if($role_menu->status == 1) { echo 'selected'; } ?>>Active</option>
                                                        <option value="0" <?php if($role_menu->status == 0) { echo 'selected'; } ?>>Inactive</option>
                                                    </select>
                                                    <?php if(isset($_SESSION['errors']['status'])) { echo '<span class="text-danger">'.$_SESSION['errors']['status'].'</span>'; unset($_SESSION['errors']['status']); } ?>
                                                </div>
                                                <div class="mb-3 text-end">
                                                    <button class="btn btn-primary" type="submit" name="update-role_menu" value="update-role_menu">Update</button>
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
<?php } else { header('Location: index.php'); } ?>