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
  
 <div>
        <div class="row" >
            <div class="col-md-3 p-3 bg-light rounded shadow-sm p-3">
                <?php
                require 'inc/menu.php';
                ?>
            </div>
            <div class="col-9 main_body">
                <h2 class="space_centered" >  </h2>
            </div>

        </div>
    </div>

<div class=" row text-center fixed-bottom p-5 bg-primary text-white text-center">
  <?php require 'inc/footer.php';?>
</div>

</body>
</html>