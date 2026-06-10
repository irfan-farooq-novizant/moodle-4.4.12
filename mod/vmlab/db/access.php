<?php

/**
 * Plugin capabilities
 *
 * @package    mod_dualscreens
 * @copyright  2024 Inam Ullah
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
$capabilities = array(
    'mod/dualscreens:view' => array(
        'captype' => 'read',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'guest' => CAP_ALLOW,
            'student' => CAP_ALLOW,
            'teacher' => CAP_ALLOW,
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        )
    ),

    'mod/dualscreens:addinstance' => array(
        'riskbitmask' => RISK_XSS,

        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ),
        'clonepermissionsfrom' => 'moodle/course:manageactivities'
    ),

//     'mod/dualscreens:submit' => array(

//         'captype' => 'write',
//         'contextlevel' => CONTEXT_MODULE,
//         'archetypes' => array(
//             'student' => CAP_ALLOW
//         )
//     ),

//     'mod/dualscreens:grade' => array(
//         'riskbitmask' => RISK_XSS,

//         'captype' => 'write',
//         'contextlevel' => CONTEXT_MODULE,
//         'archetypes' => array(
//             'teacher' => CAP_ALLOW,
//             'editingteacher' => CAP_ALLOW,
//             'manager' => CAP_ALLOW
//         )
//     ),

//     'mod/dualscreens:exportownsubmission' => array(

//         'captype' => 'read',
//         'contextlevel' => CONTEXT_MODULE,
//         'archetypes' => array(
//             'teacher' => CAP_ALLOW,
//             'editingteacher' => CAP_ALLOW,
//             'manager' => CAP_ALLOW,
//             'student' => CAP_ALLOW,
//         )
//     ),
// );
?>