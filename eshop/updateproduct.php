<!DOCTYPE html>

<html>
    <head>
    <title>eShop | Add Product</title>

    <meta charset="UTF-8">
    <meta name="viewport" content ="width=device-width, initial-scale=1"/>

    <link rel="icon" href=""/>
    <link rel="stylesheet" href="bootstrap.css"/>
    <link rel="stylesheet" href="style.css"/>


</head>

<body>

<div class="container-fluid">
    <div class="row gy-3">

    <?php require "header.php";?>

    <div class="col-12">
        <div class="row">
            

        <div class="col-12 text-center">
            <h2 class="h2 text-primary fw-bold">Add New Product</h2>
        </div>

        <div class="col-lg-12">
            <div class="row">

            <div class="col-12 col-lg-4">
                <div class="row">
                    <div class="col-12">
                        <label class="form-label lbl1">Select Product Category</label>
                    </div>
                    <div class="col-12 mb-3">
                        <select class="form-select">
                            <option>Select Category</option>
                            <option>Mobile Phones</option>
                            <option>Laptops</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="row">
                    <div class="col-12">
                        <label class="form-label lbl1">Select Product Model</label>
                    </div>
                    <div class="col-12 mb-3">
                        <select class="form-select">
                            <option>Select Category</option>
                            <option>Mobile Phones</option>
                            <option>Laptops</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <hr class="hr-break-1" />
            </div>

            <diV classs="col-12 mb-3">
                <div class="row">
                    <label class="form-label fw-bold lbl1">Add a title to your Product.</label>
                </div>
                <div class="offset-0 offset-lg-2 col-12 col-lg-8">
                    <input type="text" class="form-control"/>
                </div>
            </diV>


            </div>

            <div class="col-12">
                <hr class="hr-break-1" />
            </div>

            <div class="col-12">
                <div class="row">

                <div class="col-12 col-lg-4">
                    <div class="row">
                    <div class="col-12">
                        <label class="form-label fw-bold lbl1 ">Select Product Conditon</label>
                    </div>
                    <div class=" offset-1 col-11 col-lg-3 ms-5 form-check">
  <input class="form-check-input" type="radio" name="flexRadioDefault" id="bn" checked>
  <label class="form-check-label" for="bn">
    Brand New
  </label>
</div>
<div class=" offset-1 col-11 col-lg-3 ms-5 form-check">
  <input class="form-check-input" type="radio" name="flexRadioDefault" id="us">
  <label class="form-check-label" for="us">
    Used
  </label>
</div>
</div>

<div class="col-12">
<div class="row">

<div class="form-check offset-1 offset-lg-0 col-5 col-lg-4">
  <input class="form-check-input" type="checkbox" value="radio" name="clrradio" id="clr5">
  <label class="form-check-label" for="clr6">
    Gold
  </label>
</div>

<div class="form-check offset-1 offset-lg-0 col-5 col-lg-4">
  <input class="form-check-input" type="checkbox" value="radio" name="clrradio" id="clr5">
  <label class="form-check-label" for="clr6">
    Pacific Blue
  </label>
</div>

<div class="form-check offset-1 offset-lg-0 col-5 col-lg-4">
  <input class="form-check-input" type="checkbox" value="radio" name="clrradio" id="clr5">
  <label class="form-check-label" for="clr6">
    Jet Black
  </label>
</div>

<div class="form-check offset-1 offset-lg-0 col-5 col-lg-4">
  <input class="form-check-input" type="checkbox" value="radio" name="clrradio" id="clr5">
  <label class="form-check-label" for="clr6">
    Rose Gold
  </label>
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

    <?php require "footer.php";?>
    </div>
</div>

<script src="script.js"></script>


</body>


</html>