<?php
    ////Author: Delano Weller - 03-10-2025
    // edit.php
    require 'edit_be.php'; 
?>
<script src="js/jquery-3.7.1.min.js"></script>
<!-- The script function request/loads the site pages and adds the contents to the jQuery $("") element -->
<script>
    $(function(){
        
        $("#index_header").load("../../site_modules/html_templates/header.php")
        $("#includecontent_header").load("../../site_modules/header.php")
        $("#includenavigation_bar").load("../../site_modules/navigation_panel.php")
        $("#index_body").load("../../site_modules/html_templates/body.php")
        $("#index_sidebar").load("../../site_modules/html_templates/sidebar.php")
        }
    );
</script>
<div id="index_header"></div>
<div id="includecontent_header"></div>
<body>
    <div class="container">
        <h1 class="mt-5">Edit Application</h1>
        <form method="post" action="site_applications/GRS_application_mapping/edit_be.php">
            <input type="hidden" name="ApplicationID" value="<?php echo $cbilling_edit_row['ApplicationID']; ?>">
            <div class="form-group">
                <label for="Customer">Customer</label>
                <input type="text" class="form-control" id="Customer" name="Customer" readonly value="<?php echo $cbilling_edit_row['Customer']; ?>" required>
            </div>
            <div class="form-group">
                <label for="Application">Application</label>
                <!-- <input type="text" class="form-control" id="Application" name="Application" value="<?php //echo $row['Application']; ?>" required> -->
                <?php
                    $cbilling_data_qry_edit = sqlsrv_query($conn, "SELECT ApplicationID, Customer, Application FROM Application");
                    //$result_app_sel = $conn->query($app_data_qry_edit); //MySQL methode
                    //$cbilling_data_result = sqlsrv_fetch_array($cbilling_data_qry_edit, SQLSRV_FETCH_ASSOC);
                    if (empty($cbilling_data_result)) {
                        echo "<select id='Application' name='Application' class='form-control' name='Application' required>";
                        while ($cbilling_edit_row = $cbilling_data_result = sqlsrv_fetch_array($cbilling_data_qry_edit, SQLSRV_FETCH_ASSOC)) {
                            echo "<option value=". $cbilling_edit_row['Application'] . ">". $cbilling_edit_row['Application'] . "</option>";
                        }
                        echo "</select>";
                    } else {
                        echo 'No data found';
                    }
                    
                    //$app_selection = '<td>' . $row['Application'] . '</td>';
                    //echo $app_selection;
                ?>
                
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>  
</body>
<div id="index_sidebar"></div>
</html>
