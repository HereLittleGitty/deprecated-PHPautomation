<?php
//Author: Delano Weller - 03-10-2025
//LET OP $_SESSION[""] zijn hoofdletter gevoelig
//session_start om bij te houden welke pad in RAMdeck de gebruiker aflegt
session_start();

//Inladen environmental variabelen voor Rundeck
require('envLoader.php');
loadEnv('.envRundeck');

#dit is omdat we ramdeck_api_functions nodig hebben
require('ramdeck_api_functions.php');


ini_set(option: 'display_errors', value: '1');
ini_set(option: 'display_startup_errors', value: '1');
error_reporting(error_level: E_ALL); 

$table_design = 'table table-hover table-striped table-responsive table-striped responsive table_ramdeck';
$th_design = 'col';


function retrieveProjects() 
{
  global $table_design;
  global $th_design;
  $rundeck_projects_arr = null;
  $rundeck_projects_arr = rundeck_api_get_call("https://rundeck01.raminfo.nl:443/api/50/projects");
    //foutmeldingen bij het ophalen van informatie moeten we afvangen in de rundeck_api_call dat maakt de code overzichtelijker en logischer!

  if($rundeck_projects_arr!= null){

    echo "<table class='".$table_design."'>
    <tr>
        <th class='".$th_design."'>Project Name</th>
        <th class='".$th_design."'>Description</th>
        <th class='".$th_design."'>Creation date</th>
    </tr>
    ";
    
    foreach ($rundeck_projects_arr as $project) {
            echo "<tr> 
                    <td><a href=".$_SERVER['PHP_SELF']."?project=".$project->name."&state=jobs_view>".$project->label."</a></td>
                    <td><a href=".$_SERVER['PHP_SELF']."?project=".$project->name."&state=jobs_view>$project->description</a></td>
                    <td><a href=".$_SERVER['PHP_SELF']."?project=".$project->name."&state=jobs_view>$project->created</a></td>
                  </tr>";
        }
    echo "
    </table>";
    if(isset($project->message)) #dit als we de projecten niet kunnen ophalen om wat voor reden dan ook. Weergeven we de Rundeck foutmelding.
    {
      print_r($project->message);
      print_r($project->errorCode);
    }
  }
  else {
      echo "Projecten ophalen..."; 
  }


}

function retrieveProjectJobs($projectname) 
{
  global $table_design;
  global $th_design;
  //Delano: Declare variabele om eventuele 'undefined variable warnings en foutmeldingen te voorkomen.
  $rundeck_jobs_arr = null;
  $rundeck_jobs_arr = rundeck_api_get_call("https://rundeck01.raminfo.nl:443/api/50/project/".$projectname."/jobs");
  $projectname = strtoupper($projectname);

  if($rundeck_jobs_arr != null){
    echo "
    <h1>".$_SESSION["projectname"]."</h1> 
    <table class='".$table_design."'>
    <tr>
        <th class='".$th_design."'>Job Id</th>
        <th class='".$th_design."'>Job Name</th>
        <th class='".$th_design."'>Description</th>
        <th class='".$th_design."'>Group</th>
        <th class='".$th_design."'>Executions</th>
        <th class='".$th_design."'>Job uitvoeren</th>
    </tr>
    <tr>";
     foreach ($rundeck_jobs_arr as $job) {
            echo "
                    <td>$job->id</td>
                    <td>$job->name</td>  
                    <td>$job->description</td>
                    <td>$job->group</td>
                    <td><a href=".$_SERVER['PHP_SELF']."?jobid=".$job->id."&state=executions_view>executions</a></td>
                    <td><a href=".$_SERVER['PHP_SELF']."?jobid=".$job->id."&state=execute_job>run</a><td></tr> ";   
          }
    echo "
    </table>";
  }
  else {
      echo "Rundeck jobs ophalen...";           
  }
}

