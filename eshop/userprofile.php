

<!DOCTYPE html>



<html>
    <head>
        <title>eShop | User Profile</title>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="icon" href="resources/logo.svg" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="style.css" />
    </head>

    <body class="bg-primary">
        <div class="container-fluid">
            <div class="row">
            <?php 
            require "header.php";

            

require "connection.php";

if(isset($_SESSION["u"])){

    $email=$_SESSION["u"]["email"];
}else{
    
}

?>
            
            <div class="col-12 bg-body rounded mt-4 mb-4">
                <div class="row g-2">

                <div class="col-md-3 border-end">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    <img src="resources/user_icon.svg"class="rounded m-5" style="width:150px"/>
               <span class="fw-bold">Lahiru Viraj</span>
               <span class="text-black-50">lahiruviraj@gmail.com</span>
           
               <input class="d-none"type="file" accept="img/*"id="profileimg"/>
               <label class="btn btn-primary mt-5" for="profileimg">Update Profile Image</label>
            </div>
            </div>
            <div class=" col-md-5 border-end">
                <div class="p-3 py-5"></div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Profile Settings</h4>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input type="text" id="fn" class="form-control"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" id="ln" class="form-control"/>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Mobile</label>
                        <input type="text" id="mo" class="form-control"/>
                    </div>
                    <div class="col-md-12">
                    <label class="form-label">Password</label>
                    <div class="input-group mb-3">
                    

  <input type="password" class="form-control" aria-describedby="viewpassword" id="pwtxt" value="12345"  disabled>
  <button class="btn btn-outline-primary" type="button" id="viewpassword" onclick="viewpw();"><i class="bi bi-eye-fill"></i></button>
</div>
</div>
<div class="col-md-12">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" readonly/>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Resgistered Date</label>
                        <input type="text" class="form-control" readonly/>
                    </div>

                    <?php

                    if(!empty($d["line1"])){

                        ?>

<div class="col-md-12">
                        <label class="form-label">Address Line 01</label>
                        <input type="text" class="form-control" value="<?php echo $d["line1"];?>"/>
                    </div>


                        
                        <?php
                    }else{
                    ?>
                    <div class="col-md-12">
                        <label class="form-label">Address Line 01</label>
                        <input type="text" class="form-control"/>
                    </div>
                    <?php
                    
                }

                ?>


                  
                    <div class="col-md-12">
                        <label class="form-label">Address Line 02</label>
                        <input type="text" class="form-control"/>
                    </div>
                    <div class="col-md-6 mt-1">
                    <label class="form-label">Province</label>
                    <select class="form-select">

                   
                    <option value="0">Select Province</option>
                        <?php

                        $provincers=Database::search("SELECT * FROM `province`");

                        $pn=$provincers->num_rows;

                        for($x=0; $x <$pn; $x++){
                            $pd=$provincers->fetch_assoc();
                        
                        
                        ?>

                        <option value="<?php echo $pd["id"];?>"><?php echo $pd["name"];?> </option>
                        
                        <?php
                        }
                        
                        ?>

                        <option>Southern Province</option>
                        <option>Eastern Province</option>
                        <option>Nothern Province</option>
                        <option>North Central Province</option>
                    </select>

</div>


</div>

<div class="col-md-6 mt-1">
                    <label class="form-label">District</label>
                    <select class="form-select">
                        <option>Select District</option>

                        <?php

                        $districts=Database::search("SELECT * FROM `district`");

                        $district=$districts->num_rows;

                        for($x=0; $x <$district; $x++){
                            $districyd=$districts->fetch_assoc();
                        
                        
                        ?>

                        <option value="<?php echo $pd["id"];?>"><?php echo $pd["name"];?> </option>
                        
                        <?php
                        }
                        
                        ?>

                        <option>Kaluthara</option>
                        <option>Colombo</option>
                        <option>Gampaha</option>
                        <option>Kurunegala</option>
                        <option>Galle</option>
                    </select>

</div>


</div>

<div class="col-md-6 mt-1">
                    <label class="form-label">City</label>
                    <select class="form-select">
                        <option>Select City</option>
                        <?php

$provincers=Database::search("SELECT * FROM `city`");

$pn=$provincers->num_rows;

for($x=0; $x <$Pn; $x++){
    $pd=$provincers->fetch_assoc();


?>

<option value="<?php echo $pd["id"];?>"><?php echo $pd["name"];?> </option>

<?php
}

?>
                        <option>Horana</option>
                        <option>Piliyandala</option>
                        <option>Nugegoda</option>
                        <option>Kurunegala</option>
                        <option>Galle</option>
                    </select>

</div>
<div class="col-md-6 mt-1">
                        <label class="form-label">Postal Code</Code></label>
                        <input type="text" class="form-control"/>
                    </div>
                    <div class="col-md-12 mt-1">
                    <label class="form-label">Gender</label>
                    <input type="text" class="form-control" readonly>

                </div>
                <div class="col-md-12 d-grid mt-3 mb-3">
                    <label class="form-label">Gender</label>
                    <button class="btn btn-primary" onclick="update_profile();" >Update My Profile</button>

                </div>

            </div>

</div>
        </div>
        <?php
         require "footer.php";
         ?>
        </div>
        </div>
    </body>
</html>