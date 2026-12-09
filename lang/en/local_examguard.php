<?php
// Language strings for local_examguard (display name: AntiCopyPaste).

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'AntiCopyPaste';

$string['examguard:bypass'] = 'Bypass AntiCopyPaste (keep right-click, copy, paste and selection)';

// Site-wide master switch.
$string['enabled'] = 'Enable AntiCopyPaste site-wide';
$string['enabled_desc'] = 'Master switch. When off, AntiCopyPaste never runs anywhere, whatever each activity is set to. When on, each quiz and assignment is guarded according to its own AntiCopyPaste setting.';

// Per-activity toggle (quiz / assignment settings form).
$string['activityenable'] = 'Enable AntiCopyPaste';
$string['activityenable_help'] = 'AntiCopyPaste stops students from right-clicking, selecting text, and copying, cutting or pasting on this activity\'s pages — the quiz attempt and summary, or the assignment view and submission editor. It is meant to discourage casual copy-paste and lookups during an assessment.

Teachers and other staff with the "Bypass AntiCopyPaste" capability are not affected, so they can still copy and paste normally.

This is a deterrent, not exam security: it can be bypassed with screenshots, a phone camera, the browser developer tools, or by turning JavaScript off. For a full lockdown use Safe Exam Browser instead.

Set to **Yes** to protect this activity (the default), or **No** to allow normal copy and paste.';

$string['privacy:metadata'] = 'The AntiCopyPaste plugin does not store any personal data.';
