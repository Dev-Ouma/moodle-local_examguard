<?php
// Language strings for local_examguard.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Exam Guard';

$string['examguard:bypass'] = 'Bypass the exam guard (keep right-click, copy, paste and selection)';

// Site-wide master switch.
$string['enabled'] = 'Enable Exam Guard site-wide';
$string['enabled_desc'] = 'Master switch. When off, the guard never runs anywhere, whatever each activity is set to. When on, each quiz and assignment is guarded according to its own Exam Guard setting.';

// Per-activity toggle (quiz / assignment settings form).
$string['activityenable'] = 'Enable Exam Guard';
$string['activityenable_help'] = 'When set to Yes, students cannot right-click, select, copy, cut or paste on this activity\'s pages (quiz attempt and summary, or assignment view and submission editor). Teachers and other staff with the "Bypass the exam guard" capability are not affected. This is a deterrent only: it can be bypassed with screenshots, developer tools or by disabling JavaScript.';

$string['privacy:metadata'] = 'The Exam Guard plugin does not store any personal data.';
