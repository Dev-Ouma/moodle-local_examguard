<?php
// Hook registration for local_examguard.

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook'     => \core\hook\output\before_footer_html_generation::class,
        'callback' => \local_examguard\hook\footer::class . '::inject',
    ],
];
