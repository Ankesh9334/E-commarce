<?php 
session_start(); 
include_once('connection.php'); 

if(isset($_SESSION['auth_user'])) { 

    // ✅ Check if order ID is passed
    if (!isset($_GET['id'])) {
        header('Location: orders-list.php');
        exit;
    }

    $order_id = intval($_GET['id']);

    // ✅ Fetch existing order details
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_object();

    if(!$order) {
        $_SESSION['error'] = "Order not found!";
        header('Location: orders-list.php');
        exit;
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
                                                <h4 class="page-title">Edit Order</h4> 
                                            </div> 
                                        </div> 
                                    </div> 
                                    <div class="row"> 
                                        <div class="col-lg-12"> 
                                            <div class="card"> 
                                                <div class="card-body"> 
                                                    <form action="update-order.php" method="POST"> 
                                                        <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">

                                                        <div class="row mb-3"> 
                                                            <div class="col-lg-4"> 
                                                                <label class="form-label">Product Name <span class="text-danger">*</span></label> 
                                                                <input type="text" name="product_name" class="form-control" 
                                                                       value="<?php echo htmlspecialchars($order->product_name); ?>"> 
                                                                <?php if(isset($_SESSION['errors']['product_name'])) { echo '<span class="text-danger">'.$_SESSION['errors']['product_name'].'</span>'; unset($_SESSION['errors']['product_name']); } ?> 
                                                            </div> 

                                                            <div class="col-lg-4"> 
                                                                <label class="form-label">Quantity <span class="text-danger">*</span></label> 
                                                                <select class="form-control" name="quantity"> 
                                                                    <?php for ($i=1; $i <=30 ; $i++) { ?> 
                                                                        <option value="<?php echo $i; ?>" <?php if($order->quantity == $i) echo 'selected'; ?>><?php echo $i; ?></option> 
                                                                    <?php } ?> 
                                                                </select> 
                                                                <?php if(isset($_SESSION['errors']['quantity'])) { echo '<span class="text-danger">'.$_SESSION['errors']['quantity'].'</span>'; unset($_SESSION['errors']['quantity']); } ?> 
                                                            </div> 

                                                            <div class="col-lg-4"> 
                                                                <label class="form-label">Price <span class="text-danger">*</span></label> 
                                                                <input type="number" name="price" class="form-control" 
                                                                       value="<?php echo htmlspecialchars($order->price); ?>"> 
                                                                <?php if(isset($_SESSION['errors']['price'])) { echo '<span class="text-danger">'.$_SESSION['errors']['price'].'</span>'; unset($_SESSION['errors']['price']); } ?> 
                                                            </div> 
                                                        </div> 

                                                        <div class="row mb-3"> 
                                                            <div class="col-lg-4"> 
                                                                <label class="form-label">Payment Status <span class="text-danger">*</span></label> 
                                                                <select class="form-control" name="payment_status"> 
                                                                    <option value="1" <?php if($order->payment_status == 1) echo 'selected'; ?>>Paid</option> 
                                                                    <option value="2" <?php if($order->payment_status == 2) echo 'selected'; ?>>Awaiting Authorization</option> 
                                                                    <option value="3" <?php if($order->payment_status == 3) echo 'selected'; ?>>Payment failed</option> 
                                                                    <option value="4" <?php if($order->payment_status == 4) echo 'selected'; ?>>Cash On Delivery</option> 
                                                                </select> 
                                                                <?php if(isset($_SESSION['errors']['payment_status'])) { echo '<span class="text-danger">'.$_SESSION['errors']['payment_status'].'</span>'; unset($_SESSION['errors']['payment_status']); } ?> 
                                                            </div> 

                                                            <div class="col-lg-4"> 
                                                                <label class="form-label">Payment Method <span class="text-danger">*</span></label> 
                                                                <select class="form-control" name="payment_method"> 
                                                                    <?php 
                                                                    $methods = ['Cash', 'Card', 'Online Banking', 'UPI']; 
                                                                    foreach ($methods as $method) { 
                                                                        $selected = ($order->payment_method == $method) ? 'selected' : ''; 
                                                                        echo "<option value='$method' $selected>$method</option>"; 
                                                                    } 
                                                                    ?> 
                                                                </select> 
                                                                <?php if(isset($_SESSION['errors']['payment_method'])) { echo '<span class="text-danger">'.$_SESSION['errors']['payment_method'].'</span>'; unset($_SESSION['errors']['payment_method']); } ?> 
                                                            </div> 

                                                            <div class="col-lg-4"> 
                                                                <label class="form-label">Order Status <span class="text-danger">*</span></label> 
                                                                <select class="form-control" name="order_status"> 
                                                                    <option value="1" <?php if($order->order_status == 1) echo 'selected'; ?>>Pending</option> 
                                                                    <option value="2" <?php if($order->order_status == 2) echo 'selected'; ?>>Fulfilled</option> 
                                                                    <option value="3" <?php if($order->order_status == 3) echo 'selected'; ?>>Unfulfilled</option> 
                                                                </select> 
                                                                <?php if(isset($_SESSION['errors']['order_status'])) { echo '<span class="text-danger">'.$_SESSION['errors']['order_status'].'</span>'; unset($_SESSION['errors']['order_status']); } ?> 
                                                            </div> 
                                                        </div> 

                                                        <div class="col-lg-12"> 
                                                            <div class="text-end mt-3"> 
                                                                <button type="submit" class="btn w-sm btn-success waves-effect waves-light" name="update_order" value="update_order">Update</button> 
                                                            </div> 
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
    exit;
} 
?> 
