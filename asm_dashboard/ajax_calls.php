<?php
include 'db_code.php';
global $DB,$USER;

if (!$dbconn) {
    echo "Error connecting to database.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'get_areas' && isset($_POST['region_value'])) {        
        $region_value = $_POST['region_value'];

//        $get_area_query = "SELECT area FROM public.mdl_cmsu_svc_org WHERE region = '$selectedRegion'";
        $get_area_query = "SELECT area FROM public.mdl_cmsu_svc_org WHERE region = $1";

        $result_area = pg_query_params($dbconn, $get_area_query, array($region_value));

        $options = '<option value="">Select Area</option>';
        while ($row = pg_fetch_assoc($result_area)) {
            $options .= '<option value="' . $row['area'] . '">' . htmlspecialchars($row['area']) . '</option>';
        }
        echo $options;
    } 
    // Add more actions here for other requests
}

// GET LCT:


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_lct' && isset($_POST['area_val'])) {

    $selectedArea = pg_escape_string($dbconn, $_POST['area_val']);
    // Get the area manager's employee ID
    $sql = "SELECT *
            FROM public.mdl_cmsu_svc_org
            WHERE area = '$selectedArea'";
    $sql_result = pg_query($dbconn, $sql);
    if ($sql_result && pg_num_rows($sql_result) > 0) {
        $row = pg_fetch_assoc($sql_result);
        $area_manager_emp_id = $row['area_manager_emp_id'];
        // Fetch departments managed by the area manager
        $query = "SELECT DISTINCT department 
                  FROM public.mdl_cmsu_employees 
                  WHERE manager_id = '$area_manager_emp_id' AND employee_status='A'";

        $result = pg_query($dbconn, $query);

        // Generate options for the LCT dropdown
        $options = '<option value="">Select LCT</option>';
        while ($row = pg_fetch_assoc($result)) {
            $options .= '<option value="' . htmlspecialchars($row['department']) . '">' . htmlspecialchars($row['department']) . '</option>';
        }

        echo $options;
    } else {
        echo '<option value="">No LCTs found for the selected area</option>';
    }
} 



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_engineer' && isset($_POST['lct'])) {
    $selectedLCT = pg_escape_string($dbconn, $_POST['lct']);

    // Query to fetch engineers based on the selected LCT
    $query = "SELECT full_name, emp_id
              FROM mdl_cmsu_employees
              WHERE department = '$selectedLCT' AND employee_status='A'  ORDER BY full_name ASC";

    $result = pg_query($dbconn, $query);

    if ($result && pg_num_rows($result) > 0) {
        // Generate options for the Engineer dropdown
//        $options = '<option value="">Select Engineer</option>';
        $options .= '<option value="all">All</option>';
        $_SESSION['engineer'] = [];
        $_SESSION['engineer_id'] = [];

        while ($row = pg_fetch_assoc($result)) {
            $_SESSION['engineer'][] = $row['full_name'];
            $_SESSION['engineer_id'][] = $row['emp_id'];

            $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['full_name']) ? 'selected' : '';
            $options .= '<option value="' . htmlspecialchars($row['full_name']) . '"' . $selected . '>' . htmlspecialchars($row['full_name']) . '</option>';
        }        
        echo $options;
    } else {
        echo '<option value="">No engineers found</option>';
    }
}



// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_learning_path' && isset($_POST['systemsSelect'])) {

//     $systemsSelect = pg_escape_string($dbconn, $_POST['systemsSelect']); // Sanitize input

//     // Fetch system IDs based on system_general_name
//     $sql = "SELECT id FROM mdl_cmsu_systems WHERE system_general_name = $1";
//     $sql_result = pg_query_params($dbconn, $sql, [$systemsSelect]);

//     if (!$sql_result || pg_num_rows($sql_result) == 0) {
//         echo '<option value="">No Learning Paths Found</option>';
//         exit;
//     }

//     // Collect system IDs into an array
//     $system_ids = [];
//     while ($row = pg_fetch_assoc($sql_result)) {
//         $system_ids[] = $row['id'];
//     }

//     // Prepare the system_ids array for the query
//     $system_ids_placeholder = implode(',', array_map('intval', $system_ids)); // Ensure all IDs are integers
//     // Fetch learning paths based on the system IDs
//     $query = "SELECT lp.id, lp.name
//               FROM public.mdl_cmsu_system_learningpaths as s_lp
//               INNER JOIN public.mdl_iomad_learningpath as lp
//               ON s_lp.learningpath_id = lp.id
//               WHERE s_lp.system_id IN ($system_ids_placeholder)";
//     $result = pg_query($dbconn, $query);

