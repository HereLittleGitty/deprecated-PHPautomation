<script src="js/jquery-3.7.1.min.js"></script>
<!-- The script function request/loads the site pages and adds the contents to the jQuery $("") element -->
<script>
    $(function(){
        
        $("#index_header").load("site_modules/html_templates/header.php")
        $("#includecontent_header").load("site_modules/header.php")
        $("#index_body").load("site_modules/html_templates/body.php")
        $("#index_sidebar").load("site_modules/html_templates/sidebar.php")
        }
    );
</script>
<!-- The requested pages stored in the jQuery elements are called using the div id's -->
<div id="index_header"></div>
<div id="includecontent_header"></div>
<div id="index_body"></div>
<div id="index_sidebar"></div>
</html>
