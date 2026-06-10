//===============LEFT SIDE TREE VIEW START=======================//
$.fn.extend({
  treed: function (o) {
    var openedClass = "glyphicon-minus-sign";
    var closedClass = "glyphicon-plus-sign";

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



//===============Jquery STEPPPER START=======================//
var currentStep = 1;
var numSteps = 6;

function nextStep() {
  currentStep++;
  if (currentStep > numSteps) {
    currentStep = 1;
  }

  var stepper = document.getElementById("stepper1");
  var steps = stepper.getElementsByClassName("step");

  Array.from(steps).forEach((step, index) => {
    let stepNum = index + 1;
    if (stepNum === currentStep) {
      addClass(step, "editing");
    } else {
      removeClass(step, "editing");
    }
    if (stepNum < currentStep) {
      addClass(step, "done");
    } else {
      removeClass(step, "done");
    }
  });
}

/* get, set class, see https://ultimatecourses.com/blog/javascript-hasclass-addclass-removeclass-toggleclass */
function hasClass(elem, className) {
  return new RegExp(" " + className + " ").test(" " + elem.className + " ");
}

function addClass(elem, className) {
  if (!hasClass(elem, className)) {
    elem.className += " " + className;
  }
}

function removeClass(elem, className) {
  var newClass = " " + elem.className.replace(/[\t\r\n]/g, " ") + " ";
  if (hasClass(elem, className)) {
    while (newClass.indexOf(" " + className + " ") >= 0) {
      newClass = newClass.replace(" " + className + " ", " ");
    }
    elem.className = newClass.replace(/^\s+|\s+$/g, "");
  }
}

//===============Jquery STEPPPER END=======================