function retrieveJobExecutions($jobID)
{
    global $table_design;
    global $th_design;
    //Delano: Declare variabele om eventuele 'undefined variable warnings en foutmeldingen te voorkomen.
    $rundeck_executions_arr = null;
    $rundeck_executions_arr = rundeck_api_get_call("https://rundeck01.raminfo.nl/api/50/job/".$jobID."/executions");
    $_SESSION["jobid"] = strtoupper($jobID);

    if($rundeck_executions_arr != null){
      echo "<h1>".$_SESSION["projectname"]."&nbsp;>&nbsp;".$_SESSION["jobid"]."</h1>
      <table class='".$table_design."'>
      <tr>
          <th class='".$th_design."'>ExecutionID</th>
          <th class='".$th_design."'>Status</th>
          <th class='".$th_design."'>Execution Type</th>
          <th class='".$th_design."'>User</th>
          <th class='".$th_design."'>Ended</th>
          <th class='".$th_design."'>Started</th>
          
      </tr>
      <tr>";
     foreach ($rundeck_executions_arr->executions as $jobExec) {
      $dateStarted = $jobExec->{'date-started'}->date;
      $dateEnded = isset($jobExec->{'date-ended'}->date) ? $jobExec->{'date-ended'}->date: 'scheduled for ->';
            echo "  <td><a href=".$_SERVER['PHP_SELF']."?execid=".$jobExec->id."&state=logs_view>".$jobExec->id."</a></td>
                    <td>$jobExec->status</td>
                    <td>$jobExec->executionType</td>
                    <td>$jobExec->user</td>
                    <td>$dateEnded</td>
                    <td>$dateStarted</td></tr> ";   
              //print_r uitzetten nadat bekend is welke array objecten er worden terug gegeven.
              //print_r($rundeck_executions_arr);
          }
      echo "
      </table>";
    }
    else {
      echo "executions ophalen... dit kan even duren";         
    }
}

function retrieveExecutionLogs($execID)
{
  global $table_design;
  global $th_design;
    //Delano: Declare variabele om eventuele 'undefined variable warnings en foutmeldingen te voorkomen.
    $rundeck_logs_arr = null;
    $rundeck_logs_arr = rundeck_api_get_call("https://rundeck01.raminfo.nl/api/50/execution/".$execID."/output");
    $_SESSION["execid"] = strtoupper($execID);

    if($rundeck_logs_arr != null){
      echo "<h1>".$_SESSION["projectname"]."&nbsp;>&nbsp;".$_SESSION["jobid"]."&nbsp;>&nbsp;".$_SESSION["execid"]."</h1>
          <table class=". $table_design .">
          <tr>
            <th class='".$th_design."'>Time</th>
            <th class='".$th_design."'>Log Entry</th>
          </tr>
          <tr>";
     foreach ($rundeck_logs_arr->entries as $logEntry) {
            echo "  <td>$logEntry->absolute_time</td>
                    <td>".htmlspecialchars($logEntry->log)."</td></tr> ";   
              //print_r uitzetten nadat bekend is welke array objecten er worden terug gegeven.
              //print_r($rundeck_logs_arr);
          }
      echo "</table>";
    }
    else {
      echo "executions ophalen... dit kan even duren";         
    }
}


//hieronder volgt code voor het invullen en aftrappen van jobs:

