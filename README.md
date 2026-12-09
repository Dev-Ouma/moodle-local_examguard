# local_examguard

A Moodle `local` plugin that deters casual copying during online assessments.
On the pages you choose, it disables right-click, text selection,
copy/cut/paste and the mobile long-press menu for students. It is pure
client-side JavaScript injected into the page footer, so it works on every
device and browser with no app to install.

- **Plugin type / name:** `local_examguard`
- **Moodle requirement:** 4.1 or newer (uses the
  `\core\hook\output\before_footer_html_generation` hook)
- **Privacy:** stores no personal data

---

## Who is exempt

Exemption is controlled by the `local/examguard:bypass` capability, allowed
for `editingteacher`, `teacher` and `manager` by default. To exempt (or
guard) any other role, override that capability in
**Site administration → Users → Permissions → Define roles**. If a page's
context cannot be resolved, the plugin falls back to the system context, so
staff are never accidentally guarded.

## Limitations — read this first

This is a **deterrent, not exam security.** The restrictions live in the
browser, so a determined student bypasses them with a screenshot, a phone
camera, the browser developer tools, reader mode, or by turning JavaScript
off. Use it to discourage casual copy/paste, not to guarantee integrity.

For a genuine lockdown you need Safe Exam Browser
(the core `quizaccess_seb` plugin). SEB is far stronger but runs on
Windows, macOS and iPad only — it is **not** available on Android phones or
arbitrary devices. `local_examguard` is the cross-device compromise.

---

## What it does, exactly

On each guarded page type, and **only for users without the
`local/examguard:bypass` capability** (granted to editing teachers,
non-editing teachers and managers by default, so students are guarded and
staff are not), the plugin:

- blocks the `contextmenu` event (right-click / long-press menu),
- blocks the `copy`, `cut`, `paste`, `selectstart` and `dragstart` events,
- blocks the keyboard shortcuts Ctrl/Cmd + `C`, `X`, `V`, `A`, `P`, `S`, `U`,
- sets `user-select: none` on the page body.

Text inputs (`input`, `textarea`, and `[contenteditable="true"]`) keep
`user-select: text`, so students can still type, select and edit their own
answers.

Rich-text editors (TinyMCE / Atto) render their editable area inside a
same-origin `<iframe>` with its own document, which page-level listeners do
not reach. The plugin also attaches clipboard blockers inside each editor
iframe (blocking copy/cut/paste/right-click there, while still allowing
typing and selection), re-attaching as editors load.

Guarded pages, per activity:

| Pagetype | Page |
|---|---|
| `mod-quiz-attempt` | Student answering a quiz |
| `mod-quiz-summary` | Quiz attempt summary (before submit) |
| `mod-assign-view` | Assignment landing / view page |
| `mod-assign-editsubmission` | Assignment online-text editor |

## Turning it on or off

The guard is controlled **per activity**, in each quiz's or assignment's
own settings form: **Edit settings → AntiCopyPaste → Enable AntiCopyPaste**
(Yes/No). It defaults to **Yes**, so every quiz and assignment is protected
unless a teacher switches it off.

A site administrator can also disable the whole plugin at once with the
site-wide master switch (**Site administration → Plugins → Local plugins →
AntiCopyPaste → Enable AntiCopyPaste site-wide**). When that master switch is off,
no activity is guarded regardless of its own setting.

---

## End-to-end: install on a brand-new Moodle

These steps take a fresh Moodle site from nothing to a working, tested
guard. Replace `<moodleroot>` with your Moodle code directory (for example
`/var/www/html/moodle`).

### 1. Know your directory layout

- **Moodle 4.x:** plugins live at `<moodleroot>/local/`.
- **Moodle 5.0+:** Moodle moved the web code into a `public/` subdirectory,
  so plugins live at `<moodleroot>/public/local/`.

Check which you have: if `<moodleroot>/public/index.php` exists, you are on
the `public/` layout.

### 2. Get the plugin into place

**Option A — git clone:**

