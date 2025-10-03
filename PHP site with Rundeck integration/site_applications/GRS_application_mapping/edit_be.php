<?php 
    //Author: Delano Weller - 03-10-2025
    require '../../site_modules/config_mssql.php'; //Met dit config script, wordt de connectie met de MS SQL database tot stand gebracht.

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['ApplicationID'];
        $customer = $_POST['Customer'];
        $application = $_POST['Application'];

        $cbilling_update = sqlsrv_query($conn, "UPDATE Application SET Customer='$customer', Application='$application' WHERE ApplicationID=$id");

        //if ($conn->query($sql) === TRUE) { MySQL methode
        if($cbilling_update == TRUE) {
            echo "Record updated successfully";
        } else {
            $mssql_error = sqlsrv_errors();
            echo "Error updating record: " . $mssql_error['message'];
        }

        //$conn->close();
        sqlsrv_free_stmt($cbilling_update); 
        sqlsrv_close($conn);
        header("Location: ../../application_mapping.php");
        exit();
    }
    $id = $_GET['id'];
    $qry_cbilling_app_sel = "SELECT * FROM Application WHERE ApplicationID=$id";
    //$result = $conn->query($sql); //MySQL methode voor uitvoeren van de query en opslaan resultaten in de $result variabele
    $cbilling_edit_res = sqlsrv_query($conn, $qry_cbilling_app_sel); 
    $cbilling_edit_row = sqlsrv_fetch_array($cbilling_edit_res, SQLSRV_FETCH_ASSOC);
    //$result->fetch_assoc(); 
?>
