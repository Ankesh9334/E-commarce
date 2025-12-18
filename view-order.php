<?php 
session_start(); 
include_once('connection.php'); 
if(isset($_SESSION['auth_user']) && isset($_GET['id'])) { 
    $id = test_input($_GET['id']); 
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?"); 
    $stmt->bind_param("i", $id); 
    $stmt->execute(); 
    $order = $stmt->get_result()->fetch_object(); 
    if(!$order) { 
        header('Location: orders.php'); 
    } 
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
                                        <div class="col-12"> 
                                            <div class="page-title-box"> 
                                                <h4 class="page-title">View Order</h4> 
                                            </div> 
                                        </div> 
                                    </div> 
                                    <div class="row"> 
                                        <div class="col-lg-12"> 
                                            <div class="card"> 
                                                <div class="card-body"> 
                                                    <div class="row mb-3"> 
                                                        <div class="col-lg-4"> 
                                                            <label class="form-label">Product Name:</label> 
                                                            <p><?php echo $order->product_name; ?></p> 
                                                        </div> 
                                                        <div class="col-lg-4"> 
                                                            <label class="form-label">Quantity:</label> 
                                                            <p><?php echo $order->quantity; ?></p> 
                                                        </div> 
                                                        <div class="col-lg-4"> 
                                                            <label class="form-label">Price:</label> 
                                                            <p><?php echo $order->price; ?></p> 
                                                        </div> 
                                                    </div> 
                                                    <div class="row mb-3"> 
                                                        <div class="col-lg-4"> 
                                                            <label class="form-label">Payment Status:</label> 
                                                            <p> 
                                                                <?php 
                                                                    if ($order->payment_status == 1) { 
                                                                        echo "Paid"; 
                                                                    } elseif ($order->payment_status == 2) { 
                                                                        echo "Awaiting Authorization"; 
                                                                    } elseif ($order->payment_status == 3) { 
                                                                        echo "Payment failed"; 
                                                                    } elseif ($order->payment_status == 4) { 
                                                                        echo "Cash On Delivery"; 
                                                                    } 
                                                                ?> 
                                                            </p> 
                                                        </div> 
                                                        <div class="col-lg-4"> 
                                                            <label class="form-label">Payment Method:</label> 
                                                            <p><?php echo $order->payment_method; ?></p> 
                                                        </div> 
                                                        <div class="col-lg-4"> 
                                                            <label class="form-label">Order Status:</label> 
                                                            <p> 
                                                                <?php 
                                                                    if ($order->order_status == 1) { 
                                                                        echo "Fulfilled"; 
                                                                    } elseif ($order->order_status == 2) { 
                                                                        echo "Unfulfilled"; 
                                                                    } 
                                                                ?> 
                                                            </p> 
                                                        </div> 
                                                    </div> 
                                                </div> 
                                            </div> 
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
<?php 
function test_input($data) { 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data; 
} 
?>