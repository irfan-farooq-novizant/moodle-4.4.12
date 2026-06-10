<div class="row">

<div class="col-md-8 col-lg-8 col-sm-4"></div>

<div class="col-md-2 col-lg-2 col-sm-4" style="width:110px;">
    <button id="collapse-all" class="btn btn-primary">Collapse All</button>
    </div>
<div class="col-md-2 col-lg-2 col-sm-4"  style="width:110px;">
    <button id="expand-all" class="btn btn-primary">Expand All</button>
    <!-- <button id="collapse-to-parents" class="btn btn-primary">Collapse to Parents</button> -->
</div>

</div>

<?php
$param = isset($_GET['param']) ? $_GET['param'] : 'assigned';
?>

<div  style="margin-top:30px;">
  <div class="row">
    <div class="col-md-3" style="border: 1px solid #ccc3c3; border-radius:1px;">
      <div style="padding-top:10px;">
      <form action="conditions.php" method="get">

      <button class="btn btn-warning <?php echo $param == 'assigned' ? 'active' : ''; ?>" type="submit" name="btn_submit" value="assigned">Assigned</button>
        <button class="btn btn-warning <?php echo $param == 'all' ? 'active' : ''; ?>" type="submit" name="btn_submit" value="all">All</button>

        <!-- <button class="btn btn-info" type="submit" name="btn_submit" value="assigned">Assigned</button>
        <button class="btn btn-warning" type="submit" name="btn_submit" value="all"  style="color:white;">All</button> -->
      </form>
      <!-- <?php   //if(isset($_GET['learning_path_id'])){ ?>
      <form action="learningpath.php?learning_path_id=<?php echo $learning_path_id;?>" method="POST">      
        <button class="btn btn-info" type="submit" name="btn_assigned">Assigned</button>
        <button class="btn btn-warning" type="submit" name="btn_all" style="color:white;">All</button>
      </form>
     <?php  //} else { ?>
      <form action="learningpath.php" method="POST">      
        <button class="btn btn-info" type="submit" name="btn_assigned">Assigned</button>
        <button class="btn btn-warning" type="submit" name="btn_all" style="color:white;">All</button>
      </form>
     <?php //} ?> -->

      </div> 
      <hr style="border-bottom: 1px solid #ccc3c3;">

