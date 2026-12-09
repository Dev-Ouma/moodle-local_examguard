<?php
// Course-module form hooks for local_examguard: add a per-activity on/off
// toggle to quiz and assignment settings forms, and persist it.

defined('MOODLE_INTERNAL') || die();

/** Modules that show the Exam Guard toggle. */
const LOCAL_EXAMGUARD_MODS = ['quiz', 'assign'];

/**
 * Add the "Enable Exam Guard" field to quiz/assignment settings forms.
 *
 * @param moodleform_mod $formwrapper
 * @param MoodleQuickForm $mform
 */
function local_examguard_coursemodule_standard_elements($formwrapper, $mform) {
    global $DB;

    $current = $formwrapper->get_current();
    $modname = $current->modulename ?? '';
    if (!in_array($modname, LOCAL_EXAMGUARD_MODS, true)) {
        return;
    }

    $mform->addElement('header', 'examguardheader', get_string('pluginname', 'local_examguard'));
    $mform->addElement('selectyesno', 'examguardenabled', get_string('activityenable', 'local_examguard'));
    $mform->addHelpButton('examguardenabled', 'activityenable', 'local_examguard');

    // Default on. For an existing activity, load its stored value.
    $default = 1;
    if (!empty($current->coursemodule)) {
        $stored = $DB->get_field('local_examguard', 'enabled', ['cmid' => $current->coursemodule]);
        if ($stored !== false) {
            $default = (int) $stored;
        }
    }
    $mform->setDefault('examguardenabled', $default);
}

/**
 * Persist the toggle when a quiz/assignment is saved.
 *
 * @param stdClass $data submitted form data (has ->coursemodule and ->modulename)
 * @param stdClass $course
 * @return stdClass
 */
function local_examguard_coursemodule_edit_post_actions($data, $course) {
    global $DB;

    if (!isset($data->examguardenabled) || empty($data->coursemodule)) {
        return $data;
    }
    if (!in_array($data->modulename ?? '', LOCAL_EXAMGUARD_MODS, true)) {
        return $data;
    }

    $enabled = $data->examguardenabled ? 1 : 0;
    $existing = $DB->get_record('local_examguard', ['cmid' => $data->coursemodule]);
    if ($existing) {
        $existing->enabled = $enabled;
        $DB->update_record('local_examguard', $existing);
    } else {
        $DB->insert_record('local_examguard', (object) ['cmid' => $data->coursemodule, 'enabled' => $enabled]);
    }

    return $data;
}
