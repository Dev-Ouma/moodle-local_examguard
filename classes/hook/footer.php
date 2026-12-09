<?php
// Footer hook callback: injects the guard JS only on assessment pages.

namespace local_examguard\hook;

defined('MOODLE_INTERNAL') || die();

class footer {

    /**
     * Page types where the guard is active.
     * - mod-quiz-attempt    : student answering a quiz
     * - mod-quiz-summary     : quiz summary before submit
     * - mod-assign-editsubmission : student typing an online-text assignment
     * - mod-assign-view      : assignment landing/view page
     */
    const GUARDED = [
        'mod-quiz-attempt',
        'mod-quiz-summary',
        'mod-assign-editsubmission',
        'mod-assign-view',
    ];

    public static function inject(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE;

        if (!isset($PAGE)) {
            return;
        }
        // Note: $PAGE->pagetype is a magic property; moodle_page defines no
        // __isset, so empty($PAGE->pagetype) is always true. Read it first.
        $pagetype = $PAGE->pagetype;
        if ($pagetype === null || $pagetype === '') {
            return;
        }
        if (!in_array($pagetype, self::GUARDED, true)) {
            return;
        }

        // Admins/teachers who can grade are allowed to copy; only block students.
        $context = $PAGE->context;
        if ($context && has_capability('moodle/grade:viewall', $context)) {
            return;
        }

        $hook->add_html(self::script());
    }

    private static function script(): string {
        $js = <<<'JS'
(function () {
  var block = function (e) { e.preventDefault(); e.stopPropagation(); return false; };
  ['contextmenu', 'copy', 'cut', 'paste', 'selectstart', 'dragstart'].forEach(function (ev) {
    document.addEventListener(ev, block, { capture: true });
  });
  // Block keyboard copy/paste/cut/select-all/print/save/view-source.
  document.addEventListener('keydown', function (e) {
    var k = (e.key || '').toLowerCase();
    if ((e.ctrlKey || e.metaKey) && ['c', 'x', 'v', 'a', 'p', 's', 'u'].indexOf(k) !== -1) {
      return block(e);
    }
  }, { capture: true });
  // Suppress the touch long-press selection/callout menu on mobile.
  var style = document.createElement('style');
  style.textContent = 'body{-webkit-touch-callout:none;-webkit-user-select:none;-ms-user-select:none;user-select:none;}'
    + 'input,textarea,[contenteditable="true"]{-webkit-user-select:text;user-select:text;}';
  document.head.appendChild(style);
})();
JS;
        return \html_writer::script($js);
    }
}
