<?php

require "connection.php";


?>
<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>eShop | Admins | Mange Users</title>

    <link rel="icon" href="resouces/logo.svg" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />

</head>

<body style="background-color:#74EBD5; background-image: liner-gradient(90deg,#74EBD5 0%,#9FACE6 100%);">


    <div class="container-fluid">
        <div class="row">
            <div class="col-12 bg-light text-center">
                <h2 class="text-primary fw-bold">Manage All Users</h2>

            </div>

            <div class="col-12 mt-3">
                <div class="row">
                    <div class="offset-0 offset-lg-3 col-12 col-lg-6 mb-3">
                        <div class="row">
                            <div class="col-9">
                                <input type="text" class="form-control" />

                            </div>
                            <div class="col-3 d-grid">
                                <button class="btn btn-warning">Search User</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-12 mb-3">
                <div class="row">

                    <div class="col-2 bg-primary py-2 text-end">
                        <span class="fs-4 fw-bold text-white">#</span>
                    </div>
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

        <div class="col-12 mb-3">
            <div class="row">

                <div class="col-2 bg-primary py-2 text-end">
                    <span class="fs-4 fw-bold text-white">#</span>
                </div>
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

</html>