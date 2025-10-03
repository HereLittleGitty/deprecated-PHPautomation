<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Requirement: Jquery voor het interpreten van script functies -->
</head>
    <script>
        $(function(){
            $("#index_sidebar").load("site_modules/index_parts/index_sidebar.php")
            $("#include_metaheaders").load("site_modules/meta.php")
            }
        );
    </script>
    <div id="include_metaheaders"></div>
</head>
