<?php
// Language strings for local_examguard.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Exam Guard';

$string['examguard:bypass'] = 'Bypass the exam guard (keep right-click, copy, paste and selection)';

$string['enabled'] = 'Enable guard';
$string['enabled_desc'] = 'When ticked, the guard runs on the selected pages for students (users without the moodle/grade:viewall capability).';

$string['pagetypes'] = 'Guarded page types';
$string['pagetypes_desc'] = 'Tick the built-in page types on which right-click, copy, cut, paste and text selection are blocked.';

$string['pagetype_mod_quiz_attempt'] = 'Quiz attempt';
$string['pagetype_mod_quiz_summary'] = 'Quiz summary';
$string['pagetype_mod_assign_editsubmission'] = 'Assignment: edit submission';
$string['pagetype_mod_assign_view'] = 'Assignment: view';

$string['extrapagetypes'] = 'Extra page types';
$string['extrapagetypes_desc'] = 'Additional page types to guard, beyond the built-in list above. Enter one Moodle pagetype per line (or comma-separated), e.g. mod-lesson-view. Find a page\'s type from the id of its &lt;body&gt; element (strip the leading "page-").';

$string['privacy:metadata'] = 'The Exam Guard plugin does not store any personal data.';
