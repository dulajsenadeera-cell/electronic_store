<DOCTYPE html>
    <html>
        <head>
            <title>eshop</title>
            <link rel="style.css" href="stylesheet"/>
        </head>
        <body>
        <script src="script.js"></script>
       <!--model-->
        <div class="modal" tabindex="-1" id="forgotPasswordModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Modal body text goes here.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
    <!--model-->
    <!--Footer-->

    </body>

    </html>

    <?php
    require "connection.php";

    $resultset=Database::search("SELECT * FROM `gender`");
    $n=$resultset->num_rows;

    for($x=0;$x<$n;$x++){
        $f=$resultset->fetch_assoc();
?>
<option value="<?phpecho$f["id"];?>">"<?phpecho$f["name"];?></option>
<?php

    }
?>
