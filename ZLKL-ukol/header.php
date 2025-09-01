<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uzivatele";
$table = "users";


$conn = new mysqli($servername, $username, $password); ///pripojeni k serveru

//vytvoreni databaze
$sql = "CREATE DATABASE IF NOT EXISTS $dbname"; 
$conn->query($sql);
   

$conn->select_db($dbname);    //pripojeni do databaze

///vytvori tabulku
$sql = "CREATE TABLE IF NOT EXISTS $table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jmeno VARCHAR(50) NOT NULL,
    prijmeni VARCHAR(50) NOT NULL,
    rok_narozeni INT(4) NOT NULL
)";
$conn->query($sql);


/* Vytvoreni zkusebnich uzivatelu*/
$testUsers = [
    ["jmeno" => "Katka", "prijmeni" => "Novakova", "rok_narozeni" => 1990],
    ["jmeno" => "Petr", "prijmeni" => "Svoboda", "rok_narozeni" => 1985],
    ["jmeno" => "Eva", "prijmeni" => "Kralova", "rok_narozeni" => 1995],
    ["jmeno" => "Martin", "prijmeni" => "Horak", "rok_narozeni" => 2000],
    ["jmeno" => "Lucie", "prijmeni" => "Mala", "rok_narozeni" => 1992]
];


$stmt = $conn->prepare("SELECT id FROM users WHERE jmeno = ? AND prijmeni = ?");
$insert = $conn->prepare("INSERT INTO users (jmeno, prijmeni, rok_narozeni) VALUES (?, ?, ?)");

foreach ($testUsers as $user) {
    $stmt->bind_param("ss", $user['jmeno'], $user['prijmeni']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $insert->bind_param("ssi", $user['jmeno'], $user['prijmeni'], $user['rok_narozeni']);
        $insert->execute();
    }
}
?>

