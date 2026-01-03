<?php
require "connection.php";
?>

<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>eShop | Admins | Mange Products</title>

    <link rel="icon" href="resouces/logo.svg" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />

</head>

<body style="background-color: #74EBD5;background-image: linear-gradient(90deg,#74EBD5 0%,#9FACE6 100%);">

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 bg-light text-center">
                <h2 class="text-primary fw-bold">Manage All Products</h2>

            </div>

            <div class="col-12 mt-3">
                <div class="row">
                    <div class="offset-0 offset-lg-3 col-12 col-lg-6 mb-3">
                        <div class="row">
                            <div class="col-9">
                                <input type="text" class="form-control" />

                            </div>
                            <div class="col-3 d-grid">
                                <button class="btn btn-warning">Search Product</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-12 mb-3">
                <div class="row">

                    <div class="col-2 col-lg-1 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white">#</span>
                    </div>
                    <div class="col-2 bg-light py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold">Product Image</span>
                    </div>
                    <div class="col-4 col-lg-2 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white">Title</span>
                    </div>
                    <div class="col-4 col-lg-2 bg-light py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold">Price</span>
                    </div>
                    <div class="col-2 bg-primery py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold text-white">Quantity</span>
                    </div>
                    <div class="col-2 bg-light py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold">Registered Date</span>
                    </div>
                    <div class="col-2 col-lg-1 bg-white"></div>



                </div>
            </div>

            <?php

            $page_no;

            if (isset($_GET["page"])) {
                $page_no = $_GET["page"];
            } else {
                $page_no = 1;
            }

            $product_rs = Database::search("SELECT * FROM `product`");
            $product_num = $product_rs->num_rows;
            $result_per_page = 10;
            $number_of_page = ceil($product_num / $result_per_page);
            $page_first_result = ((int)$page_no - 1) * $result_per_page;

            Database::search("SELECT * FROM `product` LIMIT " . $result_per_page . " OFFSET " . $page_first_result . "");

            $view_result_num = $view_product_rs->num_rows;

            $c = 0;

            ?>
            

            
            <?php
            while($product_data = $view_product_rs->fetch_assoc()){
                $c = $c + 1;
            }
            ?>

            <div class="col-12 mb-3">
                <div class="row">

                    <div class="col-2 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white"><?php echo $product_data["id"]; ?></span>
                    </div>
                    <?php
                    $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id` = '".$product_data["id"]."'");
                    $image_data = $image_rs->fetch_assoc();
                    ?>

                    <div class="col-2 bg-light "></div>
                    <div class="col-2 bg-light py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold">Profile Image</span>
                    </div>
                    <div class="col-2 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white">User Name</span>
                    </div>
                    <div class="col-2 bg-light py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold">Email</span>
                    </div>
                    <div class="col-2 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white">Mobile</span>
                    </div>
                    <div class="col-2 bg-light py-2 d-none d-lg-block">
                        <span class="fs-4 fw-bold">Registered Date</span>
                    </div>
                    <div class="col-2 col-lg-1 bg-white"></div>



                </div>
            </div>
        </div>
    </div>
    </div>

    </div>
    </div>

</body>

</html>