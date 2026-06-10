<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Edit/create group
 *
 * @package    local_iomadlearninpath
 * @copyright  2018 Howard Miller (howardsmiller@gmail.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_iomad_learningpath\forms;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

use moodleform;

class editgroup_form extends moodleform {

    /**
     * Usual form definition stuff
     */

    public function definition() {
        global $CFG, $DB;

        $mform = $this->_form;

        // Learning Path Id
        $mform->addElement('hidden', 'learningpath');
        $mform->setType('learningpath', PARAM_INT);

        // Group id
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        // Group name
        $mform->addElement('text', 'name', get_string('groupname', 'local_iomad_learningpath'), ['size' => 50]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addHelpButton('name', 'groupname', 'local_iomad_learningpath');
        $mform->addRule('name', get_string('required'), 'required');
        $mform->addElement('selectyesno', 'sequence', get_string('sequential', 'local_iomad_learningpath'));
        
        $learningpath_id = required_param('learningpath', PARAM_INT);

        $get_groups = $DB->get_records_sql("SELECT * from mdl_iomad_learningpathgroup where learningpath='$learningpath_id'");
        $select_group= array();
        foreach ($get_groups as $get_groups_key) {
            $select_group[$get_groups_key->id]=$get_groups_key->name;
        }        
        //added by inam start
        $mform->addElement('select', 'prerequisite', get_string('presedence', 'local_iomad_learningpath'), $select_group);
        $mform->getElement('prerequisite')->setMultiple(true);
        //added by inam END
        // Buttons
        $this->add_action_buttons();
    }

}

