
<?php

if (isset($_GET['btn_submit'])) {
    
    $submit_value = $_GET['btn_submit'];       

    if ($submit_value == "assigned") {
        // Handle Query String 1
        // Example: Redirect with query string
        header("Location: learningpath.php?param=$submit_value");
        exit();            
    } elseif ($submit_value == "all") {
        // Handle Query String 2
        // Example: Redirect with different query string
        header("Location: learningpath.php?param=$submit_value");
        exit();
    }
}


