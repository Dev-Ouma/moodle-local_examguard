<?php
// Capability definitions for local_examguard.

defined('MOODLE_INTERNAL') || die();

$capabilities = [

    // Users with this capability are never affected by the guard (they keep
    // right-click, copy, paste, selection). Granted to teaching staff by
    // default; students do not have it, so they are guarded.
    'local/examguard:bypass' => [
        'captype'      => 'read',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes'   => [
            'editingteacher' => CAP_ALLOW,
            'teacher'        => CAP_ALLOW,
            'manager'        => CAP_ALLOW,
        ],
    ],
];