function getJobOptions($jobID) //eerst hebben we jobid nodig om de job options op te halen
{
  global $table_design;
  global $th_design;
  global $jobExecStatusVar;
    //Delano: Declare variabele om eventuele 'undefined variable warnings en foutmeldingen te voorkomen.
    $rundeck_options_arr = null;
    $rundeck_options_arr = rundeck_api_get_call("https://rundeck01.raminfo.nl/api/50/job/".$jobID);
    $jobid_lowercase = strtolower($_SESSION["jobid"]);
    if ($rundeck_options_arr != null) {  


      // Controleer of er opties beschikbaar zijn in het eerste object
      if (isset($rundeck_options_arr[0]->options) && is_array($rundeck_options_arr[0]->options)) {
        echo "<h1>".$_SESSION["projectname"]."&nbsp;>&nbsp;".$_SESSION["jobid"]."&nbsp;>&nbsp;Execution Opties</h1>
        <form action='#' method='post' >
        <table class=". $table_design .">
        <tr>
            <th class='".$th_design."'>Label</th>
            <th class='".$th_design."'>Name</th>
            <th class='".$th_design."'>Description</th>
            <th class='".$th_design."'>Input</th>
            <th class='".$th_design."'>Required</th>
            <th class='".$th_design."'>Key storage path</th>
        </tr>
        ";
        // Definieer array zonder value
          $name_array = [];
          // Itereer over de opties in het eerste object
          foreach ($rundeck_options_arr[0]->options as $jobOption) {
              // Controleer of de optie niet verborgen is (hidden is niet true)
              if (isset($jobOption->hidden) && $jobOption->hidden === true) {
                  // Als hidden true is, sla deze optie dan over
                  continue;
              }
              
              $name = $jobOption->name ? $jobOption->name : 'Niet beschikbaar';
              $label = isset($jobOption->label) ? $jobOption->label : $name;
              $required = isset($jobOption->required) ? ($jobOption->required ? true : false ) : false;
              $description = isset($jobOption->description) ? $jobOption->description : '-';
              $default_value = isset($jobOption->value) ? $jobOption->value : '';
              $secure = isset($jobOption->secure) ? $jobOption->secure : false;
              $storagePath = isset($jobOption->storagePath) ? $jobOption->storagePath : false;

              array_push($name_array, $name);
              
              echo "
              
              <tr>
                  <td>$label</td>
                  <td>$name</td>
                  <td>$description</td>";
                  
                if($storagePath != false){
                  echo "<td><input type='text' name='$name' value='$default_value' > </td>";
                }
                elseif($secure && $required ){
                  echo "<td><input type='password' name='$name' value='$default_value' required > </td>";
                }
                elseif ($secure == true && $required == false) {
                  echo "<td><input type='password' name='$name' value='$default_value'  > </td>";
                }
                elseif ($required == true ) {
                  echo "<td><input type='text' name='$name' value='$default_value' required > </td>";
                }
                else {
                  echo "<td><input type='text' name='$name' value='$default_value' > </td>";
                }
                 
              echo "
                <td>".var_export($required, true)."</td>
                <td>$storagePath</td>
              </tr>";
          }
          echo "
                <input type='submit' name='submExecJob' value='Run Job Now' class='btn btn-success'>
                <input type='hidden' name='clicked' value='clicked'>
                </form><br>
                
                </table>";


          if(isset($_POST['clicked'])) {         
            $name_values_array = [];
            foreach ($name_array as $name_item){

              if(isset($_POST[$name_item])) {
              
                array_push($name_values_array, $_POST[$name_item]);
                  
              }
            }

          
            for($i = 0; $i < count($name_array); $i++) {
              $options[$name_array[$i]] = $name_values_array[$i];
                }
            
            // Zet de array om naar JSON en voeg 'options' als hoofd toe
            $result = json_encode(['options' => $options], JSON_PRETTY_PRINT);
              
            // Toon het resultaat        
        
            $rundeck_runJobNow = rundeck_api_post_call("https://rundeck01.raminfo.nl/api/50/job/".$jobID."/run", $result);
            
            $execID = $rundeck_runJobNow->id;
            if(isset($execID)){
            echo "<p>Execution ID: $execID</p>";
            }
              
          }
            

            //200: Work in progress 
            //GET optie template: <a href=".$_SERVER['PHP_SELF']." class='btn btn-success' role='button'>Run job Now</a>
          } 
        } 
        else 
        {
            echo "<p>Geen opties beschikbaar.</p>";
        }
  /*    
  else 
  {
      echo "Job options ophalen... dit kan even duren";
  }
  */
}

//Controleren of the call Post is gedaan, zodat er een POST naar Rundeck kan gaan om de job uit te voeren

//uiteindelijk hebben we een functie nodig die een post doet naar https://rundeck01.raminfo.nl/api/48/job/$jobID/run
//waar $jobID de jobid is.
//In de options staan die we eerder hebben gestuurd.