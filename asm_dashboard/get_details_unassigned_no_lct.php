<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect POST parameters
    $area = $_POST['area'] ?? '';
    $modality = $_POST['modality'] ?? '';
    $system_general_name = $_POST['system_general_name'] ?? '';
    $ddl_department = $_POST['ddl_department'] ?? '';
    $area_manager_emp_id = $_POST['area_manager_emp_id'] ?? '';
    
    $checkbox_tm = $_POST['checkbox_tm'] ?? '';
    $checkbox_cs = $_POST['checkbox_cs'] ?? '';
    $checkbox_ws = $_POST['checkbox_ws'] ?? '';
    $lct_department = $_POST['lct_department'] ?? '';
    $service_cost_center_clause = " AND( service_cost_center::TEXT LIKE '502%' OR service_cost_center::TEXT LIKE '503%' OR service_cost_center::TEXT LIKE '504%' 
    OR service_cost_center::TEXT LIKE '505%' OR service_cost_center::TEXT LIKE '506%' OR service_cost_center::TEXT LIKE '507%')";

    // Validate required inputs
    if (empty($area) || empty($modality) || empty($system_general_name)) {
        echo "Error: Missing parameters";
        exit;
    }

    include 'db_code.php';

    global $DB, $USER;
    
    if (!$dbconn) {
        echo "Error connecting to database.";
        exit;
    }

    // Base conditions
    $query = " 
    SELECT ib.s_id, 
           ib.service_cost_center, 
           ib.system_general_name, 
           ib.install_party_name, 
           ib.city,
           ib.state, 
           ib.modality, 
           ib.primary_ce_id, 
           ib.system

    FROM public.mdl_cmsu_installbase ib
    LEFT JOIN mdl_cmsu_employees emp_primary ON ib.primary_ce_id = emp_primary.emp_id
    LEFT JOIN mdl_cmsu_employees emp_secondary ON ib.secondary_ce_id = emp_secondary.emp_id
    LEFT JOIN mdl_cmsu_employees emp_tertiary ON ib.tertiary_ce_id = emp_tertiary.emp_id
    WHERE (
          (emp_primary.department IS NULL OR emp_primary.department = '' OR emp_primary.department <> $1) 
          AND (emp_secondary.department IS NULL OR emp_secondary.department = '' OR emp_secondary.department <> $1)
          AND (emp_tertiary.department IS NULL OR emp_tertiary.department = '' OR emp_tertiary.department <> $1)
          )

         AND ( emp_primary.job_title NOT LIKE 'Cust Eng%'
		  OR ( emp_primary.job_title LIKE 'Cust Eng%' 
			  AND emp_primary.employee_status != 'A')
		 )

      AND ib.asm_id = $2
      AND (ib.system_general_name = $3 OR ib.system = $3)
      AND ib.modality = $4

UNION ALL
Select ib.s_id, ib.service_cost_center, ib.system_general_name, ib.install_party_name, ib.city,ib.state, ib.modality, ib.primary_ce_id,ib.system
FROM public.mdl_cmsu_installbase AS ib
WHERE
ib.modality = $4
AND (
ib.system_general_name = '$system_general_name'
OR ib.system           = '$system_general_name'
)

AND (ib.primary_ce_id = 0  OR ib.primary_ce_id IS NULL)

AND (
ib.service_cost_center::TEXT LIKE '502%'
OR ib.service_cost_center::TEXT LIKE '503%'
OR ib.service_cost_center::TEXT LIKE '504%'
OR ib.service_cost_center::TEXT LIKE '505%'
OR ib.service_cost_center::TEXT LIKE '506%'
OR ib.service_cost_center::TEXT LIKE '507%'
)";

    // Base parameters - note the ordering must match your placeholders
    $params = [$ddl_department, $area_manager_emp_id, $system_general_name, $modality];

    // For dynamic conditions, set the correct starting index (count($params) + 1)
    $paramIndex = count($params) + 1; // This will be 5.
    $service_conditions = [];

    if (!empty($checkbox_tm)) {
        $service_conditions[] = "ib.service_type = $" . $paramIndex++;
        $params[] = "T&M";
    }
    if (!empty($checkbox_cs)) {
        $service_conditions[] = "ib.service_type = $" . $paramIndex++;
        $params[] = "CS";
    }
    if (!empty($checkbox_ws)) {
        $service_conditions[] = "ib.service_type = $" . $paramIndex++;
        $params[] = "WS";
    }
    // Add OR conditions for service_type
    if (!empty($service_conditions)) {
        $query .= " AND (" . implode(" OR ", $service_conditions) . ")";
    }
    
//    echo $query;
    
    // Execute the query
    $result = pg_query_params($dbconn, $query, $params);

    if (!$result) {
        echo "Query failed: " . pg_last_error($dbconn);
        pg_close($dbconn);
        exit;
    }

    // Generate HTML table
    // echo "<style>
    //     th, td { padding: 8px 20px; text-align: center; border: 1px solid #ddd; }
    //     table { width: 100%; border-collapse: collapse; }
    //     th { background-color: #f2f2f2; }
    // </style>";
    
    $table = "<a href='#' id='closeTable_details_unassigned' style='margin-left:45%; font-weight:bold;'>Close Tab</a>
    <span style='font-size:16px; margin-left:-610px; font-weight:bold;'>Customer Engineer: Unassigned-NO LCT</span><table border='1' style='border-collapse: collapse; width: 100%; text-align: left;'>
        <thead>
            <tr>
                <th>SID</th>
                <th>Service Cost Center</th>
                <th>Install Party Name</th>
                <th>City</th>
                <th>State</th>
                <th>Modality</th>
                <th>System General Name</th>
            </tr>
        </thead>
        <tbody>";

    while ($row = pg_fetch_assoc($result)) {
        $sgn = $row['system_general_name'] ?? null;  // shorthand for isset+null
        if (!empty($sgn)) {
            $displaySystem = $sgn;
        } else {
            // fallback to the system field
            $displaySystem = $row['system'];
                  }

        // $displaySystem = !empty(trim($row['system_general_name']))
        // ? $row['system_general_name']
        // : $row['system'];
        
        $table .= "<tr>
                        <td>" . htmlspecialchars($row['s_id']) . "</td>
                        <td>" . htmlspecialchars($row['service_cost_center']) . "</td>
                        <td>" . htmlspecialchars($row['install_party_name']) . "</td>
                        <td>" . htmlspecialchars($row['city']) . "</td>
                        <td>" . htmlspecialchars($row['state']) . "</td>
                        <td>" . htmlspecialchars($row['modality']) . "</td>
                        <td>" . htmlspecialchars($displaySystem) . "</td>
                   </tr>";
    }

    $table .= "</tbody></table>";
    echo $table;
    
    // Close connection
    pg_close($dbconn);
} else {
    echo "Error: Invalid request";
}
?>
