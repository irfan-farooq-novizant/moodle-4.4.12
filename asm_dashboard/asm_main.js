function view_unassigned_fn(system_general_name,area,modality, ddl_department,checkbox_tm,checkbox_cs,checkbox_ws,lct_department) {
    $(document).on('click', '#closeTable_details_unassigned', function(event) {
        event.preventDefault(); // Prevent default link action
        document.getElementById("unassigned_detailsSection").innerHTML = '';
    });
    $.ajax({
        url: 'get_details_unassigned.php', // Replace with the URL of your PHP script
        method: 'POST',
        data: {
            system_general_name: system_general_name,
            area: area,
            modality: modality,
            ddl_department:ddl_department,
            checkbox_tm:checkbox_tm,
            checkbox_cs:checkbox_cs,
            checkbox_ws:checkbox_ws,
            lct_department:lct_department
        },
        success: function (response) {
            // Insert the table into the div
            document.getElementById("show_user_details_table").innerHTML = '';
            $('#unassigned_detailsSection').html(response);


            // Make the div visible if it was hidden
            $('#unassigned_detailsSection').show();
        },
        error: function (xhr, status, error) {
            console.error('Error fetching details:', error);
            $('#unassigned_detailsSection').html('<p>Error loading details. Please try again.</p>');
        }
    });
   }



   function view_unassigned_no_lct_fn(system_general_name,area,modality, ddl_department,checkbox_tm,checkbox_cs,checkbox_ws,lct_department,area_manager_emp_id) {
    $(document).on('click', '#closeTable_details_unassigned', function(event) {
        event.preventDefault(); // Prevent default link action
        document.getElementById("unassigned_detailsSection").innerHTML = '';
    });

    $.ajax({
        url: 'get_details_unassigned_no_lct.php', // Replace with the URL of your PHP script
        method: 'POST',
        data: {
            system_general_name: system_general_name,
            area: area,
            modality: modality,
            ddl_department:ddl_department,
            checkbox_tm:checkbox_tm,
            checkbox_cs:checkbox_cs,
            checkbox_ws:checkbox_ws,
            lct_department:lct_department,
            area_manager_emp_id:area_manager_emp_id
        },

        success: function (response) {
            // Insert the table into the div

            $('#unassigned_detailsSection').html(response);

            // Make the div visible if it was hidden
            $('#unassigned_detailsSection').show();
        },
        error: function (xhr, status, error) {
            console.error('Error fetching details:', error);
            $('#unassigned_detailsSection').html('<p>Error loading details. Please try again.</p>');
        }
    });

   }







function view_details_fn(system_general_name,area,modality) {
    $(document).on('click', '#closeTable_details', function(event) {
        event.preventDefault(); // Prevent default link action
        document.getElementById("detailsSection").innerHTML = '';
    });
    $.ajax({
        url: 'get_details.php', // Replace with the URL of your PHP script
        method: 'POST',
        data: {
            system_generic_name: system_general_name,
            area: area,
            modality: modality
        },
        success: function (response) {
            // Insert the table into the div

            $('#detailsSection').html(response);

            // Make the div visible if it was hidden
            $('#detailsSection').show();
        },
        error: function (xhr, status, error) {
            console.error('Error fetching details:', error);
            $('#detailsSection').html('<p>Error loading details. Please try again.</p>');
        }
    });

   }


