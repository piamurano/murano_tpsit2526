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
                <h2 class="space_centered" > Gestione Menù XML </h2>
                
                <!-- Form POST dove verrano inseriti i parametri per poter aggiungere un nuovo piatto al menù -->           
                <form action="xml_gest.php" method ="POST">
                    <label for="nome" class="form-label">Nome:</label>
                    <input type="text" class="form-control" id="nome" name="nome">
                    <label for="descrizione" class="form-label">Descrizione:</label>
                    <input type="text" class="form-control" id="descrizione" name="descrizione">
                    <label for="prezzo" class="form-label">Prezzo:</label>
                    <input type="text" class="form-control" id="prezzo" name="prezzo">
                    <label for="tipologia" class="form-label">Tipologia:</label>
                    <input type="text" class="form-control" id="tipologia" name="tipologia">
                    <input type="checkbox" id="vegano" name="vegano">
                    <label for="vegano" class="form-label">Vegano</label>
                    <input type="checkbox" id="vegetariano" name="vegetariano">
                    <label for="vegetariano" class="form-label">Vegetariano</label>
                    <button type="submit" name="submit" class="btn btn-primary me-2">Invia</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </form>    

                <?php
                    $xml = "xml/menu.xml";
                    $menu = simplexml_load_file($xml);
                    // con gli "IF" si controlla se i dati sono stati inseriti e inviati
                    if(isset($_POST['submit']) ){  
                        $nome = $_POST['nome'];
                        $descrizione = $_POST['descrizione'];
                        $prezzo = $_POST['prezzo'];
                        $tipologia = $_POST['tipologia'];
                        if($nome != "" && $descrizione != "" && $tipologia != ""){
                        if (isset($_POST['vegetariano'])) {
                            $vegetariano = "si";
                        }else $vegetariano="no";
                        if (isset($_POST['vegano'])) {
                            $vegano = "si";
                        }else $vegano="no";
                    // subito dopo si crea l'elemento e viene aggiunto al file menù 
                        $nuovoPiatto = $menu->addChild('piatto'); 
                        $nuovoPiatto->addChild('nome', $nome);
                        $nuovoPiatto->addChild('tipologia', $tipologia);
                        $nuovoPiatto->addChild('descrizione', $descrizione);
                        $nuovoPiatto->addChild('prezzo', $prezzo);
                        $nuovoPiatto->addChild('vegetariano', $vegetariano);
                        $nuovoPiatto->addChild('vegano', $vegano);
                   // infine si converte il file xml in un oggetto DOMDocument e viene validato con lo shcema xsd. In caso possitivo viene salvato
                        $dom = new DOMDocument('1.0', 'UTF-8');
                        $dom->formatOutput = true;
                        $xsd ="xml/schema.xsd";
                        $dom->loadXML($menu->asXML());
                        $valido = $dom->schemaValidate($xsd);
                        if($valido == true){
                            echo "File xml valido";
                            $dom->save('xml/menu.xml');
                        }else{
                            echo "File non valido";
                        }
                
                        }   
                    }
                    //auna volta finito l'inseriment, viene visualizzato il menù aggiornato
                    echo "<br>";
                    echo "<table class='table table-striped table-sm' style='font-size: 0.85rem;'>";
                    echo "<tr>";
                    echo "<th>Nome</th>";
                    echo "<th>Tipologia</th>";
                    echo "<th>Descrizione</th>";
                    echo "<th>Prezzo (€)</th>";
                    echo "<th>Vegetariano</th>";
                    echo "<th>Vegano</th>";
                    echo "</tr>";
                    foreach ($menu->piatto as $piatto) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($piatto->nome) . "</td>";
                        echo "<td>" . htmlspecialchars($piatto->tipologia) . "</td>";
                        echo "<td>" . htmlspecialchars($piatto->descrizione) . "</td>";
                        echo "<td>" . htmlspecialchars($piatto->prezzo) . "</td>";
                        echo "<td>" . htmlspecialchars($piatto->vegetariano) . "</td>";
                        echo "<td>" . htmlspecialchars($piatto->vegano) . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                
                    
                ?>


            </div>

        </div>
    </div>

<div class=" row text-center p-5 bg-primary text-white text-center">
  <?php require 'inc/footer.php';?>
</div>

</body>
</html>