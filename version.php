<?php
// This file is part of the local_examguard plugin.
//
// Disables right-click, copy, cut and paste on quiz attempt and
// assignment pages as a deterrent to casual copying during assessments.

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_examguard';
$plugin->version   = 2026121000;
$plugin->requires  = 2024042200; // Moodle 4.4+ (uses the before_footer_html_generation hook).
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.0.2';
