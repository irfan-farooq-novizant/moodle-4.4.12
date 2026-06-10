<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect POST parameters
    $area = $_POST['area'] ?? '';
    $modality = $_POST['modality'] ?? '';
    $system_generic_name = $_POST['system_generic_name'] ?? '';

    // Validate inputs
    if (empty($area) || empty($modality) || empty($system_generic_name)) {
        echo "Error: Missing parameters";
        exit;
    }
    
    include 'db_code.php';

    global $DB,$USER;

    if (!$dbconn) {
        echo "Error connecting to database.";
        exit;
    }
    
    // Query to fetch data
    $query = "
        SELECT 
           tbl_bill.book_date,
           tbl_bill.order_number,
           tbl_bill.item,
           tbl_bill.description,
           tbl_bill.quantity,
           tbl_bill.pbom,
           tbl_bill.city,
           tbl_bill.state,
           tbl_bill.account_name,
           tbl_bill.system_generic_name,
           tbl_bill.svc_cost_center
        FROM 
            public.mdl_cmsu_svc_org AS tbl_area
        INNER JOIN 
            mdl_cmsu_billtrack AS tbl_bill 
            ON tbl_area.area_manager_emp_id = tbl_bill.asm
        WHERE 
            tbl_bill.system_generic_name IS NOT NULL 
            AND area = $1 
            AND modality = $2 
            AND system_generic_name = $3";

    // Execute query
    $result = pg_query_params($dbconn, $query, [$area, $modality, $system_generic_name]);

    // echo "<style>
    // th ,td{
    // padding: 8px 20px 11px 18px;
    // text-align: center;
    // }
    // </style>";
    // Generate HTML table
    $table = "<a href='#' id='closeTable_details' style='margin-left:45%; font-weight:bold;'>Close Tab</a>
    <span style='font-size:16px; margin-left:-610px; font-weight:bold;'>Customer Engineer: Booked Order(s)</span><table border='1' style='border-collapse: collapse; width: 100%; text-align: left;'>
                <thead>
                    <tr>
                        <th>Book Date</th>
                        <th>Order Number</th>
                        <th>Service Cost Center</th>
                        <th>Item</th>
                        <th>Description</th>
                        <th>PBOM</th>
                        <th>Qty</th>
                        <th>Account Name</th>
                        <th>City</th>
                        <th>State</th>
                        <th>System / General Name</th>
                    </tr>
                </thead>
                <tbody>";            
                
    while ($row = pg_fetch_assoc($result)) {

        $table .= "<tr>
                        <td>{$row['book_date']}</td>
                        <td>{$row['order_number']}</td>
                        <td>{$row['svc_cost_center']}</td>
                        <td>{$row['item']}</td>
                        <td>{$row['description']}</td>
                        <td>{$row['pbom']}</td>
                        <td>{$row['quantity']}</td>
                        <td>{$row['account_name']}</td>                        
                        <td>{$row['city']}</td>  
                        <td>{$row['state']}</td>                        
                        <td>{$row['system_generic_name']}</td>
                   </tr>";
    }

    $table .= "</tbody></table>";
    echo $table;
    // Close connection
    pg_close($conn);
} else {
    echo "Error: Invalid request";
}

?>