<?php 
  $param_value = $_GET['param'];       

  if ($param_value == 'all') {
      ?>
      <ul id="tree1">
          <?php
          $learning_path_arr = array();
  
          // Combined query to get modalities, systems, and employee information
          $select_modality_system = $DB->get_records_sql("
              SELECT DISTINCT 
                  mdl_cmsu_modality.id AS modality_id,
                  mdl_cmsu_modality.name AS modality_name,
                  mdl_cmsu_systems.system_config_name,
                  mdl_cmsu_systems.id AS system_id,
                  mdl_cmsu_employees.email AS employee_email
              FROM 
                  mdl_cmsu_modality
              INNER JOIN 
                  mdl_cmsu_installbase 
                  ON mdl_cmsu_modality.name = mdl_cmsu_installbase.modality
              INNER JOIN 
                  mdl_cmsu_systems 
                  ON mdl_cmsu_installbase.system_config_name = mdl_cmsu_systems.system_config_name
              INNER JOIN 
                  mdl_cmsu_employees 
                  ON mdl_cmsu_employees.emp_id = mdl_cmsu_installbase.primary_ce_id 
                  OR mdl_cmsu_employees.emp_id = mdl_cmsu_installbase.secondary_ce_id 
                  OR mdl_cmsu_employees.emp_id = mdl_cmsu_installbase.tertiary_ce_id
              INNER JOIN 
                  mdl_user 
                  ON mdl_user.email = mdl_cmsu_employees.email
              WHERE 
                  mdl_user.id = :userid
          ", ['userid' => $USER->id]);
  
          foreach ($select_modality_system as $modality_system) {
              if ($modality_system->modality_name !== '') {
                  ?>
                  <li>
                      <a style="font-weight:bold;" href="#"><?php echo $modality_system->modality_name; ?></a>
                      <ul>
                          <?php
                          if ($modality_system->system_config_name !== '') {
                              ?>
                              <li>
                                  &ensp;<?php echo $modality_system->system_config_name; ?>
                                  <ul id="tabs-nav">
                                      <?php
                                      $get_learning_paths = $DB->get_records_sql("
                                          SELECT 
                                              mdl_iomad_learningpath.id,
                                              mdl_cmsu_system_learningpaths.learningpath_id,
                                              mdl_cmsu_system_learningpaths.system_id,
                                              mdl_cmsu_system_learningpaths.order,
                                              mdl_cmsu_system_learningpaths.active,
                                              mdl_iomad_learningpath.name,
                                              mdl_iomad_learningpath.company
                                          FROM 
                                              mdl_iomad_learningpath
                                          INNER JOIN 
                                              mdl_cmsu_system_learningpaths 
                                              ON mdl_iomad_learningpath.id = mdl_cmsu_system_learningpaths.learningpath_id
                                          WHERE 
                                              mdl_cmsu_system_learningpaths.system_id = :system_id
                                          ORDER BY 
                                              mdl_cmsu_system_learningpaths.order DESC
                                      ", ['system_id' => $modality_system->system_id]);
  
                                      foreach ($get_learning_paths as $learning_path) {
                                          if ($learning_path->id > 0) {
                                              $learning_path_arr[] = $learning_path->id;
                                          }
  
                                          if ($learning_path->name !== '') {
                                              ?>
                                              <li>
                                                  <a href="learningpath.php?param=<?php echo $param_value ?>&learning_path_id=<?php echo $learning_path->id ?>">
                                                      &ensp;<?php echo $learning_path->name; ?>
                                                  </a>
                                              </li>
                                              <?php
                                          } else {
                                              echo "No Learning path found!";
                                          }
                                      }
                                      ?>
                                  </ul>
                              </li>
                              <?php
                          } else {
                              echo "No Learning path found!";
                          }
                          ?>
                      </ul>
                  </li>
                  <?php
              } else {
                  echo "No Learning path found!";
                  exit;
              }
          }
          ?>
      </ul>
      <?php
  }

  



















     
     else {      
    //if(isset($_POST["btn_assigned"])){
    ?>
    
<?php
 $query = "
SELECT 
mdl_cmsu_modality.id AS modality_id,
mdl_cmsu_modality.name as modality_name,
mdl_cmsu_systems.id AS system_id,
mdl_cmsu_systems.system_config_name as system_name,
mdl_iomad_learningpath.id as learning_path_id,
mdl_iomad_learningpath.name as learning_path_name
FROM mdl_cmsu_modality
INNER JOIN mdl_cmsu_systems ON mdl_cmsu_modality.id = mdl_cmsu_systems.modality_id
INNER JOIN mdl_cmsu_system_learningpaths ON mdl_cmsu_systems.id= mdl_cmsu_system_learningpaths.system_id
INNER JOIN mdl_cmsu_user_learning_assigned ON mdl_cmsu_system_learningpaths.learningpath_id= mdl_cmsu_user_learning_assigned.learning_path_id
OR mdl_cmsu_system_learningpaths.gf_learning_path_id=mdl_cmsu_user_learning_assigned.learning_path_id

INNER JOIN mdl_iomad_learningpath ON mdl_cmsu_user_learning_assigned.learning_path_id=mdl_iomad_learningpath.id
WHERE mdl_cmsu_user_learning_assigned.user_id='$USER->id'";

// echo $query;
// exit;

$learning_paths = $DB->get_recordset_sql($query);

// echo "<pre>";
// print_r($learning_paths);
// echo "</pre>";

// Organize data into a tree structure
$tree = array();
foreach ($learning_paths as $path) {

  if($path->modality_name!==''){
$tree[$path->modality_name][$path->system_name][] = array(
    'learning_path_id' => $path->learning_path_id,
    'learning_path_name' => $path->learning_path_name
);
}
else {
  echo "Modality or System not found!";
  exit;
}
}

// Output HTML
?>

<ul id="tree1">          
  <?php
foreach ($tree as $modality => $systems) {

  if($modality!==''){

echo "<li><span style='font-weight:bold;'>$modality</span><ul>";
}
else {
  echo "No Learning path found!";
  exit;

}
foreach ($systems as $system => $learning_paths) {
    echo "<li> &ensp;$system
    <ul>";
    foreach ($learning_paths as $learning_path) {

      if($learning_path['learning_path_id']!==''){
        $learning_path_arr[] =$learning_path['learning_path_id'];
      }
      else {
        echo "No Learning path Id Found!";
        
      }

        echo "<li><a  href='learningpath.php?param=$param_value&learning_path_id=$learning_path[learning_path_id]'>
        
        &ensp;{$learning_path['learning_path_name']}</a></li>";
    }
    echo '</ul></li>';
}
echo '</ul></li>';
}
?>
</ul>

<?php    
 // }
 } ?>
</div>


