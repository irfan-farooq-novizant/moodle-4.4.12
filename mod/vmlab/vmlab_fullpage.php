<?php

// Standard config file and local library.
require_once(__DIR__ . '/../../config.php');

// Setting up the page.
//$PAGE->set_context(context_system::instance());
//$PAGE->set_pagelayout('standard');
$PAGE->set_heading("VM Screen");
//$PAGE->set_url(new moodle_url('/local/demo/index.php'));

// Ouput the page header.
//echo $OUTPUT->header();

// Output your custom HTML.
// In the future, read about templates and renderers so you don't have to echo HTML like this.
?>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark nav_bar" id="nav_bar_screen2" style="background-color: #bfbfbf !important;">
  <div class="container-fluid">
    <!-- <a class="navbar-brand" href="javascript:void(0)">Logo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button> -->
    <div class="collapse navbar-collapse" id="mynavbar">
 <!-- <button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px; background:green; border-color:green;">Stop</button>
 <button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px; background:#f0ad4e; border-color:#f0ad4e;">Start</button> -->
 <!-- <a href="vmlab_fullpage.php" target="_blank"><button class="btn btn-danger" id="button_close" type="button" style="margin-left:10px; font-size:12px; background:#008196; border-color:#008196;">Open in new window</button></a>  -->
 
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

<div>
<iframe style="width: 100%; height:690px;" src="https://cmsurds.novizant.com/?viewmode=11&gotonode=8Aciz@Q9kXhV7iI8fA1TY0zPNcMCZnFi0SguTSC8Oy6OtAHzyCfdWscJA$5XH0Vu&hide=31" title="Iframe Example"></iframe>
</div>


<?php
// Output the page footer.
//echo $OUTPUT->footer();
