function fn_start(instance_name, user_email) {
    // Your function implementation here
    // AJAX call
    $('#instance_loader').show();
    $.ajax({
        url: 'get_instance_start.php', // Replace with your API endpoint
        method: 'POST', // or 'GET' depending on your API
        data: {
            instance_name: instance_name,
            user_email: user_email
            // Add more data parameters as needed
        },

        success: function(response) {
            // Handle success response
            resetProgressBar();
            console.log(response);
            $('#icon_start_jquery').addClass('disabled');
            $('#icon_stop_jquery').removeClass('disabled');   
            $('#icon_desktop_jquery').removeClass('disabled');

        },
        error: function(xhr, status, error) {
            // Handle error
            console.error(xhr.responseText);
        },
        complete: function() {
            // Hide loader when AJAX completes (whether success or error)
            $('#instance_loader').hide();
        }

    });
}

function fn_stop(instance_name, user_email) {

    // Your function implementation here
    // AJAX call
    $('#instance_loader').show()

    $.ajax({
        url: 'get_instance_stop.php',
        method: 'POST', 
        data: {
            instance_name: instance_name,
            user_email: user_email
            // Add more data parameters as needed
        },
        success: function(response) {
            resetProgressBar();
            $('#icon_stop_jquery').addClass('disabled');
            $('#icon_start_jquery').removeClass('disabled');
            $('#icon_desktop_jquery').addClass('disabled');
            // Handle success response
            console.log(response);
        },
        error: function(xhr, status, error) {
            // Handle error
            console.error(xhr.responseText);
        },
        complete: function() {
            // Hide loader when AJAX completes (whether success or error)
            $('#instance_loader').hide();
        }

    });
}

function fn_desktop(instance_name, user_email) {

    $('#instance_loader').show();
    $.ajax({
        url: 'get_instance_desktop.php', 
        method: 'POST',
        data: {
            instance_name: instance_name,
            user_email: user_email
        },

        success: function(response) {
             var responseData = JSON.parse(response);
//             alert(responseData.url);
//             $('#myIframe').attr('src', responseData.url);
            var newWindow = window.open(responseData.url, '_blank');
            // if (newWindow) {
            //     newWindow.focus();
            // } else {
            //     alert('Your browser blocked opening a new window. Please allow pop-ups and try again.');
            // }    

        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        },
        complete: function() {
            // Hide loader when AJAX completes (whether success or error)
            $('#instance_loader').hide();
        }

    });
}

// ============Pass Ajax Calls Instance status every 10 seconds START=============//
//     // Function to make AJAX call
//     function get_instance_status(created_by) {      
// //        $('#show_statu_loader').show();
//         $.ajax({
//             url: 'get_instance_status.php',
//             method: 'POST',
//             data: {
//                 created_by: created_by           
//              },                
//             success: function(response) {
//                 // Handle successful response
//                 console.log(response);
//             },
//             error: function(xhr, status, error) {
//                 // Handle errors
//                 console.error(error);
//             },

//             // complete: function() {
//             //     // Hide loader when AJAX completes (whether success or error)
//             //     $('#show_statu_loader').hide();
//             // }            
//         });
//     }

// ============Pass Ajax Calls Instance status every 10 seconds START=============//
    // Function to make AJAX call
 function get_instance_status(created_by, instance_params) {    

    $('#show_instance_status').empty();

      // // Debugging: Log instance_params and its type
        // console.log('instance_params:', instance_params);
        // console.log('Type of instance_params:', typeof instance_params);
        
        // Check if instance_params is a string and needs to be parsed
        if (typeof instance_params === 'string') {
            try {
                instance_params = JSON.parse(instance_params);
            } catch (e) {
                console.error('Error parsing instance_params:', e);
                return;
            }
        }
    
        // Check if instance_params is an array
        if (!Array.isArray(instance_params)) {
            console.error('instance_params is not an array');
            return;
        }
    
    instance_params.forEach(function(instance_param) {
        $.ajax({
            url: 'get_instance_status.php',
            method: 'POST',
            data: {
                created_by: created_by,
                instance_param: instance_param           
            },

            success: function(response) {
                var responseData = JSON.parse(response);

                if(responseData.status !== '') {

                    if(responseData.percentage_status.percentage <=100) {
                     updateProgressBar(responseData.percentage_status.percentage);
                     $('#status').text(responseData.percentage_status.progress_bar);   
                    }  

                    // Construct the HTML string with inline event handlers
                    var newHtml = '<div class="instance" style="margin-bottom: 10px;">' +
                    '<span class="instance-name">' + instance_param + '</span>' +
                    '<span class="icon-container_start" style="color:green; margin-right: 10px;">' +
                        '<a href="#" style="color: green;" onclick="fn_start(\'' + instance_param + '\', \'' + created_by + '\'); return false;">' +
                        '<i class="fas fa-play-circle"></i>' +
                        '</a>' +
                    '</span>' +
                    '<span class="icon-container_stop" style="color:red; margin-right: 10px;">' +
                        '<a href="#" style="color: red;" onclick="fn_stop(\'' + instance_param + '\', \'' + created_by + '\'); return false;">' +
                        '<i class="fas fa-stop"></i>' +
                        '</a>' +
                    '</span>' +
                    '<span class="icon-container_desktop" style="color:#466ad4;">' +
                        '<a href="#" style="color: #466ad4;" onclick="fn_desktop(\'' + instance_param + '\', \'' + created_by + '\'); return false;">' +
                        '<i class="fas fa-desktop"></i>' +
                        '</a>' +
                    '</span>' +
                    '</div>';

                   $('#show_instance_status').append(newHtml);
                } 
                else {
                    $('#status').text("Some thing wrong in the API!");
                }
                
                if (responseData.success) {
                    console.log('Response received:', responseData.success);
                    $('.icon-container_stop').removeClass('disabled');
                    $('.icon-container_start').addClass('disabled');
                    $('.icon-container_desktop').removeClass('disabled');
                } else {
                    console.log('Empty response received');
                    $('.icon-container_stop').addClass('disabled');
                    $('.icon-container_start').removeClass('disabled');
                    $('.icon-container_desktop').addClass('disabled');
                }

            },
            error: function(xhr, status, error) {
                $('#status').text('Error fetching status');
                $('#progress-bar').css('width', '0%').text('0%');
                console.error(error);
            }
        });
    });

    }

    // Function to update the progress bar
function updateProgressBar(percentage) {
    $('#progress-bar').css('width', percentage + '%').text(percentage + '%');
  }

  // Function to reset the progress bar
function resetProgressBar() {
    $('#progress-bar').css('width', '0%').text('0%');
    $('#status').text('Not Started');
  }

  // Sample HTML structure for progress bar
  $(document).ready(function() {
    $('#show_progress_bar').prepend(
      '<h1 class="mt-5" style="color:white">VM Status Update</h1>'+
      '<p>Status: <span id="status" style="color:white">Loading...</span></p>' +
      '<div class="progress">'+
      '<div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>'+
      '</div>'
    );
  });
  

