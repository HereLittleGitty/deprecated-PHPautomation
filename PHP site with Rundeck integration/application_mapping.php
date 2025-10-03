<script src="js/jquery-3.7.1.min.js"></script>
<!-- The script function request/loads the site pages and adds the contents to the jQuery $("") element -->
<script>
    $(function(){
        
        $("#index_header").load("site_modules/html_templates/header.php")
        $("#includecontent_header").load("site_modules/header.php")
        $("#includenavigation_bar").load("site_modules/navigation_panel.php")
        $("#index_body").load("site_modules/html_templates/body.php")
        $("#index_sidebar").load("site_modules/html_templates/sidebar.php")
        }
    );
</script>
<!-- The requested pages stored in the jQuery elements are called using the div id's -->
<div id="index_header"></div>
<div id="includecontent_header"></div>
<body>
    <div class="container">
        <h3 class="mt-5">Application Mapping</h3>
        <div id="data" class="mt-3"></div>
        </div>
    </div>

    <script>
        // JavaScript voor het laden van data fetch_data.php
        fetch('site_applications/GRS_application_mapping/fetch_data.php')
            .then(response => response.text())
            .then(data => document.getElementById('data').innerHTML = data);
    </script>
    <script>
    function editData(id) {
       // window.location.href = 'site_applications/GRS_application_mapping/edit.php?id=' + id; //$_GET['id'] wordt hier meegegeven
        fetch('site_applications/GRS_application_mapping/edit.php?id=' + id)
        .then(response => response.text())
        .then(data => document.getElementById('data').innerHTML = data);
    }
    </script>

</body>
<div id="index_sidebar"></div>
</html>
