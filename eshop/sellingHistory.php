<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>eShop | Admins | Selling History</title>

    <link rel="icon" href="" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body style="background-color: #74EBD5;background-image: linear-gradient(90deg,#74EBD5 0%,#9FACE6 100%);min-height: 100vh;">

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 bg-light text-center mb-3">
                <label class="form-label fs-1 fw-bold text-primary">Selling History</label>

            </div>
            <div class="col-12 bg-white mt-3 mb-3">
                <div class="row">

                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <label class="form-label fs-5">Search by Invoice ID : </label>
                        <input type="text" class="form-control fs-5" placeholder="Invoice ID...." />


                    </div>
                    <div class="col-12 col-lg-2 mt-3 mb-3"></div>
                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <label class="form-label fs-5">From Date :</label>
                        <input type="date" class="form-control fs-5" />


                    </div>

                </div>
            </div>

            <div class="col-12">
                <div class="row">

                    <div class="col-1 bg-secondary text-end">
                        <label class="form-label fs-5 fw-bold text-white">Invoice ID</label>
                    </div>
                    <div class="col-3 bg-body text-end">
                        <label class="form-label fs-5 fw-bold text-black">Product</label>
                    </div>
                    <div class="col-3 bg-secondary text-end">
                        <label class="form-label fs-5 fw-bold text-white">Buyer</label>
                    </div>
                    <div class="col-2 bg-body text-end">
                        <label class="form-label fs-5 fw-bold text-black">Amount</label>
                    </div>
                    <div class="col-1 bg-secondary  text-end">
                        <label class="form-label fs-5 fw-bold text-white">Quantity</label>
                    </div>
                    <div class="col-2 bg-white"></div>
                </div>
            </div>

            <div class="col-12 mt-1">
                <div class="row">
                    <div class="col-12" id="loadResults">
                        <div class="row" id="box">

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-1 bg-secondary text-end">
                                        <label class="form-label fs-5 fw-bold text-white">000001</label>
                                    </div>
                                    <div class="col-3 bg-body text-end">
                                        <label class="form-label fs-5 fw-bold text-black">Apple iPhone 12</label>
                                    </div>
                                    <div class="col-3 bg-secondary text-end">
                                        <label class="form-label fs-5 fw-bold text-white">Lahiru</label>
                                    </div>
                                    <div class="col-2 bg-body text-end">
                                        <label class="form-label fs-5 fw-bold text-black">Rs. 100000 .00</label>
                                    </div>
                                    <div class="col-1 bg-secondary  text-end">
                                        <label class="form-label fs-5 fw-bold text-white">01</label>
                                    </div>
                                    <div class="col-2 bg-white d-grid">
                                        <button class="btn btn-success mb-2 mt-2 fw-bold">Confirm Order</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="offset-lg-4 col-12 col-lg-4 text-center mt-3 mb-3 d-flex justify-content-center">
                        <div class="row">
                            <div class="pagination">
                                <a href="#">&laquo;</a>
                                <a href="#">1</a>
                                <a href="#" class="active">2</a>
                                <a href="#">3</a>
                                <a href="#">4</a>
                                <a href="#">5</a>
                                <a href="#">6</a>
                                <a href="#">&raquo;</a>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>