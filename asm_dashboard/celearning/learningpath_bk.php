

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
$pagetitle = 'CE Learning Path';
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

    $get_learning_path_name = $DB->get_records_sql("SELECT name
    FROM mdl_iomad_learningpath where id='$learning_path_id'"
    );

        foreach ($get_learning_path_name as $key => $value) {
          $learning_path_name = $value->name;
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
          "name" => $course_full_name, "status" => "$course_status_arr", "link" => "https://devlms.novizant.com/course/view.php?id=$course_id"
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
      echo "learning_path_id Does not exist!";
      exit;
      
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
              "name" => $course_full_name, "status" => "pending", "link" => "https://devlms.novizant.com/course/view.php?id=$course_id"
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
<span><h4  style="margin-left:40%; margin-top:10px"><?php echo $learning_path_name;?></h4></span>

 </div>


</div>
</div>

<link rel="stylesheet" href="css/main.css">

<script src="https://manabi.us.medical.canon/my/celearning/js/d3.v7.min.js"></script>
<script src="https://manabi.us.medical.canon/my/celearning/js/d3-flextree.js"></script>
<script src="https://manabi.us.medical.canon/my/celearning/js/d3-org-chart@2.js"></script>

<link rel="stylesheet" href="/js/bootstrap.min.css">
<script src="https://manabi.us.medical.canon/my/celearning/js/jquery.min.js"></script>

<script src="https://manabi.us.medical.canon/my/celearning/js/main.js"></script>

<?php

    // echo "<pre>";
    // print_r($units_str1);
    // echo "</pre>";

echo $OUTPUT->footer();

?>

<script>
    // Ensure that data is valid JSON from PHP
    var data = <?php
        if ($units_str1 !== '') {
            echo $units_str1; // Ensure this outputs valid JSON
        } else {
            echo '[]'; // Return an empty array if no records
        }
    ?>;

    // Define color scale
    var colors = d3.scaleOrdinal(d3.schemeCategory10);

    // Initialize OrgChart
    var chart = new d3.OrgChart()
      .container('#chart')
      .data(data)
      .nodeHeight(function(d) { return d.data.courses ? d.data.courses.length * 30 : 0; })
      .nodeContent(function(d, i) {
        var headingColor = colors(i);
        var bodyColor = d3.rgb(headingColor).brighter(0.5);

        var content = '<div class="node-heading" style="background-color: ' + headingColor + '; color: #464545;">';
        content += d.data.name;
        content += '</div>';

        content += '<div class="node-body" style="background-color: ' + bodyColor + ';">';

        if (d.data.courses) {
          d.data.courses.forEach(function(course) {
            content += '<div class="course-item">';
            content += '<span class="course-status ' + course.status + '"></span>';
            content += '<a href="' + course.link + '" class="course-link" data-full-name="' + course.name + '" title="' + course.name + '">' + course.name + '</a>';
            content += '</div>';
          });
        }

        content += '</div>';
        return content;
      })
      .render();

    // Add event listeners
    chart.onNodeClick(function(d) {
      var nodeId = d.id;
      var nodeElement = document.querySelector('[data-id="' + nodeId + '"]');
      var isCollapsed = chart.isCollapsed(nodeId);
      chart.toggleNode(nodeId);
    });

    document.getElementById('collapse-all').addEventListener('click', function() {
        chart.collapseAll();
        chart.render();
    });

    document.getElementById('expand-all').addEventListener('click', function() {
        chart.expandAll();
        chart.render();
    });

</script>
