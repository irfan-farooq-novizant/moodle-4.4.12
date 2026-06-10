<?php

require_once(__DIR__ . '/../config.php');

global $DB;
 
  if(isset($_POST['id'])){
    $competency_fr_id=$_POST['id'];
    // Api Call START
    $web_service_fn='core_competency_list_competencies'; // web service function
    $web_service_token='fe7044a84236bbb12a29ed1bd15f26d0'; // localhost webservice token
    //$web_service_token='464413fdea2dc5759810e66d85e580b4';  // devlms novizant webservice token        
    $web_service_url='http://localhost/iomad/webservice/rest/server.php'; // localhost webservice URL
    //$web_service_url='https://devlms.novizant.com/webservice/rest/server.php'; // devlms novizant webservice URL
    $rest_format='json';
    $column="competencyframeworkid";
    $value=$competency_fr_id;

     $response = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&filters[0][column]='.$column.'&filters[0][value]='.$value.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
     //$json_encode=json_encode($response);
    $response_decode = json_decode($response);
    // Api Call END
   //  $jsonData = [];

   foreach ($response_decode as $data_contents){
      // echo $data_contents->id;
      //  echo "<br>";
      //  echo $data_contents->idnumber;
      //  echo "<br>";
      // //  echo $data_contents->shortname;
      //  echo "<br>";

       // $jsonData[]=$data_contents;
     if($data_contents->idnumber!==''){
    ?>
      <a onclick="fn_get_courses(<?php echo $data_contents->id?>);"  data-toggle="tooltip" data-placement="top" data-trigger="hover" title="<?php echo $data_contents->shortname?>"><div class="tile"><?php echo $data_contents->idnumber?></div></a>
    <?php
}
}

  //  echo json_encode($jsonData);
 }

// AJAX CALLS GET COURSES START
if(isset($_POST['mode']) && $_POST['mode']=="true"){

	if(isset($_POST['action']) && $_POST['action']=="get_courses"){

           $competency_id=$_POST['competency_id'];

          $get_course_comp = $DB->get_records_sql("SELECT * from mdl_competency_coursecomp where competencyid='$competency_id'");
          // print_r($get_course_comp);
          // exit;

          foreach ($get_course_comp as $get_course_comp_key) {

             $course_id=$get_course_comp_key->courseid;

          // Api Call START
          $web_service_fn='core_course_get_courses'; // web service function
          $web_service_token='fe7044a84236bbb12a29ed1bd15f26d0'; // localhost webservice token
          //$web_service_token='464413fdea2dc5759810e66d85e580b4';  // devlms novizant webservice token        
          $web_service_url='http://localhost/iomad/webservice/rest/server.php'; // localhost webservice URL
          //$web_service_url='https://devlms.novizant.com/webservice/rest/server.php'; // devlms novizant webservice URL
          $rest_format='json';

          $response = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&options[ids][0]='.$course_id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
          $response_decode = json_decode($response);
          // Api Call END
      //    $jsonData = [];
          foreach ($response_decode as $data_contents) {             
            ?>

                  <a onclick="fn_get_course_content(<?php echo $data_contents->id?>);"  data-toggle="tooltip" data-placement="top" data-trigger="hover" title="<?php echo $data_contents->fullname?>"><div class="tile_courses"><?php echo $data_contents->shortname?></div></a> 
            <?php
          }
        }

      } 
}
// AJAX CALLS GET COURSES END
// AJAX CALLS GET COURSES CONTENT START
if(isset($_POST['mode']) && $_POST['mode']=="true"){
	if(isset($_POST['action']) && $_POST['action']=="get_courses_content"){
           $course_id=$_POST['course_id'];
          // $get_course_comp = $DB->get_records_sql("SELECT * from mdl_competency_coursecomp where competencyid='$competency_id'");
          // // print_r($get_course_comp);
          // // exit;
          // foreach ($get_course_comp as $get_course_comp_key) {
          //    $course_id=$get_course_comp_key->courseid;
          // Api Call START
          $web_service_fn='core_course_get_contents'; // web service function
          $web_service_token='fe7044a84236bbb12a29ed1bd15f26d0'; // localhost webservice token
          //$web_service_token='464413fdea2dc5759810e66d85e580b4';  // devlms novizant webservice token        
          $web_service_url='http://localhost/iomad/webservice/rest/server.php'; // localhost webservice URL
          //$web_service_url='https://devlms.novizant.com/webservice/rest/server.php'; // devlms novizant webservice URL
          $rest_format='json';
          $response = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&courseid='.$course_id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
          $response_decode = json_decode($response);
          // Api Call END
      //    $jsonData = [];
      foreach ($response_decode as $data_contents) {             
            
            for($i = 0; $i < count($data_contents->modules); $i++){
            $activity_name=$data_contents->modules[$i]->name;
            
            ?>
          <a   data-toggle="tooltip" data-placement="top" data-trigger="hover" title="<?php echo $activity_name?>"><div class="tile_courses_content"><?php echo $activity_name?></div></a> 
         
            <?php
          }
        } 
        }

//      } 
}
// AJAX CALLS GET COURSES CONTENT END

?>