```bash
cd <moodleroot>/local            # or <moodleroot>/public/local on Moodle 5.x
git clone https://github.com/Dev-Ouma/moodle-local_examguard.git examguard
```

**Option B — download a ZIP** from the repository, unzip it, and rename the
resulting folder to `examguard`, so you end up with:

```
<moodleroot>/local/examguard/version.php
<moodleroot>/local/examguard/settings.php
<moodleroot>/local/examguard/db/hooks.php
<moodleroot>/local/examguard/classes/hook/footer.php
<moodleroot>/local/examguard/classes/privacy/provider.php
<moodleroot>/local/examguard/lang/en/local_examguard.php
```

The directory **must** be named exactly `examguard` (the component is
`local_examguard`).

### 3. Fix file ownership (Linux)

The web server user must own the files so the plugin can run:

```bash
sudo chown -R www-data:www-data <moodleroot>/local/examguard
```

(Use your web server's user if it is not `www-data`.)

### 4. Run the upgrade (install the plugin)

Either log in as an administrator and go to
**Site administration → Notifications** — Moodle detects the new plugin and
shows an **Upgrade Moodle database now** button — or run the CLI upgrade:

```bash
cd <moodleroot>
sudo -u www-data php admin/cli/upgrade.php --non-interactive
```

On Moodle 5.x the CLI scripts still sit under the public directory; run them
from `<moodleroot>` as above, or `cd <moodleroot>/public` if your build
keeps them there. Use the PHP binary that matches your site (e.g.
`php8.3`).

Success prints `++ Success ++` for `local_examguard` and three
`New setting: local_examguard/...` lines.

### 5. Purge caches

```bash
cd <moodleroot>
sudo -u www-data php admin/cli/purge_caches.php
```

If your PHP OPcache has `opcache.validate_timestamps=0`, also reload PHP-FPM
(`sudo systemctl reload php8.3-fpm`) so the new files are picked up.

### 6. Configure it

Protection is **on by default** for every quiz and assignment — nothing to
configure to get started. To change it:

- **Per activity:** edit the quiz or assignment → **AntiCopyPaste → Enable Exam
  Guard** (Yes/No) → Save.
- **Site-wide master switch:** **Site administration → Plugins → Local
  plugins → AntiCopyPaste → Enable AntiCopyPaste site-wide**. Turn this off to
  disable the plugin everywhere at once.

Changes take effect immediately (purge caches if you don't see them).

### 7. Test it end-to-end

1. Create or use a **student** account (the guard is deliberately inert for
   teachers/admins).
2. Enrol that student in a course that has a quiz.
3. Log in **as the student** (use a private/incognito window, or Moodle's
   "Log in as" is not enough because capabilities differ — use a real student
   session).
4. Start a quiz attempt. On the attempt page:
   - try to **right-click** → no context menu appears,
   - select text and press **Ctrl+C** → nothing is copied,
   - try **Ctrl+V** into an answer box from an external copy → blocked,
   - confirm you can still **type** into answer fields normally.
5. Visit a non-guarded page (e.g. the Dashboard) and confirm right-click and
   copy work as usual there.

Quick scripted check (run in the browser console **as the student** on a
guarded page) — it should report every action blocked:

```js
['contextmenu','copy','cut','paste'].forEach(function (ev) {
  var e = new Event(ev, { bubbles: true, cancelable: true });
  document.body.dispatchEvent(e);
  console.log(ev, 'blocked:', e.defaultPrevented);
});
```

---

## Updating

```bash
cd <moodleroot>/local/examguard        # or .../public/local/examguard
git pull
cd <moodleroot>
sudo -u www-data php admin/cli/upgrade.php --non-interactive
sudo -u www-data php admin/cli/purge_caches.php
```

## Uninstalling

Go to **Site administration → Plugins → Plugins overview**, find
**AntiCopyPaste**, and choose **Uninstall** — then delete the
`local/examguard` directory when prompted.

## License

GPL v3 or later (same as Moodle).
