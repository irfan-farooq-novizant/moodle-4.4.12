<link rel="stylesheet" href="dist/css/winbox.min.css">
<script src="dist/js/winbox.min.js"></script>
<!-- <link rel="stylesheet" href="dist/css/style.css"> -->

<style>
    #winbox-1 .wb-body{
        background-color: #e0e0e0;
    }
    .dev1{
        display:block;
    }    


#winbox-2 .wb-body{
    background-color: #b3b3b3;
}
#winbox-1 .wb-body{
    background-color: white;
}

.wb-close,.wb-min{
    display: none !important;
}
</style>

<?php
/**
 * Prints an instance of mod_vmlab.
 *
 * @package     mod_vmlab
 * @copyright   2024 IOMAD <you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');

// Course module id.
$id = optional_param('id', 0, PARAM_INT);

// Activity instance id.
$v = optional_param('v', 0, PARAM_INT);

if ($id) {
    $cm = get_coursemodule_from_id('vmlab', $id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', array('id' => $cm->course), '*', MUST_EXIST);
    $moduleinstance = $DB->get_record('vmlab', array('id' => $cm->instance), '*', MUST_EXIST);
} else {
    $moduleinstance = $DB->get_record('vmlab', array('id' => $v), '*', MUST_EXIST);
    $course = $DB->get_record('course', array('id' => $moduleinstance->course), '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('vmlab', $moduleinstance->id, $course->id, false, MUST_EXIST);
}

require_login($course, true, $cm);

$modulecontext = context_module::instance($cm->id);

// $event = \mod_vmlab\event\course_module_viewed::create(array(
//     'objectid' => $moduleinstance->id,
//     'context' => $modulecontext
// ));
// $event->add_record_snapshot('course', $course);
// $event->add_record_snapshot('vmlab', $moduleinstance);
// $event->trigger();

$PAGE->set_url('/mod/vmlab/view.php', array('id' => $cm->id));
$PAGE->set_title(format_string($moduleinstance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($modulecontext);

echo $OUTPUT->header();

?>

<main>
    <div class="wrapper">
        <div class="break"></div>
        <div class=" btn btn-primary" onclick="window.examples['splitscreen']()">Start VM Lab</div>
    </div>
</main>

<div id="backstore" style="display: none">
<div id="content">

    <li class="slides-container-li" id="slides-container-li">
        
      <?php
        $select_lessons = $DB->get_records_sql("SELECT * from mdl_vmlab_instuctions where module_id='$moduleinstance->id'");
        foreach ($select_lessons as $lesson_id) {
          $get_lessons = $DB->get_records_sql("SELECT * from mdl_lesson_pages where lessonid='$lesson_id->selectlessons'");  
        ?>

    <nav class="navbar navbar-expand-sm navbar-dark bg-dark" id="nav_bar" style="background-color: 758385 !important;">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="mynavbar">
            <select id="ddl_lesson" class="form-select form-select-lg">
              <option value="">Select Lesson</option>
              <option selected value="All">All</option>
                 <?php 
                  foreach ($get_lessons as $get_lessons_title) {
                    echo "<option value='$get_lessons_title->id'>$get_lessons_title->title</option>";              
                  }
              ?>
            </select>
        </div>
      </div>
    </nav>

      <?php

    // if(isset($_POST['action']) && $_POST['action']=="get_lesson_id"){
    //       $errors = array(); //To store errors
    //       $form_data = array(); //Pass back the data to `form.php`
    //       echo $ddl_lesson=$_POST['ddl_lesson'];   
    //       if (!empty($errors)) { //If errors in validation
    //       $form_data['success'] = false;
    //       $form_data['errors']  = $errors;
    //       }
    //       else { //If not, process the form, and return true on success
    //       $form_data['success'] = true;
    //       $form_data['posted'] = 'Data Was Posted Successfully';
    //     }
    //     //Return the data back to form.php
    //     echo json_encode($form_data);
    // }


        // Api Call START
        $web_service_fn='mod_lesson_get_pages';
        $web_service_token='fe7044a84236bbb12a29ed1bd15f26d0';
        $web_service_url='http://localhost/iomad/webservice/rest/server.php';
        $rest_format='json';
        $response = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&lessonid='.$lesson_id->selectlessons.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
        $response_decode = json_decode($response);
        $data=$response_decode->pages;
        // Api Call END
        $i=1;
        foreach ($data as $data_contents) {
          
            $conetnt_div= $data_contents->page->contents;
            echo "<div id='dev_$i' class='list' style='display: none;'>$conetnt_div</div>";
        $i++;
        }
    }
        ?>
    </li>
  </div>
        <hr>
        <button class="Previous-btn btn btn-info" id="Previous-btn" onclick="clickPrevious()">Previous</button>
        <button class="slide-btn btn btn-primary" id="slide-btn" onclick="clickNext()">next</button>
<br><br>


</div>

<div style="display: none;">
<nav class="navbar navbar-expand-sm navbar-dark bg-dark" id="nav_bar" style="background-color: 758385 !important;">
  <div class="container-fluid">
    <!-- <a class="navbar-brand" href="javascript:void(0)">Logo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button> -->
    <div class="collapse navbar-collapse" id="mynavbar">
      <!-- <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="javascript:void(0)">Link</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="javascript:void(0)">Link</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="javascript:void(0)">Link</a>
        </li>
      </ul> -->

  </div>

      <form class="d-flex">
        <a href="<?php echo $url;?>"><button class="btn btn-primary" id="button_close" type="button" style="margin-top:10px;">Back</button></a>
      </form>

    </div>
</nav>
</div>
<script type="module">
    (function(){
        let winbox;
        window.examples = {
            "splitscreen": function(){
                new WinBox("Instructions", {
                    right: "70%",
                    max: true,
                    border: "5px",
                    background: "rgb(58 108 116)",
                    top:"65px",
                    class: "custom",
                    mount: document.getElementById("content")
                });

                new WinBox("VM Screen", {
                    left: "30%",
                    max: true,
                    border: "5px",
                    background: "#a62d2d",
                    top:"65px",
                    mount: document.getElementById("nav_bar")
                   .cloneNode(true),
                  });
            },
        };       
    }());

</script>

<script> 
var listItems = document.getElementById("slides-container-li").children;
let currentIndex = 0;

var x = document.getElementById("dev_1");
x.style.display = "block";

function clickNext() {
  //console.log(currentIndex >= listItems.length - 1);
  if (currentIndex >= listItems.length - 1) {
    currentIndex = -1;
  }
  [...listItems].forEach(item => item.style.display = 'none')
  listItems[++currentIndex].style.display = "inline"
  ;
  //console.log('after increment', currentIndex)
  }

function clickPrevious() {
    if (currentIndex <= 0) {
    currentIndex = listItems.length;
  }
  [...listItems].forEach(item => item.style.display = 'none')
  listItems[--currentIndex].style.display = "inline";
}

</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  $('#ddl_lesson').on('change', function() {
  var ddl_lesson=$('#ddl_lesson').val();
  alert(ddl_lesson);
             $.ajax({
                type: "POST",
                url: "view.php?id=<?php echo $id?>",
                data: {
                      ddl_lesson : ddl_lesson,
                      action  : 'get_lesson_id',
              				mode  : true
                  	  },			
                    success: function(msg) {
                    var msg = $.parseJSON(msg);
                    console.log(msg);
  
                    if(msg.success=='yes'){
                        return true;
                    }
                    else{
                        alert('Server error');
                        return false;
                    }
                }
            });
          });

</script> 