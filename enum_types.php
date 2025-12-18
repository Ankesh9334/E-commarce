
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
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <?php include 'layouts/admin-flash-message.php'; ?>
                            <div class="page-title-box">
                                <div class="page-title-right">
                                </div>
                                <h4 class="page-title">Emun Types</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-sm-4">
                                            <a href="add-enum_type.php" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Enum Type</a>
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
                                                    <th>Name</th>
                                                    <th>Name_Alias</th>
                                                    <th>Status</th>
                                                    <th>Create Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $query = "SELECT * FROM enum_types;";
                                                $enum_types = $conn->query($query);
                                                if ($enum_types->num_rows > 0) {
                                                    $index = 1;
                                                    while($enum = $enum_types->fetch_object()) {
                                                ?>
                                                <tr>
                                                    
                                                    <td><?php echo $enum->name; ?></td>
                                                    <td><?php echo $enum->name_alias; ?></td>
                                                 <td>
                                                    <?php if($enum->status) { ?>
                                                     <a href="change-enum_type-status.php?id=<?php echo $enum->id; ?>"><span class="badge bg-success text-white rounded-pill px-1">Active</span></a>
                                                       <?php } else { ?>
                                                     <a href="change-enum_type-status.php?id=<?php echo $enum->id; ?>"><span class="badge bg-danger text-light rounded-pill px-1">Inactive</span></a>
                                                     <?php } ?>

                                                    </td>
                                                    <td><?php echo $enum->created_at; ?></td>
                                                    <td>
                                                        <a href="edit-enum_type.php?id=<?php echo $enum->id; ?>" class="action-icon"> 
                                                            <i class="mdi mdi-square-edit-outline"></i> 
                                                        </a> 
                                                        <a href="delete-enum_type.php?id=<?php echo $enum->id; ?>" class="action-icon" onclick="return confirm('Are you sure to delete this customer?')"> 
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
