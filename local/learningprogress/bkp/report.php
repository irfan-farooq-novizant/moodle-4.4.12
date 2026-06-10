<?php
require_once(__DIR__ . '/../../config.php');
require_login();

$PAGE->set_url(new moodle_url('/local/learning_progress/report.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Learning Progress Report');
$PAGE->set_heading('Learning Progress Report');

echo $OUTPUT->header();

// SQL query
$sql = "SELECT		
    m.name AS modality_name,		
    s.system_config_name,		
    s.system_general_name,		
    r.name AS ROLE,		
    ilp.name AS LearningPath,		
    ulp.assigned_on,		
    e.full_name AS CE,		
    COUNT(lp.course) AS total_courses_in_path,		
    SUM(CASE		
            WHEN cc.timecompleted IS NOT NULL THEN 1		
            ELSE 0		
        END) AS completed_courses,		
    ROUND(SUM(CASE		
                 WHEN cc.timecompleted IS NOT NULL THEN 1		
                 ELSE 0		
              END) * 100.0 / COUNT(lp.course), 2) AS completion_percentage		
FROM	
    mdl_cmsu_modality m
INNER JOIN	
    mdl_cmsu_systems s ON m.id = s.modality_id
INNER JOIN	
    mdl_cmsu_system_learningpaths clp ON clp.system_id = s.id
INNER JOIN	
    mdl_cmsu_roles r ON r.id = clp.role_id
INNER JOIN	
    mdl_iomad_learningpath ilp ON ilp.id = clp.learningpath_id
INNER JOIN	
    mdl_cmsu_user_learning_assigned ulp ON ulp.learning_path_id = clp.learningpath_id
INNER JOIN	
    mdl_user u ON u.id = ulp.user_id
INNER JOIN	
    mdl_cmsu_employees e ON e.email = u.email
INNER JOIN	
    mdl_iomad_learningpathcourse lp ON lp.path = clp.learningpath_id 
LEFT JOIN	
    mdl_course_completions cc ON cc.userid = u.id AND cc.course = lp.course 
WHERE 	
    m.name = 'VL'
    AND s.system_config_name = 'Alph_830_850'
    AND r.name = 'Modality Specialist'
GROUP BY	
    m.name, s.system_config_name, s.system_general_name, r.name, ilp.name, ulp.assigned_on, e.full_name";

// Execute the query
$result = $DB->get_records_sql($sql);

// Display the results in a table
if ($result) {
    $table = new html_table();
    $table->head = array(
        'Modality Name',
        'System Config Name',
        'System General Name',
        'Role',
        'Learning Path',
        'Assigned On',
        'CE',
        'Total Courses in Path',
        'Completed Courses',
        'Completion Percentage'
    );

    foreach ($result as $row) {
        $table->data[] = array(
            $row->modality_name,
            $row->system_config_name,
            $row->system_general_name,
            $row->role,
            $row->learningpath,
            userdate($row->assigned_on),
            $row->ce,
            $row->total_courses_in_path,
            $row->completed_courses,
            $row->completion_percentage . '%'
        );
    }

    echo html_writer::table($table);
} else {
    echo 'No results found.';
}

echo $OUTPUT->footer();
