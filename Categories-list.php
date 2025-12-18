<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'layouts/admin-head.php'; ?>
<!-- body start -->
<body class="loading" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": false}, "topbar": {"color": "dark"}, "showRightSidebarOnPageLoad": true}'>
    <div id="wrapper">
        <?php include 'layouts/admin-header.php'; ?>
        <?php include 'layouts/admin-side-bar.php'; ?>
        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <?php include 'layouts/admin-flash-message.php'; ?>
                            <div class="page-title-box">
                                <div class="page-title-right"> 
                                </div>
                                <h4 class="page-title">Categories List</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-sm-4">
                                            <a href="add-category.php" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Category</a>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="text-sm-end"> 
                                                <button type="button" class="btn btn-success mb-2 me-1"><i class="mdi mdi-cog"></i></button>
                                                <button type="button" class="btn btn-light mb-2 me-1">Import</button>
                                                <button type="button" class="btn btn-light mb-2">Export</button>
                                            </div>
                                        </div><!-- end col-->
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-centered table-striped dt-responsive nowrap w-100" id="products-datatable">
                                            <thead>
                                                <tr>
                                                    <th style="width: 20px;"> 
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="customCheck1">
                                                            <label class="form-check-label" for="customCheck1">&nbsp;</label>
                                                        </div>
                                                    </th>
                                                    <th>Image</th>
                                                    <th>Name </th>
                                                    <th>Name alias</th>
                                                    <th> Status</th>
                                                    <th>Create Date</th>
                                                    <th style="width: 85px;">Action</th>
                                                </tr>
                                            </thead>
                                            <?php 
                                            $query = "SELECT * FROM categories;";
                                            $categories = $conn->query($query);
                                            if ($categories->num_rows > 0) {
                                                while($category = $categories->fetch_object()) {
                                            ?>
                                            <tr>
                                                <td> 
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="customCheck2">
                                                    </div>
                                                </td>
                                                <td>
                                                    <?php if($category->image != null) { ?>
                                                        <img src="uploads/categories/<?php echo $category->image; ?>" alt="<?php echo $category->name; ?>" class="rounded-circle" style="width: 40px; height: 40px;">
                                                    <?php } ?>
                                                </td>
                                                <td> 
                                                    <a href="javascript:void(0);" class="text-body fw-semibold"><?php echo $category->name ?></a>
                                                </td>
                                                <td> <?php echo $category->name_alias ?> </td>
                                                <td> 
                                                    <?php if($category->status == 1) { ?>
                                                        <a href="change-status.php?id=<?php echo $category->id; ?>"><span class="badge bg-success text-white rounded-pill px-1">Active</span></a>
                                                    <?php } else { ?>
                                                        <a href="change-categories-status.php?id=<?php echo $category->id; ?>"><span class="badge bg-danger text-light rounded-pill px-1">Inactive</span></a>
                                                    <?php } ?>
                                                </td>
                                                <td> <?php echo $category->created_at;?> </td>
                                                <td> 
                                                    <a href="edit-category.php?id=<?php echo $category->id; ?>" class="action-icon"> 
                                                        <i class="mdi mdi-square-edit-outline"></i> 
                                                    </a> 
                                                    <a href="delete-categories.php?id=<?php echo $category->id; ?>" class="action-icon" onclick="return confirm('Are you sure to delete this category?')"> 
                                                        <i class="mdi mdi-delete"></i> 
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php 
                                                } 
                                            } else {
                                                echo "0 results";
                                            }
                                            ?>
                                        </table>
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