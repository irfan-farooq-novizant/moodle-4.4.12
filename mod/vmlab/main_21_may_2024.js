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
    $('#instance_loader').show();
    $.ajax({
        url: 'get_instance_stop.php',
        method: 'POST', 
        data: {
            instance_name: instance_name,
            user_email: user_email
            // Add more data parameters as needed
        },
        success: function(response) {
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
    function get_instance_status(created_by, instance_param) {    
        $.ajax({
            url: 'dummy_status.php',
            method: 'POST',
            data: {
                created_by: created_by,
                instance_param: instance_param           
            },

            success: function(responseData) {
                // console.log(responseData.percentage_status.percentage);

                $('#icon_start_jquery').empty();
                $('#icon_stop_jquery').empty();
                $('#icon_desktop_jquery').empty();
                $('#show_status_of_instance').empty();
                $('#show_instance_status').empty();

                if(responseData.success !== '') {

                    //===============show icons start=============//
                    var icon_start = $('<i>', {
                        'class': 'fas fa-play-circle'
                    });
    
                    var link_start = $('<a>', {
                        'href': '#',
                        'style': 'color: green;',
                        'click': function() {
                            fn_start(instance_param, user_email);
                            return false; // Prevent default action of the link
                        }
                    }).append(icon_start);
                    $('.icon-container_start').append(link_start);
                    
                    var icon_stop = $('<i>', {
                        'class': 'fas fa-stop'
                    });
    
                    var link_stop = $('<a>', {
                        'href': '#',
                        'style': 'color: red;',
                        'click': function() {
                            fn_stop(instance_param, user_email);
                            return false; // Prevent default action of the link
                        }
                    }).append(icon_stop);
                    $('.icon-container_stop').append(link_stop);
    
                    var icon_desktop = $('<i>', {
                        'class': 'fas fa-desktop'
                    });
    
                    var link_desktop = $('<a>', {
                        'href': '#',
                        'style': 'color: #466ad4;',
                        'click': function() {
                            fn_desktop(instance_param, user_email);
                            return false; // Prevent default action of the link
                        }
                    }).append(icon_desktop);

                    $('.icon-container_desktop').append(link_desktop);
                    

                    if(responseData.percentage_status.percentage < 100) {
                        $('#status').text(responseData.percentage_status.progress_bar);
                        $('#progress-bar').css('width', responseData.percentage_status.percentage + '%').text(responseData.percentage_status.percentage + '%');
                    } else {
                        $('#show_progress_bar').hide();
                    }

                    var htmlToAppend = '<div class="instance">' +
                    '<span class="instance-name">' + instance_param + '</span>' +
                    '<span class="bi bi-play-fill text-success control-icon start-icon" id="icon_start"></span>' +
                    '<span class="bi bi-stop-fill text-danger control-icon stop-icon" id="icon_stop"></span>' +
                    '<span class="bi bi-desktop-fill text-primary control-icon desktop-icon" id="icon_desktop"></span>' +
                    '</div>';

                    $('#show_instance_status').append(htmlToAppend);
                    $('#icon_start').replaceWith($('#icon_start_jquery'));
                    $('#icon_stop').replaceWith($('#icon_stop_jquery'));
                    $('#icon_desktop').replaceWith($('#icon_desktop_jquery'));
                    //===============show icons end=============//
    
                } else {
                    
                    var htmlToAppend = '<div class="instance">' +
                    '<span class="instance-name">' + instance_param + '</span>' +
                    '<span class="bi bi-play-fill text-success control-icon start-icon" id="icon_start"></span>' +
                    '<span class="bi bi-stop-fill text-danger control-icon stop-icon" id="icon_stop"></span>' +
                    '<div class="yellow-box">' + responseData.status + '</div>' +
                    '</div>';
                    $('#show_instance_status').append(htmlToAppend);
                }
    
                if (responseData.success) {
                    console.log('Response received:', responseData.success);
                    $('#icon_stop_jquery').removeClass('disabled');
                    $('#icon_start_jquery').addClass('disabled');
                    $('#icon_desktop_jquery').removeClass('disabled');
                } else {
                    console.log('Empty response received');
                    $('#icon_stop_jquery').addClass('disabled');
                    $('#icon_start_jquery').removeClass('disabled');
                    $('#icon_desktop_jquery').addClass('disabled');
                }
            },
            error: function(xhr, status, error) {
                $('#status').text('Error fetching status');
                $('#progress-bar').css('width', '0%').text('0%');
                console.error(error);
            }
        });
    }
