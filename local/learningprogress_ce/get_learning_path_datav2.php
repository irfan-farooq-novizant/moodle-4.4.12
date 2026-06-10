<?php
define('AJAX_SCRIPT', true);
require_once(__DIR__ . '/../../config.php');
require_login();

global $USER, $DB;

// Filter params from AJAX / Download
$modality_name    = optional_param('modality_name', null, PARAM_TEXT);      // currently not used (no column)
$systemconfigname = optional_param('system_config_name', null, PARAM_TEXT);
$rolename         = optional_param('role_name', null, PARAM_TEXT);          // holds skill_level value
$ddl_customer_eng = optional_param('ddl_customer_eng', null, PARAM_TEXT);
$achievement_type = optional_param('achievement_type', null, PARAM_TEXT);   // NEW
$source           = optional_param('source', null, PARAM_TEXT);             // "true" / "false" as strings
$grandfathered    = optional_param('grand_fathered', null, PARAM_TEXT);     // "yes" / "no"
$download         = optional_param('download', 0, PARAM_BOOL);              // 1 = CSV download

/**
 * Get a role record from mdl_cmsu_roles by id.
 *
 * @param int $id
 * @return stdClass|null
 */
function get_cmsu_role_by_id(int $id): ?stdClass
{
    global $DB;
    // Table mdl_cmsu_roles -> 'cmsu_roles' for Moodle
    return $DB->get_record('cmsu_roles', ['id' => $id], '*', IGNORE_MISSING);
}

/**
 * Map is_imported value to human-readable source.
 *
 * @param mixed $flag
 * @return string
 */
function import_source_value($flag): string
{
    if ($flag === 't' || $flag === 'true' || $flag === true || $flag === 1 || $flag === '1') {
        return 'Corp LMS';
    }
    if ($flag === 'f' || $flag === 'false' || $flag === false || $flag === 0 || $flag === '0') {
        return 'Moodle';
    }
    return '';
}

// Fetch employee info (ASM scope)
$get_asm_id = "SELECT *
                 FROM {cmsu_employees}
                WHERE email = :email
                  AND job_title = :job_title";

$params_emp = [
    'email'     => $USER->email,
    'job_title' => 'Mgr Area Svc'
];
$employee = $DB->get_record_sql($get_asm_id, $params_emp);

// Base query
$sql = "
    SELECT
        ce.*,
        emp.*
    FROM {cmsu_ce_learning} ce
    INNER JOIN {cmsu_employees} emp
        ON ce.ce_id = emp.emp_id";

$wheres = [];
$params = [];

// Manager scope (restrict to records under this manager)
if (!empty($employee) && !empty($employee->emp_id)) {
    $wheres[] = "emp.manager_id = :manager_id";
    $params['manager_id'] = $employee->emp_id;
}

/* ===== Filters (all OPTIONAL) ===== */

// System General Name
// (param system_config_name actually contains ce.system_general_name)
if ($systemconfigname !== null && $systemconfigname !== '') {
    $wheres[] = "ce.system_general_name = :sysgen";
    $params['sysgen'] = $systemconfigname;
}

// Role / Skill Level (the dropdown passes skill_level id)
if ($rolename !== null && $rolename !== '') {
    $wheres[] = "ce.skill_level = :skill";
    $params['skill'] = $rolename;
}

// Customer Engineer (emp_id)
if ($ddl_customer_eng !== null && $ddl_customer_eng !== '') {
    $wheres[] = "emp.emp_id = :emp_id";
    $params['emp_id'] = $ddl_customer_eng;
}

// Achievement Type
if ($achievement_type !== null && $achievement_type !== '') {
    $wheres[] = "ce.achievement_type = :achievement_type";
    $params['achievement_type'] = $achievement_type;
}

// Source (is_imported) - using "true"/"false" strings like DB
if ($source !== null && $source !== '') {
    $wheres[] = "ce.is_imported = :is_imported";
    $params['is_imported'] = $source;   // "true" or "false"
}

// Grand Fathered (yes / no) – case-insensitive compare
if ($grandfathered !== null && $grandfathered !== '') {
    $wheres[] = "LOWER(ce.grand_fathered) = :grand_fathered";
    $params['grand_fathered'] = strtolower($grandfathered); // 'yes' or 'no'
}

// Append WHERE if we have any conditions
if (!empty($wheres)) {
    $sql .= " WHERE " . implode(' AND ', $wheres);
}

$sql .= " ORDER BY ce.ce_id, emp.emp_id";

try {
    $rs = $DB->get_recordset_sql($sql, $params);

    if ($download) {
        // ===== CSV EXPORT BRANCH =====
        $filename = 'ce_learning_progress_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Optional: UTF-8 BOM for Excel
        // fwrite($output, "\xEF\xBB\xBF");

        // Header row
        fputcsv($output, [
            'CE',
            'System General Name',
            'Skill Level',
            'Achievement Type',
            'Training Status',
            'Grand Fathered',
            'Source',
            'System Config Name',
            'Date'
        ]);

        foreach ($rs as $row) {
            // Look up role name based on skill_level
            if (!empty($row->skill_level)) {
                $role = get_cmsu_role_by_id((int)$row->skill_level);
                $roleName = ($role && isset($role->name)) ? $role->name : '';
            } else {
                $roleName = '';
            }

            $sourceText = import_source_value($row->is_imported);

            fputcsv($output, [
                $row->full_name ?? '',
                $row->system_general_name ?? '',
                $roleName,
                $row->achievement_type ?? '',
                $row->training_status ?? '',
                $row->grand_fathered ?? '',
                $sourceText,
                $row->system_config_name ?? '',
                $row->created_on ?? '',
            ]);
        }

        $rs->close();
        fclose($output);
        die();
    } else {
        // ===== JSON BRANCH (AJAX) =====
        header('Content-Type: application/json; charset=utf-8');

        $data = [];

        foreach ($rs as $row) {
            // Look up role name based on skill_level
            if (!empty($row->skill_level)) {
                $role = get_cmsu_role_by_id((int)$row->skill_level);
                if ($role && isset($role->name)) {
                    $row->role_name = $role->name;
                } else {
                    $row->role_name = null;
                }
            } else {
                $row->role_name = null;
            }

            // If you don't want to expose raw skill_level:
            unset($row->skill_level);

            $data[] = $row;
        }
        $rs->close();

        echo json_encode($data);
        die();
    }
} catch (dml_exception $e) {
    if ($download) {
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Error generating export.';
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Query execution failed']);
    }
    die();
} catch (Throwable $t) {
    if ($download) {
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Unexpected error during export.';
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Unexpected error']);
    }
    die();
}
