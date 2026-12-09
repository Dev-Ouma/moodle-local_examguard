# local_examguard

Moodle `local` plugin that deters casual copying during assessments by
disabling right-click, text selection, copy/cut/paste and the mobile
long-press menu on quiz and assignment pages. Works on all devices and
browsers (pure client-side JS, no app install).

## Scope

Guard fires only on these page types, and only for users **without**
`moodle/grade:viewall` (i.e. students, not teachers/admins):

- `mod-quiz-attempt`
- `mod-quiz-summary`
- `mod-assign-view`
- `mod-assign-editsubmission`

Text inputs (`input`, `textarea`, `[contenteditable]`) stay selectable so
students can still type and edit their answers.

## Limitations — deterrent only

This is **not** exam security. It is trivially bypassed by screenshots, a
phone camera, browser devtools, disabling JavaScript, or reader mode. For
real lockdown use Safe Exam Browser (`quizaccess_seb`) — but SEB is
desktop/iPad only, not universal across phones.

## Settings

Site administration → Plugins → Local plugins → Exam Guard:

- **Enable guard** — master on/off (default on).
- **Guarded page types** — tick which built-in page types are guarded.
- **Extra page types** — free text for any other pagetype, one per line or
  comma-separated (e.g. `mod-lesson-view`). Find a page's type from the id
  of its `<body>` element, with the leading `page-` removed.

## Install

Copy this directory to `<moodleroot>/local/examguard` (on Moodle 5.x with
the public-dir layout: `<moodleroot>/public/local/examguard`), then visit
Site administration → Notifications, or run `php admin/cli/upgrade.php`.

## Requirements

Moodle 4.1+ (uses the `\core\hook\output\before_footer_html_generation` hook).
