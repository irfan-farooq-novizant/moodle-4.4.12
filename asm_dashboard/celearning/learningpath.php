

<style>
  .rui-title-container{
  margin-top: 50px !important;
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

// Add sesskey check to edit
require_login();
$pagetitle = 'CE Dashboard';
// Start setting up the page
$params = array();

$PAGE->set_title($pagetitle);
$PAGE->set_heading($pagetitle);
echo $OUTPUT->header();
global $USER;

$learning_path_id=$_GET['learning_path_id'];

require_once('ce_logic_dashboard.php');

  $style_color="";

  if(isset($_GET['learning_path_id'])){

    if($learning_path_id>0){
    $get_learning_path_name = $DB->get_records_sql("SELECT name
    FROM mdl_iomad_learningpath where id='$learning_path_id'"
    );

        foreach ($get_learning_path_name as $key => $value) {
          $learning_path_name = $value->name;
    }
  }
  else {
    echo "<span style='margin-left: 20%;margin-top: 17px;font-size: 15px;font-weight: bold;'>No learning path found</span>";
//        exit;
  }
          //==========GET UNITS START===========//
    if($param_value=='all'){
      $row_units_of_learning_paths=get_learning_path_units_all($learning_path_id);
      
    }
    else {
      $row_units_of_learning_paths= get_learning_path_units($learning_path_id);
    }

    $units_array = [];
    $units_str="";
    $units_array_details=[];
    $units_array_details_str=[];
  
    $get_highest_string[]='';

    foreach ($row_units_of_learning_paths as $row_units_of_learning_paths_key){
      $group_id=$row_units_of_learning_paths_key->id;
      $group_name=$row_units_of_learning_paths_key->name;
      $group_prerequisite=$row_units_of_learning_paths_key->group_prerequisite;
      
      $group_sequence[]=$row_units_of_learning_paths_key->sequence;
      
      $row_courses_of_learning_paths= get_learning_path_courses($learning_path_id,$group_id);
      $courses_array = '';
      $courses_str="";
      $style_css="";
      $courses_array = []; 
      
      $course_status_arr='';
        foreach ($row_courses_of_learning_paths as $row_courses_of_learning_paths_key){

          $course_id=$row_courses_of_learning_paths_key->id;

            $get_enrolment_courses=get_enrolment_courses($course_id);
            $get_course_completions= get_course_completions($course_id);
            $get_enrols= get_enrols($course_id);
            
            if($param_value=='all'){
              if($get_course_completions->id>0){
               // $course_status_arr="style='width: 50px;background-color: green; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
               $course_status_arr="complete";
               }
             else {
              $course_status_arr="style='width: 50px;background-color: white; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
              $course_status_arr="pending";
             }

            }

          else {
           if($get_enrols->id>0 && $get_enrolment_courses->id==0 &&  $get_enrols->enrol=='coursecompleted' &&  $get_enrols->customint1>0){
              $course_status_arr="style='width: 50px;background-color: red; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
              $course_status_arr="overdue";
             }

            else if($get_course_completions->id>0 && $get_enrolment_courses->id>0){
                 $course_status_arr="style='width: 50px;background-color: green; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
                 $course_status_arr="complete";
            }
             elseif($get_enrolment_courses->id>0 && $get_course_completions->id==0){
              //$course_status_arr="style='width: 50px;background-color: yellow; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
              $course_status_arr="in-progress";
             }                          
             else {
              $course_status_arr="style='width: 50px;background-color: white; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
              $course_status_arr="pending";
             } 
          }

          $course_full_name=$row_courses_of_learning_paths_key->fullname;
          $course_short_name[]=$row_courses_of_learning_paths_key->shortname;
        $courses_array[] = [
          "name" => $course_full_name, "status" => "$course_status_arr", "link" => "$CFG->wwwroot/course/view.php?id=$course_id"
      ];

    }               
//    if($group_prerequisite>0){      
     //$units_array =  array($group_prerequisite, $group_id);
     $units_array['id']=$group_id;
     $units_array['name']=$group_name;
     $units_array['parentId']=$group_prerequisite;
     $units_array['courses']=  $courses_array;
  //  }
    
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
                 
}// UNITS LOOP END


// echo "<pre>";
// print_r($units_str1);
// echo "</pre>";

//==========GET UNITS END===========//

}//  if condition ended

  //else condition started
    else { 
    // echo "<pre> asdsa";
    // print_r($comp_arr);
    // echo "</pre>";
    //==========GET UNITS START===========//
        $learning_path_id=$learning_path_arr[0];


        if($learning_path_id>0){
        $get_learning_path_name = $DB->get_records_sql("SELECT name
        FROM mdl_iomad_learningpath where id='$learning_path_id'"
        );
            foreach ($get_learning_path_name as $key => $value) {
              $learning_path_name = $value->name;
        }
      }
      
//       else {
//         echo "<span style='margin-left: 20%;margin-top: 17px;font-size: 15px;font-weight: bold;'>No learning path found</span>";
// //        exit;
//       }
        
      //==========GET UNITS START===========//
      //$competency_fr_id=$_GET['comp_fram_id'];
      
      if($learning_path_id>0){

      if($param_value=='all'){
        $row_units_of_learning_paths=get_learning_path_units_all($learning_path_id);
      }
      else {
        $row_units_of_learning_paths= get_learning_path_units($learning_path_id);
      }
    }

    else {

    //   echo "Click on the Assigned tab to access your assigned learning!";
    //   exit;
      
    }

    
      $units_array = [];
      $units_str="";
      $units_array_details_str=[];  
    
      $get_highest_string[]='';
      foreach ($row_units_of_learning_paths as $row_units_of_learning_paths_key){
        $group_id=$row_units_of_learning_paths_key->id;
        $group_name=$row_units_of_learning_paths_key->name;
        $group_prerequisite=$row_units_of_learning_paths_key->group_prerequisite;
        
        $group_sequence[]=$row_units_of_learning_paths_key->sequence;

        $row_courses_of_learning_paths= get_learning_path_courses($learning_path_id,$group_id);
        


        $courses_array = '';
        $courses_str="";
        $style_css="";
        $courses_array = []; 
        
        $course_status_arr='';
          foreach ($row_courses_of_learning_paths as $row_courses_of_learning_paths_key){
  
            $course_id=$row_courses_of_learning_paths_key->id;

              $get_enrolment_courses=get_enrolment_courses($course_id);
              $get_course_completions= get_course_completions($course_id);
              $get_enrols= get_enrols($course_id);

              if($param_value=='all'){
                if($get_course_completions->id>0){
                  $course_status_arr="style='width: 50px;background-color: green; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
                 }

               else {
                $course_status_arr="style='width: 50px;background-color: white; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
               }

              }
              
              else {

             if($get_enrols->id>0 && $get_enrolment_courses->id==0 &&  $get_enrols->enrol=='coursecompleted' &&  $get_enrols->customint1>0){
                $course_status_arr="style='width: 50px;background-color: red; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
               }
  
              else if($get_course_completions->id>0 && $get_enrolment_courses->id>0){
                   $course_status_arr="style='width: 50px;background-color: green; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
              }
               elseif($get_enrolment_courses->id>0 && $get_course_completions->id==0){
                $course_status_arr="style='width: 50px;background-color: yellow; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
               }                          
               else {
                $course_status_arr="style='width: 50px;background-color: white; padding: 1px 15px 2px 5px;border-radius:0.2em;'";
               }
              }

            $course_full_name=$row_courses_of_learning_paths_key->fullname;
            $course_short_name[]=$row_courses_of_learning_paths_key->shortname;
            $courses_array[] = [
              "name" => $course_full_name, "status" => "pending", "link" => "$CFG->wwwroot/course/view.php?id=$course_id"
          ];

          }
          
          //if($group_prerequisite>0){      
          //$units_array =  array($group_prerequisite, $group_id);
          $units_array['id']=$group_id;
          $units_array['name']=$group_name;
          $units_array['parentId']=$group_prerequisite;
          $units_array['courses']=  $courses_array;
        //  }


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

      }// UNITS LOOP END

      //==========GET UNITS END===========//
      //==========GET UNITS END===========//
   }//  else  condition ended

?>


<div id="chart"  class="col-md-9" style="border-right: 1px solid #ccc3c3;border-top: 1px solid #ccc3c3;border-bottom: 1px solid #ccc3c3; border-radius:1px solid;">
  
<div class="row" style="margin-top:10px;">
<div class="col-md-7 col-lg-7 col-sm-3"></div>
<div class="col-md-3 col-lg-3 col-sm-5" style="width:110px;">
    <button id="collapse-all" class="btn btn-primary">Collapse All</button>
</div>
<div class="col-md-2 col-lg-2 col-sm-4"  style="width:110px;">
    <button id="expand-all" class="btn btn-primary">Expand All</button>
    <!-- <button id="collapse-to-parents" class="btn btn-primary">Collapse to Parents</button> -->
</div>

</div>
<?php
if($learning_path_id>0){
?>
<span><h4  style="margin-left:35%; margin-top:10px"><?php echo $learning_path_name;?></h4></span>
<?php
    }
    else{
            echo "<span style='margin-left: 35%;margin-top: 17px;font-size: 15px;font-weight: bold;'>No learning path found</span>";
    }
?>
 </div>

</div>

</div>



  <link rel="stylesheet" href="css/main.css">
  <script src="js/d3.v7.min.js"></script>
  <script src="js/d3-flextree.js"></script>
  <script src="js/d3-org-chart@2.js"></script>
<!-- <link rel="stylesheet" href="js/bootstrap.min.css"> -->
<?php
echo $OUTPUT->footer();
?>
<style>

.glyphicon {
    position: relative;
    top: 1px;
    display: inline-block;
    font-family: "Glyphicons Halflings";
    font-style: normal;
    font-weight: 400;
    line-height: 1;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale
}

.glyphicon-asterisk:before {
    content: "\002a"
}

.glyphicon-plus:before {
    content: "\002b"
}

.glyphicon-plus:before {
    content: "\002b"
}
.glyphicon-minus:before {
    content: "\2212"
}
.tree ul li:before {
  content: "";
  display: block;
  width: 10px;
  height: 0;
  border-top: 1px solid;
  margin-top: -1px;
  position: absolute;
  top: 1em;
  left: 0;
}
</style>
    <script src="js/jquery.min.js"></script>
   <script src="js/main.js"></script>

<?php


$units_str1_updated= '['.$units_str1. ']';
// echo "<pre>";
// // print_r($units_str1_updated);
// echo "</pre>";


// Trigger dashboard has been viewed event.
// $eventparams = array('context' => $context);
// $event = \core\event\dashboard_viewed::create($eventparams);
// $event->trigger();
?>

<script>

var data = <?php
       if ($units_str1_updated !== '') {
            echo $units_str1_updated; 
        } else {
            echo "";
    }?>


// var data=[{"id":"34","name":"Unit 1 Foundations: MR Magnet Basics","parentId":"","courses":[{"name":"Classify magnet types \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=47"},{"name":"Differentiate the design, specifications, and features of super-conducting 10K and 4K magnets \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=50"},{"name":"Determine specific safety risks associated with interactions on super-conducting Magnets \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=49"},{"name":"Describe overall magnet preventative maintenance \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=52"},{"name":"Describe overall magnet site planning considerations \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=51"},{"name":"Describe typical magnet repair scenarios","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=53"}]},{"id":"35","name":"Unit 2: OR200 Skill Applications","parentId":"34","courses":[{"name":"Perform MSUP interface and configuration on your laptop \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=48"},{"name":"Perform the quench pipe looseness check \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=60"},{"name":"Perform the magnet coldhead performance check","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=54"},{"name":"Perform the magnet liquid helium level and boil off check","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=55"},{"name":"Perform the magnet internal pressure check","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=56"},{"name":"Perform the ERDU battery check\/replacement \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=57"},{"name":"Perform the ERDU function validation checks","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=59"},{"name":"Perform the MSUP data log collections","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=58"}]}]

//       var data = 

// [{"id":"29","name":"Unit 2: Titan 1.5 Signal Generation-ES","parentId":"28","courses":[{"name":"Classify Magnet Types","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=118"},{"name":"CR-Identify MR Key Assemblies & Components","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=54"},{"name":"CR-List Canon MR Installation Considerations ","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=61"},{"name":"CR- List MR Installation Considerations","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=55"}]},{"id":"30","name":"Unit 3: Titan 1.5 Signal Reception and Transfer-ES","parentId":"28","courses":[{"name":"CR-Describe Canon MRI Patient Scanning Applications","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=63"},{"name":"CR-Describe MRI Patient Scanning Applications  ","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=57"},{"name":"CR-Describe specification expectations at each stage in the Signal Generation path","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=71"}]},{"id":"28","name":"Unit 1: Titan 1.5 System Overview","parentId":"26","courses":[{"name":"CR-List Canon MR Preventative Maintenance Considerations ","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=62"},{"name":"CR-List in sequence the system components involved in Signal Generation ","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=78"}]},{"id":"27","name":"Unit 02: Canon Medical MR Foundations","parentId":"29","courses":[{"name":"CR-Apply MR Safety practices while servicing Canon MR systems","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=58"},{"name":"CR-Outline Canon MR System Architecture ","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=59"},{"name":"CR-Describe operations and functions of Canon MR key assemblies and components ","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=60"}]},{"id":"26","name":"Unit 01: MR fundamentals","parentId":null,"courses":[{"name":"CR-Summarize the Titan 1.5 System","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=67"},{"name":"CR-List the main hardware in each Titan 1.5 room","status":"overdue","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=69"},{"name":"CR-List and describe the key Titan 1.5 specifications","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=68"}]}];

    //     {
    //     "id": "26",
    //     "name": "Unit 01: MR fundamentals",
    //     "parentId": null,
    //     "courses": [
    //         {
    //             "name": "CR-Summarize the Titan 1.5 System",
    //             "status": "pending",
    //             "link": "https:\/\/devlms.novizant.com\/course\/view.php?id=67"
    //         }
    //     ]
    // },


  //        {"id":"34",
  //       "name":"Unit 1 Foundations: MR Magnet Basics",
  //       "parentId":"",
  //       "courses":[
  //     {"name":"Classify magnet types \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=47"},
  //     {"name":"Differentiate the design, specifications, and features of super-conducting 10K and 4K magnets \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=50"},
  //     {"name":"Determine specific safety risks associated with interactions on super-conducting Magnets \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=49"},
  //     {"name":"Describe overall magnet preventative maintenance \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=52"},
  //     {"name":"Describe overall magnet site planning considerations \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=51"},
  //     {"name":"Describe typical magnet repair scenarios","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=53"}
  //   ]
  //   },
      
  //     {"id":"35","name":"Unit 2: OR200 Skill Applications","parentId":"34","courses":[{"name":"Perform MSUP interface and configuration on your laptop \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=48"},
  //     {"name":"Perform the quench pipe looseness check \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=60"},
  //     {"name":"Perform the magnet coldhead performance check","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=54"},
  //     {"name":"Perform the magnet liquid helium level and boil off check","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=55"},
  //     {"name":"Perform the magnet internal pressure check","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=56"},
  //     {"name":"Perform the ERDU battery check\/replacement \u03b1","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=57"},
  //     {"name":"Perform the ERDU function validation checks","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=59"},
  //     {"name":"Perform the MSUP data log collections","status":"pending","link":"https:\/\/devlms.novizant.com\/course\/view.php?id=58"}]}

  //  ];




  //   var data = [
  //       {
  //           "id": "34",
  //           "name": "Unit 1 Foundations: MR Magnet Basics",
  //           "parentId": "32",
  //           "courses": [
  //               {"name": "Classify magnet types α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=47"},
  //               {"name": "Differentiate the design, specifications, and features of super-conducting 10K and 4K magnets α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=50"},
  //               {"name": "Determine specific safety risks associated with interactions on super-conducting Magnets α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=49"},
  //               {"name": "Describe overall magnet preventative maintenance α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=52"},
  //               {"name": "Describe overall magnet site planning considerations α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=51"},
  //               {"name": "Describe typical magnet repair scenarios", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=53"}
  //           ]
  //       },
  //       {
  //           "id": "35",
  //           "name": "Unit 2: OR200 Skill Applications",
  //           "parentId": "34",
  //           "courses": [
  //               {"name": "Perform MSUP interface and configuration on your laptop α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=48"},
  //               {"name": "Perform the quench pipe looseness check α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=60"},
  //               {"name": "Perform the magnet coldhead performance check", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=54"},
  //               {"name": "Perform the magnet liquid helium level and boil off check", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=55"},
  //               {"name": "Perform the magnet internal pressure check", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=56"},
  //               {"name": "Perform the ERDU battery check/replacement α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=57"},
  //               {"name": "Perform the ERDU function validation checks", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=59"},
  //               {"name": "Perform the MSUP data log collections", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=58"}
  //           ]
  //       }
  //   ];

</script>



























<script>
    // var data = 
    //   <?php
    //     if($units_str1_updated!==''){
    //     echo $units_str1_updated;
    //     }
    //     else {
    //       echo "No Record Found!";
    //     }
        ?>      



// var data = [
//   {
//     "id": "34",
//     "name": "Unit 1 Foundations: MR Magnet Basics",
//     "parentId": "32",
//     "courses": [
//       {"name": "Classify magnet types α", "status": "pending", "link": ""}
//       // {"name": "Differentiate the design, specifications, and features of super-conducting 10K and 4K magnets α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=50"},
//       // {"name": "Determine specific safety risks associated with interactions on super-conducting Magnets α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=49"},
//       // {"name": "Describe overall magnet preventative maintenance α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=52"},
//       // {"name": "Describe overall magnet site planning considerations α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=51"},
//       // {"name": "Describe typical magnet repair scenarios", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=53"}
//     ]
//   }
//   // {
//   //   "id": "35",
//   //   "name": "Unit 2: OR200 Skill Applications",
//   //   "parentId": "34",
//   //   "courses": [
//   //     {"name": "Perform MSUP interface and configuration on your laptop α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=48"},
//   //     {"name": "Perform the quench pipe looseness check α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=60"},
//   //     {"name": "Perform the magnet coldhead performance check", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=54"},
//   //     {"name": "Perform the magnet liquid helium level and boil off check", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=55"},
//   //     {"name": "Perform the magnet internal pressure check", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=56"},
//   //     {"name": "Perform the ERDU battery check/replacement α", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=57"},
//   //     {"name": "Perform the ERDU function validation checks", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=59"},
//   //     {"name": "Perform the MSUP data log collections", "status": "pending", "link": "https://devlms.novizant.com/course/view.php?id=58"}
//   //   ]
//   // }
// ];



// var data= [
 
//     {
//         "id": "26",
//         "name": "Unit 01: MR fundamentals",
//         "parentId": null,
//         "courses": [
//             {
//                 "name": "CR-Summarize the Titan 1.5 System",
//                 "status": "pending",
//                 "link": "https:\/\/devlms.novizant.com\/course\/view.php?id=67"
//             }
//         ]
//     }
// ]

jQuery.noConflict();

var colors = d3.scaleOrdinal(d3.schemeCategory10);

// Function to dynamically calculate node content
function nodeContent(d, i) {
  var headingColor = colors(i);

  var content = '<div class="node-heading" style="background-color: #f1e5bc; color: #464545;">';
  content += d.data.name; // Always include the heading
  content += '</div>';

  // Add body content only if courses are present
  if (d.data.courses && d.data.courses.length > 0) {
    content += '<div class="node-body" style="background-color: #f9f4eb;">';
    d.data.courses.forEach(function(course) {
      content += '<div class="course-item">';
      content += '<span class="course-status ' + course.status + '"></span>';
      content += '<a href="' + course.link + '" class="course-link" data-full-name="' + course.name + '" title="' + course.name + '">' + course.name + '</a>';
      content += '</div>';
    });
    content += '</div>';
  }

  return content;
}

// Function to calculate node height dynamically based on the number of courses
function calculateNodeHeight(d) {
  var baseHeight = 40; // Minimum height for the heading
  var courseHeight = 18; // Height per course item
  if (d.data.courses && d.data.courses.length > 0) {
    return baseHeight + d.data.courses.length * courseHeight;
  }
  return baseHeight; // Only heading if no courses
}

// Initialize the OrgChart
var chart = new d3.OrgChart()
  .container('#chart')
  .data(data)
  .nodeContent(nodeContent) // Set custom node content
  .nodeHeight(calculateNodeHeight) // Set height dynamically
  .render();



    chart.onNodeClick(function(d) {
      var nodeId = d.id;
      var nodeElement = document.querySelector('[data-id="' + nodeId + '"]');
      var isCollapsed = chart.isCollapsed(nodeId);
      chart.toggleNode(nodeId);

      // if (nodeElement) {
      //   var button = nodeElement.querySelector('.collapse-button');
      //   if (button) {
      //     button.innerHTML = isCollapsed ? '-' : '+';
      //   }
      // }
    });
    
   // Add collapse and expand functionality
   document.getElementById('collapse-all').addEventListener('click', function() {
        chart.collapseAll();
        chart.render();
    });

    document.getElementById('expand-all').addEventListener('click', function() {
        chart.expandAll();
        chart.render();
    });

  </script>




