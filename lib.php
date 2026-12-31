<?php
// This file is part of Moodle - http://moodle.org/
//
// GNU GPL v3 or later.

defined('MOODLE_INTERNAL') || die();

/**
 * Serves the images embedded in answer statements and their explanations.
 */
function qtype_matrix_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $CFG;
    require_once($CFG->libdir . '/questionlib.php');
    question_pluginfile($course, $context, 'qtype_matrix', $filearea, $args, $forcedownload, $options);
}
