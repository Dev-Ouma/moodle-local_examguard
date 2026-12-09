<?php
// Admin settings for local_examguard.

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_examguard', get_string('pluginname', 'local_examguard'));
    $ADMIN->add('localplugins', $settings);

    // Site-wide master kill switch (default on). Per-activity control lives in
    // each quiz/assignment's own settings form.
    $settings->add(new admin_setting_configcheckbox(
        'local_examguard/enabled',
        get_string('enabled', 'local_examguard'),
        get_string('enabled_desc', 'local_examguard'),
        1
    ));
}
