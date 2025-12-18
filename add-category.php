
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
                                            <h3>Add Category Details</h3>
                                        </div>
                                        <div class="col-md-6">
                                            <a type="button" class="btn btn-secondary waves-effect waves-light float-end" href="categories-list.php"><i class="mdi mdi-plus-circle me-1"></i> Back</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-md-6">
                                            <form class="px-3" action="save-category.php" method="POST" enctype="multipart/form-data">
                                                <div class="mb-3">
                                                    <label for="username" class="form-label"> Name</label>
                                                    <input class="form-control" type="text" name="name" required="" placeholder="Michael Zenaty">
                                                    <?php if(isset($_SESSION['errors']['name'])) { 
                                                        echo '<span class="text-danger">'.$_SESSION['errors']['name'].'</span>'; 
                                                        unset($_SESSION['errors']['name']); 
                                                    } ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="username" class="form-label"> Name Alias</label>
                                                    <input class="form-control" type="text" name="name_alias" required="" placeholder="michael-zenaty">
                                                    <?php if(isset($_SESSION['errors']['name_alias'])) { 
                                                        echo '<span class="text-danger">'.$_SESSION['errors']['name_alias'].'</span>'; 
                                                        unset($_SESSION['errors']['name_alias']); 
                                                    } ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select class="form-control" name="status">
                                                        <option value="">--Select--</option>
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select>
                                                    <?php if(isset($_SESSION['errors']['status'])) { 
                                                        echo '<span class="text-danger">'.$_SESSION['errors']['status'].'</span>'; 
                                                        unset($_SESSION['errors']['status']); 
                                                    } ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Parent Category</label>
                                                    <select class="form-control" name="parent_id">
                                                        <option value="">--Select--</option>
                                                        <option value="1">Electronics</option>
                                                        <option value="2">Fashion</option>
                                                        <option value="3">Home & Kitchen</option>
                                                        <?php 
                                                        $query="SELECT *FROM categories WHERE parent_id IS NULL;";
                                                        $categories = $conn->query($query);
                                                        if ($categories->num_rows > 0) {
                                                            while($category = $categories->fetch_object()) {
                                                        ?>
                                                        <option value="<?php echo $category->id;?>"><?php echo $category->name ?></option>
                                                        <?php 
                                                            } 
                                                        } 
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Upload Image</label>
                                                    <input class="form-control" type="file" name="image">
                                                    <?php if(isset($_SESSION['errors']['image'])) { 
                                                        echo '<span class="text-danger">'.$_SESSION['errors']['image'].'</span>'; 
                                                        unset($_SESSION['errors']['image']); 
                                                    } ?>
                                                </div>
                                                <div class="mb-3 text-end">
                                                    <button class="btn btn-primary" type="submit" name="save-category" value="save-category">Save</button>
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
} else { 
    header('Location: index.php'); 
}
?>
