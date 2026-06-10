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
 * Library of interface functions and constants.
 *
 * @package     mod_vmlab
 * @copyright   2024 IOMAD <you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Return if the plugin supports $feature.
 *
 * @param string $feature Constant representing the feature.
 * @return true | null True if the feature is supported, null otherwise.
 */
function vmlab_supports($feature) {
    switch ($feature) {
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_BACKUP_MOODLE2:
            return true;
        default:
            return null;
    }
}

/**
 * Saves a new instance of the mod_vmlab into the database.
 *
 * Given an object containing all the necessary data, (defined by the form
 * in mod_form.php) this function will create a new instance and return the id
 * number of the instance.
 *
 * @param object $moduleinstance An object from the form.
 * @param mod_vmlab_mod_form $mform The form.
 * @return int The id of the newly inserted record.
 */

 
function vmlab_add_instance($moduleinstance, $mform = null) {
    global $DB, $USER, $CFG;
    
    require_once(__DIR__ . '/api_url_vmlab.php');

    require_once($CFG->dirroot.'/jwt_api.php');

    $moduleinstance->timecreated = time();
    $id = $DB->insert_record('vmlab', $moduleinstance);

    // ==================Get Single IMAGE details START=================//
      $url_single_vm = $api_url_vmlab . "/api/image/get";
      

//    $url_single_vm = 'http://cmsuvmabackend.azurewebsites.net/api/image/get';
        // Fetch JSON data from the URL
        $json_data_single = fn_call_api_with_out_data($url_single_vm);  
       // $json_data = file_get_contents($url_single_vm);

        // Decode JSON string to PHP array
        $data = json_decode($json_data_single, true);
        // Function to filter data based on ID
        function filterById($array, $id) {
            $filtered_data = array();
            foreach ($array as $item) {
                if ($item['id'] == $id) {
                    $filtered_data[] = $item;
                }
            }
            return $filtered_data;
        }

        // Filter data based on ID
        $id_to_filter = $moduleinstance->ddlsinglevm; // Change this ID as needed
        $filtered_data = filterById($data, $id_to_filter);
        // Display filtered data
        $get_json_encode=json_encode($filtered_data, JSON_PRETTY_PRINT);
        // Decode JSON string to PHP array
        $data = json_decode($get_json_encode, true);
        
        // Access modality and imagename
        if (!empty($data) && is_array($data)) {
            foreach ($data as $item) {
                $modality = $item['modality'];
                $imagename = $item['imagename'];
                $vm_host = $item['host'];
        

                // Do something with $modality and $imagename, such as printing them
               // echo "Modality: $modality, Imagename: $imagename";

            }
        }

         //=======================Get Single IMAGE details END==============//

        // ==================Get Multi IMAGE details START=================//
        $url_mult_vm = $api_url_vmlab . "/api/multivm/get";
//        $url_mult_vm = 'http://cmsuvmabackend.azurewebsites.net/api/multivm/get';
        // Fetch JSON data from the URL
        $json_data = fn_call_api_with_out_data($url_mult_vm);
       // $json_data = file_get_contents($url_mult_vm);

        // Decode JSON string to PHP array
        $data = json_decode($json_data, true);
        // Function to filter data based on ID
        function filterById_m($array, $id) {
            $filtered_data = array();
            foreach ($array as $item) {
                if ($item['id'] == $id) {
                    $filtered_data[] = $item;
                }
            }
            return $filtered_data;
        }
        // Filter data based on ID
        $id_to_filter = $moduleinstance->ddlmultivm; // Change this ID as needed
        $filtered_data = filterById_m($data, $id_to_filter);
        // Display filtered data
        $get_json_encode=json_encode($filtered_data, JSON_PRETTY_PRINT);
        // Decode JSON string to PHP array
        $data = json_decode($get_json_encode, true);
        // Access modality and imagename
        if (!empty($data) && is_array($data)) {
            foreach ($data as $item) {
                $comboname = $item['comboname'];
                $vm_host = $item['host'];

                // Do something with $modality and $imagename, such as printing them
//                echo "Modality: $modality, Imagename: $comboname";print_r($comboname);


}
        }
    //=======================Get Multi IMAGE details END=================//

    $configobj=new stdClass();
    $configobj->image_type=$moduleinstance->getmachines;
    $configobj->lesson_id=$moduleinstance->selectlessons;
    $configobj->course_id=$moduleinstance->course;
    $configobj->module_id= $id;    
    $configobj->added_on=date('Y-m-d H:i:s');
    $configobj->image_id= $moduleinstance->ddlsinglevm;
    $configobj->multivm_id= $moduleinstance->ddlmultivm;
    $configobj->added_by= $USER->id;
    $configobj->image_name= $imagename;
    $configobj->multivm_name= $comboname;
    $configobj->modality= $modality;
    $configobj->vm_host= $vm_host;
    
    // print_r($configobj);
    // exit;

    //    $instruction->module_id=$moduleinstance->id;
    $instuction_id = $DB->insert_record('cmsu_vmlab_config', $configobj);
    return $id;
}

