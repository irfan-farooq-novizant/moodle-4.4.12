
<link rel="stylesheet" href="dist/css/winbox.min.css">
<script src="dist/js/winbox.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

 <link rel="stylesheet" href="main.css">

    <div class="overlay" id="instance_loader">
      <div class="d-flex justify-content-center">  
        <div class="spinner-grow text-primary" role="status" style="width: 3rem; height: 3rem; z-index: 20;">
          <span class="sr-only">Loading...</span>
        </div>
      </div>
    </div>

<?php
/**
 * Prints an instance of mod_dualscreens.
 *
 * @package     mod_dualscreens
 * @copyright   2024 IOMAD <you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require(__DIR__.'/../../config.php');

require_once(__DIR__.'/lib.php');
require_once($CFG->dirroot.'/mod/lesson/locallib.php');


// Course module id.
$id = optional_param('id', 0, PARAM_INT);

// Activity instance id.
$d = optional_param('d', 0, PARAM_INT);

if ($id) {
    $cm = get_coursemodule_from_id('vmlab', $id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', array('id' => $cm->course), '*', MUST_EXIST);
    $moduleinstance = $DB->get_record('vmlab', array('id' => $cm->instance), '*', MUST_EXIST);
} else {
    $moduleinstance = $DB->get_record('vmlab', array('id' => $d), '*', MUST_EXIST);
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

$url=$PAGE->set_url('/mod/vmlab/view.php', array('id' => $cm->id));
$PAGE->set_title(format_string($moduleinstance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($modulecontext);

echo $OUTPUT->header();

global $USER;
?>

<main>
    <div class="wrapper">
        <div class="break"></div>
        <div class=" btn btn-primary" onclick="window.examples['splitscreen']()">Launch VM Lab</div>
    </div>
</main>

<div id="backstore" style="display: none">

<div id="content">

<?php
        $select_lessons = $DB->get_records_sql("SELECT * from mdl_cmsu_vmlab_config where module_id='$moduleinstance->id'");
        foreach ($select_lessons as $lesson_id) {
        $get_lessons = $DB->get_records_sql("SELECT * from mdl_lesson_pages where lessonid='$lesson_id->lesson_id'");

?>

    <nav class="navbar navbar-expand-sm navbar-dark bg-dark" id="nav_bar" style="background-color: #bfbfbf !important;">
        <!-- <div class="container-fluid">           -->
          <div class="collapse navbar-collapse"  id="mynavbar">
              <select id="ddl_lesson" class="form-select form-select-lg" style="width:120px;">
                <option selected value="All">Select topics</option>                

                <?php 
                   $i=1;
                    foreach ($get_lessons as $get_lessons_title) {
                      echo "<option value='$i'>$get_lessons_title->title</option>";
                      $i++;              
                    }
                ?>
              </select>
               <!-- <button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px; background:green; border-color:green;">Mark as Complete</button> -->
               <a href="<?php echo $url;?>" style="margin-left:45%;"><button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px;">Exit VM Lab</button></a>
  
          <!-- </div> -->
        </div>
      </nav>
    <div class="slides-container-li container" id="slides-container-li">

    <?php
        // Api Call START
        $web_service_fn='mod_lesson_get_pages';
        $web_service_token='7ae27c1fd41ecd2da5b949754d308702'; // localhost webservice token
        //$web_service_token='464413fdea2dc5759810e66d85e580b4';  // devlms novizant webservice token        
        $web_service_url='http://localhost/iomad_402/webservice/rest/server.php'; // localhost webservice URL
        //$web_service_url='https://devlms.novizant.com/webservice/rest/server.php'; // devlms novizant webservice URL
        $rest_format='json';
        $response = file_get_contents(''.$web_service_url.'?moodlewsrestformat='.$rest_format.'&lessonid='.$lesson_id->lesson_id.'&wsfunction='.$web_service_fn.'&wstoken='.$web_service_token.'');
        
        $response_decode = json_decode($response);
//        print_r($response_decode);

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
    </div>

        <hr>
        <button class="Previous-btn btn btn-info" id="Previous-btn" onclick="clickPrevious()">Previous</button>
        <button class="slide-btn btn btn-warning" style="color:white;" id="slide-btn" onclick="clickNext()">next</button>
      
        <input class="form-check-input" type="checkbox" id="check1" name="option1" value="something" style="margin-left:20px; margin-top:10px;">
        <label class="form-check-label" style="margin-left:40px;">Topic Complete</label>
<br><br>
</div>
</div>
<div style="display: none;">
<div id="show_screen2">
<nav class="navbar navbar-expand-sm navbar-dark bg-dark nav_bar" id="nav_bar_screen2" style="background-color: #bfbfbf !important;">
  <div class="container-fluid">
    <!-- <a class="navbar-brand" href="javascript:void(0)">Logo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button> -->
    
    <div class="collapse navbar-collapse" id="mynavbar">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"> -->

    <div id="show_instance_status"></div>
    <span class="icon-container_start" style="color:green; margin-right: 10px;" id="icon_start_jquery"></span>
    <span class="icon-container_stop" style="color:red; margin-right: 10px;" id="icon_stop_jquery"></span>
    <span class="icon-container_desktop" style="color:#466ad4;" id="icon_desktop_jquery"></span>

     <!-- <button class="btn btn-danger" id="button_close" type="button" style="margin-left:80%; font-size:12px; background:green; border-color:green;">Stop</button> -->

    <!-- <button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px; background:#f0ad4e; border-color:#f0ad4e;">Start</button> -->
    <!-- <a href="vmlab_fullpage.php" target="_blank"><button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px; background:#008196; border-color:#008196;">Detach </button></a>  -->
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
      </div>
</nav>

<div style="text-align:center; margin-top:25%;">

<!-- <iframe id="myIframe" width="600" height="400" src="https://www.youtube.com/watch?v=d8JYKOy4JAI" frameborder="0"></iframe> -->

<?php 

    $sql_get_image="SELECT * from mdl_cmsu_vmlab_config WHERE module_id='$moduleinstance->id'";

    $sql_run_image = $DB->get_records_sql($sql_get_image);
    foreach ($sql_run_image as $key_image) {
        echo "<input type='hidden' value='{$key_image->multivm_id}' id='get_multivm_id'/>";
        echo "<input type='hidden' value='{$key_image->image_name}' id='get_image_name'/>";
        echo "<input type='hidden' value='{$key_image->image_id}' id='get_image_id'/>";
    }
    
        // Select all records from mdl_cmsu_vmlab_config table   
        $sql_get_image_details="SELECT
            mdl_cmsu_vmlab_instances.module_id,
            mdl_cmsu_vmlab_instances.student_id,
            mdl_cmsu_vmlab_instances.instance_id,
            mdl_cmsu_vmlab_instances.instance_name,
            mdl_cmsu_vmlab_instances.meshcentral_id,
            mdl_cmsu_vmlab_instances.`status`,
            mdl_cmsu_vmlab_instances.multivm_id,
            mdl_cmsu_vmlab_instances.image_id,
            mdl_cmsu_vmlab_instances.image_name,
            mdl_cmsu_vmlab_config.course_id,
            mdl_cmsu_vmlab_config.modality
            FROM
            mdl_cmsu_vmlab_instances
            INNER JOIN mdl_cmsu_vmlab_config ON mdl_cmsu_vmlab_config.image_id = mdl_cmsu_vmlab_instances.image_id
            WHERE mdl_cmsu_vmlab_instances.module_id='$moduleinstance->id' AND mdl_cmsu_vmlab_instances.student_id='$USER->id'";
            $records = $DB->get_records_sql($sql_get_image_details);
            // Check if there are any records

     if ($records) {
        // Loop through each record
        foreach ($records as $record) {
            // Check if image_id and image_name are not empty
            if (!empty($record->image_id) && !empty($record->image_name)) {
                // If both image_id and image_name are not empty, do something
                echo "<div style='color:white; font-size:18px;'>Instance Name: {$record->instance_name}<div><br>";
                // echo "<input type='hidden' value='{$record->image_name}' id='get_image_name'/>";
                // echo "<input type='hidden' value='{$record->image_id}' id='get_image_id'/>";

                if($record->meshcentral_id>0){
                    echo "<script>
                $(document).ready(function() {    
                    var instance_name= '$record->instance_name';
                    var instance_id= '$record->instance_id';
                    var status= '$record->status';
                    var user_email='$USER->email';

                    get_instance_status(user_email);    
                    setInterval(function() {
                        get_instance_status(user_email);
                    }, 20000);
                    
                    var icon_start = $('<i>', {
                        'class': 'fas fa-play-circle'
                      });
                    var link = $('<a>', {
                        'href': '#',
                        'style': 'color: green;',
                        'click': function() {
                            fn_start(instance_name,user_email);
                            return false; // Prevent default action of the link
                        }
                    }).append(icon_start);
                    $('.icon-container_start').append(link);
                    var icon_stop = $('<i>', {
                        'class': 'fas fa-stop'
                      });
                      var link = $('<a>', {
                        'href': '#',
                        'style': 'color: red;',
                        'click': function() {
                            fn_stop(instance_name,user_email);
                            return false; // Prevent default action of the link
                        }
                    }).append(icon_stop);

                    $('.icon-container_stop').append(link);

                    var icon_desktop = $('<i>', {
                        'class': 'fas fa-desktop'
                      });

                      var link = $('<a>', {
                        'href': '#',
                        'style': 'color: #466ad4;',
                        'click': function() {
                            fn_desktop(instance_id,user_email);
                            return false; // Prevent default action of the link
                        }
                    }).append(icon_desktop);
                    $('.icon-container_desktop').append(link);
                    var htmlToAppend = '<div class=instance>' +
                    '<span class=instance-name>'+instance_name+'</span>' +
                    '<span class=bi bi-play-fill text-success control-icon start-icon id=icon_start></span>' +
                    '<span class=bi bi-stop-fill text-danger control-icon stop-icon id=icon_stop></span>' +
                    '<span class=bi bi-stop-fill text-danger control-icon stop-icon id=icon_desktop></span>' +
                    '</div>';                    

                    $('#show_instance_status').append(htmlToAppend);
                    $('#icon_start').replaceWith($('#icon_start_jquery'));
                    $('#icon_stop').replaceWith($('#icon_stop_jquery'));
                    $('#icon_desktop').replaceWith($('#icon_desktop_jquery'));
 
                });
                    </script>";

                 } // check meshcentral id and ajax call
                 else {                            
                    echo "<script>

                    // function get_instance_status_fn() {    
                        
                        var instance_name= '$record->instance_name';
                        var status= '$record->status';
                        var user_email='$USER->email';
                    //     $('#show_instance_status').empty(); // Remove the content from the div
                    //     var htmlToAppend = '<div class=instance>' +
                    //     '<span class=instance-name id=instance_span>'+instance_name+'</span>' +                        
                    //     '<span class=bi bi-play-fill text-success control-icon start-icon id=icon_start></span>' +
                    //     '<span class=bi bi-stop-fill text-danger control-icon stop-icon id=icon_stop></span>' +
                    //     '<div class=yellow-box>'+status+'</div>'+
                    //     '</div>';

                    //     $('#show_instance_status').append(htmlToAppend);
                        
                    //     $.ajax({
                    //         url: 'get_instance_status.php',
                    //         method: 'GET',
                    //         data: {
                    //             instance_name: instance_name,
                    //             user_email: user_email
                    //             },                
                    //         success: function(response) {
                    //             // Handle successful response
                    //             console.log(response);
                    //         },
                    //         error: function(xhr, status, error) {
                    //             // Handle errors
                    //             console.error(error);
                    //         }
                    //     });
                    // }

                    get_instance_status(user_email);
                    setInterval(get_instance_status, 10000); // 10000 milliseconds = 10 seconds                    
                      </script>";
                }
            }
        }

    } else {
        echo "<div style='color:white; font-size:18px;' id='instance_resp'></div>";
        echo "<div style='color:white; font-size:18px;' id='no_instances'>No VM Instance Found!.</div><br>";
        echo '<button id="btn_create_instance" class="btn btn-primary">Create Lab Instance</button>';
    }

?>
</div>
</div>

</div>


<?php
echo $OUTPUT->footer();
?>


<script src="main.js"></script>

<script type="module">
//const template = document.createElement("div");
//template.innerHTML = `
    // <div class=wb-header>
    //     <div class=wb-control>
    //         <span class=wb-custom></span>
    //         <span class=wb-full></span>
    //         <span class=wb-max></span>
    //         <span class=wb-close></span>
    //     </div>
    //     <div class=wb-drag>
    //         <div class=wb-title></div>
    //     </div>
    // </div>
    // <div class=wb-body></div>`;

// new WinBox("Custom Template", { template });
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
                    mount: document.getElementById("content"),

                });
                new WinBox("VM Screen", {
                    left: "30%",
                    max: true,
                    border: "5px",
                    background: "#a62d2d",
                    top:"65px",
                   // mount: document.getElementById("show_screen2")
                   //.cloneNode(true),

                   mount: document.getElementById("show_screen2"),
                   onclose: function(force){
                        return !force && !confirm("Close window?");
                    },
                  });
            },
        };       
    }());
</script>
<script> 
var listItems = document.getElementById("slides-container-li").children;
let currentIndex = 0;
var x = document.getElementById("dev_1");
//   x.style.display = "block";
function clickNext() {
    //console.log(currentIndex >= listItems.length - 1);
    if (currentIndex >= listItems.length - 1) {
        currentIndex = -1;
    }
    [...listItems].forEach(item => item.style.display = 'none')
    listItems[++currentIndex].style.display = "block";
    //console.log('after increment', currentIndex)
}
function clickPrevious() {
    if (currentIndex <= 0) {
        currentIndex = listItems.length;
    }
    [...listItems].forEach(item => item.style.display = 'none')
    listItems[--currentIndex].style.display = "block";
}
</script>
<script>
  $('#ddl_lesson').on('change', function() {
    var ddl_lesson = $('#ddl_lesson').val();
    if(ddl_lesson!=='All'){
    var get_html = $("#slides-container-li").children('div');
    get_html.each(function() {
        if ($(this).css('display') == 'block') {
            $(this).css("display", "none");
            $("#dev_" + ddl_lesson).css("display", "block");
        } else {
        }
    });
  }
});

</script>

<script>

$(document).ready(function() {
    
    $("#btn_create_instance").click(function() {
       var image_name = $('#get_image_name').val();
       var image_id = $('#get_image_id').val();
       var multivm_id = $('#get_multivm_id').val();

       var module_id= "<?php echo $moduleinstance->id;?>";

       $('#instance_loader').show();
       //alert(module_id);
        // AJAX call
        $.ajax({
            url: "instance.php",
            type: "POST",
            data: {
                image_name: image_name,
                image_id: image_id,
                module_id: module_id,
                meshcentral_id:'',
                multivm_id:multivm_id
                },                

//            contentType: "application/json;charset=UTF-8",
            success: function(response) {
                console.log(response);
                if((response.status=='200')){
                    $('#instance_resp').html(response.response.message);                                    
                        // Set a timer to remove the content after 10 seconds
                        setTimeout(function() {
                            $('#instance_resp').empty(); // Remove the content from the div
                        }, 10000); // 10000 milliseconds = 10 seconds                        
                        $('#no_instances').hide();
                        $('#btn_create_instance').hide();
//                        console.log(response.response.instance.instancename);
                               console.log(response.response.instance);

                            var htmlToAppend = '<div class="instance">' +
                                '<span class="instance-name">'+response.response.instance.instancename+'</span>' +
                                '<span class="bi bi-play-fill text-success control-icon start-icon" id="icon_start"></span>' +
                                '<span class="bi bi-stop-fill text-danger control-icon stop-icon" id="icon_stop"></span>' +
                                '<div class="yellow-box">'+response.response.instance.status+'</div>'+
                                '</div>';
                                $('#show_instance_status').append(htmlToAppend);

                                get_instance_status(response.response.instance.createdby);
                                setInterval(get_instance_status, 10000); // 10000 milliseconds = 10 seconds                    

                         }
                            else {
                                $('#instance_resp').html('Some thing wrong in API calling!');
                            }
            },

            error: function(xhr, status, error) {
                // Error occurred
                console.error('Error:', error);
            },

            complete: function() {
                // Hide loader when AJAX completes (whether success or error)
                $('#instance_loader').hide();
            }
        });
    });
});
</script>







