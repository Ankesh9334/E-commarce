<?php
session_start();
include_once('connection.php');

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
                    <div class="container-fluid mt-3">
                        <div class="row">
                            <div class="col-12">
                                <?php include 'layouts/admin-flash-message.php'; ?>
                                <div class="card">
                                <div class="card-header bg-info">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h3>Edit ategory Detail</h3>
                                            </div>
                                            <div class="col-md-6">
                                                <a type="button" class="btn btn-secondary waves-effect waves-light float-end" href="customers-list.php"><i class="mdi mdi-plus-circle me-1"></i> Back</a>
                                            </div>
                                        </div>
                                     </div>
                                    <div class="card-body">
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-md-6">
                                                <?php

                                                $user_id=$_GET['id'];

                                                $stmt = $conn->prepare("SELECT *from users where id=?");
                                                $stmt->bind_param("i", $user_id);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                                $stmt->close();
                                                $conn->close();
                                                $user=$result->fetch_object();

                                                ?>
                                                <form class="px-3" action="update-user.php" method="POST">
                                                    <input type="hidden" name="category_id" value="<?php echo $category->id ;?>">
                                                    <div class="mb-3">
                                                    <label for="username" class="form-label">Name</label>
                                                        <input class="form-control" type="text" name="full_name" required=""  value="<?php echo $category->name ;?>">
                                                        <?php
                                                        if(isset($_SESSION['errors']['name']))
                                                        {
                                                            echo '<span class="text-danger">'.$_SESSION['errors']['name'].'</span>';
                                                            unset($_SESSION['errors']['name']);

                                                        }
                                                        ?>
                                                    </div>

                                                    

                                                    <div class="mb-3">
                                                        <label class="form-label">Status</label>
                                                    <select class="form-control" name="status"  value="<?php echo $user->email ;?>">
                                                        <option value="">--Select--</option>
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select> 
                                                        <?php
                                                        if(isset($_SESSION['errors']['email']))
                                                        {
                                                            echo '<span class="text-danger">'.$_SESSION['errors']['email'].'</span>';
                                                            unset($_SESSION['errors']['email']);

                                                        }
                                                        ?>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="phone" class="form-label">Phone </label>
                                                        <input class="form-control" type="phone" name="phone" id="phone"  placeholder="+91-XXXXXXXXXX">
                                                        <?php
                                                        if(isset($_SESSION['errors']['phone']))
                                                        {
                                                            echo '<span class="text-danger">'.$_SESSION['errors']['email'].'</span>';
                                                            unset($_SESSION['errors']['phone']);
                                                        }
                                                        ?>
                                                    </div>

                                                     <div class="mb-3">
                                                        <label for="password" class="form-label">Password</label>
                                                        <input class="form-control" type="password" name="password" required="" placeholder="Enter your password">
                                                        <?php
                                                        if(isset($_SESSION['errors']['password']))
                                                        {
                                                            echo '<span class="text-danger">'.$_SESSION['errors']['password'].'</span>';
                                                               unset($_SESSION['errors']['password']);
                                                        }
                                                        ?>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="password" class="form-label">Confirm Password</label>
                                                        <input class="form-control" type="password" name="confirm_password" required=""placeholder="Enter your password">
                                                    </div>
                                                    <div class="mb-3">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="remember" id="customCheck1">
                                                            <label class="form-check-label" for="customCheck1">I accept <a href="#">Terms and Conditions</a></label>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3 text-end">
                                                    <button class="btn btn-primary" type="submit" name="update-user" value="update-user">Save</button>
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