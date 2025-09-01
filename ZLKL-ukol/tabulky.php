<?php
$data = json_decode(file_get_contents("php://input"), true);    
$limit = isset($data['cislo']) ? intval($data['cislo']) : 10;   ///ulozeni limitu, pokud je spatne poslany limit, ulozi na 10

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uzivatele";

$conn = new mysqli($servername, $username, $password, $dbname);

//SQL
$sql = "SELECT id, jmeno, prijmeni, rok_narozeni FROM users ORDER BY id ASC LIMIT $limit";  //sql dotaz
$result = $conn->query($sql);      //odeslani dotazu

$rows = []; //vytvoreni pole    



foreach ($result as $row) { /////ulozeni dat do poli 
    $rows[] = $row;
}

$conn->close(); 

// Odeslání JSON
header('Content-Type: application/json');   
echo json_encode($rows);
?>
