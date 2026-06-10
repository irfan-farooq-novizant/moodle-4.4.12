
<link rel="stylesheet" href="css/main.css">

<style>
#ce_right_screen {
    overflow: scroll !important;
}

 p a{
color: white !important;
}
/* Highcharts ended*/

.status {
  width: 50px;
  background-color: white;
  padding: 1px 15px 2px 5px;
  border-radius:  0.2em;
}

</style>

<?php

/**
 *
 * @package    moodlecore
 * @subpackage Learning Path
 * @copyright  2024 Remote-Learner.net
 * @author     Inam Ullah <inam.ullah@novizant.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_once('api_param.php');
require_once('functions.php');

// TODO Add sesskey check to edit

require_login();
$pagetitle = 'Learning Path';
// Start setting up the page
$params = array();

// $PAGE->set_context($context);
// $PAGE->set_url('/my/index.php', $params);
// $PAGE->set_pagelayout('mydashboard');
// $PAGE->add_body_class('limitedwidth');
// $PAGE->set_pagetype('my-index');
// $PAGE->blocks->add_region('content');
// $PAGE->set_subpage($currentpage->id);

$PAGE->set_title($pagetitle);
$PAGE->set_heading($pagetitle);
echo $OUTPUT->header();
global $USER;

require_once('ce_logic_dashboard.php');

  $style_color="";
  if(isset($_GET['learning_path_id'])){
    //==========GET UNITS START===========//
    $learning_path_id=$_GET['learning_path_id'];
    $row_units_of_learning_paths= get_learning_path_units($learning_path_id);
    
    $units_array = [];
    $units_str="";
    $units_array_details=[];
    $units_array_details_str=[];
    
    foreach ($row_units_of_learning_paths as $row_units_of_learning_paths_key){

      $row_courses_of_learning_paths= get_learning_path_courses($learning_path_id,$group_id);
      $courses_array = '';
      $courses_str="";
        foreach ($row_courses_of_learning_paths as $row_courses_of_learning_paths_key){
          $course_id=$row_courses_of_learning_paths_key->id;
          
          $course_full_name1=$row_courses_of_learning_paths_key->fullname;
          $course_short_name=$row_courses_of_learning_paths_key->shortname;
          $courses_array.="<p style='font-size:12px;text-align:left; padding: 1px !important;'><span class='status'></span>&ensp;<a target='_blank' href='http://localhost/iomad_402/course/view.php?id=$course_id'>$course_full_name1</a></p>";                    
        }
        // echo "<pre>";
        // print_r($courses_array);
        // echo "</pre>";
    $group_id=$row_units_of_learning_paths_key->id;
    $group_name=$row_units_of_learning_paths_key->name;
    $group_prerequisite=$row_units_of_learning_paths_key->group_prerequisite;

    if($group_prerequisite>0){      
    $units_array =  array($group_prerequisite, $group_id);
    }


//    print_r($course_full_name);

    // $run_inprogress_status_comp=  get_inprogress_status_competency($competency_unit_id);

        // if($run_count_competency>0){ 
        //   $style_color="green";

        // }elseif($run_inprogress_status_comp>0){
        //   $style_color="#ffc92f";
          
        // } else {
        //   $style_color="#e4e4e4";
        //   }                    
        // // GET Course Completion STATUS END
        
          $units_array_details['id']="$group_id";
          $units_array_details['name']="$group_name";
          $units_array_details['description']=$courses_array;


       //   $units_array_details['description']='<p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe MR Physics</a></p><p style="font-size:10px;text-align:left"><a href="#">Online MR System</a></p><p style="font-size:10px;text-align:left"><a href="#">List MR installations</a></p>';
//          $units_array_details['color']=$style_color;

      if($units_array_details_str1==''){
        $units_array_details_str1.= json_encode($units_array_details);
        $units_array_details_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$units_array_details_str1);
      } else {
        $units_array_details_str1.= ",".json_encode($units_array_details);
        $units_array_details_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$units_array_details_str1);
      }
      if (!empty($units_array)) {
      if($units_str1==''){
        $units_array = array_filter($units_array);
        $units_str1.= json_encode($units_array);
        $units_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$units_str1);
      } else {
        $units_str1.= ",".json_encode($units_array);
        $units_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$units_str1);
      }
    }

    //==========GET COURSES START===========//
    
    //==========GET COURSES START===========//
//    $get_course_comp = $DB->get_records_sql("SELECT * from mdl_competency_coursecomp where competencyid='$data_contents->id'");

  //   foreach ($get_course_comp as $get_course_comp_key) {
  // //     $course_id=$get_course_comp_key->courseid;
      
  //   // Api Call START
  //   $web_service_fn='core_course_get_courses'; // web service function

  //   $response_courses = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&options[ids][0]='.$course_id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
  //   $response_decode_courses = json_decode($response_courses);
  //   // Api Call END

  //   $courses_array = [];
  //   $courses_str="";
  //   foreach ($response_decode_courses as $data_contents_courses) {

  //     $get_course_id=$data_contents_courses->id;

  //       // GET Course Completion STATUS START
  //       $get_course_completion_status =get_complete_status_course($get_course_id);
  //       $get_user_enrol=get_inprogress_status_course($get_course_id);

  //       $run_course_completion_status= count($get_course_completion_status);
  //       $run_user_enrol= count($get_user_enrol);

  //       if($run_course_completion_status>0){
  //        $style_color="green";
  //       }elseif($run_user_enrol>0){
  //         $style_color="#ffc92f";
  //       } else {
  //        $style_color="#e4e4e4";
  //         }

  //       // GET Course Completion STATUS END

  //         $courses_array['id']="$data_contents_courses->id";
  //         $courses_array['parent']="$data_contents->id";
  //         $courses_array['name']=$data_contents_courses->fullname;
  //         $courses_array['color']=$style_color;

  //           if($courses_str1==''){
  //             $courses_str1.= json_encode($courses_array);
  //             $courses_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$courses_str1);
  //           } else {
  //             $courses_str1.= ",".json_encode($courses_array);
  //             $courses_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$courses_str1);
  //           }

  //             // Api Call START
  //             $web_service_fn='core_course_get_contents'; // web service function
  //             $response_activities = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&courseid='.$data_contents_courses->id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
  //             $response_decode_activities = json_decode($response_activities);
  //             // Api Call END
  //               $activities_array = [];
  //               $activities_str="";
  //             foreach ($response_decode_activities as $data_contents_activities) { 
                
  //               $int_activity_status=0;

  //               for($i = 0; $i < count($data_contents_activities->modules); $i++){

  //               $activity_name=$data_contents_activities->modules[$i]->name;
  //               $activity_id=$data_contents_activities->modules[$i]->id;

  //               $activity_completion_status=get_complete_status_activity($activity_id);

  //               $get_activites_prerequisites = $DB->get_records_sql("SELECT availability FROM mdl_course_modules WHERE availability!='' AND  course='$data_contents_courses->id'");

  //               $key = array_keys($get_activites_prerequisites)[0];
  //               $decoded_key = json_decode($key);
  //               $cm_id=$decoded_key->c[0]->cm;

  //               //$get_activites_prerequisites = $DB->get_records_sql("SELECT * FROM  mdl_course_modules_completion WHERE coursemoduleid='$cm_id' AND completionstate='1'");
                
  //               $get_activites_prerequisites = $DB->get_records_sql("SELECT * FROM  mdl_course_modules_completion WHERE coursemoduleid='$cm_id'");

  //               $run_activit_prerequisites=count($get_activites_prerequisites);

  //               // echo"<pre>";
  //               // print_r($get_activites_prerequisites);
  //               // echo"</pre>";

  //               if($run_user_enrol>0){
  //                 if($activity_completion_status>0){
  //                   $style_color="green";//green
  //                   }
  //                   else {
  //                     if($cm_id>0){                                                                  
  //                       if($get_activites_prerequisites>0){
  //                         $style_color="#ffc92f";//yellow
  //                         //$int_activity_status=1;
  //                       }
  //                       else {
  //                         $style_color="red";//red
  //                       }
  
  //                     }
  
  //                    }
  //               }
  //                  else {
  //                   $style_color="#e4e4e4";// white
  //                  }
                  
                



  //               //============== GET activities completion status START=============//
                                                                         
  //               $activities_array['id']="$data_contents_activities->id";
  //               $activities_array['parent']="$data_contents_courses->id";
  //               $activities_array['name']=$activity_name;
  //               $activities_array['color']=$style_color;

  //               if($activities_str1==''){
  //                 $activities_str1.= json_encode($activities_array);
  //                 $activities_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$activities_str1);
  //               } else {
  //                 $activities_str1.= ",".json_encode($activities_array);
  //                 $activities_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$activities_str1);
  //               }
  //       } // for loop end
  //     } //activities loop end

  //   }// list of courses loop end
  // }// COURSE LOOP END
 }// UNITS LOOP END
    //==========GET UNITS END===========//
}//  if condition ended


else {
  // echo "<pre> asdsa";
  // print_r($comp_arr);
  // echo "</pre>";
  //==========GET UNITS START===========//
      $competency_fr_id=$comp_arr[0];
    //==========GET UNITS START===========//
    //$competency_fr_id=$_GET['comp_fram_id'];
    // Api Call START
    $web_service_fn='core_competency_list_competencies'; // web service function
    $column="competencyframeworkid";
    $value=$competency_fr_id;
    $response = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&filters[0][column]='.$column.'&filters[0][value]='.$value.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
    $response_decode = json_decode($response);
    // Api Call END
    $units_array = [];
    $units_str="";

    foreach ($response_decode as $data_contents){
      $competency_unit_id=$data_contents->id;

    $run_count_competency= get_complete_status_competencies($competency_unit_id);
    $run_inprogress_status_comp=  get_inprogress_status_competency($competency_unit_id);

        if($run_count_competency>0){ 
          $style_color="green";

        }elseif($run_inprogress_status_comp>0){
          $style_color="#ffc92f";
          
        } else {
          $style_color="#e4e4e4";
          }            
        // GET Course Completion STATUS END
    $units_array['id']="$data_contents->id";
    $units_array['parent']='';
    $units_array['name']=$data_contents->shortname;
    $units_array['color']=$style_color;
    
    if($units_str1==''){
      $units_str1.= json_encode($units_array);
      $units_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$units_str1);

    } else {
      $units_str1.= ",".json_encode($units_array);
      $units_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$units_str1);
    }

    //==========GET COURSES START===========//
    
    //==========GET COURSES START===========//
    $get_course_comp = $DB->get_records_sql("SELECT * from mdl_competency_coursecomp where competencyid='$data_contents->id'");

    foreach ($get_course_comp as $get_course_comp_key) {
       $course_id=$get_course_comp_key->courseid;
      
    // Api Call START
    $web_service_fn='core_course_get_courses'; // web service function

    $response_courses = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&options[ids][0]='.$course_id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
    $response_decode_courses = json_decode($response_courses);
    // Api Call END

    $courses_array = [];
    $courses_str="";
    foreach ($response_decode_courses as $data_contents_courses) {

      $get_course_id=$data_contents_courses->id;

        // GET Course Completion STATUS START
        $get_course_completion_status =get_complete_status_course($get_course_id);
        $get_user_enrol=get_inprogress_status_course($get_course_id);


        $run_course_completion_status= count($get_course_completion_status);
        $run_user_enrol= count($get_user_enrol);

        if($run_course_completion_status>0){
         $style_color="green";
        }elseif($run_user_enrol>0){
          $style_color="#ffc92f";
        } else {
         $style_color="#e4e4e4";
          }

        // GET Course Completion STATUS END

          $courses_array['id']="$data_contents_courses->id";
          $courses_array['parent']="$data_contents->id";
          $courses_array['name']=$data_contents_courses->fullname;
          $courses_array['color']=$style_color;

          if($courses_str1==''){
              $courses_str1.= json_encode($courses_array);
              $courses_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$courses_str1);
            } else {
              $courses_str1.= ",".json_encode($courses_array);
              $courses_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$courses_str1);
            }
            
              // Api Call START
              $web_service_fn='core_course_get_contents'; // web service function
              $response_activities = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&courseid='.$data_contents_courses->id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
              $response_decode_activities = json_decode($response_activities);
              // Api Call END
                $activities_array = [];
                $activities_str="";
              foreach ($response_decode_activities as $data_contents_activities) {                   
                for($i = 0; $i < count($data_contents_activities->modules); $i++){

                $activity_name=$data_contents_activities->modules[$i]->name;
                $activity_id=$data_contents_activities->modules[$i]->id;

                $activity_completion_status=get_complete_status_activity($activity_id);

                //$prerequisites_activity=get_prerequisites_status_activity($activity_id);
                
                
                 if($activity_completion_status>0){
                  $style_color="green";
                }elseif($run_user_enrol>0){
                  $style_color="#ffc92f";
         
                 } else {
                  $style_color="#e4e4e4";
                   }
                //============== GET activities completion status START=============//
                                                                         
                $activities_array['id']="$data_contents_activities->id";
                $activities_array['parent']="$data_contents_courses->id";
                $activities_array['name']=$activity_name;
                $activities_array['color']=$style_color;

                if($activities_str1==''){
                  $activities_str1.= json_encode($activities_array);
                  $activities_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$activities_str1);
                } else {
                  $activities_str1.= ",".json_encode($activities_array);
                  $activities_str = preg_replace('/"([a-zA-Z_]+[a-zA-Z0-9_]*)":/','$1:',$activities_str1);
                }
        } // for loop end
      } //activities loop end

    }// list of courses loop end
  }// COURSE LOOP END
 }// UNITS LOOP END

    //==========GET UNITS END===========//
}//  if condition ended
?>

 <div id="ce_right_screen"  class="col-md-9" style="border-right: 1px solid;border-top: 1px solid;border-bottom: 1px solid; border-radius:1px solid;"></div>
 </div>
</div>

      <script src="js/highcharts.js"></script>
      <script src="js/sankey.js"></script>
      <script src="js/organization.js"></script>
      <script src="js/exporting.js"></script>
      <script src="js/accessibility.js"></script>      
      <script src="js/pattern-fill.js"></script>
      
    <!-- <script src="//kendo.cdn.telerik.com/2016.3.1118/js/jquery.min.js"></script> -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <script src="js/jquery.min.js"></script>
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script> -->
    <script src="js/main.js"></script>
        <!-- <script>
            $(function () {
        $('[data-toggle="tooltip"]').tooltip({delay: { "show": 500, "hide": 100 }})
          })
          </script> -->
<?php
echo "<pre>";
//print_r($units_str1);
//print_r($units_array_details_str1);
echo "</pre>";

echo $OUTPUT->footer();
// Trigger dashboard has been viewed event.
// $eventparams = array('context' => $context);
// $event = \core\event\dashboard_viewed::create($eventparams);
// $event->trigger();
?>

<script>
    Highcharts.chart('ce_right_screen', {
  chart: {
     height: 1500,
    width: 800,
    inverted: true
  },

  title: {
    text: 'Learning Path'
  },
  accessibility: {
    point: {
      descriptionFormat: '{add index 1}. {toNode.name}' +
        '{#if (ne toNode.name toNode.id)}, {toNode.id}{/if}, ' +
        'reports to {fromNode.id}'
    }
  },

  series: [{
    type: 'organization',
    name: 'Highsoft',
    keys: ['from', 'to'],
    data: [

      // first value prereq and second is actual unit value
<?php //echo $units_str1?>

      ['', 'CMSU MR Foundation'],
      ['CMSU MR Foundation', 'Titan 1.5 System Overview'],
      ['Titan 1.5 System Overview', 'Titan 1.5 Signal Generation'],
      ['Titan 1.5 System Overview', 'Titan 1.5 Signal Reception'],

  //    ['CEO', 'CSO'],
//      ['CEO', 'HR'],
//      ['Titan 1.5 Signal Generation', 'Titan 1.5 maintence and repair'],
    //   ['CTO', 'Web'],
    //   ['CSO', 'Sales'],
    //   ['HR', 'Market'],
     // ['CSO', 'Market'],
     // ['HR', 'Market'],
//      ['Titan 1.5 Signal Generation', 'Install']
    ],
    
//   levels: [{
//       level: 0,
//       color: '#928686',
//       dataLabels: {
//         color: 'white'
//       },
//       height: 25
//     }, {
//       level: 1,
//       color: '#999d57',
//       dataLabels: {
//         color: 'white'
//       },
//       height: 25
//     }, {
//       level: 2,
//       color: '#980104'
//     }, {
//       level: 4,
//       color: '#359154'
//     }
// ],

    nodes: [
    // {
    //   id: 'Shareholders',
    //   name:'MR Systems'
    // },
    //  {
    //   id: 'Board',
    //   name:'MR Basics',
    // },
    
    <?php //echo $units_array_details_str1?>

    {
      id: '',
      name: 'MR Foundamental',
      description:'<p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;  text-align:left"><span class="status"></span>&ensp;<a href="#">Describe MR Safety Considerations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe MR Physics</a></p><p style="font-size:10px;text-align:left"><a href="#">Online MR System</a></p><p style="font-size:10px;text-align:left"><a href="#">List MR installations</a></p>',
    //   image: 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2022/06/30081411/portrett-sorthvitt.jpg'
//    height:400,
    },

    {
      id: 'CMSU MR Foundation',
      name: 'CMSU MR Foundation',
      description:'<p style="font-size:10px;  text-align:left"><a href="#">Apply MR safety practices</a></p><p style="font-size:10px;text-align:left"><a href="#">Outline canon MR system</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe operations and functions</a></p><p style="font-size:10px;text-align:left"><a href="#">List canon MR installations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe canon MRI patients</a></p>',
    //   image: 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2022/06/30081411/portrett-sorthvitt.jpg'
    },

    {
      id: 'Titan 1.5 System Overview',
      name: 'Titan 1.5 System Overview',
      description:'<p style="font-size:10px;  text-align:left"><a href="#">Apply MR safety practices</a></p><p style="font-size:10px;text-align:left"><a href="#">Outline canon MR system</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe operations and functions</a></p><p style="font-size:10px;text-align:left"><a href="#">List canon MR installations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe canon MRI patients</a></p>',
    //   image: 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2022/06/30081411/portrett-sorthvitt.jpg'
    },

    {
      id: 'Titan 1.5 Signal Generation',
      name: 'Titan 1.5 Signal Generation',
      description:'<p style="font-size:10px;  text-align:left"><a href="#">Apply MR safety practices</a></p><p style="font-size:10px;text-align:left"><a href="#">Outline canon MR system</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe operations and functions</a></p><p style="font-size:10px;text-align:left"><a href="#">List canon MR installations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe canon MRI patients</a></p>',
    //   image: 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2022/06/30081411/portrett-sorthvitt.jpg'
    },

    {
      id: 'Titan 1.5 Signal Reception',
      name: 'Titan 1.5 Signal Reception',
      description:'<p style="font-size:10px;  text-align:left"><a href="#">Apply MR safety practices</a></p><p style="font-size:10px;text-align:left"><a href="#">Outline canon MR system</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe operations and functions</a></p><p style="font-size:10px;text-align:left"><a href="#">List canon MR installations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe canon MRI patients</a></p>',
    //   image: 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2022/06/30081411/portrett-sorthvitt.jpg'
    },

    {
      id: 'Titan 1.5 maintence and repair',
      name: 'Titan 1.5 maintence and repair',
      description:'<p style="font-size:10px;  text-align:left"><a href="#">Apply MR safety practices</a></p><p style="font-size:10px;text-align:left"><a href="#">Outline canon MR system</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe operations and functions</a></p><p style="font-size:10px;text-align:left"><a href="#">List canon MR installations</a></p><p style="font-size:10px;text-align:left"><a href="#">Describe canon MRI patients</a></p>',
    //   image: 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2022/06/30081411/portrett-sorthvitt.jpg'
    },

    // {
    //   id: 'HR',
    //   title: 'CFO',
    //   name: 'Anne Jorunn Fjærestad',
    //   color: '#007ad0',
    // }, 
    // // {
    //   id: 'CTO',
    //   title: 'CTO',
    //   name: 'Christer Vasseng',
    // }, {
    //   id: 'CPO',
    //   title: 'CPO',
    //   name: 'Torstein Hønsi',
    // }, {
    //   id: 'CSO',
    //   title: 'CSO',
    //   name: 'Anita Nesse',
    // }, 
    // {
    //   id: 'Product',
    //   name: 'Product developers'
    // }, 
    // {
    //   id: 'Web',
    //   name: 'Web devs, sys admin'
    // }, 
    // {
    //   id: 'Sales',
    //   name: 'Sales team'
    // },
//     {
//       id: 'Install',
//       name: 'Install',
// //      column: 5
//     }
  
  ],

    colorByPoint: true,
    color: '#007ad0',
    dataLabels: {
     color: 'white'
    },
    
    borderColor: 'white',
    nodeWidth: 'auto'
  }],
  
  tooltip: {
    outside: true
  },
  exporting: {
    allowHTML: true,
    sourceWidth: 800,
    sourceHeight: 600
  },

	// scrollbar: {
	// 	enabled:true,
	// 	barBackgroundColor: 'gray',
	// 	barBorderRadius: 7,
	// 	barBorderWidth: 0,
	// 	buttonBackgroundColor: 'gray',
	// 	buttonBorderWidth: 0,
	// 	buttonArrowColor: 'yellow',
	// 	buttonBorderRadius: 7,
	// 	rifleColor: 'yellow',
	// 	trackBackgroundColor: 'white',
	// 	trackBorderWidth: 1,
	// 	trackBorderColor: 'silver',
	// 	trackBorderRadius: 7
	// },

});
</script>
