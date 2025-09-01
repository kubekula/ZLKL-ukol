<?php
require 'header.php' ;      ///hlavicka 
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ukol</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div class="container">
        <h2 class="mb-4">Zadejte číslo od 1 do 100</h2>

        <div class="mb-3">
            <input type="number" id="number" class="form-control" min="1" max="100" placeholder="Zadejte číslo">
            
        </div>
        <button class="btn btn-primary" id="button">Odeslat</button>

        <hr>

        <!--Tabulka-->
        <div id="tableContainer"></div>
    </div>

    <script>

$(document).ready(function(){           ///jestli je stranka nactena tak
    $('#button').click(function(){          ///// pokud se klikne na tlacitko

  let value = parseInt($('#number').val());         ////ulozi cislo do promene

    if (!value || value < 1 || value > 100) {       ////pokud cislo neodpovida parametrum tak 
    alert("Zadej 1-100 !");
    }else{

    let jsonData = { cislo: value };            
    let jsonString = JSON.stringify(jsonData);      

$.ajax({    // PHP skript
            url: 'tabulky.php',       
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(jsonData),
            dataType: 'json',
            success: function(response) {
                /// pokud nejsou data, tak to napiše text
                if(!response.length) {  
                    $('#tableContainer').html('<p>Žádná data k zobrazení.</p>');
                    return;
                }

                //vytvori tabulku 
                let table = $('<table class="table table-striped table-bordered"></table>');
                table.append('<thead><tr>' + Object.keys(response[0]).map(k => `<th>${k}</th>`).join('') + '</tr></thead>');
                table.append('<tbody>' + response.map(row => '<tr>' + Object.values(row).map(v => `<td>${v}</td>`).join('') + '</tr>').join('') + '</tbody>');

                $('#tableContainer').html(table);
            },
        
        });
    }});

});
</script>



</body>
</html>
