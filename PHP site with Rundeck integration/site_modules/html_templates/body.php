<!DOCTYPE html>
<html lang="nl">
<script>
        $(function(){
            $("#index_sidebar").load("site_modules/index_parts/index_sidebar.php")
            $("#includenavigation_bar").load("site_modules/navigation_panel.php")
            $("#includecontainer_content").load("site_modules/container.php")
            
            //$("#includeside_bar").load("site_modules/sidebar.php")
            }
        );
    </script>
<body> 
    <!-- Aanroepen script functie om site onderdelen in te laden --> 
    <div id="includecontainer_content"></div>
    <div id="includenavigation_bar"></div>     
    <div id="index_sidebar"></div>   
</body>
</html>
