<!DOCTYPE html>
<html lang="en">
<head>
  <title>TPSIT MURANO</title>
  <link href="css/bootstrap.css" rel="stylesheet">


</head>
<body>

<header class="container-fluid p-5 bg-primary text-white text-center">
  <?php require 'inc/header.php'; ?>
</header>
  
 <div class="content container-fluid">
        <div class="row" >
            <div class="col-3 menu container">
                <?php
                require 'inc/menu.php';
                ?>
            </div>
            <div class="col-9 main_body">
                <?php

                  phpinfo( );

                ?>
            </div>

        </div>
    </div>

<div class=" row text-center fixed-bottom p-5 bg-primary text-white text-center">
  <?php require 'inc/footer.php';?>
</div>

</body>
</html>