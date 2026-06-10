<style>

    .freeze-table {
        border-collapse: collapse;
        /* ensure scroll works */
    }

    .freeze-table th,
    .freeze-table thead th {
        position: sticky;
    }

    /* 🧊 Freeze first column */
    .freeze-table th:first-child,
    .freeze-table td:first-child {
        position: sticky;
        left: 0;
        background: #fff;
        /* keep background solid */
        z-index: 3;
    }
</style>

<?php
require_once(__DIR__ . '/../config.php');
require_login();

echo $OUTPUT->header();

include 'db_code.php';

global $DB, $USER;

if (!$dbconn) {
    echo "Error connecting to database.";
    exit;
}

?>
<style>
    #loader {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        padding: 1rem;
        border-radius: 5px;
        z-index: 99999;
    }
</style>

<?php

if (!$_POST['submit']) {
    $_POST['system_1'] = $_SESSION['system_1'];
}

$sql_assign = "SELECT * FROM public.mdl_cmsu_ce_learning_request";
$sql_assigned = pg_query($dbconn, $sql_assign);
$row_assign = pg_num_rows($sql_assigned);

if (isset($_POST['submit'])) {
    $_SESSION['region_1'] = $_POST['region_1'];
    $_SESSION['area_1'] = $_POST['area_1'];

    $_SESSION['lct_1'] = $_POST['lct_1'];
    $_SESSION['engineer_1'] = $_POST['engineer_1'];
    $_SESSION['modality_1'] = $_POST['modality_1'];
    $_SESSION['system_1'] = $_POST['system_1'];
    $_SESSION['ddl_roles'] = $_POST['ddl_roles'];
    $_SESSION['booked'] = $_POST['booked'];



    if (empty($_POST['system_1'])) {
        $_SESSION['system_1'] = '';
    }
    $_SESSION['capability_1'] = $_POST['capability_1'];

    if (isset($_POST['primary'])) {
        $_SESSION['primary'] = $_POST['primary'];
    } else {
        $_SESSION['primary'] = "";
    }
    if (isset($_POST['secondary'])) {
        $_SESSION['secondary'] = $_POST['secondary'];
    } else {
        $_SESSION['secondary'] = "";
    }
    if (isset($_POST['tertiary'])) {
        $_SESSION['tertiary'] = $_POST['tertiary'];
    } else {
        $_SESSION['tertiary'] = "";
    }

    //if(isset( $_SESSION['tertiary'])){$_SESSION['tertiary'] = $_POST['tertiary']; }else{ $_SESSION['tertiary'] = ""; }
    if (isset($_POST['ib'])) {
        $_SESSION['ib'] = $_POST['ib'];
    } else {
        $_SESSION['ib'] = "";
    }
    if (isset($_POST['booked'])) {
        $_SESSION['booked'] = $_POST['booked'];
    } else {
        $_SESSION['booked'] = "";
    }
    if (isset($_POST['cs'])) {
        $_SESSION['cs'] = $_POST['cs'];
    } else {
        $_SESSION['cs'] = "";
    }
    if (isset($_POST['ws'])) {
        $_SESSION['ws'] = $_POST['ws'];
    } else {
        $_SESSION['ws'] = "";
    }
    if (isset($_POST['tm'])) {
        $_SESSION['tm'] = $_POST['tm'];
    } else {
        $_SESSION['tm'] = "";
    }
}

if (isset($_POST['clear'])) {
    unset($_SESSION['region_1']);
    unset($_SESSION['area_1']);
    unset($_SESSION['lct_1']);
    unset($_SESSION['engineer_1']);
    unset($_SESSION['modality_1']);
    unset($_SESSION['system_1']);
    //added by inam start
    unset($_SESSION['ddl_roles']);
    //added by inam end
    unset($_SESSION['capability_1']);

    unset($_SESSION['primary']);
    unset($_SESSION['secondary']);
    unset($_SESSION['tertiary']);
    unset($_SESSION['ib']);
    unset($_SESSION['booked']);
    unset($_SESSION['cs']);
    unset($_SESSION['ws']);
    unset($_SESSION['tm']);
    unset($_SESSION['booked']);
}

?>

<!--<div align="right"><a href="#viewRequest"><input type="button" id="" onclick="showFormrequest();hideFormassignf();hideFormgrandf();" value="View Requests" <?php //if($row_assign){echo "";}else{echo "disabled";} 
                                                                                                                                                                ?>/></a></div><br/>-->
<a href="<?php echo $CFG->wwwroot ?>/local/learningprogress_ce/" target="_blank" style="margin-left: 78%;"><button
        class="btn btn-warning">CE Learning Progress Report</button></a>
<div align="right">

</div><br />

