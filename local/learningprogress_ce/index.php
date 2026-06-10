<?php
require_once(__DIR__ . '/../../config.php');
require_login();

global $USER, $DB;

$PAGE->set_url(new moodle_url('/local/learning_progress/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('CE Learning Path Progress Report');

echo $OUTPUT->header();

/* ===== Initial load: ALL records within manager scope ===== */
$get_asm_id = "SELECT * FROM {cmsu_employees}
               WHERE email = :email AND job_title = :job_title";
$params_emp = [
    'email'     => $USER->email,
    'job_title' => 'Mgr Area Svc'
];
$employee = $DB->get_record_sql($get_asm_id, $params_emp);

$sql_init = "
    SELECT
        ce.*,
        emp.*
    FROM {cmsu_ce_learning} ce
    INNER JOIN {cmsu_employees} emp
        ON ce.ce_id = emp.emp_id
    WHERE 1=1
";
$params_init = [];

if (!empty($employee) && !empty($employee->emp_id)) {
    $sql_init .= " AND emp.manager_id = :manager_id";
    $params_init['manager_id'] = $employee->emp_id;
}

$sql_init .= " ORDER BY ce.ce_id, emp.emp_id";

$initialrows = [];
try {
    $rs = $DB->get_recordset_sql($sql_init, $params_init);
    foreach ($rs as $row) {
        $initialrows[] = $row;
    }
    $rs->close();
} catch (Throwable $t) {
    // Swallow on page load
}

/* ===== Helper display functions ===== */
function sv($v)
{
    return is_null($v) ? '' : s($v);
}

function import_source($flag)
{
    // Support multiple representations: t/f, true/false, 1/0, strings/booleans
    if ($flag === 't' || $flag === 'true' || $flag === true || $flag === 1 || $flag === '1') {
        return 'Corp LMS';
    }
    if ($flag === 'f' || $flag === 'false' || $flag === false || $flag === 0 || $flag === '0') {
        return 'Moodle';
    }
    return '';
}

/* ===== Customer Engineers for dropdown – restricted to manager scope ===== */
$engineers = [];
try {
    $ce_sql = "
        SELECT DISTINCT e.emp_id, e.full_name
        FROM {cmsu_ce_learning} l
        INNER JOIN {cmsu_employees} e ON l.ce_id = e.emp_id
        WHERE 1=1
    ";
    $ce_params = [];
    if (!empty($employee) && !empty($employee->emp_id)) {
        $ce_sql .= " AND e.manager_id = :mgr_id";
        $ce_params['mgr_id'] = $employee->emp_id;
    }
    $ce_sql .= " ORDER BY e.full_name ASC";
    $engineers = $DB->get_records_sql($ce_sql, $ce_params);
} catch (Throwable $t) {
    $engineers = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CE Learning Progress Report</title>

    <!-- Custom styles for this page -->
    <link rel="stylesheet" type="text/css" href="learning_progress.css">

    <!-- jQuery only (no Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="lp-wrapper">
        <h2 class="lp-title">CE Learning Progress Report</h2>

        <!-- Filters Card -->
        <div class="lp-filter-card">

            <!-- Download button (top-right) -->
            <div class="lp-download-bar">
                <button type="button" id="downloadCsv" class="lp-btn lp-btn-primary">
                    Download CSV
                </button>
            </div>

            <form id="filterForm">
                <!-- Row 1: Modality + System -->
                <div class="lp-form-row">
                    <div class="lp-form-group lp-field">
                        <label for="modality_name">Modality : <span class="required">*</span></label>
                        <select id="modality_name" class="lp-input" name="modality_name">
                            <option value="">Loading modalities...</option>
                        </select>
                    </div>

                    <div class="lp-form-group lp-field">
                        <label for="system_config_name">System General Name: <span class="required">*</span></label>
                        <select class="lp-input" id="system_config_name" name="system_config_name" disabled>
                            <option value="">Select System General Name</option>
                        </select>
                    </div>
                </div>

                <!-- Row 2: Role + Customer Engineer -->
                <div class="lp-form-row">
                    <div class="lp-form-group lp-field">
                        <label for="role_name">Skill Level / Role:</label>
                        <select class="lp-input" id="role_name" name="role_name">
                            <option value="">Select Role</option>
                        </select>
                    </div>

                    <div class="lp-form-group lp-field">
                        <label for="ddl_customer_eng">Customer Engineer:</label>
                        <select class="lp-input" id="ddl_customer_eng" name="ddl_customer_eng">
                            <option value="">Select Customer Engineer</option>
                            <?php
                            if (!empty($engineers)) {
                                foreach ($engineers as $record) {
                                    echo '<option value="' . $record->emp_id . '">' . format_string($record->full_name) . '</option>';
                                }
                            } else {
                                echo '<option value="">No engineers found</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Row 3: Achievement Type + Source + Grand Fathered -->
                <div class="lp-form-row">
                    <div class="lp-form-group lp-field">
                        <label for="achievement_type">Achievement Type:</label>
                        <select class="lp-input" id="achievement_type" name="achievement_type">
                            <option value="">Select Achievement Type</option>
                        </select>
                    </div>

                    <div class="lp-form-group lp-field">
                        <label for="source">Source:</label>
                        <select class="lp-input" id="source" name="source">
                            <option value="">Select Source</option>
                            <!-- pass "true"/"false" as strings -->
                            <option value="true">Corp LMS</option>
                            <option value="false">Moodle</option>
                        </select>
                    </div>

                    <div class="lp-form-group lp-field">
                        <label for="grand_fathered">Grand Fathered:</label>
                        <select class="lp-input" id="grand_fathered" name="grand_fathered">
                            <option value="">Select Grand Fathered</option>
                            <!-- lowercase values; server compares case-insensitively -->
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="lp-form-row">
                    <div class="lp-form-group lp-actions">
                        <button type="submit" id="find" class="lp-btn lp-btn-primary">Search</button>
                        <button type="button" id="resetFilters" class="lp-btn lp-btn-secondary">Reset</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Loader + Table -->
        <div id="loader">
            <img src="loader.gif" alt="Loading...">
            <p>Loading data, please wait...</p>
        </div>

        <div class="lp-table-wrapper">
            <table class="lp-table">
                <thead>
                    <tr>
                        <th>CE</th>
                        <th>System General Name</th>
                        <th>Skill Level</th>
                        <th>Achievement Type</th>
                        <th>Training Status</th>
                        <th>Grand Fathered</th>
                        <th>Source</th>
                        <th>System Config Name</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="resultsTableBody">
                    <?php if (!empty($initialrows)) : foreach ($initialrows as $r) :
                            $role = get_cmsu_role_by_id($r->skill_level);
                    ?>
                            <tr>
                                <td><?php echo sv($r->full_name); ?></td>
                                <td><?php echo sv($r->system_general_name); ?></td>
                                <td><?php echo sv($role ? $role->name : ''); ?></td>
                                <td><?php echo sv($r->achievement_type); ?></td>
                                <td><?php echo sv($r->training_status); ?></td>
                                <td><?php echo sv($r->grand_fathered); ?></td>
                                <td><?php echo sv(import_source($r->is_imported)); ?></td>
                                <td><?php echo sv($r->system_config_name); ?></td>
                                <td><?php echo sv($r->created_on); ?></td>
                            </tr>
                        <?php endforeach;
                    else : ?>
                        <tr>
                            <td colspan="9" style="text-align:center;">No records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    function get_cmsu_role_by_id(int $id): ?stdClass
    {
        global $DB;
        // In Moodle, you omit the mdl_ prefix in table name.
        $record = $DB->get_record('cmsu_roles', ['id' => $id], '*', IGNORE_MISSING);

        return $record ?: null;
    }
    ?>

    <script>
        $(function() {
            /* ===== Load modalities (value = TEXT) ===== */
            $.ajax({
                url: 'get_modalities.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    $('#modality_name').empty().append('<option value="">Select Modality</option>');
                    $.each(response, function(_, m) {
                        $('#modality_name').append('<option value="' + (m.name || '') + '">' + (m.name || '') + '</option>');
                    });
                },
                error: function() {
                    $('#modality_name').empty().append('<option value="">Error loading modalities</option>');
                }
            });

            /* ===== System depends on modality (no auto-submit) ===== */
            $('#system_config_name').prop('disabled', true);
            $('#modality_name').on('change', function() {
                const selectedModality = ($(this).val() || '').trim();
                if (selectedModality) {
                    $.ajax({
                        url: 'get_system_configs.php',
                        type: 'GET',
                        data: {
                            modality_name: selectedModality
                        },
                        dataType: 'json',
                        success: function(response) {
                            $('#system_config_name').empty().append('<option value="">Select System General Name</option>');
                            $.each(response, function(_, sc) {
                                $('#system_config_name').append('<option value="' + (sc.system_config_name || '') + '">' + (sc.system_config_name || '') + '</option>');
                            });
                            $('#system_config_name').prop('disabled', false);
                        },
                        error: function() {
                            $('#system_config_name').empty().append('<option value="">Error loading system configs</option>').prop('disabled', true);
                        }
                    });
                } else {
                    $('#system_config_name').empty().append('<option value="">Select System General Name</option>').prop('disabled', true);
                }
            });

            /* ===== Load roles (value = id) ===== */
            function loadRoles() {
                $.ajax({
                    url: 'get_roles.php',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        $('#role_name').empty().append('<option value="">Select Role</option>');
                        $.each(response, function(_, role) {
                            $('#role_name').append('<option value="' + (role.id || '') + '">' + (role.role || '') + '</option>');
                        });
                    },
                    error: function() {
                        $('#role_name').empty().append('<option value="">Error loading roles</option>');
                    }
                });
            }
            loadRoles();

            /* ===== Load achievement types (value = TEXT) ===== */
            function loadAchievementTypes() {
                $.ajax({
                    url: 'get_achievement_types.php',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        $('#achievement_type').empty().append('<option value="">Select Achievement Type</option>');
                        $.each(response, function(_, item) {
                            $('#achievement_type').append('<option value="' + (item.achievement_type || '') + '">' + (item.achievement_type || '') + '</option>');
                        });
                    },
                    error: function() {
                        $('#achievement_type').empty().append('<option value="">Error loading achievement types</option>');
                    }
                });
            }
            loadAchievementTypes();

            /* ===== Search submit – send only non-empty filters ===== */
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                $('#loader').show();
                $('#find').prop('disabled', true);

                const payload = {};
                const mod = ($('#modality_name').val() || '').trim();
                const sys = ($('#system_config_name').val() || '').trim();
                const role = ($('#role_name').val() || '').trim();
                const ce = ($('#ddl_customer_eng').val() || '').trim();
                const ach = ($('#achievement_type').val() || '').trim();
                const src = ($('#source').val() || '').trim(); // "true" / "false"
                const gf = ($('#grand_fathered').val() || '').trim(); // "yes" / "no"

                if (mod) payload.modality_name = mod;
                if (sys) payload.system_config_name = sys;
                if (role) payload.role_name = role;
                if (ce) payload.ddl_customer_eng = ce;
                if (ach) payload.achievement_type = ach;
                if (src) payload.source = src;
                if (gf) payload.grand_fathered = gf;

                $.ajax({
                    url: 'get_learning_path_datav2.php',
                    type: 'POST',
                    data: payload,
                    dataType: 'json'
                }).done(function(resp) {
                    const $tb = $('#resultsTableBody').empty();

                    if (resp && !Array.isArray(resp) && resp.error) {
                        $tb.append('<tr><td colspan="9" style="color:#b91c1c;">Server error: ' +
                            (resp.message || resp.error) + '</td></tr>');
                        return;
                    }

                    if (!Array.isArray(resp) || resp.length === 0) {
                        $tb.append('<tr><td colspan="9" style="text-align:center;">No records found.</td></tr>');
                        return;
                    }

                    $.each(resp, function(_, row) {
                        const srcTxt =
                            (row.is_imported === 't' || row.is_imported === 'true' || row.is_imported === true || row.is_imported === 1 || row.is_imported === '1') ? 'Corp LMS' :
                            (row.is_imported === 'f' || row.is_imported === 'false' || row.is_imported === false || row.is_imported === 0 || row.is_imported === '0') ? 'Moodle' : '';

                        $tb.append(
                            '<tr>' +
                            '<td>' + (row.full_name || '') + '</td>' +
                            '<td>' + (row.system_general_name || '') + '</td>' +
                            '<td>' + (row.role_name || '') + '</td>' +
                            '<td>' + (row.achievement_type || '') + '</td>' +
                            '<td>' + (row.training_status || '') + '</td>' +
                            '<td>' + (row.grand_fathered || '') + '</td>' +
                            '<td>' + srcTxt + '</td>' +
                            '<td>' + (row.system_config_name || '') + '</td>' +
                            '<td>' + (row.created_on || '') + '</td>' +
                            '</tr>'
                        );
                    });
                }).fail(function() {
                    alert('An error occurred while fetching the data.');
                }).always(function() {
                    $('#loader').hide();
                    $('#find').prop('disabled', false);
                });
            });

            /* ===== Download CSV – uses same filters, opens file download ===== */
            $('#downloadCsv').on('click', function() {
                const params = {};
                const mod = ($('#modality_name').val() || '').trim();
                const sys = ($('#system_config_name').val() || '').trim();
                const role = ($('#role_name').val() || '').trim();
                const ce = ($('#ddl_customer_eng').val() || '').trim();
                const ach = ($('#achievement_type').val() || '').trim();
                const src = ($('#source').val() || '').trim(); // "true" / "false"
                const gf = ($('#grand_fathered').val() || '').trim(); // "yes" / "no"

                if (mod) params.modality_name = mod;
                if (sys) params.system_config_name = sys;
                if (role) params.role_name = role;
                if (ce) params.ddl_customer_eng = ce;
                if (ach) params.achievement_type = ach;
                if (src) params.source = src;
                if (gf) params.grand_fathered = gf;

                const query = new URLSearchParams(params).toString();
                const url = 'get_learning_path_datav2.php?download=1' + (query ? '&' + query : '');
                window.location = url;
            });

            /* ===== Reset button – clear filters & reload page ===== */
            $('#resetFilters').on('click', function() {
                window.location.reload();
            });
        });
    </script>

</body>

</html>
<?php echo $OUTPUT->footer();
