<?php
session_start();
include_once('connection.php');
if(isset($_SESSION['auth_user']))
{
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
                                    <h4 class="page-title">Customers</h4>
                                </div>
                            </div>
                        </div>     
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-sm-4">
                                                <a href="add-customer.php" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> Add Customers</a>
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
                                                        <th>Customer</th>
                                                        <th>Email</th>       
                                                        <th>Mobile</th>
                                                        <th>status</th>
                                                        <th>Create Date</th>
                                                        
                                                        <th style="width: 75px;">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    
                                                     <?php 
                                                $query="SELECT *from users where type ='customer';";
                                                $users = $conn->query($query);
                                                if ($users->num_rows > 0) {
                                                    $index=1;
                                                    while($user = $users->fetch_object()) { 
                                                ?>
                                                    <tr>
                                                        <td><?php echo $index++; ?></td>
                                                        <td class="table-user">
                                                            <img src="assets/images/users/user-4.jpg" alt="table-user" class="me-2 rounded-circle">
                                                            <a href="javascript:void(0);" class="text-body fw-semibold"><?php echo $user->name ?></a>
                                                        </td>
                                                        <td>
                                                            <?php echo $user->email ?>
                                                        </td>
                                                        <td>
                                                          <?php echo $user->phone ?? '+91-XXXXXXXXXX' ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            if($user->status) { 
                                                                echo '<a href="change-customer-status.php?id='.$user->id.'"><span class="badge bg-success text-white rounded-pill px-1">Active</span></a>'; 
                                                            } else { 
                                                                echo '<a href="change-customer-status.php?id='.$user->id.'"><span class="badge bg-danger text-light rounded-pill px-1">Inactive</span></a>'; 
                                                            } 
                                                            ?>
                                                        </td>
                                                        <td>
                                                          <?php echo  $user->created_at;?>                                                    </td>
                                                        <td>
                                                            <a href="edit-customer.php?id=<?php echo $user->id; ?>" class="action-icon"> 
                                                              <i class="mdi mdi-square-edit-outline"></i>
                                                            </a>
                                                            <a href="delete-customer.php?id=<?php echo $user->id; ?>" class="action-icon" onclick="return confirm('Are you sure to delete this customer?')"> 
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
                                                </tbody>
                                            </table>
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
}
else
{
    header('Location: index.php');
}

?>