<div style="display:flex;">
    <div id="loader" style="display:none;">Loading...</div>
    <div style="border: 3px solid #ccc; padding: 10px; position: relative;width:50%;">
        <label style="position: absolute; top: -10px; background: #fff; padding: 0 10px;" for="region">Location</label>
        <form method="post" action="asm.php" id="updatemod" onsubmit="return validateCheckboxes()">
            <label for="region" style="margin-left:10px;margin-top:10px;">Region:</label>

            <?php
            $user_email = $USER->email;

            // Define the parameters for the first query (to get employee details)
            $params = [
                'email' => $user_email,
                // 'email' => 'abodla@gmail.com',
                'job_title' => 'Mgr Area Svc'
            ];

            // Create SQL for email comparison using sql_compare_text

            $sql = "SELECT * FROM {cmsu_employees} WHERE " . $DB->sql_compare_text('email') . " = :email AND job_title = :job_title";

            // Query the database to fetch the employee data
            $employee = $DB->get_record_sql($sql, $params);

            // echo "<pre>";
            // print_r($employee->department);
            // echo "</pre>";
            //exit;

            if ($employee) {
                $dept_clause = $employee->department;
                // Define the parameters for the second query (to get service organization details)
                $svc_org_params = [
                    'area_manager_emp_id' => $employee->manager_id
                ];

                // Query the database to fetch the service organization data
                $svc_org = $DB->get_record('cmsu_svc_org', $svc_org_params);

                if ($svc_org) {
                    // If a service organization record is found, output the region and area
                    $svc_org_regien_clause = $svc_org->region;
                    $svc_org_area_clause = $svc_org->area;
                    // Example output (you can use these variables as needed):
                    // echo "Region: " . $svc_org->region . "<br>";
                    // echo "Area: " . $svc_org->area . "<br>";

                } else {
                    // If no service organization record is found
                    //   echo "No matching service organization found.";
                }
            } else {
                // If no employee record is found
                //    echo "No matching employee found.";
            }





            // Get regions from mdl_cmsu_svc_org.region table
            $query = "SELECT DISTINCT region FROM public.mdl_cmsu_svc_org ORDER BY region";
            $result = pg_query($dbconn, $query);

            if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
                //  exit;

                // Populate region dropdown list
                echo '<select class="form-control" id="regionSelect" name="region_1" style="width:290px; margin-left:5%;" ';
                echo ' onchange="getAreas()" required>';
                echo '<option value="">Select Region</option>';
                while ($row = pg_fetch_assoc($result)) {

                    if ($svc_org_regien_clause !== '') {
                        $selected = ($svc_org_regien_clause == $row['region']) ? 'selected' : ''; // Check if the option should be selected
                    }

                    if (isset($_SESSION['region_1'])) {
                        $selected = ($_SESSION['region_1'] == $row['region']) ? 'selected' : ''; // Check if the option should be selected
                    }

                    echo '<option value="' . $row['region'] . '" ' . $selected . '>' . $row['region'] . '</option>';
                }
                echo '</select>'; //if(isset($_SESSION['region_1'])){echo '<br><b>Previous:</b> '.$_SESSION['region_1'].'';}
            }
            ?>
            <br />
            <label for="region" style="margin-left:8px;">Area:</label>
            <?php
            // Get areas from mdl_cmsu_svc_org.area table based on selected region

            if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
                //$selected = (!empty($_SESSION['area_1'])) ? 'selected' : '';

                echo '<select class="form-control" id="areaSelect"  name="area_1" style="width:290px; margin-left:8%; margin-top:3%;" onchange="getLCT()" required>';
                echo '<option value="">Select Area</option>';

                if (isset($_SESSION['region_1'])) {
                    $region_val = $_SESSION['region_1'];
                    $areas = "SELECT area FROM public.mdl_cmsu_svc_org WHERE region = '$region_val'";
                    $sql_result = pg_query($dbconn, $areas);
                    while ($row = pg_fetch_assoc($sql_result)) {
                        $selected = (isset($_SESSION['area_1']) && $_SESSION['area_1'] == $row['area']) ? 'selected' : '';
                        echo '<option value="' . $row['area'] . '" ' . $selected . '>' . $row['area'] . '</option>';
                    }
                }
                if ($svc_org_area_clause > 0) {
                    $selected = 'selected';
                    echo '<option value="' . $svc_org_area_clause . '" ' . $selected . '>' . $svc_org_area_clause . '</option>';
                }

                echo '</select>'; //if(isset($_SESSION['area_1'])){echo '<br><b>Previous:</b> '.$_SESSION['area_1'].'';}
            }

            //}
            ?>

            <br />
            <label for="lct" style="margin-left:8px;">LCT:</label>
            <?php

            //added by inam start
            // Assume $employee is already defined as in your previous scripts
            $job_title_like = 'Cust Eng%';
            // SQL query to get distinct departments where manager_id and job_title match the criteria

            if ($svc_org_area_clause > 0) {
                $query_area_man_id = "SELECT *
        FROM public.mdl_cmsu_svc_org
        WHERE area = '$svc_org_area_clause'";
                $sql_result = pg_query($dbconn, $query_area_man_id);
                $row = pg_fetch_assoc($sql_result);

                $sql = "SELECT DISTINCT(department)
        FROM {cmsu_employees}
        WHERE
        manager_id = :manager_id";

                $params = [
                    //    'manager_id' => $employee->emp_id,
                    'manager_id' => $row['area_manager_emp_id']
                ];
            } else {
                $sql = "SELECT DISTINCT(department)
        FROM {cmsu_employees}
        WHERE
        job_title LIKE :job_title";
                $params = [
                    //    'manager_id' => $employee->emp_id,
                    'job_title' => $job_title_like
                ];
            }
            // Execute the query and get the results

            $departments = $DB->get_records_sql($sql, $params);

            if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
                echo '<select class="form-control" id="lctSelect" name="lct_1" style="width:290px;     margin-left: 9%;margin-top: 3%;" onchange="getManagers()">
        <option value="">Select Lct</option>';
                if (isset($_SESSION['area_1'])) {
                    $selectedArea = pg_escape_string($dbconn, $_SESSION['area_1']); // Sanitize input

                    // Query to get the area manager's employee ID
                    $sql = "SELECT area_manager_emp_id FROM public.mdl_cmsu_svc_org WHERE area = $1";
                    $sql_result = pg_query_params($dbconn, $sql, [$selectedArea]);

                    if ($sql_result && pg_num_rows($sql_result) > 0) {
                        $row = pg_fetch_assoc($sql_result);
                        $area_manager_emp_id = $row['area_manager_emp_id'];

                        // Query to fetch LCTs
                        $query = "SELECT DISTINCT department FROM public.mdl_cmsu_employees WHERE manager_id = $1 AND employee_status='A'";
                        $result = pg_query_params($dbconn, $query, [$area_manager_emp_id]);

                        while ($row_q = pg_fetch_assoc($result)) {
                            $selected = (isset($_SESSION['lct_1']) && $_SESSION['lct_1'] == $row_q['department']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($row_q['department']) . '" ' . $selected . '>' . htmlspecialchars($row_q['department']) . '</option>';
                        }
                    }
                }

                if ($dept_clause > 0) {
                    $selected = 'selected';
                    echo '<option value="' . $dept_clause . '" ' . $selected . '>' . $dept_clause . '</option>';
                }
                echo '</select>';
            }
            //}
            //added by inam END
            ?>
            <br />
            <label for="region" style="margin-left:8px;">Engineer:</label>
            <?php
            // Get managers based on selected area
            if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
                //$selected = (!empty($_SESSION['engineer_1'])) ? 'selected' : '';

                echo '<select class="form-control" id="managerSelect" name="engineer_1" style="width:290px; margin-top: 3%;margin-left: 2%;">
        <option value="">Select Engineer</option>';
                if ($_SESSION['engineer_1'] == 'all') {
                    $selected = 'selected';
                }

                echo '<option value="all" ' . $selected . '>All</option>';

                if (isset($_SESSION['lct_1'])) {
                    $selectedLCT = pg_escape_string($dbconn, $_SESSION['lct_1']); // Sanitize input

                    // Query to fetch Engineers based on the LCT
                    $query = "SELECT full_name, emp_id 
                  FROM mdl_cmsu_employees 
                  WHERE department = $1 AND employee_status='A'";

                    $result = pg_query_params($dbconn, $query, [$selectedLCT]);

                    while ($row = pg_fetch_assoc($result)) {
                        if (filter_var($_SESSION['engineer_1'], FILTER_VALIDATE_INT)) {
                            $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['emp_id']) ? 'selected' : '';
                        } else {
                            $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['full_name']) ? 'selected' : '';
                        }
                        //            $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['emp_id']) ? 'selected' : '';

                        echo '<option value="' . htmlspecialchars($row['emp_id']) . '" ' . $selected . '>' . htmlspecialchars($row['full_name']) . '</option>';
                        //        }
                    }
                }

                if ($dept_clause !== '') {
                    // Query to fetch Engineers based on the LCT
                    $query = "SELECT full_name, emp_id 
                            FROM mdl_cmsu_employees 
                            WHERE department = '$dept_clause' AND employee_status='A'";
                    $result = pg_query($dbconn, $query);
                    while ($row = pg_fetch_assoc($result)) {
                        echo '<option value="' . htmlspecialchars($row['emp_id']) . '">' . htmlspecialchars($row['full_name']) . '</option>';
                    }
                }

                echo '</select>'; //if(isset($_SESSION['engineer_1'])){echo '<br><b>Previous:</b> '.$_SESSION['engineer_1'].'';}
            }

            ?>
    </div>
    <div style="border: 3px solid #ccc; padding: 10px; position: relative;width:50%;margin-left:10px;">
        <label style="position: absolute; top: -10px; background: #fff; padding: 0 10px;"
            for="region">Assignments</label>
        <label for="modal" style="margin-left:10px;margin-top:10px;">Modality:</label>
        <?php
        $query = "SELECT name FROM public.mdl_cmsu_modality ORDER BY id";
        $result = pg_query($dbconn, $query);
        // Populate Modality dropdown list
        if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
            echo '<select class="form-control" id="modalitySelect" name="modality_1" style="width:280px;margin-left: 7%;" ';
            if (isset($_SESSION['modality_1'])) {
                echo 'onclick="getSystems()"';
            }
            echo ' onchange="getSystems();" required>';
            echo '<option value="">Select Modality</option>';

            while ($row = pg_fetch_assoc($result)) {
                $selected = ($_SESSION['modality_1'] == $row['name']) ? 'selected' : '';
                echo '<option value="' . $row['name'] . '" ' . $selected . '>' . $row['name'] . '</option>';
            }
            echo '</select>'; //if(isset($_SESSION['modality_1'])){echo '<br><b>Previous:</b> '.$_SESSION['modality_1'].'';}
        }

        ?>
        <br />
        <label for="system" style="margin-left:10px;">System:</label>

        <?php
        // added by inam start
        if (isset($_POST['modal'])) {
            header('Content-Type: text/plain'); // Set content type to plain text
            $selectedModal = pg_escape_string($_POST['modal']); // Sanitize input
            $ddl_location = pg_escape_string($_POST['ddl_location']); // Sanitize input
            $checkbox_booked = pg_escape_string($_POST['checkbox_booked']);

            if ($checkbox_booked === 'true') {
                $query = "SELECT * from corpdata.fn_get_generic_ib_systems_by_territory_checked('$selectedModal', '$ddl_location')";
            } else {
                $query = "SELECT * from corpdata.fn_get_generic_ib_systems_by_territory('$selectedModal', '$ddl_location')";
            }

            $result = pg_query($dbconn, $query);
            if (!$result) {
                echo "ERROR: " . pg_last_error();
                exit;
            }

            // Prepare systems dropdown HTML
            $systemsHtml = '<option value="">Select Systems</option>';
            $_SESSION['systems2'] = array();

            while ($row = pg_fetch_assoc($result)) {
                $_SESSION['systems2'][] = $row['system_generic_name'];

                $systemsHtml .= '<option value="' . htmlspecialchars($row['system_generic_name'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['system_generic_name'], ENT_QUOTES, 'UTF-8') . '</option>';
            }

            // Fetch roles
            $query_roles = "SELECT * FROM mdl_cmsu_roles";
            $result_roles = pg_query($dbconn, $query_roles);
            if (!$result_roles) {
                echo "ERROR: " . pg_last_error();
                exit;
            }
            // Prepare roles dropdown HTML
            $rolesHtml = '<option value="">Select Role</option>';
            while ($row_roles = pg_fetch_assoc($result_roles)) {
                $rolesHtml .= '<option value="' . htmlspecialchars($row_roles['id'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row_roles['name'], ENT_QUOTES, 'UTF-8') . '</option>';
            }
            // Output response with custom delimiters
            $delimiter = '---DELIMITER---';
            echo "SYSTEMS_START" . $delimiter . $systemsHtml . $delimiter . "SYSTEMS_END" . $delimiter;
            echo "ROLES_START" . $delimiter . $rolesHtml . $delimiter . "ROLES_END";
        }

        // added by inam END
        ?>

        <?php
        //}        
        if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
            $booked_is_checked = isset($_POST['booked']) || isset($_GET['booked']);
            if ($booked_is_checked) {
                $query_systems = "SELECT * FROM corpdata.fn_get_generic_ib_systems_by_territory_checked('{$_SESSION['modality_1']}', '{$_SESSION['lct_1']}')";
            } else {
                $query_systems = "SELECT * FROM corpdata.fn_get_generic_ib_systems_by_territory('{$_SESSION['modality_1']}', '{$_SESSION['lct_1']}')";
            }
            $run_systems = pg_query($dbconn, $query_systems);

            echo '<select class="form-control" id="systemsSelect" name="system_1" style="width:280px;margin-top: 3%;margin-left: 9%;" onchange="getCapability()">
                <option value="">Select Systems</option>';
            while ($row_systems = pg_fetch_assoc($run_systems)) {
                $selected = '';
                if ($_SESSION['system_1'] == $row_systems['system_generic_name']) {
                    $selected = 'selected';
                }
                echo '<option value="' . $row_systems['system_generic_name'] . '" ' . $selected . '>' . $row_systems['system_generic_name'] . '</option>';
            }
            echo '</select>'; //if(!empty($_SESSION['system_1'])){echo '<br><b>Previous:</b> '.$_SESSION['system_1'].'';}
        }
        ?>

        </br>

        <label for="capa" style="margin-left:10px;">Select Role:</label>

        <?php
        // added by inam start
        if (!isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal']) && !isset($_POST['learnp']) && !isset($_POST['learnptwo'])) {
            $selected = (!empty($_SESSION['ddl_roles'])) ? 'selected' : '';


            $query_roles = "SELECT * FROM mdl_cmsu_roles";
            $run_roles = pg_query($dbconn, $query_roles);

            //$role_name = get_roles($_SESSION['ddl_roles']);

            echo '<select class="form-control" id="ddl_roles" name="ddl_roles" style="width:280px;margin-top: 3%;margin-left: 4%;"">
             <option value="">Select Role</option>';

            while ($row_roles = pg_fetch_assoc(result: $run_roles)) {
                $selected = '';
                if ($_SESSION['ddl_roles'] == $row_roles['id']) {
                    $selected = 'selected';
                }
                echo '<option value="' . $row_roles['id'] . '" ' . $selected . '>' . $row_roles['name'] . '</option>';
            }

            // $role_name = get_roles($_SESSION['ddl_roles']);
            // echo '<select class="form-control" id="ddl_roles" name="ddl_roles" style="width:280px;margin-top: 3%;margin-left: 4%;"">
            //  <option value="">Select Role</option>';
            // if (!empty($_SESSION['ddl_roles'])) {
            //     echo '<option value="' . $_SESSION['ddl_roles'] . '" ' . $selected . '>' . $role_name . '</option>';
            // }


            echo '</select>'; //if(!empty($_SESSION['system_1'])){echo '<br><b>Previous:</b> '.$_SESSION['system_1'].'';}
        }

        function get_roles($get_role)
        {
            global $DB;
            // Validate the $get_role parameter
            if (empty($get_role) || !is_numeric($get_role)) {
                // Return null or an appropriate response when the role ID is invalid
                return null;
            }

            // Moodle database query using $DB->get_record_sql()
            $query_role_selected = "SELECT name FROM {cmsu_roles} WHERE id = :id";

            // Execute the query using Moodle's database API
            $params = array('id' => $get_role);
            $role_record = $DB->get_record_sql($query_role_selected, $params);

            // Check if the role record was found, then return the 'name' field
            if ($role_record) {
                return $role_record->name;
            } else {
                return null; // Handle the case where no role is found
            }
        }
        // added by inam end
        ?>

        <div style="margin-left:20px;">
            <input type="checkbox" id="ib" name="ib" onclick="ib_checkbox(this)" <?php if (!empty($_SESSION['ib'])) {
                                                                                        echo 'checked';
                                                                                    } ?>>
            <label for="ib">IB</label>
            <br>
            <label>CE :</label>
            <input type="checkbox" id="primary" name="primary" <?php if (!empty($_SESSION['primary'])) {
                                                                    echo 'checked';
                                                                } ?>>
            <label for="primary">Primary</label>
            <input type="checkbox" id="secondary" name="secondary" <?php if (!empty($_SESSION['secondary'])) {
                                                                        echo 'checked';
                                                                    } ?>>
            <label for="secondary">Secondary</label>
            <input type="checkbox" id="tertiary" name="tertiary" <?php if (!empty($_SESSION['tertiary'])) {
                                                                        echo 'checked';
                                                                    } ?>>
            <label for="tertiary">Tertiary</label>
            <br>

            <label>Contract Type :</label>
            <input type="checkbox" id="cs" name="cs" <?php if (!empty($_SESSION['cs'])) {
                                                            echo 'checked';
                                                        } ?>>
            <label for="cs">CS</label><?php //echo $_POST['cs']; 
                                        ?>
            <input type="checkbox" id="ws" name="ws" <?php if (!empty($_SESSION['ws'])) {
                                                            echo 'checked';
                                                        } ?>>
            <label for="ws">WS</label>
            <input type="checkbox" id="tm" name="tm" <?php if (!empty($_SESSION['tm'])) {
                                                            echo 'checked';
                                                        } ?>>
            <label for="">TM</label>
            <br>

            <input type="checkbox" id="booked" name="booked" <?php if (!empty($_SESSION['booked'])) {
                                                                    echo 'checked';
                                                                } ?>>
            <label for="booked">Booked</label>
        </div>
    </div>
</div>
<br>

<div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-2">
        <input type="submit" name="submit" class="btn btn-primary" value="Search" /></form>
    </div>

    <div class="col-md-2" style="margin-right:40px;">
        <a href="#viewRequest"><input type="button" class="btn btn-info" id=""
                onclick="showFormrequest();hideFormassignf();hideFormgrandf();" value="View Requests" <?php if ($row_assign) {
                                                                                                            echo "";
                                                                                                        } else {
                                                                                                            echo "disabled";
                                                                                                        } ?> /></a>
    </div>

    <div class="col-md-2">
        <form method="post" action="asm.php">
            <input type="submit" name="clear" value="Clear Search" class="btn btn-danger" <?php if (isset($_SESSION['region_1'])) {
                                                                                                echo "";
                                                                                            } else {
                                                                                                echo "disabled";
                                                                                            } ?> />
        </form>
    </div>

    <div class="col-md-2"></div>

</div>
<?php



// Assuming the database connection is established and $dbconn is the connection variable
if (isset($_POST['submit_requests'])) {
    global $USER;

    $query = "SELECT *
          FROM public.mdl_cmsu_ce_learning_request ";
    $result = pg_query($dbconn, $query);
    //              if($result){
    while ($row = pg_fetch_assoc($result)) {
        $grand_fathered = '';
        if ($row['type'] == 'Request Grandfathering') {
            $grand_fathered = 'Yes';
        } else {
            $grand_fathered = 'No';
        }
        
        $get_system_gen_name = "SELECT * FROM public.mdl_cmsu_systems where system_general_name='$row[system]'";
        $get_system_gen_name_result = pg_query($dbconn, $get_system_gen_name);
        $get_system_gen_name_row = pg_fetch_assoc($get_system_gen_name_result);

        $user_id = get_mdl_user_id_by_emp_id($row['emp_id']);
        $user_details = get_mdl_user_id_by_user_details($row['emp_id']);

        $user_full_name = $user_details->firstname . " " . $user_details->lastname;
        $user_email = $user_details->email;

        $get_ce_learning = "SELECT * FROM mdl_cmsu_ce_learning WHERE system_general_name='$row[system]' AND ce_id='$row[emp_id]' AND skill_level='$row[role_id]' AND achievement_type='Standard'";

        $run_ce_learning = pg_query($dbconn, $get_ce_learning);

        $row_ce_learning = pg_fetch_assoc($run_ce_learning);

        if ($row_ce_learning['system_general_name'] > 0) {

            echo "<script>
                alert('This $row[system] System is already assigned for the $user_full_name Employee!');
                </script>";
        } else {
            //added by inam start  
            //                    if($user_id>0){
            // $get_course_for_ilc="SELECT 
            //                         lpc.course,lpc.path,lpc.groupid,cr.fullname, ilc.id
            //                         FROM mdl_iomad_learningpathcourse as lpc
            //                         INNER JOIN mdl_course AS cr ON lpc.course = cr.id
            //                         INNER JOIN  mdl_cmsu_il_courses AS ilc ON cr.fullname = ilc.name
            //                         WHERE lpc.path='$get_learning_path_id_row[id]'";

            //     $run_course_for_ilc = pg_query($dbconn, $get_course_for_ilc);
            //     while ($row_course_for_ilc = pg_fetch_assoc($run_course_for_ilc)){
            //         $course_name=$row_course_for_ilc['fullname'];
            //         $ilc_course_id=$row_course_for_ilc['id'];
            //         $currentDateTime = date('Y-m-d H:i:s');

            //         $insert_course_for_ilc= "INSERT INTO mdl_cmsu_il_courses_users                            
            //         (user_id, name, email, client_name, voucher_number, course, added_on, type, status, enroll, schedule_id,ilc_course_id) 
            //         VALUES 
            //         ('$user_id', '$user_full_name', '$user_email', 'CMSU', '0', '$course_name', '$currentDateTime', 'Employee', 'Pending', '', '0','$ilc_course_id')";
            //            $assign_db = pg_query($dbconn, $insert_course_for_ilc);                                                              
            //            if($assign_db){
            //             echo "Course Assigned into the ILC successfully!";
            //            }

            //         }
            //     }                        
            //     else {
            //             echo "<script>
            //             alert('The selected user does not exist in Manabi. Please have the user login to Manabi using Canon credentials so that users account is created.');
            //             </script>";
            //         }
            //                   added by inam end

            $assign = "INSERT INTO public.mdl_cmsu_ce_learning(ce_id, system_general_name, system_config_name, training_status,achievement_type, skill_level, grand_fathered, created_by,created_on,is_imported)
                VALUES ('$row[emp_id]','$row[system]','$get_system_gen_name_row[system_config_name]', 'Pending','Standard','$row[role_id]','$grand_fathered', '$USER->id','NOW()','false')";
            $assign_db = pg_query($dbconn, $assign);

            // if($assign_db){
            //      $query_learning_path_block = "INSERT INTO public.mdl_iomad_learningpathuser(pathid,userid) VALUES ('$get_learning_path_id_row[id]', '$user_id')";
            //      $run_learning_path_block = pg_query($dbconn, $query_learning_path_block);

            //         if ($run_learning_path_block) {

            //             // email sending start
            //                 require_once('email_client.php');

            //                  $to = $user_email;

            //                 $subject = 'Learning Path Assigned';
            //                 $body = "Dear $user_full_name,<br><br>";
            //                 $body .= "This is to remind you that the learning path <strong>$get_learning_path_id_row[name]</strong> has been assigned to you. ";
            //                 $body .= "Click this <a href='$CFG->wwwroot/my/celearning/learningpath.php'>Link</a> to proceed your learning path.<br><br>";
            //                 $body .= "<br>Best Regards,<br> Manabi Team";
            //                 $altBody = '';

            //                 if (sendEmail($to, $subject, $body, $altBody)) {
            //                     echo "Email successfully Sent!";                                    
            //                     // echo "<script>
            //                     // alert('Email Sent!.');
            //                     // </script>";
            //             } else {
            //                 echo "<script>
            //                 alert('Email is not sending to the Employee. Something wrong in the email client');
            //                 </script>";
            //              // email sending end
            //                 }
            //         }
            //     }

        }
    }


    $assign = "DELETE FROM public.mdl_cmsu_ce_learning_request";
    $assign_delete = pg_query($dbconn, $assign);
    if ($assign_delete) {

        $delete_count = pg_affected_rows($assign_delete);
        if ($delete_count == 1) {
            $message = "Request has been confirmed.";
        } else {
            $message = "All requests have been confirmed.";
        }

        unset($_SESSION['req']);
        // Request confirmed (singular) | All requests confirmed (plural)
        // echo "All Requests Have Been Applied Successfully";
        echo $message;
        echo "<script>
                    window.location.href = 'asm.php';
                </script>";
    }
}

//    }



















if (isset($_POST['submit_grandfathering'])) {

    $emp_name = $_POST['grandf_emp'];
    $emp_system = $_POST['grandf_system'];
    $ddl_roles = $_POST['ddl_roles'];
    $type = "Request Grandfathering";
    $emp_sys = str_replace(" ", "_", $emp_system);

    //   if(!isset($_POST['grandf_learningpath'])){
    //           $emp_learningpath = "";
    //   }else{
    //           $emp_learningpath = $_POST['grandf_learningpath'];
    //   }

    if (filter_var($emp_name, FILTER_VALIDATE_INT)) {
        $query = "SELECT emp_id FROM public.mdl_cmsu_employees WHERE emp_id = '$emp_name'";
    } else {
        $query = "SELECT emp_id FROM public.mdl_cmsu_employees WHERE full_name = '$emp_name'";
    }

    $result = pg_query($dbconn, $query);
    $row = pg_fetch_assoc($result);
    $emp_id = $row['emp_id'];
    $emp = $emp_id . '_' . $emp_sys;
    if ($type) {
        $_SESSION['req'][$emp] = "G";
    }
    if (filter_var($emp_id, FILTER_VALIDATE_INT)) {
        $query_2 = "SELECT *  FROM public.mdl_cmsu_ce_learning_request  WHERE emp_id = '$emp_id' AND system = '$emp_system'";
    }
    // else {
    //     $query_2 = "SELECT *  FROM public.mdl_cmsu_assigned_requests  WHERE full_name = '$emp_id' AND system = '$emp_system'";
    // }
    $result_2 = pg_query($dbconn, $query_2);

    $row_2 = pg_num_rows($result_2);

    if ($row_2 == 0) {

        $assign = "INSERT INTO public.mdl_cmsu_ce_learning_request(type, emp_id, system,role_id) VALUES ('$type', '$emp_id', '$emp_system','$ddl_roles')";

        $assign_db = pg_query($dbconn, $assign);

        if ($assign_db) {
            $_SESSION['system_' . $emp] = $emp_system;
            echo "<center>Request grandfathering added successfully</center>";
            echo "<script>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
                window.location.href = 'asm.php';
                </script>";
        }
    } else {
        $assign = "UPDATE public.mdl_cmsu_ce_learning_request
        SET type='$type', system='$emp_system', role_id='$ddl_roles'
        WHERE emp_id = '$emp_id' AND system = '$emp_system'";
        $assign_db = pg_query($dbconn, $assign);
        if ($assign_db) {
            $_SESSION['system_' . $emp] = $emp_system;
            echo "<center>Request grandfathering added successfully</center>";
            echo "<script>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
                window.location.href = 'asm.php';
                </script>";
        }
        //echo "A current request is pending for the user";
    }
}











if (isset($_POST['submit_assignformal'])) {
    $emp_name = $_POST['assignf_emp'];
    $emp_system = $_POST['assignf_system'];
    $ddl_roles = $_POST['ddl_roles'];

    $emp_sys = str_replace(" ", "_", $emp_system);
    //   if(!isset($_POST['assignf_learningpath'])){
    //           $emp_learningpath = "";
    //   }else{
    //           $emp_learningpath = $_POST['assignf_learningpath'];
    //   }
    $type = "Assign Formal Training";

    if (filter_var($emp_name, FILTER_VALIDATE_INT)) {
        $query = "SELECT emp_id FROM public.mdl_cmsu_employees WHERE emp_id = '$emp_name'";
    } else {
        $query = "SELECT emp_id FROM public.mdl_cmsu_employees WHERE full_name = '$emp_name'";
    }

    $result = pg_query($dbconn, $query);
    $row = pg_fetch_assoc($result);
    $emp_id = $row['emp_id'];
    $emp = $emp_id . '_' . $emp_sys;
    if ($type) {
        $_SESSION['req'][$emp] = "F";
    }
    $query_2 = "SELECT *
          FROM public.mdl_cmsu_ce_learning_request
          WHERE emp_id = '$emp_id' AND system = '$emp_system'";
    $result_2 = pg_query($dbconn, $query_2);
    $row_2 = pg_num_rows($result_2);

    if ($row_2 == 0) {
        $assign = "INSERT INTO public.mdl_cmsu_ce_learning_request(type, emp_id, system,role_id) VALUES ('$type', '$emp_id', '$emp_system', '$ddl_roles')";

        $assign_db = pg_query($dbconn, $assign);

        if ($assign_db) {
            $_SESSION['system_' . $emp] = $emp_system;

            echo "<center>Assign formal training added successfully</center>";
            echo "<script>
                window.location.href = 'asm.php';
                </script>";
        }
    } else {
        $assign = "UPDATE public.mdl_cmsu_ce_learning_request
        SET type='$type', system='$emp_system', role_id='$ddl_roles'
        WHERE emp_id = '$emp_id' AND system = '$emp_system'";
        $assign_db = pg_query($dbconn, $assign);
        if ($assign_db) {
            $_SESSION['system_' . $emp] = $emp_system;
            echo "<center>Assign formal training added successfully</center>";
            echo "<script>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
                window.location.href = 'asm.php';
                </script>";
        }
        //echo "A current request is pending for the user";
    }
}



if (isset($_POST['cancel_request'])) {
    $emp_id = $_POST['emp_cancel_id'];
    $emp_system = $_POST['emp_cancel_system'];
    $emp_sys = str_replace(" ", "_", $emp_system);
    $emp = $emp_id . '_' . $emp_sys;

    $assign = "DELETE FROM public.mdl_cmsu_ce_learning_request WHERE emp_id = '$emp_id' AND system = '$emp_system'";
    $assign_delete = pg_query($dbconn, $assign);
    if ($assign_delete) {
        unset($_SESSION['req'][$emp]);
        echo "<center>Request Deleted Successfully</center>";
        echo "<script>
                window.location.href = 'asm.php';
                </script>";
    }
}
?>

<br><br>
<div align="center">
    <div id="sid" style=""></div>
    <div id="viewRequest" style="display: none;margin-top:5px;">

        <label><b>Pending Requests</b></label>
        <br />
        <span style=""><b><a href="javascript:;" onclick="hideFormrequest();" style="text-decoration:none;">Close
                    Tab</a></b></span>

        <table border="1">
            <tr>

                <th>S.No</th>
                <th>Type</th>
                <th>Employee vs Employee ID</th>
                <th>System</th>
                <th>Role</th>
                <th>Cancel Request</th>

            </tr>

            <?php

            $sql = "SELECT type, emp_id,role_id, system
            FROM mdl_cmsu_ce_learning_request
            ORDER BY id";
            $sql_result = pg_query($dbconn, $sql);
            $i = 1;
            while ($row = pg_fetch_assoc($sql_result)) {
                $sql2 = "SELECT full_name FROM public.mdl_cmsu_employees WHERE emp_id = '$row[emp_id]'";
                $sql_result2 = pg_query($dbconn, $sql2);
                $row2 = pg_fetch_assoc($sql_result2);

                $role_name = get_roles($row['role_id']);

                echo "<tr>";
                echo "<td>" . $i++ . "</td>";
                echo "<td>" . $row['type'] . "</td>";
                echo "<td>" . $row['emp_id'] . " (" . $row2['full_name'] . ")</td>";
                echo "<td>" . $row['system'] . "</td>";
                echo "<td>" . $role_name . "</td>";
                echo "<td><form method='post' action='asm.php'><input type='hidden' name='emp_cancel_id' value='" . $row['emp_id'] . "' /><input type='hidden' name='emp_cancel_system' value='" . $row['system'] . "' /><button style='margin-left:20%; margin-top:5%;' type='submit' class='btn btn-danger' name='cancel_request'>Cancel</button></form></td>";
                echo "</tr>";
            }
            ?>

        </table>
        <br />
        <form method="post" action="asm.php">
            <input type="submit" name="submit_requests" class="btn btn-info" value="Apply Requests" />
        </form>
    </div>
</div>


<div align="center">
    <div id="grandf" style="display: none;margin-top:5px;">
        <span style=""><b><a href="javascript:;" onclick="hideFormgrandf();" style="text-decoration:none;">Close
                    Tab</a></b></span><br />
        <label><b>Request Grandfathering</b></label>


        <form method="post" action="asm.php">
            <div class="row">
                <!-- <div class="col-md-1"></div> -->

                <?php //echo $_SESSION['engineer_1'];
                ?>
                <div class="col-md-3">



                    <select name="grandf_emp" id="nameSelect" class="form-control" required>
                        <option value="">Select Engineer</option>

                        <?php

                        if (!isset($_POST['learnp']) && !isset($_POST['learnptwo']) && !isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal'])) {

                            echo '<option value="all">All</option>';
                            if (isset($_SESSION['lct_1'])) {
                                $selectedLCT = pg_escape_string($dbconn, $_SESSION['lct_1']); // Sanitize input

                                // Query to fetch Engineers based on the LCT
                                $query = "SELECT full_name, emp_id 
         FROM mdl_cmsu_employees 
         WHERE department = $1";
                                $result = pg_query_params($dbconn, $query, [$selectedLCT]);

                                while ($row = pg_fetch_assoc($result)) {

                                    if (filter_var($_SESSION['engineer_1'], FILTER_VALIDATE_INT)) {
                                        $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['emp_id']) ? 'selected' : '';
                                    } else {
                                        $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['full_name']) ? 'selected' : '';
                                    }

                                    echo '<option value="' . htmlspecialchars($row['emp_id']) . '" ' . $selected . '>' . htmlspecialchars($row['full_name']) . '</option>';
                                    //        }
                                }
                            }
                        }
                        ?>

                    </select>
                </div>
                <div class="col-md-3">
                    <select name="grandf_system" id="grandf_system" class="form-control">
                        <?php
                        if (!isset($_POST['learnp']) && !isset($_POST['learnptwo']) && !isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal'])) {
                            foreach ($_SESSION['systems2'] as $systems) {

                                echo '<option value="' . $systems . '">' . $systems . '</option>';
                            }
                        }

                        ?>

                    </select>
                </div>
                <!---=================ADDED BY INAM START====================--->
                <div class="col-md-2">
                    <select name="ddl_roles" id="ddl_roles" class="form-control">
                        <?php
                        if (!isset($_POST['learnp']) && !isset($_POST['learnptwo']) && !isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal'])) {
                            $sql_roles = "SELECT * from mdl_cmsu_roles";
                            $result_roles = pg_query($dbconn, $sql_roles);
                            while ($row_roles = pg_fetch_assoc($result_roles)) {
                                //  }

                                if ($_SESSION['ddl_roles'] == $row_roles['id']) {
                                    echo $selected = 'selected';
                                } else {
                                    $selected = '';
                                }
                                //    foreach ($_SESSION['ddl_roles'] as $ddl_roles) {
                                echo '<option value="' . $row_roles['id'] . '" ' . $selected . '>' . $row_roles['name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                <!---=================ADDED BY INAM END====================--->
                <!-- <div class="col-md-4">
            <select name="grandf_learningpath" class="form-control" id="grandf_learningpath" required></select>
        </div> -->
            </div>
            <div class="col-md-3 mt-4">
                <input type="submit" name="submit_grandfathering" class="btn btn-success"
                    value="Assign Grandfathering Request" />
            </div>

            <div class="col-md-1"></div>
        </form>
    </div>








    <div id="assignf" style="display: none;margin-top:5px;">
        <span style=""><b><a href="javascript:;" onclick="hideFormassignf();" style="text-decoration:none;">Close
                    Tab</a></b></span><br />
        <label><b>Assign Formal Training</b></label>
        <form method="post" action="asm.php" id="myForm">
            <div class="row">
                <!-- <div class="col-md-1"></div> -->

                <div class="col-md-3">

                    <select name="assignf_emp" id="nameSelect2" class="form-control" required>
                        <option value="">Select Engineer</option>

                        <?php
                        if (!isset($_POST['learnp']) && !isset($_POST['learnptwo']) && !isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal'])) {

                            echo '<option value="all">All</option>';
                            if (isset($_SESSION['lct_1'])) {
                                $selectedLCT = pg_escape_string($dbconn, $_SESSION['lct_1']);

                                // Query to fetch Engineers based on the LCT
                                $query = "SELECT full_name, emp_id 
         FROM mdl_cmsu_employees 
         WHERE department = $1";
                                $result = pg_query_params($dbconn, $query, [$selectedLCT]);
                                while ($row = pg_fetch_assoc($result)) {
                                    // if(isset($_POST['engineer_1']) && $_POST['engineer_1'] == $row['emp_id']){
                                    //     echo $row['emp_id'];
                                    //     $selected='selected';
                                    // }
                                    // elseif(isset($_POST['engineer_1']) && $_POST['engineer_1'] == $row['full_name']){
                                    //     $selected='selected';

                                    if (filter_var($_SESSION['engineer_1'], FILTER_VALIDATE_INT)) {
                                        $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['emp_id']) ? 'selected' : '';
                                    } else {
                                        $selected = (isset($_SESSION['engineer_1']) && $_SESSION['engineer_1'] == $row['full_name']) ? 'selected' : '';
                                    }

                                    echo '<option value="' . htmlspecialchars($row['emp_id']) . '" ' . $selected . '>' . htmlspecialchars($row['full_name']) . '</option>';
                                    //        }
                                }
                            }
                        }
                        ?>
                    </select>




                </div>

                <div class="col-md-3">
                    <select name="assignf_system" id="assignf_system" class="form-control">
                        <?php
                        if (!isset($_POST['learnp']) && !isset($_POST['learnptwo']) && !isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal'])) {
                            foreach ($_SESSION['systems2'] as $systems) {
                                echo '<option value="' . $systems . '">' . $systems . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <!---=================ADDED BY INAM START====================--->
                <div class="col-md-2">
                    <select name="ddl_roles" id="ddl_roles" class="form-control">
                        <?php
                        if (!isset($_POST['learnp']) && !isset($_POST['learnptwo']) && !isset($_POST['region']) && !isset($_POST['area']) && !isset($_POST['lct']) && !isset($_POST['modal']) && !isset($_POST['capal'])) {
                            $sql_roles = "SELECT * from mdl_cmsu_roles";
                            $result_roles = pg_query($dbconn, $sql_roles);


                            while ($row_roles = pg_fetch_assoc($result_roles)) {
                                //  }

                                if ($_SESSION['ddl_roles'] == $row_roles['id']) {
                                    echo $selected = 'selected';
                                } else {
                                    $selected = '';
                                }

                                //    foreach ($_SESSION['ddl_roles'] as $ddl_roles) {
                                echo '<option value="' . $row_roles['id'] . '" ' . $selected . '>' . $row_roles['name'] . '</option>';
                            }
                        }
                        ?>

                    </select>
                </div>

                <!---=================ADDED BY INAM END====================--->
                <!-- <div class="col-md-4">
<select name="assignf_learningpath" id="assignf_learningpath" class="form-control" required> -->

                <?php

                // if($_POST['learnp']){
                //          $selectedModal = $_POST['learnp'];
                //         $sql = "SELECT id
                //         FROM mdl_cmsu_systems
                //         WHERE system_general_name = '$selectedModal'";
                // $sql_result = pg_query($dbconn, $sql);

                // // Collect all system IDs in an array
                // $system_ids = [];
                // while ($row = pg_fetch_assoc($sql_result)) {
                //     $system_ids[] = $row['id'];
                // }

                // $system_ids_placeholder = implode(',', array_map('intval', $system_ids)); // Ensure all IDs are integers


                // if(isset($_SESSION['ddl_roles'])&& $_SESSION['ddl_roles'] > 0){
                //     $clause_role="AND s_lp.role_id='$_SESSION[ddl_roles]'";
                // }
                // else {
                //     $clause_role="";
                // }

                //      $query = "SELECT lp.id, lp.name
                //               FROM public.mdl_cmsu_system_learningpaths as s_lp
                //               INNER JOIN public.mdl_iomad_learningpath as lp
                //               ON s_lp.learningpath_id = lp.id
                // WHERE s_lp.system_id IN ($system_ids_placeholder)
                // $clause_role
                //               ";
                //     $result = pg_query($dbconn, $query);

                //         while ($row = pg_fetch_assoc($result)) {
                //         echo '<option value="'.$row['name'].'">'.$row['name'].'</option>';
                //     }
                // }

                ?>
                <!-- </select>
</div> -->
                <div class="col-md-1"></div>
            </div>
            <div class="col-md-4 mt-4">
                <input type="submit" name="submit_assignformal" value="Assign Formal Training Request"
                    class="btn btn-success" />
            </div>


        </form>
    </div>
</div>

<?php echo "<div id='show_user_details_table'></div>"; ?>

<div id="detailsSection" style="display:none;">
    <!-- The table generated by get_details.php will appear here -->
</div>

<div id="unassigned_detailsSection" style="display:none;">
    <!-- The table generated by get_details.php will appear here -->
</div>

<div class="no-overflow">
    <div class="table-responsive table-container">

        <?php
        if (isset($_SESSION['region_1'])) {
        ?>

            <table class="admintable generaltable table-sm freeze-table" id="users">
                <thead>

                <tbody>
                    <tr class="header c2" style="" scope="col">

                        <?php

                        if (isset($_POST['booked']) && $_POST['booked'] == 'on' && (!isset($_POST['ib']) || $_POST['ib'] != 'on')) {


                            echo "<td></td><td></td>";
                            if (!empty($_POST['system_1'])) {
                                $_SESSION['systems'] = $_POST['system_1'];
                                echo '<td>' . $_SESSION['systems'] . '</td>';
                            } else {
                                //                    echo '<td>LCT</td>';
                                if (isset($_SESSION['systems2'])) {
                                    foreach ($_SESSION['systems2'] as $systems) {
                                        echo '<td>' . $systems . '</td>';
                                    }
                                    //                echo '<td>Etc</td>';
                                } else {
                                    echo '<td>No System Selected</td>';
                                }
                            }
                        } else {

                            echo '<td style="position:sticky">Customer Engineer</td>';
                            echo '<td>LCT</td>';

                            if (!empty($_POST['system_1'])) {
                                $_SESSION['systems'] = $_POST['system_1'];
                                echo '<td>' . $_SESSION['systems'] . '</td>';
                            } else {
                                //                    echo '<td>LCT</td>';
                                if (isset($_SESSION['systems2'])) {
                                    foreach ($_SESSION['systems2'] as $systems) {
                                        echo '<td>' . $systems . '</td>';
                                    }
                                    //                echo '<td>Etc</td>';
                                } else {
                                    echo '<td>No System Selected</td>';
                                }
                            }

                        ?>
                    </tr>

                    <?php
                            global $CFG;
                            $service_cost_center_clause =   " AND( service_cost_center::TEXT LIKE '502%' OR service_cost_center::TEXT LIKE '503%' OR service_cost_center::TEXT LIKE '504%' 
            OR service_cost_center::TEXT LIKE '505%' OR service_cost_center::TEXT LIKE '506%' OR service_cost_center::TEXT LIKE '507%')";

                            if (isset($_SESSION['engineer_1'])) {

                                if ($_SESSION['engineer_1'] != 'all') {
                                    $engineer_post = $_SESSION['engineer_1'];
                                    if (filter_var($engineer_post, FILTER_VALIDATE_INT)) {
                                        $sql = "SELECT * FROM public.mdl_cmsu_employees WHERE  emp_id = '$engineer_post'";
                                    } else {
                                        $sql = "SELECT * FROM public.mdl_cmsu_employees WHERE  full_name = '$engineer_post'";
                                    }

                                    $sql_result = pg_query($dbconn, $sql);
                                } else {
                                    $sql = "SELECT * FROM public.mdl_cmsu_employees WHERE  department='$_SESSION[lct_1]' AND employee_status='A'";
                                    $sql_result = pg_query($dbconn, $sql);
                                }

                                if (isset($_SESSION['engineer_1']) && !empty($_SESSION['engineer_1'])) {

                                    //        print_r($sql_result);

                                    if (pg_num_rows($sql_result) < 1) {

                                        echo '<td class="cell c2" style="">No User Found</td>';
                                    } else {

                                        $sys_id = 1; // Initialize system id counter
                                        while ($row = pg_fetch_assoc($sql_result)) {

                                            echo '<tr id="' . $row['emp_id'] . '">
                                            <td class="cell c2"><strong>' . $row['full_name'] . '</strong></td>
                                            <td class="cell c2">' . $row['department'] . '</td>
                                            ';
                                            $eng = $row['emp_id'];
                                            //   print_r($row_2);
                                            if (!empty($_POST['system_1'])) {
                                                // start single system selected
                                                $_SESSION['systems'] = $_POST['system_1'];

                                                $system_general_name = $_SESSION['systems'];


                                                $skill_level = $_SESSION['ddl_roles'];
                                                $skill_level_clause = '';
                                                if ($skill_level > 0) {
                                                    $skill_level_clause = "AND ce_learning.skill_level='$skill_level'";
                                                }

                                                // Define the custom ordering for achievement_type                                          
                                                $order_by_clause = "ORDER BY
                                                                    CASE ce_learning.achievement_type
                                                                        WHEN 'Standard' THEN 1
                                                                        WHEN 'Provisional' THEN 2
                                                                        WHEN 'Legacy' THEN 3
                                                                        ELSE 4
                                                                    END,
                                                                    ce_learning.skill_level DESC";


                                                // $order_by_clause = "ORDER BY
                                                // ce_learning.skill_level DESC,
                                                // CASE ce_learning.achievement_type
                                                //     WHEN 'Standard' THEN 1
                                                //     WHEN 'Provisional' THEN 2
                                                //     WHEN 'Legacy' THEN 3
                                                //     ELSE 4
                                                // END";

                                                $sql2 = "SELECT * from mdl_cmsu_ce_learning AS ce_learning
                                                                INNER JOIN mdl_cmsu_installbase AS sys
                                                                ON (
                                                                    ce_learning.system_general_name = sys.system_general_name
                                                                    OR ce_learning.system_general_name = sys.system
                                                                )
                                                                WHERE ce_learning.ce_id='$eng' AND ce_learning.system_general_name='$system_general_name' $skill_level_clause
                                                                $order_by_clause";

                                                $sql_result2 = pg_query($dbconn, $sql2);
                                                $row2 = pg_fetch_assoc($sql_result2);

                                                $system_session_if = $_SESSION['systems'];
                                                $emp_sys = str_replace(" ", "_", $system_session_if);
                                                $en = $row['emp_id'] . '_' . $emp_sys;

                                                if (isset($_SESSION['req'][$en])) {
                                                    $assigned_req = $_SESSION['req'][$en];
                                                } else {

                                                    $assigned_req = ''; // Set a default value if req is not set for the engineer
                                                }

                                                if (!empty($_SESSION['primary'])) {
                                                    $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE primary_ce_id = '$row[emp_id]' AND (system_general_name = '$system_session_if' OR system='$system_session_if') $service_cost_center_clause";

                                                    $result_p = pg_query($dbconn, $query_p);

                                                    if ($result_p) {
                                                        $row_p = pg_fetch_assoc($result_p);
                                                        $total_primary_count = $row_p['primary_count'];
                                                    }
                                                }

                                                if (!empty($_SESSION['secondary'])) {
                                                    $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE secondary_ce_id = '$row[emp_id]' AND  (system_general_name = '$system_session_if' OR system='$system_session_if') $service_cost_center_clause";

                                                    $result_p = pg_query($dbconn, $query_p);
                                                    if ($result_p) {
                                                        $row_p = pg_fetch_assoc($result_p);
                                                        $total_secondary_count = $row_p['primary_count'];
                                                    }
                                                }

                                                if (!empty($_SESSION['tertiary'])) {
                                                    $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE tertiary_ce_id = '$row[emp_id]' AND (system_general_name = '$system_session_if' OR system='$system_session_if') $service_cost_center_clause";
                                                    $result_p = pg_query($dbconn, $query_p);

                                                    if ($result_p) {
                                                        $row_p = pg_fetch_assoc($result_p);
                                                        $total_tertiary_count = $row_p['primary_count'];
                                                    }
                                                }

                                                $total_primary_count = $total_primary_count + $total_secondary_count + $total_tertiary_count;




                                                //added by inam start
                                                // Initialize an array to hold each part of the condition
                                                $service_type_conditions = [];
                                                // Check if any CE type is selected
                                                if (!empty($_SESSION['primary']) || !empty($_SESSION['secondary']) || !empty($_SESSION['tertiary'])) {
                                                    // Check for combinations of CE and Contract Types
                                                    if (!empty($_SESSION['primary'])) {
                                                        if (!empty($_SESSION['cs'])) {
                                                            $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}' AND service_type = 'CS'";
                                                        }
                                                        if (!empty($_SESSION['ws'])) {
                                                            $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}' AND service_type = 'WS'";
                                                        }
                                                        if (!empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}' AND service_type = 'T&M'";
                                                        }

                                                        // If no contract type is selected, just use the primary CE condition
                                                        if (empty($_SESSION['cs']) && empty($_SESSION['ws']) && empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}'";
                                                        }
                                                    }

                                                    if (!empty($_SESSION['secondary'])) {
                                                        if (!empty($_SESSION['cs'])) {
                                                            $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}' AND service_type = 'CS'";
                                                        }

                                                        if (!empty($_SESSION['ws'])) {
                                                            $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}' AND service_type = 'WS'";
                                                        }

                                                        if (!empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}' AND service_type = 'T&M'";
                                                        }
                                                        // If no contract type is selected, just use the secondary CE condition
                                                        if (empty($_SESSION['cs']) && empty($_SESSION['ws']) && empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}'";
                                                        }
                                                    }

                                                    if (!empty($_SESSION['tertiary'])) {
                                                        if (!empty($_SESSION['cs'])) {
                                                            $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}' AND service_type = 'CS'";
                                                        }
                                                        if (!empty($_SESSION['ws'])) {
                                                            $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}' AND service_type = 'WS'";
                                                        }
                                                        if (!empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}' AND service_type = 'T&M'";
                                                        }
                                                        // If no contract type is selected, just use the tertiary CE condition
                                                        if (empty($_SESSION['cs']) && empty($_SESSION['ws']) && empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}'";
                                                        }
                                                    }
                                                } else {
                                                    // Only Contract Types are selected without any CE type
                                                    if (!empty($_SESSION['cs'])) {
                                                        $service_type_conditions[] = "service_type = 'CS'";
                                                    }
                                                    if (!empty($_SESSION['ws'])) {
                                                        $service_type_conditions[] = "service_type = 'WS'";
                                                    }
                                                    if (!empty($_SESSION['tm'])) {
                                                        $service_type_conditions[] = "service_type = 'T&M'";
                                                    }
                                                }

                                                // Combine all conditions with "OR" if multiple conditions are set
                                                $service_type_clause = "";
                                                if (!empty($service_type_conditions)) {
                                                    $service_type_clause = "AND (" . implode(" OR ", $service_type_conditions) . ")";
                                                }
                                                // Construct the final query
                                                //echo "<pre>";
                                                $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE (system_general_name = '$system_session_if' OR system='$system_session_if') $service_type_clause $service_cost_center_clause";
                                                //echo "</pre>";

                                                $result_p = pg_query($dbconn, $query_p);

                                                if ($result_p) {
                                                    $row_p = pg_fetch_assoc($result_p);
                                                    $total_primary_count = $row_p['primary_count'];
                                                }
                                                $query_sid = "SELECT * FROM public.mdl_cmsu_installbase WHERE (primary_ce_id = '$row[emp_id]' OR secondary_ce_id = '$row[emp_id]' OR tertiary_ce_id = '$row[emp_id]')   AND (system_general_name = '$system_session_if' OR system='$system_session_if') $service_cost_center_clause";

                                                $result_sid = pg_query($dbconn, $query_sid);

                                                if ($result_sid) {
                                                    $data_attributes = ''; // Initialize an empty string to store data attributes
                                                    $increment = 0;  // Initialize a variable for incrementing the data attribute index

                                                    while ($row_sid = pg_fetch_assoc($result_sid)) {
                                                        $sid = $row_sid['s_id'];
                                                        $sid1 = $row_sid['city'];
                                                        $sid2 = $row_sid['zip'];
                                                        $sid3 = $row_sid['system'];
                                                        $sid4 = $row_sid['added_on'];
                                                        $sid5 = $row_sid['install_party_name'];
                                                        $sid6 = $row_sid['modality'];
                                                        $sid7 = $row_sid['service_cost_center'];
                                                        $sid8 = $row_sid['updated_on'];
                                                        // Concatenate the data attributes for each record with an incremental index

                                                        $data_attributes .= ' data-id-' . $increment . '="' . $sid . '" data-city-' . $increment . '="' . $sid1 . '" data-zip-' . $increment . '="' . $sid2 . '" data-system-' . $increment . '="' . $system_session_else . '" data-start-' . $increment . '="' . $sid4 . '" data-end-' . $increment . '="' . $sid8 . '" data-modal-' . $increment . '="' . $sid6 . '" data-install-' . $increment . '="' . $sid5 . '" data-address-' . $increment . '="' . $sid7 . '"';

                                                        $increment++; // Increment the index for the next row
                                                    }
                                                }

                                                if (isset($_SESSION['system_' . $en]) && $_SESSION['system_' . $en] == $_SESSION['systems'] && isset($_SESSION['req'][$en])) {


                                                    echo '<td ';
                                                    if (($row2['training_status'] == 'In Progress' || $row2['training_status'] == 'Started')  && ($row2['system_general_name'] == $system_session_if || $row2['system'] == $system_session_if)) {
                                                        $color = "yellow";
                                                        echo '' . " " . 'style="background-color:#f3f30d;"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == '') {
                                                        $color = "green";
                                                        echo '' . " " . 'style="background-color:#90EE90;"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Standard') {
                                                        $color = " dark green";
                                                        echo '' . " " . 'style="background-color:#009933; color:white !important"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Provisional') {
                                                        $color = "light green";
                                                        echo '' . " " . 'style="background-color:#99ffcc;"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Legacy') {
                                                        $color = "light blue";
                                                        echo '' . " " . 'style="background-color:#66ccff;"';
                                                    } elseif ($row2['training_status'] == 'Pending') {
                                                        $color = "orange";
                                                        echo '' . " " . 'style="background-color:orange;"';
                                                    } elseif ($total_primary_count > 0 && $row2['training_status'] == NULL) {
                                                        $color = "brown";
                                                        echo '' . " " . 'style="background-color:#fbc8c8;"  ';
                                                    } elseif ($total_primary_count == 0) {
                                                        echo '' . " " . 'style="background-color:#00000;"';
                                                    }



                                                    //                                                exit;
                                                    echo ' class="clickable ' . $color . '" data-system="' . $system_session_if . '" id="sys"' . str_replace('-0', '', $data_attributes) . '>' . $total_primary_count . ' ' . $assigned_req . '</td>';
                                                } else {
                                                    //                      echo $data_attributes;
                                                    //echo $row2['emp_id'];
                                                    //exit;

                                                    echo '<td ';
                                                    if (($row2['training_status'] == 'In Progress' || $row2['training_status'] == 'Started') && ($row2['system_general_name'] == $system_session_if || $row2['system'] == $system_session_if)) {
                                                        $color = "yellow";
                                                        echo '' . " " . 'style="background-color:#f3f30d;"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == '') {
                                                        $color = "green";
                                                        echo '' . " " . 'style="background-color:#90EE90;"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Standard') {
                                                        $color = " dark green";
                                                        echo '' . " " . 'style="background-color:#009933;  color:white !important"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Provisional') {
                                                        $color = "light green";
                                                        echo '' . " " . 'style="background-color:#99ffcc;"';
                                                    } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Legacy') {
                                                        $color = "light blue";
                                                        echo '' . " " . 'style="background-color:#66ccff;"';
                                                    } elseif ($row2['training_status'] == 'Pending') {
                                                        $color = "orange";
                                                        echo '' . " " . 'style="background-color:orange;"';
                                                    } elseif ($total_primary_count > 0 && $row2['training_status'] == NULL) {
                                                        $color = "brown";
                                                        echo '' . " " . 'style="background-color:#fbc8c8;"  ';
                                                    } elseif ($total_primary_count == 0) {
                                                        echo '' . " " . 'style="background-color:#00000;"';
                                                    }




                                                    echo ' class="clickable ' . $color . '" data-system="' . $system_session_if . '" id="sys"' . str_replace('-0', '', $data_attributes) . '>' . $total_primary_count . '</td>';
                                                }
                                            } else { // ended single system selected condition
                                                $system_session_if = $_SESSION['systems2'];

                                                foreach ($system_session_if as $system_session_else) {

                                                    $system_general_name = $system_session_else;

                                                    $skill_level = $_SESSION['ddl_roles'];
                                                    $skill_level_clause = '';

                                                    if ($skill_level > 0) {
                                                        $skill_level_clause = "AND ce_learning.skill_level='$skill_level'";
                                                    }

                                                    // Define the custom ordering for achievement_type
                                                    $order_by_clause = "ORDER BY
                                                                            CASE ce_learning.achievement_type
                                                                                WHEN 'Standard' THEN 1
                                                                                WHEN 'Provisional' THEN 2
                                                                                WHEN 'Legacy' THEN 3
                                                                                ELSE 4
                                                                            END,
                                                                            ce_learning.skill_level DESC";

                                                    // $order_by_clause = "ORDER BY
                                                    // ce_learning.skill_level DESC,
                                                    // CASE ce_learning.achievement_type
                                                    //     WHEN 'Standard' THEN 1
                                                    //     WHEN 'Provisional' THEN 2
                                                    //     WHEN 'Legacy' THEN 3
                                                    //     ELSE 4
                                                    // END";                                                                            
                                                    $sql2 = "SELECT * from mdl_cmsu_ce_learning AS ce_learning
                                                                INNER JOIN mdl_cmsu_installbase AS sys
                                                                ON (
                                                                    ce_learning.system_general_name = sys.system_general_name
                                                                    OR ce_learning.system_general_name = sys.system
                                                                )
                                                                WHERE ce_learning.ce_id='$eng' AND ce_learning.system_general_name='$system_general_name' $skill_level_clause
                                                                $order_by_clause";

                                                    $sql_result2 = pg_query($dbconn, $sql2);
                                                    $row2 = pg_fetch_assoc($sql_result2);

                                                    $emp_sys = str_replace(" ", "_", $system_session_else);
                                                    $en = $row['emp_id'] . '_' . $emp_sys;

                                                    if (isset($_SESSION['req'][$en])) {
                                                        $assigned_req = $_SESSION['req'][$en];
                                                    } else {
                                                        $assigned_req = ''; // Set a default value if req is not set for the engineer
                                                    }

                                                    if (!empty($_SESSION['primary'])) {

                                                        $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE primary_ce_id = '$row[emp_id]' AND (system_general_name = '$system_session_else' OR system='$system_session_else')  $service_cost_center_clause";
                                                        $result_p = pg_query($dbconn, $query_p);
                                                        if ($result_p) {
                                                            $row_p = pg_fetch_assoc($result_p);
                                                            $total_primary_count = $row_p['primary_count'];
                                                        }
                                                    }

                                                    if (!empty($_SESSION['secondary'])) {
                                                        $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE secondary_ce_id = '$row[emp_id]' AND (system_general_name = '$system_session_else' OR system='$system_session_else') $service_cost_center_clause";
                                                        $result_p = pg_query($dbconn, $query_p);

                                                        if ($result_p) {
                                                            $row_p = pg_fetch_assoc($result_p);
                                                            $total_secondary_count = $row_p['primary_count'];
                                                        }
                                                    }

                                                    if (!empty($_SESSION['tertiary'])) {
                                                        $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE tertiary_ce_id = '$row[emp_id]' AND (system_general_name = '$system_session_else' OR system='$system_session_else') $service_cost_center_clause";
                                                        $result_p = pg_query($dbconn, $query_p);

                                                        if ($result_p) {
                                                            $row_p = pg_fetch_assoc($result_p);
                                                            $total_tertiary_count = $row_p['primary_count'];
                                                        }
                                                    }

                                                    $total_primary_count = $total_primary_count + $total_secondary_count + $total_tertiary_count;

                                                    // Initialize an array to hold each part of the condition
                                                    $service_type_conditions = [];

                                                    // Check if any CE type is selected
                                                    if (!empty($_SESSION['primary']) || !empty($_SESSION['secondary']) || !empty($_SESSION['tertiary'])) {
                                                        // Check for combinations of CE and Contract Types
                                                        if (!empty($_SESSION['primary'])) {
                                                            if (!empty($_SESSION['cs'])) {
                                                                $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}' AND service_type = 'CS'";
                                                            }
                                                            if (!empty($_SESSION['ws'])) {
                                                                $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}' AND service_type = 'WS'";
                                                            }
                                                            if (!empty($_SESSION['tm'])) {
                                                                $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}' AND service_type = 'T&M'";
                                                            }
                                                            // If no contract type is selected, just use the primary CE condition
                                                            if (empty($_SESSION['cs']) && empty($_SESSION['ws']) && empty($_SESSION['tm'])) {
                                                                $service_type_conditions[] = "primary_ce_id = '{$row['emp_id']}'";
                                                            }
                                                        }

                                                        if (!empty($_SESSION['secondary'])) {
                                                            if (!empty($_SESSION['cs'])) {
                                                                $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}' AND service_type = 'CS'";
                                                            }
                                                            if (!empty($_SESSION['ws'])) {
                                                                $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}' AND service_type = 'WS'";
                                                            }
                                                            if (!empty($_SESSION['tm'])) {
                                                                $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}' AND service_type = 'T&M'";
                                                            }
                                                            // If no contract type is selected, just use the secondary CE condition
                                                            if (empty($_SESSION['cs']) && empty($_SESSION['ws']) && empty($_SESSION['tm'])) {
                                                                $service_type_conditions[] = "secondary_ce_id = '{$row['emp_id']}'";
                                                            }
                                                        }

                                                        if (!empty($_SESSION['tertiary'])) {
                                                            if (!empty($_SESSION['cs'])) {
                                                                $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}' AND service_type = 'CS'";
                                                            }
                                                            if (!empty($_SESSION['ws'])) {
                                                                $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}' AND service_type = 'WS'";
                                                            }
                                                            if (!empty($_SESSION['tm'])) {
                                                                $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}' AND service_type = 'T&M'";
                                                            }
                                                            // If no contract type is selected, just use the tertiary CE condition
                                                            if (empty($_SESSION['cs']) && empty($_SESSION['ws']) && empty($_SESSION['tm'])) {
                                                                $service_type_conditions[] = "tertiary_ce_id = '{$row['emp_id']}'";
                                                            }
                                                        }
                                                    } else {
                                                        // Only Contract Types are selected without any CE type
                                                        if (!empty($_SESSION['cs'])) {
                                                            $service_type_conditions[] = "service_type = 'CS'";
                                                        }
                                                        if (!empty($_SESSION['ws'])) {
                                                            $service_type_conditions[] = "service_type = 'WS'";
                                                        }
                                                        if (!empty($_SESSION['tm'])) {
                                                            $service_type_conditions[] = "service_type = 'T&M'";
                                                        }
                                                    }

                                                    // Combine all conditions with "OR" if multiple conditions are set
                                                    $service_type_clause = "";
                                                    if (!empty($service_type_conditions)) {
                                                        $service_type_clause = "AND (" . implode(" OR ", $service_type_conditions) . ")";
                                                    }

                                                    // Construct the final query
                                                    //echo "<pre>";
                                                    $query_p = "SELECT COUNT(*) AS primary_count FROM public.mdl_cmsu_installbase WHERE (system_general_name = '$system_session_else' OR system='$system_session_else') $service_type_clause $service_cost_center_clause";
                                                    //echo "</pre>";

                                                    $result_p = pg_query($dbconn, $query_p);

                                                    if ($result_p) {
                                                        $row_p = pg_fetch_assoc($result_p);
                                                        $total_primary_count = $row_p['primary_count'];
                                                    }



                                                    $query_sid = "SELECT * FROM public.mdl_cmsu_installbase WHERE (primary_ce_id = '$row[emp_id]' OR secondary_ce_id = '$row[emp_id]' OR tertiary_ce_id = '$row[emp_id]')   AND (system_general_name = '$system_session_else' OR system='$system_session_else') $service_cost_center_clause";

                                                    $result_sid = pg_query($dbconn, $query_sid);

                                                    if ($result_sid) {
                                                        $data_attributes = ''; // Initialize an empty string to store data attributes
                                                        $increment = 0;  // Initialize a variable for incrementing the data attribute index

                                                        while ($row_sid = pg_fetch_assoc($result_sid)) {
                                                            $sid = $row_sid['s_id'];
                                                            $sid1 = $row_sid['city'];
                                                            $sid2 = $row_sid['zip'];
                                                            $sid3 = $row_sid['system'];
                                                            $sid4 = $row_sid['added_on'];
                                                            $sid5 = $row_sid['install_party_name'];
                                                            $sid6 = $row_sid['modality'];
                                                            $sid7 = $row_sid['service_cost_center'];
                                                            $sid8 = $row_sid['updated_on'];

                                                            // Concatenate the data attributes for each record with an incremental index
                                                            $data_attributes .= ' data-id-' . $increment . '="' . $sid . '" data-city-' . $increment . '="' . $sid1 . '" data-zip-' . $increment . '="' . $sid2 . '" data-system-' . $increment . '="' . $system_session_else . '" data-start-' . $increment . '="' . $sid4 . '" data-end-' . $increment . '="' . $sid8 . '" data-modal-' . $increment . '="' . $sid6 . '" data-install-' . $increment . '="' . $sid5 . '" data-address-' . $increment . '="' . $sid7 . '"';

                                                            $increment++; // Increment the index for the next row
                                                        }
                                                    }



                                                    if (isset($_SESSION['system_' . $en]) && $_SESSION['system_' . $en] == $system_session_else && isset($_SESSION['req'][$en])) {

                                                        echo '<td ';
                                                        if (($row2['training_status'] == 'In Progress' || $row2['training_status'] == 'Started')  && ($row2['system_general_name'] == $system_session_else || $row2['system'] == $system_session_else)) {
                                                            $color = "yellow";
                                                            echo '' . " " . 'style="background-color:#f3f30d;"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == '') {
                                                            $color = "green";
                                                            echo '' . " " . 'style="background-color:#90EE90;"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Standard') {
                                                            $color = " dark green";
                                                            echo '' . " " . 'style="background-color:#009933;  color:white !important"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Provisional') {
                                                            $color = "light green";
                                                            echo '' . " " . 'style="background-color:#99ffcc;"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Legacy') {
                                                            $color = "light blue";
                                                            echo '' . " " . 'style="background-color:#66ccff;"';
                                                        } elseif ($row2['training_status'] == 'Pending') {
                                                            $color = "orange";
                                                            echo '' . " " . 'style="background-color:orange;"';
                                                        } elseif ($total_primary_count > 0 && $row2['training_status'] == NULL) {
                                                            $color = "brown";
                                                            echo '' . " " . 'style="background-color:#fbc8c8;"  ';
                                                        } elseif ($total_primary_count == 0) {
                                                            echo '' . " " . 'style="background-color:#00000;"';
                                                        }

                                                        echo ' class="clickable ' . $color . '" data-system="' . $system_session_else . '" id="sys"' . str_replace('-0', '', $data_attributes) . '>' . $total_primary_count . ' ' . $assigned_req . '</td>';
                                                    } else {

                                                        echo '<td ';
                                                        if (($row2['training_status'] == 'In Progress' || $row2['training_status'] == 'Started') && ($row2['system_general_name'] == $system_session_else || $row2['system'] == $system_session_else)) {

                                                            $color = "yellow";
                                                            echo '' . " " . 'style="background-color:#f3f30d;"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == '') {
                                                            $color = "green";
                                                            echo '' . " " . 'style="background-color:#90EE90;"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Standard') {
                                                            $color = " dark green";
                                                            echo '' . " " . 'style="background-color:#009933;  color:white !important"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Provisional') {
                                                            $color = "light green";
                                                            echo '' . " " . 'style="background-color:#99ffcc;"';
                                                        } elseif ($row2['training_status'] == 'Completed' &&  $row2['achievement_type'] == 'Legacy') {
                                                            $color = "light blue";
                                                            echo '' . " " . 'style="background-color:#66ccff;"';
                                                        } elseif ($row2['training_status'] == 'Pending') {
                                                            $color = "orange";
                                                            echo '' . " " . 'style="background-color:orange;"';
                                                        } elseif ($total_primary_count > 0 && $row2['training_status'] == NULL) {
                                                            $color = "brown";
                                                            echo '' . " " . 'style="background-color:#fbc8c8;"  ';
                                                        } elseif ($total_primary_count == 0) {
                                                            echo '' . " " . 'style="background-color:#00000;"';
                                                        }



                                                        echo ' class="clickable ' . $color . '" data-system="' . $system_session_else . '" id="sys"' . str_replace('-0', '', $data_attributes) . '>' . $total_primary_count . '</td>';
                                                    }

                                                    $sys_id++; // Increment system id
                                                }


                                                echo '</tr>'; // updated by inam

                                            } // ended all systems selected condtions

                                        }
                                    }
                                } else {
                                    echo '<td class="cell c2" style="">No User Found</td>';
                                }
                            } else {
                                echo '<td>0</td>'; // Display default 0 value if manager_id is not set in session
                            }

                    ?>

                    <tr>
                        <td><strong>Unassigned</strong></td>
                        <?php
                            $service_type_conditions = [];

                            if (!empty($_SESSION['primary']) || !empty($_SESSION['secondary']) || !empty($_SESSION['tertiary'])) {

                                if (!empty($_SESSION['primary'])) {
                                    if (!empty($_SESSION['cs'])) {
                                        $service_type_conditions[] = "(coalesce(primary_ce_id, '0') = '0' AND service_type = 'CS')";
                                    }
                                    if (!empty($_SESSION['ws'])) {
                                        $service_type_conditions[] = "(coalesce(primary_ce_id, '0') = '0' AND service_type = 'WS')";
                                    }
                                    if (!empty($_SESSION['tm'])) {
                                        $service_type_conditions[] = "(coalesce(primary_ce_id, '0') = '0' AND service_type = 'T&M')";
                                    }
                                }

                                if (!empty($_SESSION['secondary'])) {
                                    if (!empty($_SESSION['cs'])) {
                                        $service_type_conditions[] = "(coalesce(secondary_ce_id, '0') = '0' AND service_type = 'CS')";
                                    }
                                    if (!empty($_SESSION['ws'])) {
                                        $service_type_conditions[] = "(coalesce(secondary_ce_id, '0') = '0' AND service_type = 'WS')";
                                    }
                                    if (!empty($_SESSION['tm'])) {
                                        $service_type_conditions[] = "(coalesce(secondary_ce_id, '0') = '0' AND service_type = 'T&M')";
                                    }
                                }

                                if (!empty($_SESSION['tertiary'])) {
                                    if (!empty($_SESSION['cs'])) {
                                        $service_type_conditions[] = "(coalesce(tertiary_ce_id, '0') = '0' AND service_type = 'CS')";
                                    }
                                    if (!empty($_SESSION['ws'])) {
                                        $service_type_conditions[] = "(coalesce(tertiary_ce_id, '0') = '0' AND service_type = 'WS')";
                                    }
                                    if (!empty($_SESSION['tm'])) {
                                        $service_type_conditions[] = "(coalesce(tertiary_ce_id, '0') = '0' AND service_type = 'T&M')";
                                    }
                                }
                            } else {
                                // Only Contract Types are selected without any CE type
                                if (!empty($_SESSION['cs'])) {
                                    $service_type_conditions[] = "service_type = 'CS'";
                                }
                                if (!empty($_SESSION['ws'])) {
                                    $service_type_conditions[] = "service_type = 'WS'";
                                }
                                if (!empty($_SESSION['tm'])) {
                                    $service_type_conditions[] = "service_type = 'T&M'";
                                }
                            }

                            // Construct the WHERE clause condition
                            $service_type_clause = "";
                            if (!empty($service_type_conditions)) {
                                $service_type_clause = "AND (" . implode(" OR ", $service_type_conditions) . ")";
                            }

                            if (!empty($_POST['system_1'])) {
                                $selected_modality = $_SESSION['modality_1'];
                                $selected_area = $_SESSION['area_1'];
                                $selected_lct_1 = $_SESSION['lct_1'];
                                $checkbox_tm = $_SESSION['tm'];
                                $checkbox_cs = $_SESSION['cs'];
                                $checkbox_ws = $_SESSION['ws'];
                                $lct_department = $_SESSION['lct_1'];

                                $_SESSION['systems'] = $_POST['system_1'];
                                $systems = $_SESSION['systems'];
                                echo '<td>' . $selected_lct_1 . '</td>';

                                $get_unassigned_count = "SELECT
        ib.system_general_name,ib.system,
        COUNT(ib.s_id) AS unassigned_count
        FROM public.mdl_cmsu_installbase AS ib
        LEFT JOIN mdl_cmsu_employees AS emp_primary 
        ON ib.primary_ce_id   = emp_primary.emp_id 
        LEFT JOIN mdl_cmsu_employees AS emp_secondary 
        ON ib.secondary_ce_id = emp_secondary.emp_id 
        LEFT JOIN mdl_cmsu_employees AS emp_tertiary 
        ON ib.tertiary_ce_id  = emp_tertiary.emp_id
        WHERE
            ib.modality = '$selected_modality'
        AND (
            emp_primary.department   = '$lct_department'
            OR emp_secondary.department = '$lct_department'
            OR emp_tertiary.department  = '$lct_department'
        )
        AND (
            ib.system_general_name = '$systems'
            OR ib.system             = '$systems'
        )
        AND (
            emp_primary.job_title NOT LIKE 'Cust Eng%'
            OR (
                emp_primary.job_title LIKE 'Cust Eng%'
            AND emp_primary.employee_status <> 'A'
            )
        )
        AND (
            ib.service_cost_center::TEXT LIKE '502%'
            OR ib.service_cost_center::TEXT LIKE '503%'
            OR ib.service_cost_center::TEXT LIKE '504%'
            OR ib.service_cost_center::TEXT LIKE '505%'
            OR ib.service_cost_center::TEXT LIKE '506%'
            OR ib.service_cost_center::TEXT LIKE '507%'
        )
        GROUP BY
        ib.system_general_name,
        ib.system

        UNION ALL

        SELECT
        ib.system_general_name,
        ib.system,
        COUNT(ib.s_id) AS unassigned_count
        FROM public.mdl_cmsu_installbase AS ib
        WHERE
            ib.modality = '$selected_modality'
        AND (
            ib.system_general_name = '$systems'
            OR ib.system             = '$systems'
        )
        AND (ib.primary_ce_id = 0  OR ib.primary_ce_id IS NULL)
        AND (
            ib.service_cost_center::TEXT LIKE '502%'
            OR ib.service_cost_center::TEXT LIKE '503%'
            OR ib.service_cost_center::TEXT LIKE '504%'
            OR ib.service_cost_center::TEXT LIKE '505%'
            OR ib.service_cost_center::TEXT LIKE '506%'
            OR ib.service_cost_center::TEXT LIKE '507%'
        )
        $service_type_clause
        GROUP BY
        ib.system_general_name,
        ib.system
        ORDER BY
        system_general_name";

                                $run_unassigned_count = pg_query($dbconn, $get_unassigned_count);

                                $unassigned_count = 0;
                                while ($row_unassigned_count = pg_fetch_assoc($run_unassigned_count)) {
                                    $unassigned_count += (int)$row_unassigned_count['unassigned_count'];
                                    $system_general_name = $row_unassigned_count['system_general_name'];
                                }
                                // $unassigned_count = $row_unassigned_count['unassigned_count'];  


                                if ($unassigned_count > 0) {
                                    echo "<td class='un_assigned'><a href='#' title='View Details' onclick='view_unassigned_fn(\"$systems\", \"$selected_area\", \"$selected_modality\", \"$selected_lct_1\", \"$checkbox_tm\", \"$checkbox_cs\", \"$checkbox_ws\", \"$lct_department\")'> $unassigned_count </a></td>";
                                } else {
                                    echo "<td>0</td>";
                                }
                                // } else {
                                //     echo "<td>0</td>";
                                // }


                            } else {
                                if (isset($_SESSION['systems2'])) {

                                    $selected_area = $_SESSION['area_1'];

                                    $selected_lct_1 = $_SESSION['lct_1'];
                                    $checkbox_tm = $_SESSION['tm'];
                                    $checkbox_cs = $_SESSION['cs'];
                                    $checkbox_ws = $_SESSION['ws'];
                                    $lct_department = $_SESSION['lct_1'];
                                    $selected_modality = $_SESSION['modality_1'];

                                    echo '<td>' . $selected_lct_1 . '</td>';
                                    foreach ($_SESSION['systems2'] as $systems) {

                                        $get_unassigned_count = "SELECT
                    ib.system_general_name,ib.system,
                    COUNT(ib.s_id) AS unassigned_count
                    FROM public.mdl_cmsu_installbase AS ib
                    LEFT JOIN mdl_cmsu_employees AS emp_primary 
                    ON ib.primary_ce_id   = emp_primary.emp_id 
                    LEFT JOIN mdl_cmsu_employees AS emp_secondary 
                    ON ib.secondary_ce_id = emp_secondary.emp_id 
                    LEFT JOIN mdl_cmsu_employees AS emp_tertiary 
                    ON ib.tertiary_ce_id  = emp_tertiary.emp_id
                    WHERE
                        ib.modality = '$selected_modality'
                    AND (
                        emp_primary.department   = '$lct_department'
                        OR emp_secondary.department = '$lct_department'
                        OR emp_tertiary.department  = '$lct_department'
                    )
                    AND (
                        ib.system_general_name = '$systems'
                        OR ib.system             = '$systems'
                    )
                    AND (
                        emp_primary.job_title NOT LIKE 'Cust Eng%'
                        OR (
                            emp_primary.job_title LIKE 'Cust Eng%'
                        AND emp_primary.employee_status <> 'A'
                        )
                    )
                    AND (
                        ib.service_cost_center::TEXT LIKE '502%'
                        OR ib.service_cost_center::TEXT LIKE '503%'
                        OR ib.service_cost_center::TEXT LIKE '504%'
                        OR ib.service_cost_center::TEXT LIKE '505%'
                        OR ib.service_cost_center::TEXT LIKE '506%'
                        OR ib.service_cost_center::TEXT LIKE '507%'
                    )
                    GROUP BY
                    ib.system_general_name,
                    ib.system

                    UNION ALL

                    SELECT
                    ib.system_general_name,
                    ib.system,
                    COUNT(ib.s_id) AS unassigned_count
                    FROM public.mdl_cmsu_installbase AS ib
                    WHERE
                        ib.modality = '$selected_modality'
                    AND (
                        ib.system_general_name = '$systems'
                        OR ib.system             = '$systems'
                    )

                    AND (ib.primary_ce_id = 0  OR ib.primary_ce_id IS NULL)
                    AND (
                        ib.service_cost_center::TEXT LIKE '502%'
                        OR ib.service_cost_center::TEXT LIKE '503%'
                        OR ib.service_cost_center::TEXT LIKE '504%'
                        OR ib.service_cost_center::TEXT LIKE '505%'
                        OR ib.service_cost_center::TEXT LIKE '506%'
                        OR ib.service_cost_center::TEXT LIKE '507%'
                    )
                    $service_type_clause
                    GROUP BY
                    ib.system_general_name,
                    ib.system
                    ORDER BY
                    system_general_name";

                                        // echo "<pre>";
                                        // echo $get_unassigned_count;
                                        // echo "</pre>";

                                        $run_unassigned_count = pg_query($dbconn, $get_unassigned_count);
                                        //        if ($run_unassigned_count && pg_num_rows($resurun_unassigned_countlt) > 0) {

                                        $unassigned_count = 0;
                                        while ($row_unassigned_count = pg_fetch_assoc($run_unassigned_count)) {
                                            $unassigned_count += (int)$row_unassigned_count['unassigned_count'];
                                        }

                                        if ($unassigned_count > 0) {
                                            echo "<td class='un_assigned'><a href='#' title='View Details' onclick='view_unassigned_fn(\"$systems\", \"$selected_area\", \"$selected_modality\", \"$selected_lct_1\", \"$checkbox_tm\", \"$checkbox_cs\", \"$checkbox_ws\", \"$lct_department\")'> $unassigned_count </a></td>";
                                        } else {
                                            echo "<td>0</td>";
                                        }
                                        // } else {
                                        //     echo "<td>0</td>";
                                        // }

                                    }
                                }
                            }
                            // system loop ended
                        ?>
                        <!--<td>0</td>-->
                    </tr>


                    <tr>
                        <td><strong>Unassigned-NO LCT</strong></td>

                        <?php
                            $service_type_conditions = [];

                            if (!empty($_SESSION['primary']) || !empty($_SESSION['secondary']) || !empty($_SESSION['tertiary'])) {

                                if (!empty($_SESSION['primary'])) {
                                    if (!empty($_SESSION['cs'])) {
                                        $service_type_conditions[] = "(coalesce(primary_ce_id, '0') = '0' AND service_type = 'CS')";
                                    }
                                    if (!empty($_SESSION['ws'])) {
                                        $service_type_conditions[] = "(coalesce(primary_ce_id, '0') = '0' AND service_type = 'WS')";
                                    }
                                    if (!empty($_SESSION['tm'])) {
                                        $service_type_conditions[] = "(coalesce(primary_ce_id, '0') = '0' AND service_type = 'T&M')";
                                    }
                                }

                                if (!empty($_SESSION['secondary'])) {
                                    if (!empty($_SESSION['cs'])) {
                                        $service_type_conditions[] = "(coalesce(secondary_ce_id, '0') = '0' AND service_type = 'CS')";
                                    }
                                    if (!empty($_SESSION['ws'])) {
                                        $service_type_conditions[] = "(coalesce(secondary_ce_id, '0') = '0' AND service_type = 'WS')";
                                    }
                                    if (!empty($_SESSION['tm'])) {
                                        $service_type_conditions[] = "(coalesce(secondary_ce_id, '0') = '0' AND service_type = 'T&M')";
                                    }
                                }

                                if (!empty($_SESSION['tertiary'])) {
                                    if (!empty($_SESSION['cs'])) {
                                        $service_type_conditions[] = "(coalesce(tertiary_ce_id, '0') = '0' AND service_type = 'CS')";
                                    }
                                    if (!empty($_SESSION['ws'])) {
                                        $service_type_conditions[] = "(coalesce(tertiary_ce_id, '0') = '0' AND service_type = 'WS')";
                                    }
                                    if (!empty($_SESSION['tm'])) {
                                        $service_type_conditions[] = "(coalesce(tertiary_ce_id, '0') = '0' AND service_type = 'T&M')";
                                    }
                                }
                            } else {
                                // Only Contract Types are selected without any CE type
                                if (!empty($_SESSION['cs'])) {
                                    $service_type_conditions[] = "service_type = 'CS'";
                                }
                                if (!empty($_SESSION['ws'])) {
                                    $service_type_conditions[] = "service_type = 'WS'";
                                }
                                if (!empty($_SESSION['tm'])) {
                                    $service_type_conditions[] = "service_type = 'T&M'";
                                }
                            }

                            // Construct the WHERE clause condition
                            $service_type_clause = "";
                            if (!empty($service_type_conditions)) {
                                $service_type_clause = "AND (" . implode(" OR ", $service_type_conditions) . ")";
                            }

                            if (!empty($_POST['system_1'])) {
                                $selected_modality = $_SESSION['modality_1'];
                                $selected_area = $_SESSION['area_1'];
                                $selected_lct_1 = $_SESSION['lct_1'];
                                $checkbox_tm = $_SESSION['tm'];
                                $checkbox_cs = $_SESSION['cs'];
                                $checkbox_ws = $_SESSION['ws'];
                                $lct_department = $_SESSION['lct_1'];

                                $_SESSION['systems'] = $_POST['system_1'];
                                $systems = $_SESSION['systems'];
                                echo '<td>' . $selected_area . '</td>';


                                $sql = "SELECT area_manager_emp_id FROM public.mdl_cmsu_svc_org WHERE area = $1";
                                $params = [$selected_area];
                                $result = pg_query_params($dbconn, $sql, $params);
                                $row = pg_fetch_assoc($result);
                                if ($row) {
                                    $area_manager_emp_id = $row['area_manager_emp_id'];
                                }

                                $get_unassigned_count_no_lct = "
                    select ib.system_general_name,ib.system, count (ib.s_id) AS unassigned_count_no_lct
                    from public.mdl_cmsu_installbase ib
                    LEFT JOIN mdl_cmsu_employees emp_primary ON ib.primary_ce_id = emp_primary.emp_id
                    LEFT JOIN mdl_cmsu_employees emp_secondary ON ib.secondary_ce_id = emp_secondary.emp_id
                    LEFT JOIN mdl_cmsu_employees emp_tertiary ON ib.tertiary_ce_id = emp_tertiary.emp_id

                    WHERE ((emp_primary.department is Null or  emp_primary.department = '' OR emp_primary.department!='$lct_department') 
                        and ( emp_secondary.department is  Null or  emp_secondary.department = '' OR emp_secondary.department!='$lct_department')
                        and ( emp_tertiary.department is  Null or  emp_tertiary.department = '' OR emp_tertiary.department!='$lct_department')
                        )

                          AND ( emp_primary.job_title NOT LIKE 'Cust Eng%'
                            OR ( emp_primary.job_title LIKE 'Cust Eng%' 
                                AND emp_primary.employee_status != 'A')
                            )

                    and ib.asm_id = '$area_manager_emp_id'
                    AND (ib.system_general_name='$systems' OR ib.system='$systems')
                    AND modality='$selected_modality'
                        AND (
                        ib.service_cost_center::TEXT LIKE '502%'
                        OR ib.service_cost_center::TEXT LIKE '503%'
                        OR ib.service_cost_center::TEXT LIKE '504%'
                        OR ib.service_cost_center::TEXT LIKE '505%'
                        OR ib.service_cost_center::TEXT LIKE '506%'
                        OR ib.service_cost_center::TEXT LIKE '507%'
                        )
                    group by ib.system_general_name,system

                        UNION ALL

                        SELECT
                        ib.system_general_name,
                        ib.system,
                        COUNT(ib.s_id) AS unassigned_count_no_lct
                        FROM public.mdl_cmsu_installbase AS ib
                        WHERE
                        ib.modality = '$selected_modality'
                        AND (
                        ib.system_general_name = '$systems'
                        OR ib.system             = '$systems'
                        )
                        AND (ib.primary_ce_id = 0  OR ib.primary_ce_id IS NULL)
                        AND (
                        ib.service_cost_center::TEXT LIKE '502%'
                        OR ib.service_cost_center::TEXT LIKE '503%'
                        OR ib.service_cost_center::TEXT LIKE '504%'
                        OR ib.service_cost_center::TEXT LIKE '505%'
                        OR ib.service_cost_center::TEXT LIKE '506%'
                        OR ib.service_cost_center::TEXT LIKE '507%'
                        )
                      $service_type_clause
                        GROUP BY
                        ib.system_general_name,
                        ib.system
                        ORDER BY
                        system_general_name";

                                $run_unassigned_count_no_lct = pg_query($dbconn, $get_unassigned_count_no_lct);
                                $unassigned_count_no_lct = 0;
                                while ($row_unassigned_count_no_lct = pg_fetch_assoc($run_unassigned_count_no_lct)) {
                                    $system_general_name = $row_unassigned_count_no_lct['system_general_name'];
                                    $unassigned_count_no_lct += (int)$row_unassigned_count_no_lct['unassigned_count_no_lct'];
                                }

                                if ($unassigned_count_no_lct > 0) {
                                    echo "<td class='un_assigned'><a href='#' title='View Details' onclick='view_unassigned_no_lct_fn(\"$systems\", \"$selected_area\", \"$selected_modality\", \"$selected_lct_1\", \"$checkbox_tm\", \"$checkbox_cs\", \"$checkbox_ws\", \"$lct_department\")'> $unassigned_count_no_lct </a></td>";
                                } else {
                                    echo "<td>0</td>";
                                }
                            } else {
                                if (isset($_SESSION['systems2'])) {
                                    $selected_area = $_SESSION['area_1'];
                                    $selected_lct_1 = $_SESSION['lct_1'];
                                    $checkbox_tm = $_SESSION['tm'];
                                    $checkbox_cs = $_SESSION['cs'];
                                    $checkbox_ws = $_SESSION['ws'];
                                    $lct_department = $_SESSION['lct_1'];
                                    $selected_modality = $_SESSION['modality_1'];
                                    echo '<td>' . $selected_area . '</td>';

                                    $sql = "SELECT area_manager_emp_id FROM public.mdl_cmsu_svc_org WHERE area = $1";
                                    $params = [$selected_area];
                                    $result = pg_query_params($dbconn, $sql, $params);
                                    $row = pg_fetch_assoc($result);
                                    if ($row) {
                                        $area_manager_emp_id = $row['area_manager_emp_id'];
                                    }
                                    foreach ($_SESSION['systems2'] as $systems) {

                                        $get_unassigned_count_no_lct = "
            select ib.system_general_name,ib.system, count (ib.s_id) AS unassigned_count_no_lct
            from public.mdl_cmsu_installbase ib
            LEFT JOIN mdl_cmsu_employees emp_primary ON ib.primary_ce_id = emp_primary.emp_id
            LEFT JOIN mdl_cmsu_employees emp_secondary ON ib.secondary_ce_id = emp_secondary.emp_id
            LEFT JOIN mdl_cmsu_employees emp_tertiary ON ib.tertiary_ce_id = emp_tertiary.emp_id

            WHERE ((emp_primary.department is Null or  emp_primary.department = '' OR emp_primary.department!='$lct_department') 
                and ( emp_secondary.department is  Null or  emp_secondary.department = '' OR emp_secondary.department!='$lct_department')
                and ( emp_tertiary.department is  Null or  emp_tertiary.department = '' OR emp_tertiary.department!='$lct_department')
                )

                  AND ( emp_primary.job_title NOT LIKE 'Cust Eng%'
                    OR ( emp_primary.job_title LIKE 'Cust Eng%' 
                        AND emp_primary.employee_status != 'A')
                    )

                    and ib.asm_id = '$area_manager_emp_id'
                    AND (ib.system_general_name='$systems' OR ib.system='$systems')
                    AND modality='$selected_modality'
                        
                    AND (
                        ib.service_cost_center::TEXT LIKE '502%'
                        OR ib.service_cost_center::TEXT LIKE '503%'
                        OR ib.service_cost_center::TEXT LIKE '504%'
                        OR ib.service_cost_center::TEXT LIKE '505%'
                        OR ib.service_cost_center::TEXT LIKE '506%'
                        OR ib.service_cost_center::TEXT LIKE '507%'
                    )

                    group by ib.system_general_name,system

                UNION ALL

                SELECT
                ib.system_general_name,
                ib.system,
                COUNT(ib.s_id) AS unassigned_count_no_lct
                FROM public.mdl_cmsu_installbase AS ib
                WHERE
                ib.modality = '$selected_modality'
                AND (
                ib.system_general_name = '$systems'
                OR ib.system             = '$systems'
                )
                AND (ib.primary_ce_id = 0  OR ib.primary_ce_id IS NULL)
                AND (
                ib.service_cost_center::TEXT LIKE '502%'
                OR ib.service_cost_center::TEXT LIKE '503%'
                OR ib.service_cost_center::TEXT LIKE '504%'
                OR ib.service_cost_center::TEXT LIKE '505%'
                OR ib.service_cost_center::TEXT LIKE '506%'
                OR ib.service_cost_center::TEXT LIKE '507%'
                )
                $service_type_clause

                GROUP BY
                ib.system_general_name,
                ib.system
                ORDER BY
                system_general_name";


                                        $run_unassigned_count_no_lct = pg_query($dbconn, $get_unassigned_count_no_lct);
                                        $unassigned_count_no_lct = 0;
                                        while ($row_unassigned_count_no_lct = pg_fetch_assoc($run_unassigned_count_no_lct)) {
                                            $system_general_name = $row_unassigned_count_no_lct['system_general_name'];
                                            $unassigned_count_no_lct += (int)$row_unassigned_count_no_lct['unassigned_count_no_lct'];

                                            //    echo "<br>".$unassigned_count_no_lct;
                                        }

                                        if ($unassigned_count_no_lct > 0) {
                                            echo "<td class='un_assigned'><a href='#' title='View Details' onclick='view_unassigned_no_lct_fn(\"$systems\", \"$selected_area\", \"$selected_modality\", \"$selected_lct_1\", \"$checkbox_tm\", \"$checkbox_cs\", \"$checkbox_ws\", \"$lct_department\",\"$area_manager_emp_id\" )'> $unassigned_count_no_lct </a></td>";
                                        } else {
                                            echo "<td>0</td>";
                                        }
                                    }
                                }
                            }
                            // system loop ended
                        ?>
                        <!--<td>0</td>-->
                    </tr>
                <?php
                        } // if booked is not selected only statment end...
                ?>

                <?php
                if (isset($_POST['booked']) && $_POST['booked'] == 'on') {
                ?>

                    <tr>
                        <td><strong>Booked Order(s)</strong></td>
                        <?php
                        if (!empty($_POST['system_1'])) {
                            $systems = $_SESSION['systems'] = $_POST['system_1'];
                            $area_1 = $_SESSION['area_1'] ?? '';
                            $selected_modality = $_SESSION['modality_1'];
                            //                    echo '<td></td><td></td>';
                            if (isset($_SESSION['booked']) && $_SESSION['booked'] == true) {
                                echo '<td>' . $area_1 . '</td>';

                                $sql_get_booked = "SELECT area,tbl_bill.modality, tbl_bill.system_generic_name, count(tbl_bill.pbom) AS total_count  
                                        FROM public.mdl_cmsu_svc_org AS tbl_area
                                        INNER JOIN mdl_cmsu_billtrack AS tbl_bill ON tbl_area.area_manager_emp_id = tbl_bill.asm
                                        where system_generic_name is not null and 
                                        area = '$area_1' and
                                         modality = '$selected_modality' and
                                         system_generic_name = '$systems'
                                        group by area,tbl_bill.modality, tbl_bill.system_generic_name";
                                $sql_run_booked = pg_query($dbconn, $sql_get_booked);
                                if (!$sql_run_booked) {
                                    echo "Error in query execution: " . pg_last_error($dbconn);
                                    exit;
                                }
                                $sql_row_booked = pg_fetch_assoc($sql_run_booked);
                                $total_count = $sql_row_booked['total_count'];
                                $system_generic_name = $sql_row_booked['system_generic_name'];

                                if ($total_count > 0) {
                                    echo "<td class='booked_order'><a href='#' title='View Details' onclick='view_details_fn(\"$system_generic_name\", \"$area_1\", \"$selected_modality\")'> $total_count </a></td>";
                                } else {
                                    echo "<td>0</td>";
                                }
                            } else {
                                // echo "Some thing wrong!";
                            }
                        } else {

                            if (isset($_SESSION['systems2'])) {
                                //        echo $_SESSION['systems2'];    
                                $area_1 = $_SESSION['area_1'] ?? '';
                                $selected_modality = $_SESSION['modality_1'];
                                if (isset($_SESSION['booked']) && $_SESSION['booked'] == true) {
                                    echo '<td>' . $area_1 . '</td>';
                                    foreach ($_SESSION['systems2'] as $systems) {

                                        $sql_get_booked = "
             SELECT area,tbl_bill.modality, tbl_bill.system_generic_name, count(tbl_bill.pbom) AS total_count  
                                        FROM public.mdl_cmsu_svc_org AS tbl_area
                                        INNER JOIN mdl_cmsu_billtrack AS tbl_bill ON tbl_area.area_manager_emp_id = tbl_bill.asm
                                        where system_generic_name is not null and 
                                        area = '$area_1' and
                                         modality = '$selected_modality' and
                                         system_generic_name = '$systems'
                                        group by area,tbl_bill.modality, tbl_bill.system_generic_name";

                                        // echo "<pre>";
                                        // echo $sql_get_booked;
                                        // echo "</pre>";

                                        $sql_run_booked = pg_query($dbconn, $sql_get_booked);

                                        if (!$sql_run_booked) {
                                            echo "Error in query execution: " . pg_last_error($dbconn);
                                            exit;
                                        }

                                        $sql_row_booked = pg_fetch_assoc($sql_run_booked);
                                        $total_count = $sql_row_booked['total_count'];
                                        $system_generic_name = $sql_row_booked['system_generic_name'];
                                        if ($total_count > 0) {
                                            echo "<td class='booked_order'><a href='#' title='View Details' onclick='view_details_fn(\"$system_generic_name\", \"$area_1\", \"$selected_modality\")'> $total_count </a></td>";
                                        } else {
                                            echo "<td>0</td>";
                                        }
                                    }
                                    // else {
                                    //     echo "Booked checkbox has not checked!";
                                    // }
                                }
                            } else {
                                echo '<td>0</td>';
                            }

                            //    echo '<td>0</td>';
                        }

                        ?>
                        <!--<td>0</td>-->

                    </tr>
                <?php } ?>
                <tr style="background-color:#f3f30d;">
                    <td style="text-align:right;"><b>Assigned Training in-progress Total</b></td>
                    <?php
                    if (!empty($_POST['system_1'])) {
                        $_SESSION['systems'] = $_POST['system_1'];
                        echo '<td></td><td class="yellow"></td>';
                    } else {

                        if (isset($_SESSION['systems2'])) {
                            foreach ($_SESSION['systems2'] as $systems) {
                                echo '<td class="yellow"></td>';
                            }
                        } else {
                            echo '<td>0</td>';
                        }

                        echo '<td>0</td>';
                    }
                    ?>
                    <!--<td>0</td>-->
                </tr>

                <tr style="background-color:#90EE90;">
                    <td style="text-align:right;"><b>Skilled Total</b></td>
                    <?php
                    if (!empty($_POST['system_1'])) {
                        $_SESSION['systems'] = $_POST['system_1'];
                        echo '<td></td><td class="green"></td>';
                    } else {

                        if (isset($_SESSION['systems2'])) {

                            foreach ($_SESSION['systems2'] as $systems) {
                                echo '<td class="green"></td>';
                            }
                        } else {
                            echo '<td>0</td>';
                        }

                        echo '<td>0</td>';
                    }
                    ?>
                    <!--<td>0</td>-->

                </tr>
                <tr style="background-color:#fbc8c8;">
                    <td style="text-align:right;"><b>No Training Total</b></td>
                    <?php
                    if (!empty($_POST['system_1'])) {
                        $_SESSION['systems'] = $_POST['system_1'];

                        echo '<td></td><td class="brown"></td>';
                    } else {

                        if (isset($_SESSION['systems2'])) {

                            foreach ($_SESSION['systems2'] as $systems) {
                                echo '<td class="brown"></td>';
                            }
                        } else {
                            echo '<td>0</td>';
                        }
                        echo '<td>0</td>';
                    }
                    ?>
                    <!--<td>0</td>-->
                </tr>

                <br />

                </tbody>
            </table>
        <?php
        } else {
            echo "<!--<center>No Search Selected Yet.</center>-->";
        }

        ?>

    </div>

    <br />
