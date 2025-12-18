
<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'layouts/admin-head.php'; ?>
<body class="loading" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": false}, "topbar": {"color": "dark"}, "showRightSidebarOnPageLoad": true}'>
    <div id="wrapper">
        <?php include 'layouts/admin-header.php'; ?>
        <?php include 'layouts/admin-side-bar.php'; ?>
        <div class="content-page">
            <div class="content">
                <div class="container-fluid mt-1">
                    <div class="row">
                        <div class="col-12">
                            <?php include 'layouts/admin-flash-message.php'; ?>
                            <div class="page-title-box">
                                <div class="page-title-right">
                                </div>
                                <h4 class="page-title">Roles</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2 ">
                                        <div class="col-sm-4">
                                            <a href="add-role.php" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Role</a>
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
                                                    <th>Icon</th>
                                                    <th>Name</th>
                                                    <th>Name_Alias</th>
                                                    <th>Status</th>
                                                    <th>Create Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $query = "SELECT * FROM roles;";
                                                $roles = $conn->query($query);
                                                if ($roles->num_rows > 0) {
                                                    $index = 1;
                                                    while($role = $roles->fetch_object()) {
                                                ?>
                                                <tr>
                                                    
                                                    <td><img src="uploads/roles/<?php echo $role->icon; ?>" alt="icon" class="rounded-circle" style="width: 40px; height: 40px;"></td>
                                                    <td><?php echo $role->name; ?></td>
                                                    <td><?php echo $role->name_alias; ?></td>
                                                    <td>
                                                        <?php if($role->status) { ?>
                                                  <a href="change-role-status.php?id=<?php echo $role->id; ?>"><span class="badge bg-success   text-white rounded-pill px-1">Active</span></a>
                                                  <?php } else { ?>
                                                   <a href="change-role-status.php?id=<?php echo $role->id; ?>"><span class="badge bg-danger   text-light rounded-pill px-1">Inactive</span></a>
                                                   <?php } ?>
  
                                                    </td>
                                                    <td><?php echo $role->created_at; ?></td>
                                                    <td>
                                                        <a href="edit-role.php?id=<?php echo $role->id; ?>" class="action-icon"> 
                                                            <i class="mdi mdi-square-edit-outline"></i> 
                                                        </a> 
                                                        <a href="delete-role.php?id=<?php echo $role->id; ?>" class="action-icon" onclick="return confirm('Are you sure to delete this customer?')"> 
                                                            <i class="mdi mdi-delete"></i> 
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php 
                                                    } 
                                                } 
                                                ?>
                                            </tbody>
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
        <?php include 'layouts/admin-script.php'; ?>
    </body>
</html>
<?php 
} else { 
    header('Location: index.php'); 
}
?>
