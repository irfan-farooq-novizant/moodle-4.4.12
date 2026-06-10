<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CE Learning Path Progress Report</title>
<style>
         th {
            color: black !important;
        }
     .companymenu > .dropdown > a > .companybutton {
        color: white;
    }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!--    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">-->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    // Ensure the DOM is fully loaded before clicking
    window.onload = function () {
      document.getElementById('find').click();
    };
  </script>
</head>
<body>
<?php
require_once(__DIR__ . '/../../config.php');
require_login();

$PAGE->set_url(new moodle_url('/local/learning_progress/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('CE Learning Path Progress Report');
//$PAGE->set_heading('Learning Progress Report');

echo $OUTPUT->header();


?>

    <div class="container">
        <h2>CE Learning Path Progress Report</h2>

        <!-- Form to filter learning paths -->
        <form id="filterForm" style="padding-top:5%">
            <div class="form-group">
                <label for="modality_name">Modality :</label>

    &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;    <select  id="modality_name"  class="form-control" style="width:30%" name="modality_name">
        <option value="">Loading modalities...</option> <!-- Placeholder while loading -->
    </select>
           </div>

            <div class="form-group">
                <label for="system_config_name">System General Name:</label>
              <!--  <input type="text"  id="system_config_name" name="system_config_name">-->
 	<select class="form-control" style="width:30%" id="system_config_name" name="system_config_name" disabled>
            <option value="">Select System General Name</option>
            <!-- System config options will be populated here based on selected modality -->
        </select>
            </div>

            <div class="form-group">
                <label for="role_name">Role Name:</label>
&nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;   <select  class="form-control" style="width:30%" id="role_name" name="role_name">
    <option value="">Select Role</option>
</select>
 
            </div>

            <button type="submit" id="find" class="btn btn-primary">Search</button>
        </form>

<!--
<script>
$(document).ready(function() {
    // Perform an AJAX request to get_modalities.php
    $.ajax({
        url: 'get_modalities.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            // Clear the dropdown before populating
            $('#modality_name').empty();
            $('#modality_name').append('<option value="">Select Modality</option>');

            // Loop through the response and append each modality to the dropdown
            $.each(response, function(index, modality) {
                $('#modality_name').append('<option value="' + modality.name + '">' + modality.name + '</option>');
            });
        },
        error: function() {
            // Handle errors
            $('#modality_name').empty();
            $('#modality_name').append('<option value="">Error loading modalities</option>');
        }
    });
});

</script>

-->
<!-- AJAX Script to Populate Modality Dropdown 

 <script>
        $(document).ready(function() {
            // Load modality dropdown on page load
            $.ajax({
                url: 'get_modalities.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
		                alert('get_modalities');

                    $('#modality').empty().append('<option value="">Select Modality</option>');
                    $.each(response, function(index, modality) {
                        $('#modality').append('<option value="' + modality.id + '">' + modality.name + '</option>');
                    });
                }
            });

            // Load system config dropdown based on selected modality
            $('#modality').change(function() {
                var modality_id = $(this).val();
		alert(modality_id);
                if (modality_id !== "") {
                    $.ajax({
                        url: 'get_system_configs.php',
                        method: 'GET',
                        data: { modality_id: modality_id },
                        dataType: 'json',
                        success: function(response) {
                            $('#system_config').empty().append('<option value="">Select System General Name</option>');
                            $.each(response, function(index, system_config) {
                                $('#system_config').append('<option value="' + system_config.id + '">' + system_config.name + '</option>');
                            });
                            $('#system_config').prop('disabled', false);
                        }
                    });
                } else {
                    $('#system_config').empty().append('<option value="">Select System General Name</option>').prop('disabled', true);
                }
            });
        });
    </script>
 new code is below-->