/**
 * Updates an instance of the mod_vmlab in the database.
 *
 * Given an object containing all the necessary data (defined in mod_form.php),
 * this function will update an existing instance with new data.
 *
 * @param object $moduleinstance An object from the form in mod_form.php.
 * @param mod_vmlab_mod_form $mform The form.
 * @return bool True if successful, false otherwise.
 */

 function vmlab_update_instance($moduleinstance, $mform = null) {
    global $DB, $USER,$CFG;
    require_once(__DIR__ . '/api_url_vmlab.php');
    require_once($CFG->dirroot.'/jwt_api.php');

    $moduleinstance->timemodified = time();
    $moduleinstance->id = $moduleinstance->instance;
    $DB->update_record('vmlab', $moduleinstance);
    
    // Default values to prevent undefined variables
    $imagename = ''; 
    $comboname = ''; 
    
    $url_single_vm = $api_url_vmlab . "/api/image/get";

    // ==================Get Single IMAGE details==================//
//    $url_single_vm = 'http://cmsuvmabackend.azurewebsites.net/api/image/get';
   // $json_data = file_get_contents($url_single_vm);
    $json_data = fn_call_api_with_out_data($url_single_vm);

    $data = json_decode($json_data, true);

    $id_to_filter = $moduleinstance->ddlsinglevm;

    // print_r($id_to_filter);
    // exit;

    foreach ($data as $item) {
        if ($item['id'] == $id_to_filter) {
            $imagename = $item['imagename'];
            $vm_host = $item['host'];
            break;
        }
    }
    $url_mult_vm = $api_url_vmlab . "/api/multivm/get";
    // ==================Get Multi IMAGE details==================//
    //$url_mult_vm = 'http://cmsuvmabackend.azurewebsites.net/api/multivm/get';
    $json_data = fn_call_api_with_out_data($url_mult_vm);

//    $json_data = file_get_contents($url_mult_vm);
    $data = json_decode($json_data, true);

    $id_to_filter = $moduleinstance->ddlmultivm;
    foreach ($data as $item) {
        if ($item['id'] == $id_to_filter) {
            $comboname = $item['comboname'];
            $vm_host = $item['host'];

            break;
        }
    }

    // ==================Update Config Table=================//
    $sql = "UPDATE {cmsu_vmlab_config} 
    SET image_type = :image_type, lesson_id = :lesson_id, updated_on = :updated_on, 
        image_id = :image_id, multivm_id = :multivm_id, updated_by = :updated_by, 
        image_name = :image_name, multivm_name = :multivm_name, vm_host=:vm_host
    WHERE module_id = :module_id";

        $params = [
        'image_type' => $moduleinstance->getmachines,
        'lesson_id' => $moduleinstance->selectlessons,
        'updated_on' => date('Y-m-d H:i:s'),
        'image_id' => $moduleinstance->ddlsinglevm,
        'multivm_id' => $moduleinstance->ddlmultivm,
        'updated_by' => $USER->id,
        'image_name' => $imagename,
        'multivm_name' => $comboname,
        'module_id' => $moduleinstance->instance,
        'vm_host'=>$vm_host
        ];

        $DB->execute($sql, $params);
        echo "SQL executed!";

        return true;
        }

/**
 * Removes an instance of the mod_vmlab from the database.
 *
 * @param int $id Id of the module instance.
 * @return bool True if successful, false on failure.
 */
function vmlab_delete_instance($id) {
    global $DB;
    $exists = $DB->get_record('vmlab', array('id' => $id));
    if (!$exists) {
        return false;
    }
    
    $DB->delete_records('vmlab', array('id' => $id));    
    $DB->delete_records('cmsu_vmlab_config', conditions: array('module_id' => $id));
    
    return true;
}