// GET AREAS JS
$(document).ready(function () {
    $('#regionSelect').change(function () {        
        var region_value= $(this).val();

        if (region_value) {
            $.ajax({
                url: 'ajax_calls.php', // The PHP script to fetch areas
                type: 'POST',
                data: {action: 'get_areas', region_value: region_value },
                success: function (response) {
                    $('#areaSelect').html(response);
                }
            });                        
        } else {
            $('#areaSelect').html('<option value="">Select Area</option>');
        }
    });

    // GET LCT JS
    $('#areaSelect').change(function () {
        var area_val = $(this).val();
        if (area_val) {
            $.ajax({
                url: 'ajax_calls.php', // Same PHP file for handling requests
                type: 'POST',
                data: { 
                    action: 'get_lct', // Static value to identify the request for LCT
                    area_val: area_val 
                },
                success: function (response) {
                    $('#lctSelect').html(response);
                }
            });
        } else {
            $('#lctSelect').html('<option value="">Select LCT</option>');
        }
    });
    
        $('#lctSelect').change(function () {
            var selectedLCT = $(this).val();
            var modality = document.getElementById('modalitySelect').value;
            if (modality && modality.trim() !== '') {
                getSystems();
            }

if (selectedLCT) {
                $.ajax({
                    url: 'ajax_calls.php',
                    type: 'POST',
                    data: {
                        action: 'get_engineer',
                        lct: selectedLCT
                    },
                    success: function (response) {
                        $('#managerSelect').html(response);
                    },
                    error: function () {
                        alert('An error occurred while fetching engineer data.');
                    }
                });
            } else {
                $('#managerSelect').html('<option value="">Select Engineer</option>');
            }
        });
   
    });


    $('#systemsSelect').change(function () {        
        var systemsSelect = $(this).val();
        if (systemsSelect) {
            $.ajax({
                url: 'ajax_calls.php',
                type: 'POST',

                data: {
                    action: 'get_learning_path',
                    systemsSelect: systemsSelect
                     },

                success: function (response) {
                    $('#capabilitySelect').html(response); // Populate Systems dropdown
                }
            });
        } else {
            $('#capabilitySelect').html('<option value="">Select Learning Path</option>'); // Reset Systems
        }
    });









function getAreas12() {
    var region = document.getElementById('regionSelect')?.value;
    var loader = document.getElementById('loader');

    loader.style.display = 'block'; // Show loader

    fetch('asm.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'region=' + encodeURIComponent(region)
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok, Status: ' + response.status);
            }
            return response.text();
        })
        .then(data => {
            console.log('Response:', data);

            var areaSelect = document.getElementById('areaSelect');
            if (areaSelect) {
//                areaSelect.innerHTML = data;
                areaSelect.innerHTML = data.replace(/<select[^>]*>|<\/select>/g, '');
                areaSelect.style.display = 'none'; // Force re-render
                areaSelect.offsetHeight;
                areaSelect.style.display = '';

                resetDropdown('lctSelect', 'Select Lct');
                resetDropdown('managerSelect', 'Select Engineer');
            } else {
                console.error("Dropdown element 'areaSelect' not found.");
            }
        })
        .catch(error => {
            console.error("Fetch error:", error.message);
        })
        .finally(() => {
            loader.style.display = 'none'; // Hide loader
        });
}

// Helper function to reset dropdowns
function resetDropdown(elementId, defaultText) {
    var dropdown = document.getElementById(elementId);
    if (dropdown) {
        dropdown.innerHTML = `<option value="">${defaultText}</option>`;
    }
}





function getLCT1() {
    var lct = document.getElementById('areaSelect')?.value;
    var loader = document.getElementById('loader');

    loader.style.display = 'block'; // Show loader

    fetch('asm.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'area=' + encodeURIComponent(lct)
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok, Status: ' + response.status);
            }
            return response.text();
        })
        .then(data => {
            console.log('Response:', data);

            var lctSelect = document.getElementById('lctSelect');
            if (lctSelect) {
//                lctSelect.innerHTML = data.replace(/<select[^>]*>|<\/select>/g, ''); // Clean up
                lctSelect.style.display = 'none'; // Force re-render
                lctSelect.offsetHeight;
                lctSelect.style.display = '';

                resetDropdown('managerSelect', 'Select Engineer');
            } else {
                console.error("Dropdown element 'lctSelect' not found.");
            }
        })
        .catch(error => {
            console.error("Fetch error:", error.message);
        })
        .finally(() => {
            loader.style.display = 'none'; // Hide loader
        });
}





function getManagers() {
    var area = document.getElementById('areaSelect')?.value;
    var lctSelect = document.getElementById('lctSelect')?.value;
    var loader = document.getElementById('loader');

    loader.style.display = 'block'; // Show loader

    fetch('asm.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'lct=' + encodeURIComponent(area) + '&lctSelect=' + encodeURIComponent(lctSelect)
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok, Status: ' + response.status);
            }
            return response.text();
        })
        .then(data => {
            console.log('Response:', data);

            var managerSelect = document.getElementById('managerSelect');
            if (managerSelect) {
//                managerSelect.innerHTML = data.replace(/<select[^>]*>|<\/select>/g, ''); // Clean up
                managerSelect.style.display = 'none'; // Force re-render
                managerSelect.offsetHeight;
                managerSelect.style.display = '';
            } else {
                console.error("Dropdown element 'managerSelect' not found.");
            }
        })
        .catch(error => {
            console.error("Fetch error:", error.message);
        })
        .finally(() => {
            loader.style.display = 'none'; // Hide loader
        });
}


