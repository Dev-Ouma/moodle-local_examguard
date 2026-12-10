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

    /** Activity modules that can be guarded. */
    const MODS = ['quiz', 'assign'];

    /**
     * Is the guard switched on for this course module? Defaults to on when the
     * activity has no stored row yet (new/pre-existing activities are guarded
     * until a teacher turns it off in the activity settings).
     */
    public static function enabled_for_cm(int $cmid): bool {
        global $DB;
        $val = $DB->get_field('local_examguard', 'enabled', ['cmid' => $cmid]);
        return $val === false ? true : (bool) $val;
    }

    public static function inject(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE;

        // Site-wide master switch: default on (true) until the admin turns it off.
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
        if (!in_array($pagetype, self::AVAILABLE, true)) {
            return;
        }

        // Only guard a real quiz/assign activity, and only when the teacher has
        // the per-activity toggle switched on for it.
        $cm = $PAGE->cm;
        if (!$cm || !in_array($cm->modname, self::MODS, true)) {
            return;
        }
        if (!self::enabled_for_cm((int) $cm->id)) {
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
  var clipEvents = ['contextmenu', 'copy', 'cut', 'paste', 'dragstart'];

  // Guard one document. mode 'full' (page body) also blocks text selection and
  // extra shortcuts; mode 'clip' (rich-text editor iframe) blocks only
  // clipboard actions so students can still type, select and edit answers.
  // Is the event inside something the student types into (answer box, input,
  // rich-text body)? There they may still select and use Ctrl/Cmd+A to edit
  // their own answer; only clipboard actions stay blocked.
  var editable = function (t) {
    if (!t || t.nodeType !== 1) { t = t && t.parentElement; }
    if (!t) { return false; }
    if (t.closest && t.closest('input, textarea, select, [contenteditable=""], [contenteditable="true"]')) { return true; }
    return !!t.isContentEditable;
  };

  var guardDoc = function (doc, mode) {
    if (!doc || doc.__examguard) { return; }
    doc.__examguard = 1;
    clipEvents.forEach(function (ev) { doc.addEventListener(ev, block, { capture: true }); });
    if (mode === 'full') {
      doc.addEventListener('selectstart', function (e) {
        if (!editable(e.target)) { return block(e); }
      }, { capture: true });
    }
    doc.addEventListener('keydown', function (e) {
      if (!(e.ctrlKey || e.metaKey)) { return; }
      var k = (e.key || '').toLowerCase();
      if (['c', 'x', 'v'].indexOf(k) !== -1) { return block(e); }
      // Page-only shortcuts: select-all, print, save, view-source. Select-all
      // stays allowed inside answer fields so students can edit their text.
      if (mode === 'full' && ['p', 's', 'u'].indexOf(k) !== -1) { return block(e); }
      if (mode === 'full' && k === 'a' && !editable(e.target)) { return block(e); }
    }, { capture: true });
  };

  guardDoc(document, 'full');

  var style = document.createElement('style');
  style.textContent = 'body{-webkit-touch-callout:none;-webkit-user-select:none;-ms-user-select:none;user-select:none;}'
    + 'input,textarea,[contenteditable="true"]{-webkit-user-select:text;user-select:text;}';
  document.head.appendChild(style);

  // Rich-text editors (TinyMCE/Atto) render their editable area inside a
  // same-origin iframe with its own document, which page-level listeners do
  // not reach. Guard each iframe document too, now and as they load.
  var scan = function () {
    var frames = document.getElementsByTagName('iframe');
    for (var i = 0; i < frames.length; i++) {
      (function (f) {
        try { guardDoc(f.contentDocument, 'clip'); } catch (err) { /* cross-origin */ }
        if (!f.__examguardbound) {
          f.__examguardbound = 1;
          f.addEventListener('load', function () {
            try { if (f.contentDocument) { f.contentDocument.__examguard = 0; guardDoc(f.contentDocument, 'clip'); } } catch (err) {}
          });
        }
      })(frames[i]);
    }
  };
  scan();
  try { new MutationObserver(scan).observe(document.documentElement, { childList: true, subtree: true }); } catch (err) {}
  // Fallback poll for editors that initialise late, for ~10s.
  var n = 0, iv = setInterval(function () { scan(); if (++n > 20) { clearInterval(iv); } }, 500);
})();
JS;
        return \html_writer::script($js);
    }
}
