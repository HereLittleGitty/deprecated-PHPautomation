<!-- Dit is de RAMdeck home pagina. Deze pagina is de view voor alle RAM/Rundeck gerelateerde functies -->
<script src="js/jquery-3.7.1.min.js"></script>
<!-- The script function request/loads the site pages and adds the contents to the jQuery $("") element -->
<script>
    $(function(){
        
        $("#index_header").load("site_modules/html_templates/header.php")
        $("#includecontent_header").load("site_modules/header.php")
        $("#index_body").load("site_applications/ramdeck/ramdeck_body.php")
        $("#index_sidebar").load("site_modules/html_templates/sidebar.php")
        }
    );
</script>
<?php
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
    include 'site_applications/ramdeck/ramdeck_model.php';

    ?>

<!-- The requested pages stored in the jQuery elements are called using the div id's -->
<div id="index_header"></div>
<div id="includecontent_header"></div>
<!-- <div id="api_functions"></div> -->
<main class="container_main">
   <div class="album py-5 bg-body-tertiary">
    <div class="container">
     
      <?php
         //Delano: In deze conditional switch statement wordt bepaald welke tabel, met Rundeck data, moet worden getoond
        if (isset($_GET['state']))
        {
          $classRundeckFunctions = new rundeckFunctions;
        switch ($_GET['state']) {
            case $_GET['state'] == "projects_view": //deze state zouden we niet moeten bereiken tenzij iemand terug klikt
              $classRundeckFunctions->retrieveProjects(); //om de projecten te kunnen zien hebben we geen waardes nodig
              break;
            case $_GET['state'] == "jobs_view":
              $classRundeckFunctions->retrieveProjectJobs($_GET['project']); //om de jobs te kunnen zien hebben we de naam van het project nodig
              break;
            case $_GET['state'] == "executions_view":
              $classRundeckFunctions->retrieveJobExecutions($_GET['jobid']); //om de executions van een specifieke job te kunnen zien hebben we de id van de job nodig.
              break;
            case $_GET['state'] == "logs_view":
              $classRundeckFunctions->retrieveExecutionLogs($_GET['execid']); //om, de execution log in te kunnen zien hebben we de execution id nodig.
              break;
            //Job invullen & aftrappen:
            case $_GET['state'] == "execute_job":
                getJobOptions($_GET['jobid']); //om een job te kunnen invullen & aftrappen moeten we de jobid hebben
              break;
            default:
            echo "Welcome to RAMdeck";
          }
        }
        else {
            retrieveProjects();
        }
        ?>

    </div> 
  </div> 
</main>
<script src="js/bootstrap.bundle.min.js"></script>


<div id="index_body"></div>
<div id="index_sidebar"></div>

</html>
