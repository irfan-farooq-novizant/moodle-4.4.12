<div class="row">
<div class="col-md-10" ></div>
<div class="col-md-2">
    <button id="collapse-all" class="btn btn-primary">Collapse All</button>
    <button id="expand-all" class="btn btn-primary">Expand All</button>
    <!-- <button id="collapse-to-parents" class="btn btn-primary">Collapse to Parents</button> -->
</div>

</div>

<div  style="margin-top:30px;">
  <div class="row">
    <div class="col-md-3" style="border: 1px solid #ccc3c3; border-radius:1px;">
      <div style="padding-top:10px;">
      <form action="conditions.php" method="get">
        <button class="btn btn-info" type="submit" name="btn_submit" value="assigned">Assigned</button>
        <button class="btn btn-warning" type="submit" name="btn_submit" value="all"  style="color:white;">All</button>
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

  if($param_value=='all'){
  ?>   
 <ul id="tree1">          
          <?php
              // $comp_arr=[];
              $comp_str='';
              $learning_path_arr = array();
            $select_modality = $DB->get_records_sql("SELECT
            mdl_cmsu_modality.id,
            mdl_cmsu_modality.name
            FROM
            mdl_cmsu_modality
            INNER JOIN mdl_cmsu_installbase ON mdl_cmsu_modality.name = mdl_cmsu_installbase.modality");
            foreach ($select_modality as $select_modality_key) {

       ?>                    
      <li>
        <!-- <input style="width:20px; height:15px; background:white; border-color:#ccc3c3; border-radius:2px;" readonly>&ensp; -->
        <a href="#"><?php echo $select_modality_key->name; ?></a>
           <ul>              
              <?php 
              $get_systems = $DB->get_records_sql("             
              SELECT
              mdl_cmsu_systems.name,
              mdl_cmsu_systems.id,
              mdl_cmsu_employees.email
              FROM
              mdl_cmsu_installbase
              INNER JOIN mdl_cmsu_systems ON mdl_cmsu_installbase.system = mdl_cmsu_systems.name                                  
              INNER JOIN mdl_cmsu_employees ON
              mdl_cmsu_employees.emp_id = mdl_cmsu_installbase.primary_ce_id 
              OR mdl_cmsu_employees.emp_id = mdl_cmsu_installbase.secondary_ce_id 
              OR mdl_cmsu_employees.emp_id = mdl_cmsu_installbase.tertiary_ce_id
              INNER JOIN mdl_user ON mdl_user.email = mdl_cmsu_employees.email              
               where modality_id='$select_modality_key->id' AND mdl_user.id='$USER->id'");
//               print_r($get_systems);
               foreach ($get_systems as $get_systems_key) {
              ?>
              
          <li><input style="width:20px; height:15px; background:white; border-color:black; border-radius:2px;" readonly>&ensp; <?php echo $get_systems_key->name; ?>
              <ul id="tabs-nav">
              <?php                   
                  $get_learning_paths = $DB->get_records_sql("SELECT
                      mdl_iomad_learningpath.id,
                      mdl_cmsu_system_learningpaths.learningpath_id,
                      mdl_cmsu_system_learningpaths.system_id,
                      mdl_cmsu_system_learningpaths.order,
                      mdl_cmsu_system_learningpaths.active,
                      mdl_iomad_learningpath.name,
                      mdl_iomad_learningpath.company
                      FROM
                      mdl_iomad_learningpath
                      INNER JOIN mdl_cmsu_system_learningpaths ON mdl_iomad_learningpath.id = mdl_cmsu_system_learningpaths.learningpath_id
                      -- INNER JOIN mdl_iomad_learningpathuser ON mdl_iomad_learningpath.id=mdl_iomad_learningpathuser.pathid                      
                      WHERE mdl_cmsu_system_learningpaths.system_id='$get_systems_key->id' 
                      -- AND mdl_iomad_learningpathuser.userid='$USER->id'   
                      ORDER BY mdl_cmsu_system_learningpaths.order DESC ");                      
                  foreach ($get_learning_paths as $get_learning_paths_key) {
                  $learning_path_arr[] =$get_learning_paths_key->id;
//                  print_r($learning_path_arr);
                ?>          

              <li> <a  href="learningpath.php?param=<?php echo $param_value?>&learning_path_id=<?php echo $get_learning_paths_key->id?>"><input style="width:20px; height:15px; background:white; border-color:black; border-radius:2px; margin-left:3px;" readonly>&ensp;<?php echo $get_learning_paths_key->name; ?>
                    </a></li>
                   <?php

                  } ?>
              </ul>

            </li>
                <?php } ?>            
          </ul>
        </li>        
        <?php } ?>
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
mdl_cmsu_systems.name as system_name,
mdl_iomad_learningpath.id as learning_path_id,
mdl_iomad_learningpath.name as learning_path_name
FROM mdl_cmsu_modality
INNER JOIN mdl_cmsu_systems ON mdl_cmsu_modality.id = mdl_cmsu_systems.modality_id
INNER JOIN mdl_cmsu_system_learningpaths ON mdl_cmsu_systems.id= mdl_cmsu_system_learningpaths.system_id
INNER JOIN mdl_cmsu_user_learning_assigned ON mdl_cmsu_system_learningpaths.learningpath_id= mdl_cmsu_user_learning_assigned.learning_path_id
INNER JOIN mdl_iomad_learningpath ON mdl_cmsu_user_learning_assigned.learning_path_id=mdl_iomad_learningpath.id
WHERE mdl_cmsu_user_learning_assigned.user_id='$USER->id'";

$learning_paths = $DB->get_recordset_sql($query);

// echo "<pre>";
// print_r($learning_paths);
// echo "</pre>";

// Organize data into a tree structure
$tree = array();
foreach ($learning_paths as $path) {
$tree[$path->modality_name][$path->system_name][] = array(
    'learning_path_id' => $path->learning_path_id,
    'learning_path_name' => $path->learning_path_name
);

}

// Output HTML
?>

<ul id="tree1">          
  <?php
foreach ($tree as $modality => $systems) {
echo "<li>$modality<ul>";
foreach ($systems as $system => $learning_paths) {
    echo "<li><input style='width:20px; height:15px; background:white; border-color:black; border-radius:2px;' readonly>&ensp;$system
    <ul>";
    foreach ($learning_paths as $learning_path) {
      $learning_path_arr[] =$learning_path['learning_path_id'];

        echo "<li><a  href='learningpath.php?param=$param_value&learning_path_id=$learning_path[learning_path_id]'><input style='width:20px; height:15px; background:white; border-color:black; border-radius:2px; margin-left:3px;' readonly>&ensp;{$learning_path['learning_path_name']}</a></li>";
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


