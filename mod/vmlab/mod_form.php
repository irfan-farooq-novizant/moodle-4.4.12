<?php

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot.'/course/moodleform_mod.php');
require_once($CFG->dirroot.'/jwt_api.php');

class mod_vmlab_mod_form extends moodleform_mod {
    public function definition() {
        require_once(__DIR__ . '/../../api_url.php');

        global $CFG, $DB;
        $mform = $this->_form;

        // General settings
        $mform->addElement('header', 'general', get_string('general', 'form'));

        // Name field
        $mform->addElement('text', 'name', get_string('vmlabname', 'mod_vmlab'), ['size' => '64']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');
        $mform->addHelpButton('name', 'vmlabname', 'mod_vmlab');

        // Standard intro fields
        $this->standard_intro_elements();

        // Image Type Selection
        $mform->addElement('header', 'getmachines1', 'Select Image Type');

        // Fetch stored settings from cmsu_vmlab_config
        $instanceid = $this->current->instance ?? 0;
        $selectedlessonid = '';
        $image_type = '';
        $image_id = 0;
        $multivm_id = 0;

        if ($instanceid) {
            $record = $DB->get_record('cmsu_vmlab_config', ['module_id' => $instanceid], 'lesson_id, image_type, image_id, multivm_id');
            if ($record) {
                $selectedlessonid = $record->lesson_id ?? '';
                $image_type = $record->image_type ?? '';
                $image_id = $record->image_id ?? 0;
                $multivm_id = $record->multivm_id ?? 0;
            }
        }

        // Radio Buttons for Image Type
        $radioarray = [];
        $radioarray[] = $mform->createElement('radio', 'getmachines', '', get_string('option1', 'mod_vmlab'), 'singlevm');
        $radioarray[] = $mform->createElement('radio', 'getmachines', '', get_string('option2', 'mod_vmlab'), 'multivm');
        $mform->addGroup($radioarray, 'radioar', '', [' '], false);
        $mform->setDefault('getmachines', $image_type);

        // Fetch Single VM Images
        $url = $api_url . "/api/image/get";

        $response = fn_call_api_with_out_data($url);

        $data = json_decode($response, true);

        $options = ['' => 'Select Single Image'];
        foreach ($data as $image) {

                $options[$image['id']] = $image['imagename'];
                // $key = $image['id'] . ',' . $image['host'];
                // $options[ $key ] = $image['imagename'];
        }

        $mform->addElement('select', 'ddlsinglevm', 'Select Single Image', $options);
        $mform->setType('ddlsinglevm', PARAM_INT);
        $mform->setDefault('ddlsinglevm', $image_id);

        // Fetch Multi VM Images
        $url = $api_url . "/api/multivm/get";

        $response = fn_call_api_with_out_data($url);

        $data_multi_image = json_decode($response, true);
        $options_multi_image = ['' => 'Select Multi Image'];
        
        foreach ($data_multi_image as $multi_image) {
            $options_multi_image[$multi_image['id']] = $multi_image['comboname'];
        }

        $mform->addElement('select', 'ddlmultivm', 'Select Multi Image', $options_multi_image);
        $mform->setType('ddlmultivm', PARAM_INT);
        $mform->setDefault('ddlmultivm', $multivm_id);

        // Fetch Lesson Data
        $lessons = $DB->get_records_sql("SELECT id, name FROM {lesson}");
        $lesson_options = ['' => get_string('none')];
        foreach ($lessons as $lesson) {
            $lesson_options[$lesson->id] = format_string($lesson->name, true);
        }

        // Lesson Dropdown
        $mform->addElement('select', 'selectlessons', get_string('selectlessons', 'mod_vmlab'), $lesson_options);
        $mform->setType('selectlessons', PARAM_INT);
        $mform->setDefault('selectlessons', $selectedlessonid);
        $mform->addRule('selectlessons', null, 'required', null, 'client');
        $mform->addHelpButton('selectlessons', 'selectlessons', 'mod_vmlab');

        // Standard Moodle Course Elements
        $this->standard_coursemodule_elements();
        $this->add_action_buttons();

        // Add JavaScript for Dynamic Behavior
//        $this->add_js();
    }
}

?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready(function() {
    // Initially hide both dropdowns and labels
    $('#id_ddlsinglevm, #id_ddlmultivm').hide();
    $('#id_ddlsinglevm_label, #id_ddlmultivm_label').css("visibility", "hidden");

    // Show/hide dropdowns based on selected radio button
    $('input[name="getmachines"]').change(function() {               
        var selectedValue = $(this).val();

        if (selectedValue === 'singlevm') {                 
            $('#id_ddlsinglevm_label').css("visibility", "visible");
            $('#id_ddlmultivm_label').css("visibility", "hidden");

            $('#id_ddlsinglevm').show();
            $('#id_ddlmultivm').hide();
        } else if (selectedValue === 'multivm') {
            $('#id_ddlsinglevm_label').css("visibility", "hidden");
            $('#id_ddlmultivm_label').css("visibility", "visible");

            $('#id_ddlsinglevm').hide();
            $('#id_ddlmultivm').show();
        }
    });

    // Trigger change event if a radio button is already selected on page load
    $('input[name="getmachines"]:checked').trigger('change');
});

</script>