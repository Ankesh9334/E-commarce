<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user'])) { 
    $stmt = $conn->prepare("SELECT * from products"); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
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
                                            <h3>Products List</h3>
                                        </div>
                                        <div class="col-md-6">
                                            <a type="button" class="btn btn-secondary waves-effect waves-light float-end" href="add-product.php"><i class="mdi mdi-plus-circle me-1"></i> Add Product</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Unit Price</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($product = $result->fetch_object()) { ?>
                                            <tr>
                                                <td><?php echo $product->id; ?></td>
                                                <td><?php echo $product->name; ?></td>
                                                <td><?php echo $product->category_id; ?></td>
                                                <td><?php echo $product->unit_price; ?></td>
                                                <td><?php echo $product->status; ?></td>
                                                <td>
                                                    <a href="edit-product.php?id=<?php echo $product->id; ?>">Edit</a>
                                                    <a href="delete-product.php?id=<?php echo $product->id; ?>">Delete</a>
                                                </td>
                                            </tr>
                                            <?php } ?>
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
    </div>
    <?php include 'layouts/admin-script.php'; ?>
</body>
</html>
<?php } else { header('Location: index.php'); } ?>