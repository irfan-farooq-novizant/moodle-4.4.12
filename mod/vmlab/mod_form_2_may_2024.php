<?php

// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * The main mod_vmlab configuration form.
 *
 * @package     mod_vmlab
 * @copyright   2024 IOMAD <you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot.'/course/moodleform_mod.php');

/**
 * Module instance settings form.
 *
 * @package     mod_vmlab
 * @copyright   2024 IOMAD <you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

class mod_vmlab_mod_form extends moodleform_mod {
    /**
     * Defines forms elements
     */

    public function definition() {
        global $CFG ,$DB;
        $mform = $this->_form;
        // Adding the "general" fieldset, where all the common settings are shown.
        $mform->addElement('header', 'general', get_string('general', 'form'));

        // Adding the standard "name" field.
        $mform->addElement('text', 'name', get_string('vmlabname', 'mod_vmlab'), array('size' => '64'));
        if (!empty($CFG->formatstringstriptags)) {
            $mform->setType('name', PARAM_TEXT);
        } else {
            $mform->setType('name', PARAM_CLEANHTML);
        }
        
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');
        $mform->addHelpButton('name', 'vmlabname', 'mod_vmlab');

        // Adding the standard "intro" and "introformat" fields.
        $this->standard_intro_elements();

        // if ($CFG->branch >= 29) {
        //     $this->standard_intro_elements();
        // } else {
        //     $this->add_intro_editor();
        // }

        // Adding the rest of mod_vmlab settings, spreading all them into this fieldset
       // ... or adding more fieldsets ('header' elements) if needed for better logic.
       
        // $mform->addElement('static', 'label1', 'vmlabsettings', get_string('vmlabsettings', 'mod_vmlab'));
        // $mform->addElement('header', 'vmlabfieldset', get_string('vmlabfieldset', 'mod_vmlab'));
        
        // Custom Fields START
        $mform->addElement('header', 'getmachines1', 'Select Image Type');
        $radioarray=array();
        $radioarray[] = $mform->createElement('radio', 'getmachines', '', get_string('option1', 'mod_vmlab'), 'singlevm','');
        $radioarray[] = $mform->createElement('radio', 'getmachines', '', get_string('option2', 'mod_vmlab'), 'multivm', '');
        $mform->addGroup($radioarray, 'radioar', '', array(' '), false);            

        // Adding dependent dropdown 1
        $mform->addElement('select', 'ddlsinglevm', '', array(),  'style="position: relative; left: 0%; margin-top:0px;"');
        // Adding dependent dropdown 2
        $mform->addElement('select', 'ddlmultivm', '', array(), 'style="position: relative; left: 0%; margin-top:0px;"');
        $mform->addElement('text', 'ddlselected', ''); // Replace 'hidden_field_name' with your desired field name

        global $DB;
         $lessons = $DB->get_records_sql("SELECT * FROM mdl_lesson");         
        $options = array('' => get_string('none'));
            foreach ($lessons as $lesson) {
                    $options[$lesson->id] = format_string($lesson->name, true);
            }

        // $options = array(
        //     '' => 'Select Lessons',
        //     '1' => 'Lesson1',
        //     '2' => 'Lesson2',
        //     '3' => 'Lesson3',
        //     '4' => 'Lesson4' 
        // );

        $select = $mform->addElement('select', 'selectlessons', get_string('selectlessons', 'mod_vmlab'), $options);
        // $select->setSelected('');
        $mform->addRule('selectlessons', null, 'required', null, 'client');
      //  $mform->addRule('getmachines', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');
        $mform->addHelpButton('selectlessons', 'selectlessons', 'mod_vmlab');
        // Custom Fields Ends

        // Add standard elements.
        $this->standard_coursemodule_elements();

        // Add standard buttons.
        $this->add_action_buttons();
    }
}
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
//    require(['jquery'], function($) {
    $(document).ready(function() {
        // Hide dropdowns initially
        $('#id_ddlsinglevm, #id_ddlmultivm').hide();
        $('#id_ddlselected').hide();
        // Show/hide dropdowns based on selected radio button
        $('input[name=getmachines1]').change(function() {               
            var selectedValue = $('input[name="getmachines"]:checked').val();

            alert(selectedValue);

            var selectedValue = $(this).val();
            if (selectedValue === 'singlevm') {                 
            $.ajax({
                url: M.cfg.wwwroot + '/mod/vmlab/single_vm.php', // URL of your Moodle PHP script
                type: 'POST', // Use POST method for Moodle AJAX handling
                dataType: 'json', // Data type expected from the server
                data: {
                    // You can pass any additional parameters here if needed
                },

                success: function(response) {
                    // Parse the JSON response
                   // var data = JSON.parse(response);                                  
                    // Populate multivm dropdown
                    $('#id_ddlsinglevm').empty();
                    var dropdown = $('#id_ddlsinglevm'); // Change 'multivmDropdown' to the actual ID of your dropdown list
                    $('#id_ddlsinglevm').append($('<option></option>').attr('value', '').text('-- Select --'));

                        $.each(response, function(index, obj) {
                            // Append option to dropdown list
                            dropdown.append($('<option></option>').attr('value', obj.id).text(obj.imagename));
                        });                
                },
                error: function(xhr, status, error) {
                    // Handle errors
                    console.error(xhr.responseText);
                }
            });

                $('#id_ddlsinglevm').show();
                $('#id_ddlmultivm').hide();
            } else if (selectedValue === 'multivm') {

            $.ajax({
                url: M.cfg.wwwroot + '/mod/vmlab/multi_vm.php', // URL of your Moodle PHP script
                type: 'POST', // Use POST method for Moodle AJAX handling
                dataType: 'json', // Data type expected from the server
                data: {
                    // You can pass any additional parameters here if needed
                },

                success: function(response) {
                    // Parse the JSON response
                   // var data = JSON.parse(response);                                  
                    // Populate multivm dropdown
                    $('#id_ddlmultivm').empty();
                    var dropdown = $('#id_ddlmultivm'); // Change 'multivmDropdown' to the actual ID of your dropdown list
                    $('#id_ddlmultivm').append($('<option></option>').attr('value', '').text('-- Select --'));

                        $.each(response, function(index, obj) {
                            // Append option to dropdown list
                            dropdown.append($('<option></option>').attr('value', obj.id).text(obj.comboname));
                        });                
                },

                error: function(xhr, status, error) {

                    // Handle errors
                    console.error(xhr.responseText);
                }
            });

                $('#id_ddlsinglevm').hide();
                $('#id_ddlmultivm').show();
            }
        });

    // Update hidden input field when dropdown value changes
    $('#id_ddlmultivm').change(function() {
//        $('#id_ddlselected').val('');
        $('#id_ddlselected').val($(this).val());
    });

    $('#id_ddlsinglevm').change(function() {
       // $('#id_ddlselected').val('');
        $('#id_ddlselected').val($(this).val());
    });

    });

//});

</script>