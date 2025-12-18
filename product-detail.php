<?php include_once('connection.php'); session_start(); if(isset($_SESSION['auth_user'])) { ?> 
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
                                <h4 class="page-title">Product Detail</h4> 
                            </div> 
                        </div> 
                    </div> 
                    <?php 
                    if(isset($_GET['id'])){
                        $id = $_GET['id'];
                        $query = "SELECT * FROM products WHERE id = '$id'";
                        $result = mysqli_query($conn, $query);
                        if(mysqli_num_rows($result) > 0){
                            $product = mysqli_fetch_assoc($result);
                            $discount = $product['discount'];
                            $original_price = $product['unit_price'];
                            $discounted_price = $original_price - ($original_price * $discount / 100);
                            ?> 
                            <div class="row"> 
                                <div class="col-lg-9 "> 
                                    <div class="tab-content pt-0"> 
                                        <div class="tab-pane active show" id="product-1-item"> 
                                            <img src="<?php echo $product['file']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid mx-auto d-block rounded"> 
                                        </div> 
                                    </div> 
                                </div> 
                                <div class="col-lg-7"> 
                                    <div class="ps-xl-3 mt-3 mt-xl-0"> 
                                        <h4 class="mb-3"><?php echo $product['name']; ?></h4>
                                        <p class="text-muted float-start me-3"> 
                                            <?php 
                                            $rating = $product['rating'];
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= round($rating)) {
                                                    echo '<span class="mdi mdi-star text-warning"></span>';
                                                } else {
                                                    echo '<span class="mdi mdi-star"></span>';
                                                }
                                            }
                                            ?>
                                        </p>
                                        <p class="mb-4"><a href="" class="text-muted">Be the first to review this product</a></p>
                                        <h6 class="text-danger text-uppercase"><?php echo $discount; ?> % Off</h6>
                                        <h4 class="mb-4">Price : <span class="text-muted me-2"><del>INR <?php echo $original_price; ?></del></span> <b>INR <?php echo $discounted_price; ?></b></h4>
                                       <?php 
                                         $status = $product['status'];
                                         if($status == 'instock'){
                                             $badge_class = 'soft-success';
                                             $text_color = 'success';
                                         }elseif($status == 'outstock'){
                                             $badge_class = 'soft-danger';
                                             $text_color = 'danger';
                                         }else{
                                             $badge_class = 'soft-warning';
                                             $text_color = 'warning';
                                         }
                                         ?>
                                         <h4><span class="badge bg-<?php echo $badge_class; ?> text-<?php echo $text_color; ?> mb-4"> 
                                             <?php 
                                             if($status == 'instock'){
                                                 echo 'In Stock';
                                             }elseif($status == 'outstock'){
                                                 echo 'Out of Stock';
                                             }else{
                                                 echo 'Draft';
                                             }
                                             ?>
                                         </span></h4>
                                        <p class="text-muted mb-4"><?php echo $product['description']; ?></p>
                                        <div> 
                                            <button type="button" class="btn btn-danger me-2"><i class="mdi mdi-heart-outline"></i></button> 
                                            <button type="button" class="btn btn-success waves-effect waves-light"> <span class="btn-label"><i class="mdi mdi-cart"></i></span>Add to cart </button> 
                                        </div> 
                                    </div> 
                                </div> 
                            </div> 
                            <?php 
                        } else {
                            echo "Product not found";
                        }
                    } else {
                        echo "Invalid request";
                    }
                    ?>
                </div> 
            </div> 
        </div> 
        <?php include 'layouts/admin-footer.php'; ?> 
    </div> 
    <?php include 'layouts/admin-script.php'; ?> 
</body> 
</html> 
<?php } else { header('Location: index.php'); } ?>
