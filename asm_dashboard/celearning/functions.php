<?php

// get units (groups) start
function get_learning_path_units($learning_path_id){
    global $DB, $USER;
    // GET Competency inprogress status START
    
    $get_units_of_learning_paths = $DB->get_records_sql("SELECT 
    mdl_iomad_learningpathgroup.name,
    mdl_iomad_learningpathgroup.id,
    mdl_iomad_learningpathgroup.learningpath,
    mdl_iomad_learningpathgroup.sequence,
    mdl_cmsu_learningpath_group_prerequisite.group_prerequisite
    FROM mdl_iomad_learningpathgroup
    INNER JOIN mdl_cmsu_user_learning_assigned ON mdl_iomad_learningpathgroup.learningpath=mdl_cmsu_user_learning_assigned.learning_path_id

    LEFT JOIN mdl_cmsu_learningpath_group_prerequisite ON mdl_iomad_learningpathgroup.id= mdl_cmsu_learningpath_group_prerequisite.group_id    
    WHERE mdl_iomad_learningpathgroup.learningpath='$learning_path_id' AND mdl_cmsu_user_learning_assigned.user_id='$USER->id'");
    return $get_units_of_learning_paths; 


    // GET Competency inprogress status END
}

// get units (groups) end

// get units all (groups) start

function get_learning_path_units_all($learning_path_id){

     global $DB, $USER;

    // GET Competency inprogress status START
    $get_units_of_learning_paths = $DB->get_records_sql("SELECT 
    mdl_iomad_learningpathgroup.name,
    mdl_iomad_learningpathgroup.id,
    mdl_iomad_learningpathgroup.learningpath,
    mdl_iomad_learningpathgroup.sequence,
    mdl_cmsu_learningpath_group_prerequisite.group_prerequisite
    FROM mdl_iomad_learningpathgroup
    -- INNER JOIN mdl_iomad_learningpathuser ON mdl_iomad_learningpathgroup.learningpath=mdl_iomad_learningpathuser.pathid
    LEFT JOIN mdl_cmsu_learningpath_group_prerequisite ON mdl_iomad_learningpathgroup.id= mdl_cmsu_learningpath_group_prerequisite.group_id        
    WHERE mdl_iomad_learningpathgroup.learningpath='$learning_path_id'");
    
    return $get_units_of_learning_paths; 

    // GET Competency inprogress status END
}
// get units all (groups) end




// get courses based on units (groups) start
function get_learning_path_courses($learning_path_id, $group_id){
    global $DB, $USER;
    // GET Competency inprogress status START


    $get_courses_of_learning_paths = $DB->get_records_sql("SELECT 
    mdl_course.fullname,
    mdl_course.id,
    mdl_course.shortname,
    mdl_iomad_learningpathcourse.groupid
    from mdl_course 
    INNER JOIN mdl_iomad_learningpathcourse ON mdl_course.id=mdl_iomad_learningpathcourse.course

    WHERE mdl_iomad_learningpathcourse.path='$learning_path_id' AND mdl_iomad_learningpathcourse.groupid='$group_id'
    ORDER BY mdl_iomad_learningpathcourse.sequence ASC
    ");


    return $get_courses_of_learning_paths;    
    // GET Competency inprogress status END
}

// get courses based on units (groups) end

// get enrollment in the courses start
function get_enrolment_courses($course_id){
    global $DB, $USER;
    $get_enrolment_courses = $DB->get_records_sql("SELECT
    mdl_user_enrolments.enrolid,
    mdl_enrol.id,
    mdl_enrol.enrol,
    mdl_enrol.courseid,
    mdl_enrol.status,
    mdl_enrol.customint1,
    mdl_user_enrolments.userid
    FROM
    mdl_enrol
    INNER JOIN mdl_user_enrolments ON mdl_enrol.id = mdl_user_enrolments.enrolid
    WHERE mdl_enrol.courseid='$course_id' AND mdl_user_enrolments.userid='$USER->id'");

        foreach ($get_enrolment_courses as $get_enrolment_courses_key){     
            return $get_enrolment_courses_key;    
        }
}
// get enrollment in the courses end

// Get course completions start
function get_course_completions($course_id){
    global $DB, $USER;
    // GET Course Completion STATUS START
     $get_course_completion_status = $DB->get_records_sql("SELECT * from mdl_course_completions WHERE course='$course_id' AND userid='$USER->id'");
    
    foreach ($get_course_completion_status as $get_course_completion_status_key){     
        return $get_course_completion_status_key;    
    }

    // GET Course Completion STATUS END
    
}
// Get course completions end

// Get course completions start
function get_enrols($course_id){
    global $DB, $USER;
    // GET Course Completion STATUS START
    $get_enrols=  $DB->get_records_sql("SELECT * from mdl_enrol WHERE courseid='$course_id' and enrol='coursecompleted'");
    foreach ($get_enrols as $get_enrols_key){     
        return $get_enrols_key;    
    }
    // GET Course Completion STATUS END
    
}
// Get course completions end

function get_inprogress_status_course($get_course_id){
    global $DB, $USER;
    // GET user enrollment START//
    return $get_user_enrol = $DB->get_records_sql("SELECT
            mdl_enrol.enrol,
            mdl_enrol.courseid,
            mdl_user_enrolments.status,
            mdl_user_enrolments.enrolid,
            mdl_user_enrolments.userid
            FROM
            mdl_user_enrolments
            INNER JOIN mdl_enrol ON mdl_enrol.id = mdl_user_enrolments.enrolid        
            WHERE mdl_user_enrolments.userid='$USER->id' AND mdl_enrol.courseid='$get_course_id'
            ");
    // GET user enrollment START//
    
}

// function get_complete_status_activity($activity_id){
//     global $DB, $USER;
//     //============== GET activities completion status START=============//
//     $get_activites_completion = $DB->get_records_sql("SELECT
//         mdl_course_modules.id as mod_id,
//         mdl_course_modules.course,
//         mdl_course_modules.module,
//         mdl_course_modules.instance,
//         mdl_course_modules.idnumber,
//         mdl_course_modules.completion,
//         mdl_course_modules_completion.id,
//         mdl_course_modules_completion.coursemoduleid,
//         mdl_course_modules_completion.userid,
//         mdl_course_modules_completion.viewed
//         FROM
//         mdl_course_modules
//         INNER JOIN mdl_course_modules_completion ON mdl_course_modules.id = mdl_course_modules_completion.coursemoduleid
//         WHERE mdl_course_modules_completion.coursemoduleid='$activity_id' AND mdl_course_modules_completion.userid='$USER->id'
//         AND mdl_course_modules_completion.completionstate='1'
//         ");

//     return $activity_completion_status = count($get_activites_completion);
// }

// function get_prerequisites_status_activity($activity_id){

//     global $DB, $USER;
//     //============== GET activities completion status START=============//
    

//     $get_activites_prerequisites = $DB->get_records_sql("SELECT * FROM mdl_course_modules WHERE availability!=''");

//     return $get_activites_prerequisites;

//     //    $get_activites_completion = $DB->get_records_sql("SELECT
//     //     mdl_course_modules.id as mod_id,
//     //     mdl_course_modules.course,
//     //     mdl_course_modules.module,
//     //     mdl_course_modules.instance,
//     //     mdl_course_modules.idnumber,
//     //     mdl_course_modules.completion,
//     //     mdl_course_modules_completion.id,
//     //     mdl_course_modules_completion.coursemoduleid,
//     //     mdl_course_modules_completion.userid,
//     //     mdl_course_modules_completion.viewed
//     //     FROM
//     //     mdl_course_modules
//     //     INNER JOIN mdl_course_modules_completion ON mdl_course_modules.id = mdl_course_modules_completion.coursemoduleid
//     //     WHERE mdl_course_modules_completion.coursemoduleid='$activity_id' AND mdl_course_modules_completion.userid='$USER->id'
//     //     AND mdl_course_modules_completion.completionstate='1'
//     //     ");
//     //    return  $activity_completion_status= count($get_activites_completion);
    
// }
?>
