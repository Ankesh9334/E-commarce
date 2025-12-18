<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM enum_types WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $enum_type = $result->fetch_assoc();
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
                                            <h3> Edit Enum Type Detail</h3> 
                                        </div> 
                                        <div class="col-md-6"> 
                                            <a type="button" class="btn btn-secondary waves-effect waves-light float-end" href="enum_types.php"><i class="mdi mdi-plus-circle me-1"></i> Back</a> 
                                        </div> 
                                    </div> 
                                </div> 
                                <div class="card-body"> 
                                    <div class="row d-flex justify-content-center"> 
                                        <div class="col-md-6"> 
                                            <form class="px-3" action="update-enum_type.php" method="POST" enctype="multipart/form-data"> 
                                                <input type="hidden" name="id" value="<?php echo $enum_type['id']; ?>">
                                                <div class="mb-3"> 
                                                    <label for="username" class="form-label"> Name</label> 
                                                    <input class="form-control" type="text" name="name" required="" placeholder="Enter Name" value="<?php echo $enum_type['name']; ?>"> 
                                                    <?php if(isset($_SESSION['errors']['name'])) { echo '<span class="text-danger">'.$_SESSION['errors']['name'].'</span>'; unset($_SESSION['errors']['name']); } ?> 
                                                </div> 
                                                <div class="mb-3"> 
                                                    <label for="username" class="form-label"> Name Alias</label> 
                                                    <input class="form-control" type="text" name="name_alias" required="" placeholder="Enter Name_Alis" value="<?php echo $enum_type['name_alias']; ?>"> 
                                                    <?php if(isset($_SESSION['errors']['name_alias'])) { echo '<span class="text-danger">'.$_SESSION['errors']['name_alias'].'</span>'; unset($_SESSION['errors']['name_alias']); } ?> 
                                                </div> 
                                                <div class="mb-3"> 
                                                    <label class="form-label">Status</label> 
                                                    <select class="form-control" name="status"> 
                                                        <option value="">--Select--</option> 
                                                        <option value="1" <?php if($enum_type['status'] == 1) { echo 'selected'; } ?>>Active</option> 
                                                        <option value="0" <?php if($enum_type['status'] == 0) { echo 'selected'; } ?>>Inactive</option> 
                                                    </select> 
                                                    <?php if(isset($_SESSION['errors']['status'])) { echo '<span class="text-danger">'.$_SESSION['errors']['status'].'</span>'; unset($_SESSION['errors']['status']); } ?> 
                                                </div> 
                                                <div class="mb-3 text-end"> 
                                                    <button class="btn btn-primary" type="submit" name="update-enum_type" value="update-enum_type">Update</button> 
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