</div>

<script>
    // added by INAM start


    function getSystems() {
        var modality = document.getElementById('modalitySelect').value;
        var lctSelect = document.getElementById('lctSelect').value;

        if ($('#booked').is(':checked')) {
            checkbox_booked = 'true';
        } else {
            checkbox_booked = 'false';
        }

        var xhr = new XMLHttpRequest();
        var loader = document.getElementById('loader');

        loader.style.display = 'block';
        xhr.open('POST', 'asm.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = xhr.responseText;

                // Define delimiters
                var systemsStart = 'SYSTEMS_START---DELIMITER---';
                var systemsEnd = 'SYSTEMS_END---DELIMITER---';
                var rolesStart = 'ROLES_START---DELIMITER---';
                var rolesEnd = 'ROLES_END';
                // Extract systems HTML
                var systemsHtml = response.split(systemsStart)[1].split(systemsEnd)[0].trim();
                var systemsSelect = document.getElementById('systemsSelect');
                if (systemsSelect) {
                    systemsSelect.innerHTML = systemsHtml;
                }

                // Extract roles HTML
                var rolesHtml = response.split(rolesStart)[1].split(rolesEnd)[0].trim();
                var rolesSelect = document.getElementById('ddl_roles');
                if (rolesSelect) {
                    rolesSelect.innerHTML = rolesHtml;
                }

            } else {
                console.log('Request failed. Status: ' + xhr.status);
            }
            loader.style.display = 'none';
        };

        xhr.send('modal=' + encodeURIComponent(modality) + '&ddl_location=' + encodeURIComponent(lctSelect) +
            '&checkbox_booked=' + encodeURIComponent(checkbox_booked));

        //    xhr.send('modal=' + encodeURIComponent(modality));
    }
