<?php
session_start();
include_once('connection.php');

if(isset($_POST['update_order'])) {
    $id = intval($_POST['order_id']);
    $product_name = trim($_POST['product_name']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $payment_status = intval($_POST['payment_status']);
    $payment_method = trim($_POST['payment_method']);
    $order_status = intval($_POST['order_status']);
    $errors = [];

    if($product_name == '') $errors['product_name'] = "Product name is required";
    if($quantity == '') $errors['quantity'] = "Quantity is required";
    if($price == '') $errors['price'] = "Price is required";
    if($payment_status == '') $errors['payment_status'] = "Select payment status";
    if($payment_method == '') $errors['payment_method'] = "Select payment method";
    if($order_status == '') $errors['order_status'] = "Select order status";

    if(!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: edit-order.php?id=".$id);
        exit;
    }

    $stmt = $conn->prepare("UPDATE orders SET product_name=?, quantity=?, price=?, payment_status=?, payment_method=?, order_status=? WHERE id=?");
    $stmt->bind_param("sidsisi", $product_name, $quantity, $price, $payment_status, $payment_method, $order_status, $id);

    if($stmt->execute()) {
        $_SESSION['success'] = "Order updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update order!";
    }

    header("Location: edit-order.php?id=".$id);
    exit;
} else {
    header("Location: orders-list.php");
    exit;
}
?>