<script>
$(document).ready(function() {
    // Load modalities on page load
    $.ajax({
        url: 'get_modalities.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            // Clear the modality dropdown before populating
            $('#modality_name').empty();
            $('#modality_name').append('<option value="">Select Modality</option>');

            // Loop through the response and append each modality to the dropdown
            $.each(response, function(index, modality) {
                $('#modality_name').append('<option value="' + modality.name + '">' + modality.name + '</option>');
            });
        },
        error: function() {
            // Handle errors
            $('#modality_name').empty();
            $('#modality_name').append('<option value="">Error loading modalities</option>');
        }
    });

    // Disable the system config dropdown initially until a modality is selected
    $('#system_config_name').prop('disabled', true);

    // Update system config dropdown based on selected modality
    $('#modality_name').change(function() {
        var selectedModality = $('#modality_name').val(); // Get selected modality

        // Check if a modality is selected
        if (selectedModality !== "") {
            // Perform an AJAX request to get_system_configs.php based on selected modality
            $.ajax({
                url: 'get_system_configs.php',
                type: 'GET',
                data: { modality_name: selectedModality },  // Pass the selected modality
                dataType: 'json',
                success: function(response) {
                    // Clear the system config dropdown
                    $('#system_config_name').empty();
                    $('#system_config_name').append('<option value="">Select System General Name</option>');

                    // Populate system configs based on the selected modality
                    $.each(response, function(index, system_config_name) {
                        $('#system_config_name').append('<option value="' + system_config_name.system_id + '">' + system_config_name.system_config_name + '</option>');
                    });

                    // Enable the system config dropdown
                    $('#system_config_name').prop('disabled', false);
                },
                error: function() {
                    // Handle errors
                    $('#system_config_name').empty();
                    $('#system_config_name').append('<option value="">Error loading system configs</option>');
                    $('#system_config_name').prop('disabled', true);
                }
            });
        } else {
            // If no modality is selected, reset and disable the system config dropdown
            $('#system_config_name').empty().append('<option value="">Select System General Name</option>').prop('disabled', true);
        }
    });




 function loadRoles() {
        $.ajax({
            url: 'get_roles.php', // Create this PHP file to fetch roles
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // Clear the dropdown before populating
                $('#role_name').empty();
                $('#role_name').append('<option value="">Select Role</option>');

                // Loop through the response and append each role to the dropdown
                $.each(response, function(index, role) {
                    $('#role_name').append('<option value="' + role.id + '">' + role.role + '</option>');
                });
            },
            error: function() {
                // Handle errors
                $('#role_name').empty();
                $('#role_name').append('<option value="">Error loading roles</option>');
            }
        });
    }

    // Call loadRoles on page load
    loadRoles();




});



</script>




        <br>

        <!-- Table to display results -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>CE</th>
                    <th>Modality</th>
                    <th>System Config Name</th>
                    <th>System General Name</th>
                    <th>Role</th>
                    <th>Learning Path</th>
                    <th>ASM Assignment Date</th>
                    <th>Completed %</th>
                    <th>Start Date of Content Consumption</th>
                    <th>Latest Completion Date</th>
                    <th>Last Date of Activity</th>
                </tr>
            </thead>
            <tbody id="resultsTableBody">
                <!-- Results will be injected here -->
            </tbody>
        </table>
    </div>

    <script>
        // Handle form submission
        $('#filterForm').submit(function(event) {
            event.preventDefault();

            // Fetch form data
            var formData = {
                modality_name: $('#modality_name').val(),
                system_config_name: $('#system_config_name').val(),
                role_name: $('#role_name').val()
            };

            // Send an AJAX request to fetch learning path data
            $.ajax({
                url: 'get_learning_path_datav2.php', // Make sure this path is correct
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {

                    console.log('Response: '+JSON.stringify(response, null, 2));
                    // Clear previous results
                    $('#resultsTableBody').empty();

                    // Loop through the response and populate the table
                    $.each(response, function(index, row) {
                        $('#resultsTableBody').append('<tr>' +
                            '<td>' + row.ce + '</td>' +
                            '<td>' + row.modality_name + '</td>' +
                            '<td>' + row.system_config_name + '</td>' +
                            '<td>' + row.system_general_name + '</td>' +
                            '<td>' + row.role + '</td>' +
                            '<td>' + row.learning_path + '</td>' +
                            '<td>' + row.assigned_on + '</td>' +
                            '<td>' + row.completion_percentage + '%</td>' +
                            '<td>' + row.start_date_of_content_consumption + '</td>' +
                            '<td title="This will remain null until learning path is completed">' + row.completion_date + '</td>' +
                            '<td>' + row.last_date_of_activity + '</td>' +
                        '</tr>');
                    });
                },
                error: function() {
                    alert('An error occurred while fetching the data.');
                }
            });
        });

    </script>
</body>
</html>
<?php

echo $OUTPUT->footer();

?>
