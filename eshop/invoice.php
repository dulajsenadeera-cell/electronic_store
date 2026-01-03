<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>eShop | Invoice</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" />

    <link rel="icon" href="resources\cartico.svg" />

    <link rel="stylesheet" href="bootstrap.php"/>
    <link rel="stylesheet" href="style.css"/>
    </head>
    <body class="mt-2" style="background-color: #f7f7ff;">

    <div class="container-fluid">
        <div class="row">

        <?php require "header.php"?>
        <div class="col-12">
<hr/>

        
        </div>

        <div class="col-12 btn-toolbar justify-content-end">
            <button class="btn btn-dark me-2" onclick="printInvoice();"><i class="bi bi-printer-fill"></i>Print</button>
            <button class="btn btn-danger me-2"><i class="bi bi-file-pdf-fill"></i>Export as PDF</button>
       
        </div>
        </div>

        <div class="col-12">
<hr/>

        
        </div>
        <div class="col-12">
            <div class="row">

            <div class="col-6">
                <div class=" ms-5 invoiceHeaderImg"></div>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="col-12 text-primary text-decoration-underline text-end">
                        <h2>eShop</h2>
                    </div>

                    <div class="col-12 fw-bold text-end">
                        <span>Maradana, Colombo 10, Sri Lanka.</span>
                        <span>+94 112452395</span><br/>
                        <span>eshop@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <hr class="border border-1 border-primary"/>
            </div>

            <div class="col-12 mb-4">
                <div class="row">

                <div class="col-6">
                    <h5>INVOICE TO : </h5>
                    <h2>Lahiru Viraj</h2>
                    <span>Horana</span><br/>
                    <span>lahiru@gmail.com</span>
                </div>

                <div class="col-6 text-end mt-4">
                    <h1 class="text-primary">INVOICE 01</h1>
                    <span class="fw-bold">Date & Time of Invoice</span>
                    <span class="fw-bold">05/07/2022 00:00:00</span>
                </div>

                </div>
                 </div>

                 <div class="col-12">
                    <table class="table">
                        <thead>

                        <tr class="border border-1 border-white">
                            <th>#</th>
                            <th>Order ID & Product</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Total</th>
                            
                        </tr>
                        </thead>

                        <tbody>
                            <tr style ="height: 72px;">
                            <td class="bg-primary text-white fs-3">01</td>
                            <td>
                                <span class="fw-bold text-primary text-decoration-underline p-2">0001</span>
                                <br/>
                                <span class="fw-bold fs-3 text-primary p-2">Apple iPhone 12</span>

                                

                            </td>
                            <td class="fw-bold fs-6 text-end pt-3 bg-secondary text-white">Rs. 100000 .00</td>
                            <td class="fw-bold fs-6 text-end pt-3">1</td>
                            <td class="fw-bold fs-6 text-end bg-primary text-white">Rs. 100000 .00</td>

                        </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="3" class="border-0"></td>
                                <td class="fs-5 text-end">SUBTOTAL</td>
                                <td class="text-end">Rs. 100000 .00</td>
                            </tr>

                            <tr>
                                <td colspan="3" class="border-0"></td>
                                <td class="fs-5 text-end border-primary">Delivery Fee</td>
                                <td class="text-end border-primary">Rs. 800 .00</td>
                            </tr>

                            <tr>
                                <td colspan="3" class="border-0"></td>
                                <td class="fs-5 text-end border-primary text-primary fw-bold">GRAND TOTAL</td>
                                <td class=" fs-5 text-end border-primary text-primary fw-bold">Rs. 100800 .00</td>
                            </tr>
                        </tfoot>
                    </table>
                 </div>

                 <div class="col-4 text-center" style="margin-top: -50px;">
                 <span class="fs-1 fw-bold text-success">Thank You!</span>
                </div>

                <div class="col-12 mt-3 mb-3 border-0 border-start border-5 border-primary rounded" style=""background->
                    <div class="row">
                        <div class="col-12 mt-3 mb-3">
                            <label class="form-label fw-bold fs-5">NOTICE :</label>
                            <label class="form-label fs-6">Purchased items can return before 7 days of Delivery</label>
                        </div>
                    </div>

                </div>

                <div class="col-12 text-center mb-3">
                    <label class="form-label fs-5 text-black-50 fw-bold">
                        Invoice was created on a computer on a computer and is valid without the Signature and Seal.
                    </label>
                </div>
            </div>
        </div>

        
        <?php require "footer.php"?>


    </div>
    <script src="script.js"></script>
 
    </body>
</html>