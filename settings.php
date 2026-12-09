<?php
// Admin settings for local_examguard.

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_examguard', get_string('pluginname', 'local_examguard'));
    $ADMIN->add('localplugins', $settings);

    // Master on/off switch (default on).
    $settings->add(new admin_setting_configcheckbox(
        'local_examguard/enabled',
        get_string('enabled', 'local_examguard'),
        get_string('enabled_desc', 'local_examguard'),
        1
    ));

    // Built-in page types, as checkboxes.
    $choices = [];
    foreach (\local_examguard\hook\footer::AVAILABLE as $pt) {
        $choices[$pt] = get_string('pagetype_' . str_replace('-', '_', $pt), 'local_examguard') . " ($pt)";
    }
    $settings->add(new admin_setting_configmulticheckbox(
        'local_examguard/pagetypes',
        get_string('pagetypes', 'local_examguard'),
        get_string('pagetypes_desc', 'local_examguard'),
        array_fill_keys(\local_examguard\hook\footer::DEFAULTS, 1),
        $choices
    ));

    // Extra / custom page types, free text.
    $settings->add(new admin_setting_configtextarea(
        'local_examguard/extrapagetypes',
        get_string('extrapagetypes', 'local_examguard'),
        get_string('extrapagetypes_desc', 'local_examguard'),
        '',
        PARAM_RAW
    ));
}
