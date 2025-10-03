<?php
//Author: Delano Weller - 03-10-2025
// fetch_data.php
require '../../site_modules/config_mssql.php'; //Met dit config script, wordt de connectie met de MS SQL database tot stand gebracht.

//TBV MS SQL query schrijven - geheugensteun 
//1. De query wordt gedefinieerd en als string opgeslagen in een variable.
$app_data_qry = "SELECT Customer, ApplicationID, Application FROM Application ORDER BY Customer ASC ";

//2. Definieer de parameters voor de query - geheugensteun
//$parameters = array(21, 'z21', 'NewApplication'); //Dit zijn parameters die in bijv. gebruikt kunnen worden bij een INSERT of UPDATE om data te inserten of te wijzigen.
//Voor select queries zijn parameters niet nodig.

// 3. Query uitvoeren en de resultaten opslaan in een variabele - geheugensteun
$result = sqlsrv_query($conn, $app_data_qry);

// 4. Error checking MS SQL query - geheugensteun
if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
} else {
    echo "Overzicht klanten en cloudbilling producten.";
}
//Zodra de $result variabele niet leeg is, dan moet de data in een tabel worden weergegeven.
if (!empty($result)) {
    echo '<table class="table table-striped">';
    echo '<thead><tr><th>Customer</th><th>ApplicationID</th><th>Application</th><th>Action</th></tr></thead>';
    echo '<tbody>';
    //Met een while lus wordt de data uit de $result variabele gehaald en in een array variabele opgeslagen. 
    //De array $row[''] wordt middels de echo functie omgezet naar HTML. 
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) { // De MS SQL methode
        echo '<tr>';
        echo '<td>' . $row['Customer'] . '</td>';
        echo '<td>' . $row['ApplicationID'] . '</td>';
        echo '<td>' . $row['Application'] . '</td>';
        echo '<td><button class="btn btn-primary btn-sm" onclick="editData(' . $row['ApplicationID'] . ')">Edit</button></td>';
        echo '</tr>';
    }
    
    echo '</tbody></table>';
} else {
    echo 'No data found';
}
//5. Clearen vars met MS SQL statements tbv voorkomen geheugen lekken - geheugensteun
sqlsrv_free_stmt($result); 
sqlsrv_close($conn);

?>
