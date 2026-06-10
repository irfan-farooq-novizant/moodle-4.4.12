//===============LEFT SIDE TREE VIEW START=======================//
$.fn.extend({
  treed: function (o) {
    var openedClass = "glyphicon-plus";
    var closedClass = "glyphicon-minus";

    if (typeof o != "undefined") {
      if (typeof o.openedClass != "undefined") {
        openedClass = o.openedClass;
      }
      if (typeof o.closedClass != "undefined") {
        closedClass = o.closedClass;
      }
    }
 
    //initialize each of the top levels
    var tree = $(this);
    tree.addClass("tree");
    tree
      .find("li")
      .has("ul")
      .each(function () {
        var branch = $(this); //li with children ul
        branch.prepend(
          "<i class='indicator glyphicon " + closedClass + "'></i>"
        );
        branch.addClass("branch");

        $(this).children().children().toggle();
        branch.on("click", function (e) {
          if (this == e.target) {
            var icon = $(this).children("i:first");
            icon.toggleClass(openedClass + " " + closedClass);
            $(this).children().children().toggle();
          }
        });

        branch.children().children().toggle();

      });

      //fire event from the dynamically added icon
    tree.find(".branch .indicator").each(function () {
      $(this).on("click", function () {
        $(this).closest("li").click();
      });
    });

    //fire event to open branch if the li contains an anchor instead of text
    tree.find(".branch>a").each(function () {
      $(this).on("click", function (e) {
        $(this).closest("li").click();
        e.preventDefault();
      });
    });
    //fire event to open branch if the li contains a button instead of text
    tree.find(".branch>button").each(function () {
      $(this).on("click", function (e) {
        $(this).closest("li").click();
        e.preventDefault();
      });
    });
  }
});

//Initialization of treeviews

$("#tree1").treed();

$("#tree2").treed({
  openedClass: "glyphicon-folder-open",
  closedClass: "glyphicon-folder-close"
});

$("#tree3").treed({
  openedClass: "glyphicon-chevron-right",
  closedClass: "glyphicon-chevron-down"
});
//===============LEFT SIDE TREE VIEW END=======================//



//===============Right Side JS START=========================//
$(".tree ul").fadeIn();
$(document).on("click", ".tree label", function (e) {
  
    $(this).next("ul").fadeToggle();
  e.stopPropagation();
});

$(document).on("change", ".tree input[type=checkbox]", function (e) {
  $(this)
    .siblings("ul")
    .find("input[type='checkbox']")
    .prop("checked", this.checked); 
  $(this)
    .parentsUntil(".tree")
    .children("input[type='checkbox']")
    .prop("checked", this.checked);
  e.stopPropagation();
});
//==========GAP----------==========//
$("#load-more-tile > a").on("click", function () {
  $("#tiles-grid > .tile").css("display", "block");
  $("#load-more-tile").css("display", "none");
});
//===============Right Side JS END=========================//

//===============AJAX Call and Units START=========================//
// Show the first tab and hide the rest
$('#tabs-nav li:first-child').addClass('active');
$('.tab-content').hide();
$('.tab-content:first').show();

function GetDataFromDB(id){
  $.post("ajax_calls.php",{
      id: id
  },
  function(data, status){
    //data_json = JSON.parse(data);
    //var msg = $.parseJSON(msg);
    //console.log(data);
    //  options.series[0].data = data;
    //  chart = new Highcharts.Chart(options);
   //data = JSON.parse(data);
      if(data!==''){
      $('.grid').html(data);
      } else {
      $('.grid').html("<div style='width: 300px;font-size: 35px;margin-left: 65%;font-weight: bold;color: #bb5151;'>No Unit found!</div>");
      }

    });
}

//===============AJAX Call and Units END=========================//

//===============AJAX Call GET COURSES START=========================//
function fn_get_courses(competency_id){
             $.ajax({
                type: "POST",
                url: "ajax_calls.php",
                data: {
                  competency_id : competency_id,
                      action  : 'get_courses',
              				mode  : true
                  	  },			

                    success: function(resp) {
                      console.log(resp);
                      if(resp!==''){
                        $('.grid_courses').html(resp);
                        } else {
                        $('.grid_courses').html("<div style='width: 300px;font-size: 35px;margin-left: 65%;font-weight: bold;color: #bb5151;'>No Unit found!</div>");
                        }                        
                }
            });
 
}
//===============AJAX Call GET COURSES END==========================//

//===============AJAX Call GET COURSES CONTENT START=========================//
function fn_get_course_content(course_id){
  $.ajax({
     type: "POST",
     url: "ajax_calls.php",
     data: {
      course_id : course_id,
           action  : 'get_courses_content',
           mode  : true
           },			

         success: function(resp) {
//           console.log(resp);
           if(resp!==''){
             $('.grid_courses_content').html(resp);
             } else {
             $('.grid_courses_content').html("<div style='width: 300px;font-size: 35px;margin-left: 65%;font-weight: bold;color: #bb5151;'>No Unit found!</div>");
             }                        
     }
 });

}
//===============AJAX Call GET COURSES CONTENT END=========================//






