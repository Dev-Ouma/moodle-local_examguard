<?php
// Footer hook callback: injects the guard JS only on assessment pages.

namespace local_examguard\hook;

defined('MOODLE_INTERNAL') || die();

class footer {

    /**
     * All page types the admin may choose to guard. Keys are Moodle
     * pagetypes; values are the lang-string keys describing them.
     * - mod-quiz-attempt    : student answering a quiz
     * - mod-quiz-summary     : quiz summary before submit
     * - mod-assign-editsubmission : student typing an online-text assignment
     * - mod-assign-view      : assignment landing/view page
     */
    const AVAILABLE = [
        'mod-quiz-attempt',
        'mod-quiz-summary',
        'mod-assign-editsubmission',
        'mod-assign-view',
    ];

    /** Page types guarded by default (used before the admin saves settings). */
    const DEFAULTS = [
        'mod-quiz-attempt',
        'mod-quiz-summary',
        'mod-assign-editsubmission',
        'mod-assign-view',
    ];

    /**
     * Pagetypes the admin has enabled: the checked built-in ones plus any
     * custom pagetypes typed into the "extra pagetypes" setting.
     *
     * @return string[]
     */
    public static function guarded_pagetypes(): array {
        $raw = get_config('local_examguard', 'pagetypes');
        if ($raw === false || $raw === null) {
            $builtin = self::DEFAULTS; // Not yet configured: guard the defaults.
        } else if ($raw === '') {
            $builtin = []; // Admin explicitly unchecked everything.
        } else {
            $builtin = array_intersect(explode(',', $raw), self::AVAILABLE);
        }

        // Extra/custom pagetypes, one per line or comma-separated.
        $extra = [];
        $extraraw = (string) get_config('local_examguard', 'extrapagetypes');
        if (trim($extraraw) !== '') {
            foreach (preg_split('/[\s,]+/', $extraraw, -1, PREG_SPLIT_NO_EMPTY) as $pt) {
                $extra[] = trim($pt);
            }
        }

        return array_values(array_unique(array_merge($builtin, $extra)));
    }

    public static function inject(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE;

        // Master switch: default on (true) until the admin turns it off.
        if (get_config('local_examguard', 'enabled') === '0') {
            return;
        }

        if (!isset($PAGE)) {
            return;
        }
        // Note: $PAGE->pagetype is a magic property; moodle_page defines no
        // __isset, so empty($PAGE->pagetype) is always true. Read it first.
        $pagetype = $PAGE->pagetype;
        if ($pagetype === null || $pagetype === '') {
            return;
        }
        if (!in_array($pagetype, self::guarded_pagetypes(), true)) {
            return;
        }

        // Staff with the bypass capability (teachers/managers by default) are
        // never guarded; only students are. Fall back to the system context
        // so a null page context cannot silently guard staff too.
        $context = $PAGE->context ?: \context_system::instance();
        if (has_capability('local/examguard:bypass', $context)) {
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
