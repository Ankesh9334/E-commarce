<?php
include_once('connection.php');
session_start();

if(isset($_SESSION['auth_user']))
{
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
                    <div class="container-fluid">


                        <div class="row">
                            <div class="col-12">
                                <?php include 'layouts/admin-flash-message.php'; ?>
                                <div class="page-title-box">
                                    <h4 class="page-title">Products</h4>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row justify-content-between">
                                            <div class="col-auto">
                                                <form class="d-flex flex-wrap align-items-center">
                                                    <label for="inputPassword2" class="visually-hidden">Search</label>
                                                    <div class="me-3">
                                                        <input type="search" class="form-control my-1 my-lg-0" id="inputPassword2" placeholder="Search...">
                                                    </div>
                                                    <label for="status-select" class="me-2">Sort By</label>
                                                    <div class="me-sm-3">
                                                        <select class="form-select my-1 my-lg-0" id="status-select">
                                                            <option selected="">All</option>
                                                            <option value="1">Popular</option>
                                                            <option value="2">Price Low</option>
                                                            <option value="3">Price High</option>
                                                            <option value="4">Sold Out</option>
                                                        </select>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="col-auto">
                                                <div class="text-lg-end my-1 my-lg-0">
                                                    <button type="button" class="btn btn-success waves-effect waves-light me-1"><i class="mdi mdi-cog"></i></button>
                                                    <a href="add-product.php" class="btn btn-danger waves-effect waves-light"><i class="mdi mdi-plus-circle me-1"></i> Add New</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <?php
                            $query="SELECT *from products;";
                            $products = $conn->query($query);
                            if ($products->num_rows > 0)
                            {
                                $index=1;
                                while($product = $products->fetch_object())
                                {
                                    ?>
                                    <div class="col-md-4 col-xl-5">
                                        <div class="card product-box">
                                            <div class="card-body">
                                            <div class="product-action"> 
                                              <a href="edit-product.php?id=<?php echo $product->id; ?>" class="btn btn-success btn-xs waves-effect waves-light">
                                               <i class="mdi mdi-pencil"></i>
                                             </a> 
                                              <a href="delete-product.php?id=<?php echo $product->id; ?>" class="btn  btn-danger btn-xs waves-effect waves-light" onclick="return confirm(' Are you sure you want to delete this product?');">
                                                 <i class="mdi mdi-close"></i>
                                              </a> 
                                            </div>

                                                <div class="bg-light "> 
                                                  <a href="<?php echo $product->file ?>" data-lightbox="product-images" data-title="<?php echo $product->name ?>">
                                                      <img src="<?php echo $product->file ?>" alt="product-pic" class="img-fluid" />
                                                  </a>
                                                  <?php if (isset($product->file2)) { ?>
                                                      <a href="<?php echo $product->file2 ?>" data-lightbox="product-images" style="display: none;"></a>
                                                  <?php } ?>
                                                  <?php if (isset($product->file3)) { ?>
                                                      <a href="<?php echo $product->file3 ?>" data-lightbox="product-images" style="display: none;"></a>
                                                  <?php } ?>
                                              </div>                                              



                                                <div class="product-info">
                                                    <div class="row align-items-center">
                                                        <div class="col">
                                                            <h5 class="font-16 mt-0 mx-1 sp-line-1"><a href="##" class="text-dark"><?php echo $product->name ?></a> </h5>
                                                            <div class="text-warning mb-2 mx-1 font-13">
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                                <i class="fa fa-star"></i>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <div class="product-price-tag">
                                                                INR <?php echo $product->unit_price ?>
                                                            </div>
                                                            <h5 class="m-2"> <span class="text-muted"> Stocks : <?php echo $product->quantity ?></span></h5>
                                                            <div class="View Details my-lg-8 mx-2">
                                                            <a href="product-detail.php?id=<?php echo $product->id; ?>">View Details</a>
                                                            
                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <?php
                                }
                            }
                            ?>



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
}
else
{
    header('Location: index.php');
}

?>