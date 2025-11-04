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


            <?php if(isset($_POST ['submit'])){?> <!-- si  controlla se sono stati inseriti i parametri richiesti, in caso negativo viene visualizzato il form-->
              <div class="col-9 main_body">
                 <section class="bg-white p-4 rounded shadow-sm">
                    <h3 class="text-center mb-4">Benvenuto!</h3>
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading">Ciao, <?php echo $_POST["nome"]; ?> <?php echo $_POST["cognome"]; ?>!</h4>
                    </div>
                </section>
            </div>

            <?php }else{?>
            
            <h4> Per favore, inserire nome e cognome: </h4>
              <form action="form_post.php" method ="POST">
                <div class="mb-3 mt-3">
                  <label for="nome">Nome:</label>
                  <input type="text" class="form-control" id="nome" placeholder="Nome" name="nome">
               </div>
               <div class="mb-3">
                  <label for="cognome">Cognome:</label>
                  <input type="text" class="form-control" id="cognome" placeholder="Cognome" name="cognome">
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Invia</button>
              </form>
            <?php }?>

        </div>
    </div>

<div class=" row text-center fixed-bottom p-5 bg-primary text-white text-center">
  <?php require 'inc/footer.php';?>
</div>

</body>
</html>