</script>
<?php
if (isset($_SESSION['engineer_id']) && !empty($_SESSION['engineer_id'])) {
    $data = array(); // Initialize an array to store data for each engineer

    foreach ($_SESSION['engineer_id'] as $engineer_id) {
        $sql = "SELECT * FROM public.mdl_cmsu_installbase WHERE emp_id = '$engineer_id'";
        $sql_result = pg_query($dbconn, $sql);

        if ($sql_result) {
            while ($row = pg_fetch_assoc($sql_result)) {
                // Store the data for each engineer in the $data array
                $data[$engineer_id][] = $row;
            }
        }
    }

    // Use $data array to access data for each engineer
    foreach ($data as $engineer_id => $engineer_data) {
        //echo 'Data for Engineer ID ' . $engineer_id . ':<br>';
        foreach ($engineer_data as $row) {
            // Output data for each engineer
            // You can customize this output based on your requirements
            //echo 'ID: ' . $row['id'] . '<br>';
        }
    }
} else {
    //echo 'No engineer IDs found in session.';
}

?>
<?php
// Assuming $dbconn is the database connection object

if (isset($_POST['trID'])) {
    $trID = $_POST['trID'];

    $sql = "SELECT * FROM public.mdl_cmsu_installbase WHERE emp_id = '$trID'";
    $sql_result = pg_query($dbconn, $sql);

    if ($sql_result) {
        $row = pg_fetch_assoc($sql_result);
        echo $row;
    } else {
        echo "Error executing SQL query.";
    }
} else {
    // echo "Missing trID parameter in the request.";
}

