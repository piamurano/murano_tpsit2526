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
        <div class="row">
            <div class="col-3 menu container">
                <?php
                require 'inc/menu.php';
                ?>
            </div>
            <div class="col-9 main_body">
                <h2 class="space_centered" > Ciao!</h2>
                <h4> Per favore, inserire nome e cognome: </h4>
                <form action="formget_receive.php" method ="GET">
                    <div class="mb-3 mt-3">
                        <label for="nome">Nome:</label>
                        <input type="text" class="form-control" id="nome" placeholder="Nome" name="nome">
                    </div>
                    <div class="mb-3">
                        <label for="cognome">Cognome:</label>
                        <input type="text" class="form-control" id="cognome" placeholder="Cognome" name="cognome">
                    </div>
                    <button type="submit" class="btn btn-primary">Invia</button>
                </form>    
            </div>

        </div>
    </div>

<div class=" row text-center fixed-bottom p-5 bg-primary text-white text-center">
  <?php require 'inc/footer.php';?>
</div>

</body>
</html>