function getCapability1() {
    var capability = document.getElementById('systemsSelect').value;
    //var ddl_roles = document.getElementById('ddl_roles').value;

    var xhr = new XMLHttpRequest();
    var loader = document.getElementById('loader');
    
    document.getElementById('capabilitySelect').innerHTML='';

    //document.getElementById('ddl_roles').innerHTML='';

    loader.style.display = 'block';
    xhr.open('POST', 'asm.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
         if (xhr.status === 200) {
            document.getElementById('capabilitySelect').innerHTML = xhr.responseText;
        } else {
            console.log('Request failed. Status: ' + xhr.status);
        }
                loader.style.display = 'none';
    };
    xhr.send('capal=' + capability);
}





document.getElementById('ib').addEventListener('change', function() {
            // If IB checkbox is checked, check the Primary and Secondary checkboxes
            if (this.checked) {
                document.getElementById('primary').checked = true;
                document.getElementById('secondary').checked = true;
                document.getElementById('tertiary').checked = true;
            }

            //===================added by inam start==================//
            else {
                document.getElementById('primary').checked = false;
                document.getElementById('secondary').checked = false;
                document.getElementById('tertiary').checked = false;
            }
            //===================added by inam End==================//

        });

        document.getElementById('secondary').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('ib').checked = true;
            }

            //===================added by inam start==================//
            // else {
            //     document.getElementById('ib').checked = false;
            // }
            //===================added by inam End==================//

        });
        document.getElementById('tertiary').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('ib').checked = true;
            }
        });

        document.getElementById('primary').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('ib').checked = true;
            }
        });

        document.getElementById('cs').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('ib').checked = true;
                document.getElementById('primary').checked = true;
                document.getElementById('secondary').checked = true;
                document.getElementById('tertiary').checked = true;
            }
            //  else {
            //     document.getElementById('ib').checked = false;
            //     document.getElementById('primary').checked = false;
            //     document.getElementById('secondary').checked = false;
            //     document.getElementById('tertiary').checked = false;
            // }
        });

        document.getElementById('ws').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('ib').checked = true;
                document.getElementById('primary').checked = true;
                document.getElementById('secondary').checked = true;
                document.getElementById('tertiary').checked = true;
            } 
        });

        document.getElementById('tm').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('ib').checked = true;
                document.getElementById('primary').checked = true;
                document.getElementById('secondary').checked = true;
                document.getElementById('tertiary').checked = true;
            } 
        });

        // Add event listener to the IB checkbox
        function validateCheckboxes() {
            var ibChecked = document.getElementById('ib').checked;
            var bookedChecked = document.getElementById('booked').checked;

            if (!(ibChecked || bookedChecked)) {
                alert("Please select Install Base and / or Booked Checkboxes");
                return false; // Prevent form submission
            }
            // Proceed with form submission if either IB or Booked is selected
            return true;
        }


        // // function dropdown list dynamically selecting the values and list

        // function observeDropdownPopulation(dropdownId, valueToSet) {
        //     const dropdown = document.getElementById(dropdownId);
            
        //     if (!dropdown) {
        //         console.error(`Dropdown with ID "${dropdownId}" not found.`);
        //         return;
        //     }
        //     const observer = new MutationObserver(() => {
        //         if (Array.from(dropdown.options).some(option => option.value === valueToSet)) {
        //             dropdown.value = valueToSet;
        //             observer.disconnect(); 
        //         }
        //     });            
        //     observer.observe(dropdown, { childList: true });
        // }
        
        $(document).ready(function() {
            $('#ib').change(function() {
                if ($(this).is(':checked')) {
                    $('#lctSelect').attr('required', true);
                    $('#managerSelect').attr('required', true);
                } else {
                    $('#lctSelect').removeAttr('required');
                    $('#managerSelect').removeAttr('required');
                }
            });
        });