//     // Populate capability dropdown
//     $options = '<option value="">Select Learning Path</option>';
//     while ($row = pg_fetch_assoc($result)) {
// //        $selected = ($_POST['capability_1'] == $row['name']) ? 'selected' : '';
//            $selected='';
//         $options .= '<option value="' . htmlspecialchars($row['name']) . '" ' . $selected . '>' . htmlspecialchars($row['name']) . '</option>';
//     }

//     echo $options;
// } 












session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectedModal']) && isset($_POST['action']) && $_POST['action'] === 'get_GF_learning_path') {
    $selectedModal = pg_escape_string($dbconn, $_POST['selectedModal']); // Sanitize input

    // Fetch system IDs based on system_general_name
    $sql = "SELECT id FROM mdl_cmsu_systems WHERE system_general_name = $1";
    $sql_result = pg_query_params($dbconn, $sql, [$selectedModal]);

    if (!$sql_result || pg_num_rows($sql_result) == 0) {
        echo '<option value="">No Learning Paths Found</option>';
        exit;
    }

    // Collect system IDs into an array
    $system_ids = [];
    while ($row = pg_fetch_assoc($sql_result)) {
        $system_ids[] = $row['id'];
    }

    // Prepare the system_ids array for the query
    $system_ids_placeholder = implode(',', array_map('intval', $system_ids)); // Ensure all IDs are integers

    // Add role clause if session has ddl_roles
    $clause_role = isset($_SESSION['ddl_roles']) && $_SESSION['ddl_roles'] !== '' 
                   ? "AND s_lp.role_id = '" . pg_escape_string($dbconn, $_SESSION['ddl_roles']) . "'" 
                   : '';

    // Fetch learning paths based on the system IDs and role
    $query = "SELECT lp.id, lp.name
              FROM public.mdl_cmsu_system_learningpaths AS s_lp
              INNER JOIN public.mdl_iomad_learningpath AS lp
              ON s_lp.gf_learning_path_id = lp.id
              WHERE s_lp.system_id IN ($system_ids_placeholder)
              $clause_role";
    $result = pg_query($dbconn, $query);

    if (!$result || pg_num_rows($result) == 0) {
        echo '<option value="">No Learning Paths Found</option>';
        exit;
    }

    // Populate learning paths dropdown
    $options = '<option value="">Select Learning Path</option>';
    while ($row = pg_fetch_assoc($result)) {
        $options .= '<option value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
    }

    echo $options;
} 


// Formal learning path start
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectedModal'])  && isset($_POST['action']) && $_POST['action'] === 'get_formal_learning_path') {
    $selectedModal = pg_escape_string($dbconn, $_POST['selectedModal']); // Sanitize input

    // Fetch system IDs based on system_general_name
    $sql = "SELECT id FROM mdl_cmsu_systems WHERE system_general_name = $1";
    $sql_result = pg_query_params($dbconn, $sql, [$selectedModal]);

    if (!$sql_result || pg_num_rows($sql_result) == 0) {
        echo '<option value="">No Learning Paths Found</option>';
        exit;
    }

    // Collect system IDs into an array
    $system_ids = [];
    while ($row = pg_fetch_assoc($sql_result)) {
        $system_ids[] = $row['id'];
    }

    // Prepare the system_ids array for the query
    $system_ids_placeholder = implode(',', array_map('intval', $system_ids)); // Ensure all IDs are integers

    // Add role clause if session has ddl_roles
    $clause_role = isset($_SESSION['ddl_roles']) && $_SESSION['ddl_roles'] !== '' 
                   ? "AND s_lp.role_id = '" . pg_escape_string($dbconn, $_SESSION['ddl_roles']) . "'" 
                   : '';

    // Fetch learning paths based on the system IDs and role
echo    $query = "SELECT lp.id, lp.name
              FROM public.mdl_cmsu_system_learningpaths AS s_lp
              INNER JOIN public.mdl_iomad_learningpath AS lp
              ON s_lp.learningpath_id = lp.id
              WHERE s_lp.system_id IN ($system_ids_placeholder)
              $clause_role";
    $result = pg_query($dbconn, $query);

    if (!$result || pg_num_rows($result) == 0) {
        echo '<option value="">No Learning Paths Found</option>';
        exit;
    }

    // Populate learning paths dropdown
    $options = '<option value="">Select Learning Path</option>';
    while ($row = pg_fetch_assoc($result)) {
        $options .= '<option value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
    }

    echo $options;
} 
?>