//added by inam start
function get_mdl_user_id_by_emp_id($emp_id)
{
    global $DB;
    // Query to join mdl_user and mdl_cmsu_employees tables on email and retrieve the mdl_user id
    $sql = "SELECT u.id
            FROM {user} u
            JOIN {cmsu_employees} e ON u.email = e.email
            WHERE e.emp_id = :emp_id";

    // Execute the query with the provided emp_id
    $result = $DB->get_record_sql($sql, array('emp_id' => $emp_id));
    // If a result is found, return the mdl_user id, otherwise return null
    return $result ? $result->id : null;
}

function get_mdl_user_id_by_user_details($emp_id)
{
    global $DB;

    // Query to join mdl_user and mdl_cmsu_employees tables on email and retrieve the mdl_user id
    $sql = "SELECT u.id,u.email,u.firstname,u.lastname
            FROM {user} u
            JOIN {cmsu_employees} e ON u.email = e.email
            WHERE e.emp_id = :emp_id";

    // Execute the query with the provided emp_id
    $result = $DB->get_record_sql($sql, array('emp_id' => $emp_id));
    // If a result is found, return the mdl_user id, otherwise return null
    return $result ? $result : null;
}

//added by inam end


echo $OUTPUT->footer();
?>

<script>
    document.querySelectorAll('.clickable').forEach(function(element) {
        element.addEventListener('click', function() {
            var system = element.getAttribute('data-system');

            //added by inam start
            $(document).on('click', '#closeTable', function(event) {
                event.preventDefault(); // Prevent default link action
                document.getElementById("show_user_details_table").innerHTML = '';
            });

            const rows = $('tr');
            rows.each(function() {
                $(this).on('click', function() {
                    document.getElementById("unassigned_detailsSection").innerHTML = '';
                    document.getElementById("detailsSection").innerHTML = '';

                    const rowId = this.id; // 'this' refers to the clicked row

                    var checkbox_tm = '<?php echo $_SESSION['tm']; ?>';
                    var checkbox_cs = '<?php echo $_SESSION['cs']; ?>';
                    var checkbox_ws = '<?php echo $_SESSION['ws']; ?>';

                    var checkbox_primary = '<?php echo $_SESSION['primary']; ?>';
                    var checkbox_secondary = '<?php echo $_SESSION['secondary']; ?>';
                    var checkbox_tertiary = '<?php echo $_SESSION['tertiary']; ?>';

                    $.ajax({
                        url: 'get_user_details.php', // Replace with your actual endpoint URL
                        type: 'POST', // Use POST method
                        dataType: 'json', // ← tell jQuery to parse JSON                                             

                        data: JSON.stringify({
                            get_user_id: rowId,
                            get_system_gen_name: system,
                            checkbox_tm: checkbox_tm,
                            checkbox_cs: checkbox_cs,
                            checkbox_ws: checkbox_ws,
                            checkbox_primary: checkbox_primary,
                            checkbox_secondary: checkbox_secondary,
                            checkbox_tertiary: checkbox_tertiary
                        }), // Send the rowId in the request body

                        success: function(data) {
                            response = data;
                            document.getElementById("show_user_details_table")
                                .innerHTML = '';

                            //                    if(response.table!=='' ){
                            if (typeof response.table !== 'undefined' &&
                                response.table !== '') {
                                document.getElementById(
                                        "show_user_details_table").innerHTML =
                                    '<a href="#" id="closeTable" style="margin-left:45%; font-weight:bold;">Close Tab</a>' +
                                    response.table;
                                //                    console.log(data); // Handle the returned data
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('Error with AJAX request:',
                                textStatus, errorThrown);
                        }
                    });
                });
            });
            //added by inam end


            var records = document.querySelectorAll("[data-system='" + system + "']");
            if (system.trim() !== '') {

                var popupTable = document.getElementById('sid');
                popupTable.innerHTML = tableContent;
            }
        });
    });


    document.addEventListener("DOMContentLoaded", function() {

        document.addEventListener("contextmenu", function(event) {
            event.preventDefault();
            const contextMenu = document.querySelector('.context-menu');
            if (contextMenu) {
                contextMenu.remove();
            }

            const target = event.target;
            if (target.tagName === 'TD' && target.id === 'sys' && parseInt(target.textContent) >= 1) {
                const contextMenu = document.createElement('div');
                contextMenu.classList.add('context-menu');
                contextMenu.innerHTML =
                    '<ul style="list-style: none;padding: 0;margin: 0;"><li><a href="#" id="view-sid" onclick="hideFormgrandf();hideFormassignf();showSidrequest();" style="text-decoration: none;">View SID</a></li><li><a href="#openGrandf" onclick="hideSidrequest();showFormgrandf();hideFormassignf();hideFormrequest();" style="text-decoration: none;">Request Grandfathering</a></li><li><a href="#openAssignf" onclick="hideSidrequest();showFormassignf();hideFormgrandf();hideFormrequest();" style="text-decoration: none;">Assign Formal Training</a></li></ul>';
                contextMenu.style.position = 'fixed';
                contextMenu.style.top = event.clientY + 'px';
                contextMenu.style.left = event.clientX + 'px';
                contextMenu.style.backgroundColor = 'white';
                contextMenu.style.border = '1px solid black';
                contextMenu.style.padding = '5px';
                contextMenu.style.zIndex = '1000';
                document.body.appendChild(contextMenu);

                document.getElementById('view-sid').addEventListener('click', function(event) {
                    event.preventDefault();
                    target.click();
                });

                var trID = target.parentElement.id;
                //alert('TR ID: ' +trID);


                document.addEventListener("click", function() {
                    contextMenu.remove();
                });

            } else if (target.tagName === 'TD' && target.id === 'sys' && parseInt(target.textContent) ==
                0) {
                const contextMenu = document.createElement('div');
                contextMenu.classList.add('context-menu');
                contextMenu.innerHTML =
                    '<ul style="list-style: none;padding: 0;margin: 0;"><li><a href="#openGrandf" onclick="hideSidrequest();showFormgrandf();hideFormassignf();hideFormrequest();" style="text-decoration: none;">Request Grandfathering</a></li><li><a href="#openAssignf" onclick="hideSidrequest();showFormassignf();hideFormgrandf();hideFormrequest();" style="text-decoration: none;">Assign Formal Training</a></li></ul>';
                contextMenu.style.position = 'fixed';
                contextMenu.style.top = event.clientY + 'px';
                contextMenu.style.left = event.clientX + 'px';
                contextMenu.style.backgroundColor = 'white';
                contextMenu.style.border = '1px solid black';
                contextMenu.style.padding = '5px';
                contextMenu.style.zIndex = '1000';
                document.body.appendChild(contextMenu);

                document.addEventListener("click", function() {
                    contextMenu.remove();
                });
            }
        });
    });
</script>

<script>
    function showFormgrandf() {
        document.getElementById('grandf').style.display = 'block';
    }

    function hideFormgrandf() {
        document.getElementById('grandf').style.display = 'none';
    }

    function showFormassignf() {
        document.getElementById('assignf').style.display = 'block';
    }

    function hideFormassignf() {
        document.getElementById('assignf').style.display = 'none';
    }

    function showFormrequest() {
        document.getElementById('viewRequest').style.display = 'block';
    }

    function hideFormrequest() {
        document.getElementById('viewRequest').style.display = 'none';
    }

    function hideSidrequest() {
        document.getElementById('sid').style.display = 'none';
    }

    function showSidrequest() {
        document.getElementById('sid').style.display = 'block';
    }
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="asm_main.js"></script>

<script>
    document.addEventListener('contextmenu', function(event) {
        var target = event.target;

        if (target.tagName === 'TD') {
            var name = target.closest('tr').querySelector('td').innerText.trim();
            var system = target.getAttribute('data-system'); // Get the actual value of data-system attribute

            // Set values to select elements
            var emp_id = target.closest('tr').id; // Get the id of the <tr>

            document.getElementById("nameSelect").value = emp_id;
            document.getElementById("nameSelect2").value = emp_id;

            document.getElementById("grandf_system").value = system;
            document.getElementById("assignf_system").value = system;

            //alert('Name selected: ' + name + '\nSystem selected: ' + system);
            // Perform any further actions here with the rowData array
        }

        event.preventDefault();
    });
</script>

<table id="users">
    <!-- your table markup -->
</table>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var table = document.getElementById('users');
        var rows = table.rows;
        if (rows.length < 2) return; // no data

        // 1) Figure out how many status columns:
        //    Assuming the first data row is representative:
        var firstDataCells = rows[1].cells;
        // If your status columns start at index 2:
        var statusColsCount = firstDataCells.length - 2;

        // 2) Initialize totals dynamically:
        var totals = {
            green: Array(statusColsCount).fill(0),
            brown: Array(statusColsCount).fill(0),
            yellow: Array(statusColsCount).fill(0),
            booked: Array(statusColsCount).fill(0)
        };

        // 3) Tally up
        for (var i = 1; i < rows.length - 3; i++) {
            var cells = rows[i].cells;
            for (var j = 2; j < cells.length; j++) {
                var idx = j - 2; // shift so idx ∈ [0..statusColsCount-1]
                var text = parseInt(cells[j].innerText, 10) || 0;

                if (cells[j].classList.contains('green') && text > 0) {
                    totals.green[idx]++;
                }
                if (cells[j].classList.contains('brown') && text > 0) {
                    totals.brown[idx]++;
                }
                if (cells[j].classList.contains('yellow') && text > 0) {
                    totals.yellow[idx]++;
                }
                if (cells[j].classList.contains('booked_order') && text > 0) {
                    totals.booked[idx]++;
                }
            }
        }

        // 4) Write results back into the footer rows:
        var assignedTotalRow = rows[rows.length - 3].cells;
        var skilledTotalRow = rows[rows.length - 2].cells;
        var noTrainingTotalRow = rows[rows.length - 1].cells;

        for (var k = 2; k < assignedTotalRow.length; k++) {
            var idx = k - 2;
            assignedTotalRow[k].innerText = totals.yellow[idx];
            skilledTotalRow[k].innerText = totals.green[idx];
            noTrainingTotalRow[k].innerText = totals.brown[idx];
            // if you need booked totals somewhere, use totals.booked[idx]
        }
    });
</script>