<?php
if (!defined('ABSPATH')) exit;

/**
 * Help and Guide → Documentation: step-by-step tutorials with pictures.
 *
 * Each tutorial is a list of short steps: what to click, what you should then see, and what to do if the
 * screen looks different. Pictures live in img/help/ and are never drawn on: the numbered markers sit in
 * the margin beside the picture, and the matching notes are listed underneath it.
 *
 * To add a tutorial: add its address name to a set in aauw_help_tutorial_sets() and its steps to
 * aauw_help_tutorials(). To add a picture: save it in img/help/ and describe it in aauw_help_figs().
 */

/* ---------------------------------------------------------------------------------------------
 * Pictures. 'dots' places each numbered marker in the margin: l, r, t or b (left, right, top, bottom),
 * then how far along that edge it sits, as a percentage. Nothing is ever placed on the picture itself.
 * ------------------------------------------------------------------------------------------- */
function aauw_help_figs() {
    return array(
        'library-menu'     => array('file' => 'library-menu.png', 'alt' => 'Part of the left menu: Site Settings, then Members Library with All Documents, Add a member document, and Interest Group Calendar under it, then Form Entries.', 'w' => 240, 'dots' => array(1 => array('r', 26.4))),
        'cal-menu'         => array('file' => 'cal-menu.png', 'alt' => 'The left menu: under Members Library are All Documents, Add a member document, and Interest Group Calendar.', 'w' => 240, 'dots' => array(1 => array('r', 80.4))),
        'cal-list'         => array('file' => 'cal-list.png', 'alt' => 'The Interest Group Calendar list: the Add a calendar month button at the top, then one row for each month with its number of meetings, groups with no date, and All clear.', 'w' => 760, 'dots' => array(1 => array('t', 45.2), 2 => array('l', 52.9))),
        'cal-text'         => array('file' => 'cal-text.png', 'alt' => 'The Month line set to December 2026, and the Calendar text box with pasted text: each group name on its own line, followed by lines beginning What, When, Where, and RSVP.', 'w' => 760, 'dots' => array(1 => array('l', 5.9), 2 => array('l', 63.0))),
        'cal-preview'      => array('file' => 'cal-preview.png', 'alt' => 'The preview: a dark bar that says Up to date, three counts ending in a green Nothing to check, a table headed On the calendar with one line for each meeting, and a list headed No date this month.', 'w' => 760, 'dots' => array(1 => array('t', 91.8), 2 => array('l', 19.8), 3 => array('l', 56.2), 4 => array('l', 92.1))),
        'cal-check'        => array('file' => 'cal-check.png', 'alt' => 'The preview with a yellow count, 1 thing to check, and a yellow Please check box saying that December 8, 2026 is a Tuesday but the text says Monday.', 'w' => 760, 'dots' => array(1 => array('l', 31.7), 2 => array('l', 71.8))),
        'cal-publish'      => array('file' => 'cal-publish.png', 'alt' => 'The Publish box for a calendar month: Seen by signed-in members only, and the blue Publish button.', 'w' => 400, 'dots' => array(1 => array('l', 67.9), 2 => array('r', 85.2))),
        'cal-month'        => array('file' => 'cal-month.jpg', 'alt' => 'The calendar members see: the name of the month with arrows, Month and List buttons, a search box and filters, and a grid of days with each meeting on its day.', 'w' => 700, 'dots' => array()),
        'cal-day'          => array('file' => 'cal-day.jpg', 'alt' => 'The details of one meeting: the group, On Zoom, when, where, the person to RSVP to with Email and Call buttons, and an Add to my calendar button.', 'w' => 400, 'dots' => array()),
        'cal-editors'      => array('file' => 'cal-editors.png', 'alt' => 'The line at the bottom of the Calendar page for editors: For editors, Edit the December calendar text, Add a month.', 'w' => 760, 'dots' => array(1 => array('b', 36.5))),
        'library-top'      => array('file' => 'library-top.png', 'alt' => 'The top of the Members Library screen: the heading Members Library, the Add a member document button, and a note explaining the screen.', 'w' => 760, 'dots' => array(1 => array('t', 37.5))),
        'doc-box'          => array('file' => 'doc-box.png', 'alt' => 'The Add a member document screen with the title typed in, then the Document box: Kind, Date, One-line summary, and File.', 'w' => 760, 'dots' => array(1 => array('l', 5.7), 2 => array('l', 27.5), 3 => array('l', 44.4), 4 => array('l', 65.0), 5 => array('l', 84.5))),
        'doc-publish'      => array('file' => 'doc-publish.png', 'alt' => 'The Publish box, with the blue Publish button at the bottom right.', 'w' => 370, 'dots' => array(1 => array('r', 85.2))),
        'doc-file-saved'   => array('file' => 'doc-file-saved.png', 'alt' => 'The File row after saving: the name of the file in bold, its size, an Open link, and under Replace with a new file a Choose File button.', 'w' => 760, 'dots' => array(1 => array('t', 46), 2 => array('b', 40))),
        'doc-update'       => array('file' => 'doc-update.png', 'alt' => 'The Publish box for a document that is already on the website: Move to Trash on the left and the blue Update button on the right.', 'w' => 400, 'dots' => array(1 => array('r', 84.0), 2 => array('l', 84.0))),
        'latest-plain'     => array('file' => 'latest-plain.jpg', 'alt' => 'The top of the Connections page for members: the cover of the newest issue, the label Latest issue with the month, the headline, and Read and Download buttons.', 'w' => 760, 'dots' => array(1 => array('t', 60.8), 2 => array('r', 27.6), 3 => array('r', 76.1))),
        'showcase-fields'  => array('file' => 'showcase-fields.png', 'alt' => 'The Newsletter showcase section with its four boxes filled in: Blurb, In this issue, Feature photo, and Photo caption.', 'w' => 760, 'dots' => array(1 => array('l', 25.4), 2 => array('l', 50.5), 3 => array('l', 74.9), 4 => array('l', 92.5))),
        'showcase-photo'   => array('file' => 'showcase-photo-saved.jpg', 'alt' => 'The Feature photo row after saving: a small copy of the photo, a Remove this photo tick-box, and a Choose File button for replacing it.', 'w' => 620, 'dots' => array(1 => array('l', 61.7))),
        'showcase-result'  => array('file' => 'showcase-result.jpg', 'alt' => 'The newest issue on the Connections page with a feature photo and caption on the left, the cover over one corner of the photo, and on the right the headline, blurb, and In this issue list.', 'w' => 760, 'dots' => array(1 => array('t', 66), 2 => array('r', 32.7), 3 => array('r', 55.7), 4 => array('l', 32.7), 5 => array('l', 73.1), 6 => array('b', 33.7))),
        'library-row'      => array('file' => 'library-row.png', 'alt' => 'The first row of the Members Library list. Under the title of the document are three small links: Edit, Quick Edit, and Trash.', 'w' => 760, 'dots' => array(1 => array('l', 55.4), 2 => array('b', 23.7))),
        'library-trash'    => array('file' => 'library-trash.png', 'alt' => 'The Trash view of the Members Library. Above the list are the links All, Published, and Trash. Under the document are Restore and Delete Permanently.', 'w' => 760, 'dots' => array(1 => array('t', 22.8), 2 => array('b', 9.3))),
        'minutes-page'     => array('file' => 'minutes-page.jpg', 'alt' => 'The Minutes page for members: meetings listed newest first under each branch year, each with Read and Download buttons.', 'w' => 700, 'dots' => array()),
        'forms-page'       => array('file' => 'forms-page.png', 'alt' => 'The Forms to print list on the Forms page for members: four forms, each with Read and Download buttons.', 'w' => 700, 'dots' => array()),
        'directory-page'   => array('file' => 'directory-page.jpg', 'alt' => 'The Directory page for members: the cover of the book, the label Current edition, its title, and Read and Download buttons.', 'w' => 700, 'dots' => array()),
        'more-documents'   => array('file' => 'more-documents.png', 'alt' => 'The heading More documents on the front page of the Members library, with one document listed under it: its title, month, one-line summary, and Read and Download buttons.', 'w' => 760, 'dots' => array()),
        'settings-members' => array('file' => 'settings-members.png', 'alt' => 'Site Settings, scrolled to the heading Members area and the Members password box.', 'w' => 760, 'dots' => array(1 => array('l', 59.9))),
        'settings-save'    => array('file' => 'settings-save.png', 'alt' => 'The blue Save settings button.', 'w' => 400, 'dots' => array(1 => array('l', 50.0))),
        'signin'           => array('file' => 'signin.jpg', 'alt' => 'The Members sign-in box: a Members password box, an Open the library button, and a note that the password is printed in each issue of Connections.', 'w' => 430, 'dots' => array(1 => array('l', 35.7), 2 => array('l', 52.7))),
        'www-box'          => array('file' => 'www-box.png', 'alt' => 'The Members-only content box: a college line ending with its state in brackets, then one member on each line.', 'w' => 760, 'dots' => array(1 => array('l', 43.7), 2 => array('r', 55.0))),
        'visitor-link'     => array('file' => 'visitor-link.png', 'alt' => 'The right-hand end of the bar across the Members pages: Directory, Minutes, Forms, Who Went Where, then the words Editor view and the link See it as a visitor.', 'w' => 760, 'dots' => array(1 => array('b', 89.2))),
        'entries-top'      => array('file' => 'entries-top.png', 'alt' => 'The top of the Form Entries screen: a note headed Spreadsheets with one button for each online form.', 'w' => 760, 'dots' => array(1 => array('l', 33.9), 2 => array('r', 70.6))),
    );
}

/** One picture with its margin markers and the notes underneath. $notes is number => words; only those numbers get a marker. */
function aauw_help_figure($key, $notes = array(), $caption = '') {
    $figs = aauw_help_figs();
    if (!isset($figs[$key])) return '';
    $f = $figs[$key];
    $path = AAUW_SITE_DIR . 'img/help/' . $f['file'];
    if (!file_exists($path)) return '';
    $size = @getimagesize($path);
    $sides = array('l' => false, 'r' => false, 't' => false, 'b' => false);
    $dots = '';
    foreach ($notes as $n => $text) {
        if (!isset($f['dots'][$n])) continue;
        $side = $f['dots'][$n][0]; $at = (float) $f['dots'][$n][1];
        if (!isset($sides[$side])) continue;
        $sides[$side] = true;
        $dots .= '<span class="aauw-dot ' . $side . '" style="' . ($side === 'l' || $side === 'r' ? 'top' : 'left') . ':' . $at . '%" aria-hidden="true">' . (int) $n . '</span>';
    }
    $cls = 'aauw-fig__frame';
    foreach ($sides as $s => $on) if ($on) $cls .= ' g' . $s;
    $h = '<figure class="aauw-fig" style="max-width:' . (int) $f['w'] . 'px"><div class="' . $cls . '"><div class="aauw-fig__pic">';
    $src = esc_url(AAUW_SITE_URL . 'img/help/' . $f['file'] . '?v=' . (int) filemtime($path));
    $h .= '<a class="aauw-fig__zoom" href="' . $src . '" target="_blank" rel="noopener" title="Open this picture larger, in a new tab"><img src="' . $src . '" alt="' . esc_attr($f['alt']) . '"' . ($size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '') . ' loading="lazy"></a>';
    $h .= $dots . '</div></div>';
    if ($caption !== '') $h .= '<figcaption>' . $caption . '</figcaption>';
    if ($notes) {
        $h .= '<ol class="aauw-fig__key">';
        foreach ($notes as $n => $text) $h .= '<li><span class="aauw-dot" aria-hidden="true">' . (int) $n . '</span><span><span class="screen-reader-text">' . (int) $n . '. </span>' . $text . '</span></li>';
        $h .= '</ol>';
    }
    return $h . '</figure>';
}

/* ---------------------------------------------------------------------------------------------
 * The tutorials
 * ------------------------------------------------------------------------------------------- */
function aauw_help_tutorial_sets() {
    return array(
        'members' => array(
            'title' => 'Members area',
            'intro' => 'Newsletters, the monthly calendar, minutes, the directory, and forms for members are all added in one place: <strong>Members Library</strong> in the left menu. Each tutorial below is one short job, one step at a time, with a picture of the screen.',
            'items' => array('add-newsletter', 'showcase', 'calendar', 'fix-document', 'add-minutes', 'add-form', 'add-directory', 'add-other', 'members-password', 'who-went-where', 'see-as-visitor', 'form-entries'),
        ),
    );
}

/** Steps shared by every "add a document" tutorial. $o holds the words that differ from one kind of document to the next. */
function aauw_help_add_doc_steps($o) {
    $steps = array();
    $steps[] = array(
        'do' => 'In the dark menu on the left, click <strong>Members Library</strong>.',
        'see' => 'A list of every member document, newest first, with the heading <strong>Members Library</strong> at the top. In the left menu, three smaller lines have opened under Members Library: <strong>All Documents</strong>, <strong>Add a member document</strong>, and <strong>Interest Group Calendar</strong>.',
        'else' => 'No <strong>Members Library</strong> in the menu? You are probably not logged in. Log in again and look once more.',
        'fig' => !empty($o['pictures']) ? array('library-menu', array(1 => '<strong>Members Library</strong>, in the left menu between Site Settings and Form Entries.')) : null,
    );
    $steps[] = array(
        'do' => 'At the top of the screen, beside the heading, click the button <strong>Add a member document</strong>.',
        'see' => 'A new screen called <strong>Add a member document</strong>. It has an empty box at the top that says <strong>Add title</strong>.',
        'fig' => !empty($o['pictures']) ? array('library-top', array(1 => 'The <strong>Add a member document</strong> button.')) : null,
    );
    $steps[] = array(
        'do' => 'Click in the <strong>Add title</strong> box and type the name of the document.',
        'more' => '<p>Type it like this: <span class="aauw-type">' . $o['title'] . '</span></p>' . (isset($o['title_note']) ? '<p>' . $o['title_note'] . '</p>' : ''),
        'see' => 'Your words in the box at the top of the screen.',
        'fig' => array('doc-box', array(
            1 => 'The title box.',
            2 => '<strong>Kind</strong>: which Members page the document goes on.',
            3 => '<strong>Date</strong>: ' . $o['date_short'],
            4 => '<strong>One-line summary</strong>: a short line shown with the document. You can leave it empty.',
            5 => '<strong>File</strong>: where you choose the document from your computer.',
        )),
    );
    $steps[] = array(
        'do' => $o['kind_do'],
        'see' => 'The <strong>Kind</strong> box says <strong>' . $o['kind'] . '</strong>.',
        'else' => isset($o['kind_else']) ? $o['kind_else'] : '',
    );
    $steps[] = array(
        'do' => 'Click the small calendar at the right-hand end of the <strong>Date</strong> box and click ' . $o['date_do'] . '.',
        'more' => '<p>The date decides the order: the website always lists the newest date first.</p>',
        'see' => 'The date you chose in the <strong>Date</strong> box.',
        'else' => 'No small calendar? Click on the month, the day, and the year in turn and type each number.',
    );
    $steps[] = array(
        'do' => isset($o['summary_full']) ? $o['summary_full'] : 'Click in <strong>One-line summary</strong> and type a short line. ' . $o['summary_do'],
        'see' => isset($o['summary_see']) ? $o['summary_see'] : 'Your line in the box. This step is optional: you can leave the box empty.',
    );
    $steps[] = array(
        'do' => 'Beside <strong>File</strong>, click <strong>Choose File</strong>. Find the ' . $o['file_word'] . ' on your computer, click it once, and click <strong>Open</strong>.',
        'see' => 'The name of your file beside the <strong>Choose File</strong> button.',
        'else' => 'In the Firefox browser the button says <strong>Browse…</strong> instead. If no name appears beside the button, the file was not picked up: do this step again.',
    );
    $steps[] = array(
        'do' => 'On the right-hand side, in the box called <strong>Publish</strong>, click the blue <strong>Publish</strong> button.',
        'more' => '<p>A large file can take a minute to travel to the website. Wait for the screen to change. Do not click twice.</p>',
        'see' => 'A message near the top of the screen: <strong>Document published. Signed-in members can see it now.</strong> Beside <strong>File</strong> you now see the name of your file in bold, its size, and a link that says <strong>Open</strong>.',
        'else' => 'A red message at the top means the file was not added. Everything else was saved, so you only need to put the file right:<ul><li><em>That kind of file cannot be added</em>: the file is not a PDF, Word, Excel, JPG, or PNG file. Save the document as a PDF.</li><li><em>The file was not added: it is larger than</em> the size this website can accept: make the PDF smaller. When you save it, choose <em>Reduce file size</em> or <em>Smallest file size</em>.</li><li><em>The file did not finish uploading</em>: nothing is wrong with the file. Try once more.</li></ul>Then choose the file again and click <strong>Update</strong>. If it fails a second time, send the file to the <strong>Help Desk</strong>.',
        'fig' => !empty($o['pictures']) ? array('doc-publish', array(1 => 'The blue <strong>Publish</strong> button. After the first time, the same button says <strong>Update</strong>.')) : null,
    );
    $steps[] = array(
        'do' => 'Check your work as a member would see it. ' . $o['check_do'],
        'link' => array($o['check_url'], $o['check_label']),
        'see' => $o['check_see'],
        'else' => isset($o['check_else']) ? $o['check_else'] : 'If the document says <strong>Not added yet</strong>, its file is missing. Go back to <strong>Members Library</strong>, click the document, choose the file again, and click <strong>Update</strong>.',
        'fig' => isset($o['check_fig']) ? $o['check_fig'] : null,
    );
    return $steps;
}

function aauw_help_tutorials() {
    $lib = admin_url('edit.php?post_type=aauw_doc');
    $new = admin_url('post-new.php?post_type=aauw_doc');
    $m = home_url('/members/');
    $t = array();

    /* ---- 1. This month's newsletter ---- */
    $t['add-newsletter'] = array(
        'title' => 'Add this month\'s Connections newsletter',
        'blurb' => 'Put the new issue in the Members Library and check it on the Members page.',
        'time' => 'About 5 minutes',
        'need' => array('The newsletter saved on your computer as a PDF file.', 'Your usual login. Any editor can do this.'),
        'start' => array($new, 'Open a blank document screen'),
        'steps' => aauw_help_add_doc_steps(array(
            'pictures' => true,
            'title' => 'December 2026 AAUW Ann Arbor Connections',
            'title_note' => 'Keep to this pattern every month: the month, the year, then <em>AAUW Ann Arbor Connections</em>. The Members page shortens it to <em>December 2026</em> by itself.',
            'kind' => 'Connections newsletter',
            'kind_do' => 'Look at the box called <strong>Kind</strong>. It should already say <strong>Connections newsletter</strong>. If it does, leave it alone.',
            'kind_else' => 'If it says anything else, click the box and click <strong>Connections newsletter</strong> in the list that opens.',
            'date_short' => 'any day in the month of the issue.',
            'date_do' => 'any day in the month of the issue. The 1st is the easiest: for the December issue, choose December 1',
            'summary_do' => 'Example: <span class="aauw-type">Holiday luncheon, plus the December calendar</span>',
            'file_word' => 'newsletter PDF',
            'check_do' => 'On the website, click <strong>Members</strong>, then <strong>Connections</strong>. Or use the button below.',
            'check_url' => $m . 'connections/',
            'check_label' => 'Open the Connections page',
            'check_see' => 'Your new issue at the top of the page, marked <strong>Latest issue</strong>, with a <strong>Read</strong> button and a <strong>Download</strong> button. Lower down it is first on the shelf, with a small <strong>New</strong> label. Click <strong>Read</strong> to make sure the right newsletter opens.',
            'check_else' => 'If last month\'s issue is still at the top, the date of the new one is wrong. See <em>Replace a file, fix a title or date, or remove a document</em>.<br>If the new issue says <strong>Not added yet</strong>, its file is missing. Go back to <strong>Members Library</strong>, click the issue, choose the file again, and click <strong>Update</strong>.',
            'check_fig' => array('latest-plain', array(
                1 => '<strong>Latest issue</strong> and the month, taken from the title you typed.',
                2 => 'The headline. It is your <strong>One-line summary</strong>.',
                3 => '<strong>Read</strong> opens the newsletter on the screen. <strong>Download</strong> saves a copy.',
            )),
        )),
        'after' => '<h3>Good to know</h3><ul><li>Last month\'s issue moves down to the shelf by itself. You do not remove anything.</li><li>The website makes the small cover picture from the first page of the PDF. If it cannot, it shows a plain cover with the month on it instead.</li><li>The file is private. Only people who have typed the members password, and logged-in editors, can open it.</li><li>You can add a few sentences, a list of what is inside, and a photo beside the newest issue. See <em>Make the newest issue shine</em>.</li></ul>',
        'next' => 'showcase',
    );

    /* ---- 2. The showcase ---- */
    $t['showcase'] = array(
        'title' => 'Make the newest issue shine',
        'blurb' => 'Add a few sentences, an "In this issue" list, and a photo beside the latest newsletter.',
        'time' => 'About 10 minutes',
        'need' => array('This month\'s newsletter already added (see the tutorial before this one).', 'Optional: one photo from the issue, wider than it is tall, saved on your computer as a JPG or PNG file.'),
        'start' => array($lib, 'Open Members Library'),
        'intro' => '<p>The newest issue of <em>Connections</em> is shown large at the top of the Connections page. Four boxes let you add more to it. <strong>All four are optional.</strong> Leave them empty and the issue is still shown there, with its cover, its month, and the Read and Download buttons.</p>',
        'steps' => array(
            array(
                'do' => 'In the dark menu on the left, click <strong>Members Library</strong>. Then click the title of the newest newsletter. It is the first one in the list whose <strong>Kind</strong> says <em>Connections newsletter</em>.',
                'see' => 'A screen called <strong>Edit member document</strong>, with the title of the issue at the top.',
            ),
            array(
                'do' => 'Scroll down a little, past <strong>File</strong>, to the heading <strong>Newsletter showcase</strong>.',
                'see' => 'Four boxes: <strong>Blurb</strong>, <strong>In this issue</strong>, <strong>Feature photo</strong>, and <strong>Photo caption</strong>.',
                'fig' => array('showcase-fields', array(
                    1 => '<strong>Blurb</strong>: two or three sentences about the issue.',
                    2 => '<strong>In this issue</strong>: a list, one item on each line.',
                    3 => '<strong>Feature photo</strong>: one photo from the issue.',
                    4 => '<strong>Photo caption</strong>: who or what is in the photo.',
                )),
            ),
            array(
                'do' => 'Click in <strong>Blurb</strong> and type two or three sentences about this issue.',
                'more' => '<p>Example: <span class="aauw-type">Our December luncheon is on the 16th at the City Club. Also inside: the Book Sale results and the first plans for the spring programs.</span></p>',
                'see' => 'Your sentences in the box.',
            ),
            array(
                'do' => 'Click in <strong>In this issue</strong> and type one item, then press the <strong>Enter</strong> key and type the next one.',
                'more' => '<p>Each line becomes one item in the list. You can have up to six. If you type more, only the first six are kept.</p>',
                'see' => 'A short list, one item on each line.',
            ),
            array(
                'do' => 'Beside <strong>Feature photo</strong>, click <strong>Choose File</strong>. Find the photo on your computer, click it once, and click <strong>Open</strong>.',
                'more' => '<p>Choose a photo that is wider than it is tall. It must be a JPG, PNG, or WebP picture.</p>',
                'see' => 'The name of the photo beside the button.',
            ),
            array(
                'do' => 'Click in <strong>Photo caption</strong> and type a few words about the photo.',
                'more' => '<p>Example: <span class="aauw-type">Members sorting books at the fall Book Sale</span></p>',
                'see' => 'Your caption in the box.',
            ),
            array(
                'do' => 'On the right-hand side, in the <strong>Publish</strong> box, click the blue <strong>Update</strong> button.',
                'see' => 'The words <strong>Document updated.</strong> near the top of the screen. Beside <strong>Feature photo</strong> there is now a small copy of your photo, with a tick-box that says <strong>Remove this photo</strong>.',
                'else' => 'A red message that says <em>The feature photo must be a JPG, PNG, or WebP picture</em> means the file you chose is not a photo. A red message that says <em>The photo was not added: it is larger than</em> the size this website can accept means the photo is too big. Choose a different or smaller photo and click <strong>Update</strong> again.',
                'fig' => array('showcase-photo', array(1 => '<strong>Remove this photo</strong>. Leave it unticked. Tick it only if you want to take the photo away.')),
            ),
            array(
                'do' => 'Look at the result. On the website, click <strong>Members</strong>, then <strong>Connections</strong>. Or use the button below.',
                'link' => array($m . 'connections/', 'Open the Connections page'),
                'see' => 'The newest issue at the top of the page, now with your words and your photo.',
                'fig' => array('showcase-result', array(
                    1 => 'The headline. This is the <strong>One-line summary</strong>, the box higher up the screen, above <strong>File</strong>.',
                    2 => 'The <strong>Blurb</strong>.',
                    3 => 'The <strong>In this issue</strong> list.',
                    4 => 'The <strong>Feature photo</strong>.',
                    5 => 'The <strong>Photo caption</strong>, under the words <em>From this issue</em>.',
                    6 => 'The cover. The website makes it from the first page of the newsletter.',
                )),
            ),
        ),
        'after' => '<h3>What each box does</h3>'
            . '<table class="aauw-tut__table"><thead><tr><th>Box</th><th>Where it appears</th><th>If you leave it empty</th></tr></thead><tbody>'
            . '<tr><td><strong>One-line summary</strong><br><span class="s">In the Document box, above File</span></td><td>The large headline beside the newest issue. Also the small line under each issue on the shelf, and on the front page of the Members library.</td><td>The headline reads <em>Connections, December 2026</em> (the month of the issue).</td></tr>'
            . '<tr><td><strong>Blurb</strong></td><td>The paragraph under the headline.</td><td>No paragraph.</td></tr>'
            . '<tr><td><strong>In this issue</strong></td><td>A list with a small heading, <em>In this issue</em>.</td><td>No list and no heading.</td></tr>'
            . '<tr><td><strong>Feature photo</strong></td><td>A large photo beside the words, with the cover of the newsletter set on top of one corner.</td><td>The cover is shown by itself.</td></tr>'
            . '<tr><td><strong>Photo caption</strong></td><td>Under the photo, below the words <em>From this issue</em>.</td><td>No caption.</td></tr>'
            . '</tbody></table>'
            . '<h3>Good to know</h3><ul><li>Only the newest issue is shown this way. When you add next month\'s issue, this one moves down to the shelf. Its blurb, list, and photo stay saved but are no longer shown.</li><li>To take the photo away, open the issue, tick <strong>Remove this photo</strong> under the small copy of the photo, and click <strong>Update</strong>.</li><li>The photo is private, like the newsletter. Only signed-in members can see it.</li></ul>',
        'prev' => 'add-newsletter',
    );

    /* ---- The monthly interest group calendar ---- */
    $cal = admin_url('edit.php?post_type=aauw_calmonth');
    $t['calendar'] = array(
        'title' => 'Add this month\'s interest group calendar',
        'blurb' => 'Paste the calendar text from the newsletter. The website turns it into a calendar members can click.',
        'time' => 'About 10 minutes',
        'need' => array('The newsletter document for the month: the file the newsletter editor types in, such as a Word document. <strong>Not the finished PDF.</strong>', 'Your usual login. Any editor can do this.'),
        'start' => array($cal, 'Open the Interest Group Calendar list'),
        'intro' => '<p>Each month the newsletter prints the interest groups calendar: every group, when and where it meets, and who to tell that you are coming. You copy that text once and paste it here. The website reads it and puts every meeting on the right day of a calendar for members.</p><div class="aauw-tut__note aauw-tut__note--warn"><strong>Copy from the original document, not from the PDF.</strong> The finished newsletter is laid out in two columns. Copying from a two-column PDF can mix the columns together, and the website will then list warnings under <em>Please check</em>. The document the newsletter editor types in copies cleanly.</div>',
        'steps' => array(
            array(
                'do' => 'In the dark menu on the left, click <strong>Members Library</strong>. Then click <strong>Interest Group Calendar</strong>, the smaller line that has opened under it.',
                'see' => 'A list headed <strong>Interest Group Calendar</strong>, with one row for each month. Each row shows how many <strong>Meetings</strong> it has, how many <strong>Groups with no date</strong>, and whether anything is left <strong>To check</strong>.',
                'fig' => array('cal-menu', array(1 => '<strong>Interest Group Calendar</strong>, under Members Library in the left menu.')),
            ),
            array(
                'do' => 'At the top of the screen, beside the heading, click the button <strong>Add a calendar month</strong>.',
                'see' => 'A new screen called <strong>Add a calendar month</strong>. It has four numbered reminders, a line called <strong>Month</strong>, and a large empty box called <strong>Calendar text</strong>. There is no title to type.',
                'fig' => array('cal-list', array(1 => 'The <strong>Add a calendar month</strong> button.', 2 => 'One row for each month, newest first. <em>All clear</em> means nothing is left to check.')),
            ),
            array(
                'do' => 'Look at <strong>Month</strong>. It is already set to the month after the newest one in the list. If that is the month you are adding, leave it alone.',
                'see' => 'The right month and year in the two small boxes, for example <strong>December</strong> and <strong>2026</strong>.',
                'else' => 'If it is not the right month, click the first box and choose the month, then click the second box and choose the year.',
            ),
            array(
                'do' => 'Open the newsletter document on your computer. Select the calendar: from the first group\'s name down to the last <strong>RSVP</strong> line. Then copy it: hold the <strong>Ctrl</strong> key and press <strong>C</strong> (on a Mac, hold <strong>Command</strong> and press <strong>C</strong>).',
                'more' => '<p>It does not matter if you also select the heading <em>INTEREST GROUPS CALENDAR for December 2026</em>. The website ignores it.</p>',
                'see' => 'The calendar text highlighted in your document. Nothing changes on the website yet.',
            ),
            array(
                'do' => 'Come back to the website. Click in the large box called <strong>Calendar text</strong> and paste: hold <strong>Ctrl</strong> and press <strong>V</strong> (on a Mac, <strong>Command</strong> and <strong>V</strong>).',
                'see' => 'The calendar text in the box. About a second later, the dark bar underneath, <strong>Preview: what the website understood</strong>, says <strong>Up to date</strong> at its right-hand end, and the preview fills in.',
                'fig' => array('cal-text', array(1 => '<strong>Month</strong>: the month and the year.', 2 => 'The <strong>Calendar text</strong> box, with the text pasted in. The picture shows made-up groups.')),
            ),
            array(
                'do' => 'Scroll down a little and read the preview. Check it against the newsletter.',
                'more' => '<ul><li><strong>The three counts at the top.</strong> How many meetings were found, how many groups have no date this month, and whether there is anything to check.</li><li><strong>On the calendar.</strong> A table with one line for each meeting: its date, time, group, place, and who to RSVP to. Run your eye down it: is every date and time right?</li><li><strong>No date this month.</strong> Groups that are not meeting, or have not set a date. Members see them listed under the calendar.</li><li><strong>Lines the website did not use.</strong> This list appears only when there is something in it. It is usually a heading or a stray note. If a group\'s name is in this list, see <em>How the text must be laid out</em>, below.</li></ul>',
                'see' => 'A green <strong>Nothing to check</strong>, or a yellow box headed <strong>Please check</strong> that lists each thing to look at.',
                'fig' => array('cal-preview', array(1 => '<strong>Up to date</strong>: the preview matches the text in the box.', 2 => 'The three counts.', 3 => '<strong>On the calendar</strong>: one line for each meeting.', 4 => '<strong>No date this month</strong>.')),
            ),
            array(
                'do' => 'If there is a <strong>Please check</strong> box, read each line in it. To put something right, correct the words in the <strong>Calendar text</strong> box above. Do not try to type in the preview.',
                'more' => '<p>The usual causes are a date and a weekday that do not agree (the 8th is a Tuesday, but the text says Monday), a date that does not exist, or two columns mixed together by copying from a PDF.</p>',
                'see' => 'About a second after each correction, the preview changes by itself. When everything is right, the yellow box goes and the count says <strong>Nothing to check</strong>.',
                'else' => 'You can publish with things left to check. The meetings the website did understand still go on the calendar. If you cannot see what is wrong, publish, and send the calendar text to the <strong>Help Desk</strong>.',
                'fig' => array('cal-check', array(1 => 'The third count has turned yellow: <strong>1 thing to check</strong>.', 2 => 'The <strong>Please check</strong> box names the group and says what to look at.')),
            ),
            array(
                'do' => 'On the right-hand side, in the box called <strong>Publish</strong>, click the blue <strong>Publish</strong> button.',
                'see' => 'A message near the top: <strong>Calendar month published. Members can see it now.</strong> Beside it is a link, <strong>See the calendar on the website</strong>.',
                'fig' => array('cal-publish', array(1 => '<strong>Seen by: signed-in members only.</strong> The calendar is never public.', 2 => 'The blue <strong>Publish</strong> button. After the first time, it says <strong>Update</strong>.')),
            ),
            array(
                'do' => 'Click <strong>See the calendar on the website</strong>. (Or, on the website, click <strong>Members</strong>, then <strong>Calendar</strong>.)',
                'link' => array(home_url('/members/interest-group-calendar/'), 'Open the Calendar page'),
                'see' => 'The calendar for members, with each meeting on its day. If it opens on a different month, click the arrow beside the name of the month to move to yours. Click a meeting to check its details.',
                'fig' => array('cal-month', array(), 'What members see. The picture shows two made-up meetings.'),
            ),
        ),
        'after' => '<h3>How the text must be laid out</h3><p>The newsletter already follows these rules, so pasting usually just works. They matter when something is not picked up.</p><ul><li>Each group\'s <strong>name is on a line of its own</strong>.</li><li>Under it come lines that begin with <strong>What:</strong>, <strong>When:</strong>, <strong>Where:</strong>, and <strong>RSVP:</strong>. Example: <span class="aauw-type">When: Tuesday, December 8 at 1:30p</span></li><li>A group that meets twice in the month has <strong>two sets</strong> of When, Where, and RSVP lines.</li><li>A short note may follow the name on the same line, such as <em>No meetings held</em> or <em>See you in April!</em> That group is then listed under <em>No date this month</em>.</li><li>If a brand-new group is not picked up, leave <strong>an empty line above its name</strong>.</li></ul>'
            . '<h3>Correct a month later</h3><ol><li>Click <strong>Members Library</strong>, then <strong>Interest Group Calendar</strong>.</li><li>Click the name of the month, for example <strong>December 2026</strong>.</li><li>Change the words in the <strong>Calendar text</strong> box. The preview follows.</li><li>Click the blue <strong>Update</strong> button. A message says <strong>Calendar month updated.</strong> Members see the change at once.</li></ol>'
            . '<h3>Remove a month</h3><p>Open the month and click <strong>Move to Trash</strong> in the <strong>Publish</strong> box. Members no longer see its meetings. It waits in the Trash for 30 days.</p>'
            . '<h3>A shortcut for editors</h3><p>While you are logged in, the bottom of the members\' Calendar page has a line that starts <strong>For editors</strong>. It has two links: one to edit the calendar text of the month you are looking at, and <strong>Add a month</strong>. Members do not see that line.</p>'
            . '<h3>What members get</h3><ul><li>A <strong>Month</strong> view and a <strong>List</strong> view. They choose with the two buttons at the top right.</li><li>Clicking a day or a meeting opens its details: when, where, and who to RSVP to, with buttons to email or call that person.</li><li>Meetings on Zoom are marked <strong>Zoom</strong>.</li><li><strong>Add to my calendar</strong> puts one meeting, or the whole month, into the member\'s own phone or computer calendar.</li><li>A <strong>Print</strong> button under the calendar prints the month.</li><li>They can search for a group, a host, or a place, and show only meetings in person, on Zoom, or their own groups.</li></ul>'
            . '<h3>Good to know</h3><ul><li><strong>Branch programs appear on the calendar by themselves.</strong> They come from <strong>Programs</strong> in the left menu. Do not type them into the calendar text.</li><li>Add one entry for each month. If you add the same month twice, a yellow message tells you, and members see the one saved most recently. Open the other one and move it to the Trash.</li><li>The calendar text holds hosts\' addresses, email addresses, and phone numbers. It is shown only to signed-in members.</li><li>If you would also like to offer the calendar as a PDF to print, add the PDF as a member document and choose the kind <strong>Printable calendar (PDF only)</strong>. It is then listed under <em>Calendars to print</em>, below the calendar. This is optional.</li></ul>',
        'after_figs' => array(
            array('cal-day', array(), 'What a member sees after clicking a meeting. The name, address, and number are made up.'),
            array('cal-editors', array(1 => 'The <strong>For editors</strong> line at the bottom of the Calendar page.')),
        ),
    );

    /* ---- 3. Replace, fix, remove ---- */
    $t['fix-document'] = array(
        'title' => 'Replace a file, fix a title or date, or remove a document',
        'blurb' => 'Put a mistake right: the wrong file, a typing slip, or a document that should not be there.',
        'time' => 'About 3 minutes',
        'need' => array('For a replacement: the correct file saved on your computer.'),
        'start' => array($lib, 'Open Members Library'),
        'intro' => '<p>All three jobs start the same way: open <strong>Members Library</strong> and find the document. Nothing changes for members until you click <strong>Update</strong> or <strong>Trash</strong>.</p>',
        'parts' => array(
            array(
                'title' => 'Replace a file that was uploaded by mistake',
                'steps' => array(
                    array(
                        'do' => 'In the dark menu on the left, click <strong>Members Library</strong>.',
                        'see' => 'The list of member documents, newest first.',
                        'else' => 'A long list? Click in the search box at the top right, type a word from the title, and click <strong>Search documents</strong>.',
                    ),
                    array(
                        'do' => 'Click the title of the document that has the wrong file.',
                        'see' => 'A screen called <strong>Edit member document</strong>.',
                    ),
                    array(
                        'do' => 'Find the row called <strong>File</strong>. Click <strong>Open</strong> to see the file that is there now.',
                        'see' => 'The file opens in a new tab of your browser. Close that tab to come back.',
                        'fig' => array('doc-file-saved', array(
                            1 => 'The file that is on the website now, with its size and the <strong>Open</strong> link.',
                            2 => '<strong>Replace with a new file</strong>: the <strong>Choose File</strong> button for the correct file.',
                        )),
                    ),
                    array(
                        'do' => 'Under <strong>Replace with a new file:</strong> click <strong>Choose File</strong>. Find the correct file on your computer, click it once, and click <strong>Open</strong>.',
                        'see' => 'The name of the correct file beside the button.',
                    ),
                    array(
                        'do' => 'On the right-hand side, in the <strong>Publish</strong> box, click the blue <strong>Update</strong> button.',
                        'see' => 'The words <strong>Document updated.</strong> near the top. The <strong>File</strong> row now shows the name of the correct file.',
                        'else' => 'If the old file name is still there, the new file was not added, and a red message at the top says why (too large, or it did not finish uploading). Put that right, choose the file again, and click <strong>Update</strong> once more.',
                        'fig' => array('doc-update', array(1 => 'The blue <strong>Update</strong> button.')),
                    ),
                    array(
                        'do' => 'Click <strong>Open</strong> once more to check that the right file is there.',
                        'see' => 'The correct file. The wrong one has been removed from the website for good, and members get the new one from now on.',
                    ),
                ),
            ),
            array(
                'title' => 'Fix a title, a date, the kind, or the summary',
                'steps' => array(
                    array(
                        'do' => 'In <strong>Members Library</strong>, click the title of the document.',
                        'see' => 'The screen called <strong>Edit member document</strong>.',
                    ),
                    array(
                        'do' => 'Change what is wrong: type over the title, pick a different <strong>Date</strong> or <strong>Kind</strong>, or type a new <strong>One-line summary</strong>.',
                        'more' => '<ul><li><strong>Title</strong>: the name members see.</li><li><strong>Date</strong>: decides the order, newest first. For newsletters and minutes it also decides the year a document is shelved under. Branch years run from September to August, so an issue dated November 2026 is shelved under <em>2026–27</em>.</li><li><strong>Kind</strong>: decides which Members page the document appears on.</li></ul>',
                        'see' => 'Your change on the screen. The file stays as it is; you do not need to choose it again.',
                    ),
                    array(
                        'do' => 'Click the blue <strong>Update</strong> button.',
                        'see' => 'The words <strong>Document updated.</strong> near the top. Members see the change straight away.',
                    ),
                ),
            ),
            array(
                'title' => 'Remove a document',
                'steps' => array(
                    array(
                        'do' => 'In <strong>Members Library</strong>, move your mouse over the title of the document. Do not click yet.',
                        'see' => 'A row of small links appears under the title: <strong>Edit</strong>, <strong>Quick Edit</strong>, and <strong>Trash</strong>.',
                        'fig' => array('library-row', array(
                            1 => 'The document your mouse is resting on.',
                            2 => 'The small links. <strong>Trash</strong> is the last one, in red.',
                        )),
                    ),
                    array(
                        'do' => 'Click <strong>Trash</strong>.',
                        'see' => 'A message near the top says <strong>1 document moved to the Trash. Members can no longer see it.</strong> The document is gone from the list.',
                        'else' => 'Clicked the wrong one? Click <strong>Undo</strong> at the end of that message straight away.',
                    ),
                ),
                'after' => '<h3>Put a removed document back</h3><p>A removed document waits in the Trash for 30 days, with its file.</p><ol><li>In <strong>Members Library</strong>, click the word <strong>Trash</strong> in the row of links above the list.</li><li>Move your mouse over the document and click <strong>Restore</strong>. A message says <strong>1 document restored from the Trash as a draft. Open it and click Publish to show it to members again.</strong></li><li>Click the link <strong>Edit member document</strong> at the end of that message.</li><li>Click the blue <strong>Publish</strong> button. A message says <strong>Document published. Signed-in members can see it now.</strong> The document, with its file, is back on the Members page.</li></ol><p><strong>Delete Permanently</strong>, the other link in the Trash, removes the document and its file for good. It cannot be undone.</p>',
                'after_fig' => array('library-trash', array(
                    1 => 'The <strong>Trash</strong> link above the list.',
                    2 => '<strong>Restore</strong> puts the document back. <strong>Delete Permanently</strong> cannot be undone.',
                )),
            ),
        ),
        'after' => '<h3>Good to know</h3><ul><li>To swap in a corrected newsletter, replace the file. Do not remove the document and add it again: replacing keeps the title, date, blurb, and photo.</li><li>A document with no file shows <strong>No file yet</strong> in red in the <strong>File</strong> column of the list. Members see <em>Not added yet</em> beside it.</li><li>A document you started but did not publish is kept as a draft, with the word <em>Draft</em> after its title in the list. Members cannot see it. To see only the unfinished ones, click <strong>Draft</strong> (it says <strong>Drafts</strong> when there are several) in the row of links above the list. Click a title to finish it and click <strong>Publish</strong>, or move it to the Trash.</li></ul>',
    );

    /* ---- 4. Minutes ---- */
    $t['add-minutes'] = array(
        'title' => 'Add board meeting minutes',
        'blurb' => 'Add the minutes of a board meeting to the Minutes page for members.',
        'time' => 'About 4 minutes',
        'need' => array('The minutes saved on your computer, as a PDF if possible.'),
        'start' => array($new, 'Open a blank document screen'),
        'steps' => aauw_help_add_doc_steps(array(
            'title' => 'Board Meeting, December 1, 2026',
            'title_note' => 'Use the same pattern each time: <em>Board Meeting</em>, a comma, then the date of the meeting.',
            'kind' => 'Board meeting minutes',
            'kind_do' => 'Click the box called <strong>Kind</strong> and click <strong>Board meeting minutes</strong> in the list that opens.',
            'date_short' => 'the day of the meeting.',
            'date_do' => 'the day the meeting was held',
            'summary_do' => 'Example: <span class="aauw-type">Includes the treasurer\'s report</span>',
            'file_word' => 'minutes',
            'check_do' => 'On the website, click <strong>Members</strong>, then <strong>Minutes</strong>. Or use the button below.',
            'check_url' => $m . 'board-meeting-minutes/',
            'check_label' => 'Open the Minutes page',
            'check_see' => 'The new minutes at the top of the list, under the branch year they belong to, with a <strong>Read</strong> button and a <strong>Download</strong> button. Click <strong>Read</strong> to make sure the right file opens.',
            'check_fig' => array('minutes-page', array(), 'The Minutes page for members. Meetings are grouped by branch year, September to August.'),
        )),
        'after' => '<h3>Good to know</h3><ul><li>Minutes are grouped by branch year, September to August. Minutes dated June 2027 appear under <em>2026–27</em>.</li><li>Added the wrong file? See <em>Replace a file, fix a title or date, or remove a document</em>.</li></ul>',
    );

    /* ---- 5. Printable forms ---- */
    $t['add-form'] = array(
        'title' => 'Add or replace a printable form',
        'blurb' => 'Add a paper form for members to print, or swap an old form for this year\'s version.',
        'time' => 'About 4 minutes',
        'need' => array('The form saved on your computer, as a PDF if possible.'),
        'start' => array($lib, 'Open Members Library'),
        'intro' => '<p>Printable forms are listed on the members\' <strong>Forms</strong> page, under the heading <em>Forms to print</em>.</p><div class="aauw-tut__note"><strong>Replacing an old form with a new version?</strong> Do not add a second copy. Open the form that is already in the list and replace its file: follow <em>Replace a file that was uploaded by mistake</em> in the tutorial <em>Replace a file, fix a title or date, or remove a document</em>. If the year is in the title, change the title too.</div><p>To add a form that is not in the list yet, follow the steps below.</p>',
        'steps' => aauw_help_add_doc_steps(array(
            'title' => 'Branch and Book Sale Reimbursement Request Form',
            'title_note' => 'Use the name printed at the top of the form, so members recognize it.',
            'kind' => 'Printable form',
            'kind_do' => 'Click the box called <strong>Kind</strong> and click <strong>Printable form</strong> in the list that opens.',
            'date_short' => 'today\'s date is fine.',
            'date_do' => 'today\'s date',
            'summary_do' => 'Example: <span class="aauw-type">Print, fill in, and mail to the Finance Treasurer</span>',
            'file_word' => 'form',
            'check_do' => 'On the website, click <strong>Members</strong>, then <strong>Forms</strong>, and scroll down to <em>Forms to print</em>. Or use the button below.',
            'check_url' => $m . 'forms/',
            'check_label' => 'Open the Forms page',
            'check_see' => 'Your form in the list under <strong>Forms to print</strong>, with a <strong>Read</strong> button and a <strong>Download</strong> button.',
            'check_fig' => array('forms-page', array(), 'Forms to print, on the Forms page for members.'),
        )),
        'after' => '<h3>Good to know</h3><ul><li>The forms at the top of that page, under <em>Fill in online</em>, are not files. They are built into the website. To change one of those, send a request to the <strong>Help Desk</strong>.</li><li>Forms are listed newest date first. To move a form up the list, give it a later date.</li></ul>',
    );

    /* ---- 6. Program and directory ---- */
    $t['add-directory'] = array(
        'title' => 'Add the new Program and Directory each year',
        'blurb' => 'Add the yearly book. The newest one becomes the current edition by itself.',
        'time' => 'About 4 minutes',
        'need' => array('The new Program and Directory saved on your computer as a PDF file.'),
        'start' => array($new, 'Open a blank document screen'),
        'intro' => '<div class="aauw-tut__note aauw-tut__note--warn"><strong>The directory holds members\' addresses and phone numbers.</strong> Add it only here, in <strong>Members Library</strong>, where files are kept private. Never add it under <strong>Media</strong> and never attach it to an ordinary page: files there can be opened by anyone.</div>',
        'steps' => aauw_help_add_doc_steps(array(
            'title' => '2027–2028 Branch Program and Directory',
            'title_note' => 'Put the two years first, as on the cover.',
            'kind' => 'Program and directory',
            'kind_do' => 'Click the box called <strong>Kind</strong> and click <strong>Program and directory</strong> in the list that opens.',
            'date_short' => 'a day in the month the book came out.',
            'date_do' => 'a day in the month the new book came out, for example September 1',
            'summary_full' => 'Leave <strong>One-line summary</strong> empty, or type the edition, for example <span class="aauw-type">October 2027 edition</span>.',
            'summary_see' => 'An empty box, or your few words. When the box is empty, the Directory page shows a standard reminder to keep the directory within the branch.',
            'file_word' => 'directory PDF',
            'check_do' => 'On the website, click <strong>Members</strong>, then <strong>Directory</strong>. Or use the button below.',
            'check_url' => $m . 'program-and-directory/',
            'check_label' => 'Open the Directory page',
            'check_see' => 'The new book at the top, marked <strong>Current edition</strong>, with a <strong>Read</strong> button and a <strong>Download</strong> button. Last year\'s book has moved down, under <strong>Earlier editions</strong>.',
            'check_else' => 'If last year\'s book is still marked <strong>Current edition</strong>, the date of the new one is earlier than the old one. Open the new one, choose a later date, and click <strong>Update</strong>.',
            'check_fig' => array('directory-page', array(), 'The Directory page for members.'),
        )),
        'after' => '<h3>Good to know</h3><ul><li>You do not need to remove last year\'s book. It stays under <em>Earlier editions</em>. If the branch would rather not keep it, see <em>Remove a document</em>.</li><li>A corrected directory later in the year? Open this year\'s book and replace its file. Do not add a second copy.</li></ul>',
    );

    /* ---- 7. Anything else ---- */
    $t['add-other'] = array(
        'title' => 'Add any other member document',
        'blurb' => 'For a members-only document that is not a newsletter, minutes, a directory, or a form.',
        'time' => 'About 4 minutes',
        'need' => array('The document saved on your computer, as a PDF if possible.'),
        'start' => array($new, 'Open a blank document screen'),
        'intro' => '<div class="aauw-tut__note"><strong>Where it will appear.</strong> A document of the kind <em>Other member document</em> is listed at the bottom of the front page of the Members library, under the heading <strong>More documents</strong>, with its month and its one-line summary. Members can also find it by typing a word from its title in the search box on that page. So give it a clear title.</div>',
        'steps' => aauw_help_add_doc_steps(array(
            'title' => 'Bylaws, revised May 2027',
            'title_note' => 'Use plain words a member would recognize, and would type when searching.',
            'kind' => 'Other member document',
            'kind_do' => 'Click the box called <strong>Kind</strong> and click <strong>Other member document</strong>, the last one in the list that opens.',
            'date_short' => 'the date on the document.',
            'date_do' => 'the date on the document, or today\'s date',
            'summary_do' => 'Example: <span class="aauw-type">Approved at the annual meeting</span>',
            'file_word' => 'document',
            'check_do' => 'On the website, click <strong>Members</strong> and scroll to the bottom of the page, to the heading <strong>More documents</strong>. Or use the button below to open the page.',
            'check_url' => $m,
            'check_label' => 'Open the Members library',
            'check_see' => 'Your document under <strong>More documents</strong>, with its month, its one-line summary, a <strong>Read</strong> button, and a <strong>Download</strong> button. Click <strong>Read</strong> to make sure the right file opens.',
            'check_else' => 'Not there? Check in <strong>Members Library</strong> that its <strong>Kind</strong> says <em>Other member document</em>, that it has a file, and that you clicked <strong>Publish</strong>.',
            'check_fig' => array('more-documents', array(), 'More documents, at the bottom of the front page of the Members library.'),
        )),
    );

    /* ---- 8. The members password ---- */
    $t['members-password'] = array(
        'title' => 'Change the members password, and what to tell members',
        'blurb' => 'One password opens the whole Members area. Change it once a year, or if it has been passed around.',
        'time' => 'About 5 minutes',
        'need' => array('A Super Editor login. If you do not see <strong>Site Settings</strong> in the left menu, your login is an Editor: ask the Website Coordinator, or send a request to the <strong>Help Desk</strong>.', 'The new password, agreed with the branch.'),
        'start' => array(admin_url('admin.php?page=aauw-settings'), 'Open Site Settings'),
        'intro' => '<p>The Members area has one password for everybody. A member types it once and stays signed in on that computer, tablet, or phone for 30 days.</p>',
        'steps' => array(
            array(
                'do' => 'In the dark menu on the left, click <strong>Site Settings</strong>.',
                'see' => 'A long screen of boxes, starting with <strong>Main links and address</strong>.',
            ),
            array(
                'do' => 'Scroll down to the heading <strong>Members area</strong>. It is near the bottom.',
                'see' => 'One box, labelled <strong>Members password (one password for the whole Members area; print it in Connections)</strong>.',
                'fig' => array('settings-members', array(1 => 'The <strong>Members password</strong> box. The picture shows a made-up password.')),
            ),
            array(
                'do' => 'Click in the box, delete the old password, and type the new one.',
                'more' => '<ul><li>Choose something easy to read aloud and to type, such as two short words and a number.</li><li>Capital letters do not matter. Members can type it in capitals or small letters.</li><li>Do not use a password that anyone uses for something else.</li></ul>',
                'see' => 'The new password in the box. You can read it; it is not hidden.',
            ),
            array(
                'do' => 'Scroll to the very bottom of the screen and click the blue <strong>Save settings</strong> button.',
                'see' => 'A message at the top: <strong>Site settings saved. The changes are live on every page.</strong>',
                'else' => 'No message? The change was not saved. Scroll down and click <strong>Save settings</strong> again.',
                'fig' => array('settings-save', array(1 => 'The <strong>Save settings</strong> button, at the bottom of the screen.')),
            ),
            array(
                'do' => 'Now test it. Open the Members page on the website and click <strong>See it as a visitor</strong>, at the right-hand end of the bar.',
                'link' => array($m, 'Open the Members page'),
                'see' => 'The screen members see: a box headed <strong>Members sign-in</strong>.',
                'fig' => array('signin', array(1 => 'Where members type the password.', 2 => 'The <strong>Open the library</strong> button.')),
            ),
            array(
                'do' => 'Type the new password in the <strong>Members password</strong> box and click <strong>Open the library</strong>.',
                'see' => 'The Members library, with the words <strong>Editor view</strong> at the right-hand end of the bar. This is normal: because you are logged in, the website brings you back to your own view. The next step shows whether the password worked.',
            ),
            array(
                'do' => 'Click <strong>See it as a visitor</strong> once more.',
                'see' => 'The Members library again, and this time the bar says <strong>Signed in</strong>. The new password works.',
                'else' => 'If the <strong>Members sign-in</strong> box comes back instead, the password you typed is not the one that was saved. Go back to <strong>Site Settings</strong> and read what is in the box.',
            ),
            array(
                'do' => 'Click <strong>Sign out</strong>, at the right-hand end of the bar.',
                'see' => 'The bar says <strong>Editor view</strong> again. You have finished.',
            ),
        ),
        'after' => '<h3>What happens when you change it</h3><ul><li>The old password stops working at once.</li><li>Members who were signed in are asked for the new password on their next visit.</li><li>Editors who are logged in to the dashboard never need the members password.</li></ul>'
            . '<h3>What to tell members</h3><p>Print the password in each issue of <em>Connections</em>. The sign-in screen tells members to look for it there. Words like these work well:</p>'
            . '<blockquote class="aauw-tut__quote">The Members area of our website has a new password: <strong>(the password)</strong>. Go to the website, click <strong>Members</strong>, type the password, and click <strong>Open the library</strong>. You only need to do this once on each computer, tablet, or phone, and it will remember you for 30 days. Capital letters do not matter. Please keep the password within the branch.</blockquote>'
            . '<h3>Careful</h3><ul><li><strong>Never leave the box empty.</strong> With no password, the Members area closes to every member and shows <em>The members library is being set up</em>.</li><li>Never put the password on a public page of the website or in a public post on social media.</li><li>A member who types the wrong password 12 times in an hour is asked to wait an hour before trying again.</li><li>A member who has forgotten the password can find it in the latest <em>Connections</em>, or use the <strong>Contact the Website Coordinator</strong> link on the sign-in screen.</li></ul>',
    );

    /* ---- 9. Who Went Where ---- */
    $t['who-went-where'] = array(
        'title' => 'Update the members-only text on "Who Went Where"',
        'blurb' => 'Add a member, add a college, or correct a name in the list of where members studied.',
        'time' => 'About 5 minutes',
        'need' => array('The change you want to make: the member\'s name, and the college with its state.'),
        'start' => array(admin_url('edit.php?post_type=page&s=Who+Went+Where'), 'Find the page in the Pages list'),
        'intro' => '<p>The list of colleges and members is kept in its own box on the <strong>Who Went Where</strong> page. Whatever is in that box is shown only to members who have signed in.</p>',
        'steps' => array(
            array(
                'do' => 'In the dark menu on the left, click <strong>Pages</strong>.',
                'see' => 'A list of every page on the website.',
            ),
            array(
                'do' => 'Click in the search box at the top right, type <span class="aauw-type">Who Went Where</span>, and click <strong>Search Pages</strong>.',
                'see' => 'A short list of pages. One of them is <strong>Who Went Where</strong>.',
            ),
            array(
                'do' => 'Move your mouse over <strong>Who Went Where</strong> and click the small link <strong>Edit</strong> that appears under it.',
                'see' => 'A screen called <strong>Edit Page</strong>, with <em>Who Went Where</em> in the title box.',
            ),
            array(
                'do' => 'Scroll down to the box called <strong>Members-only content (shown only after signing in)</strong>.',
                'see' => 'A tall box of plain text: a college, then the members who went there, then the next college.',
                'fig' => array('www-box', array(
                    1 => 'A college line. It ends with the state, or the country, in brackets.',
                    2 => 'The members who went there, one on each line. The picture shows made-up names.',
                )),
            ),
            array(
                'do' => 'Make your change in that box.',
                'more' => '<ul><li><strong>Add a member to a college:</strong> click at the end of the last name under that college, press <strong>Enter</strong>, and type the new name.</li><li><strong>Add a new college:</strong> click at the end of the line above where it belongs and press <strong>Enter</strong>. Type the college with its state in brackets, like this: <span class="aauw-type">Example College (MI)</span>. Press <strong>Enter</strong> and type the member\'s name on the next line.</li><li><strong>Correct or remove a name:</strong> type over it, or delete the whole line.</li></ul><p>Colleges appear on the page in the order they are typed here, so keep them in alphabetical order.</p>',
                'see' => 'Each college on its own line, ending with a closing bracket. Each member on a separate line underneath.',
                'else' => 'The website recognizes a college by the closing bracket at the end of its line. A member\'s line must not end with a bracket, or the website will treat it as a college.',
            ),
            array(
                'do' => 'On the right-hand side, in the <strong>Publish</strong> box, click the blue <strong>Update</strong> button.',
                'see' => 'The words <strong>Page updated.</strong> near the top of the screen.',
            ),
            array(
                'do' => 'Check it. On the website, click <strong>Members</strong>, then <strong>Who Went Where</strong>. Or use the button below.',
                'link' => array($m . 'who-went-where/', 'Open Who Went Where'),
                'see' => 'Your change in the list. Type the name in the search box on that page to find it quickly.',
                'else' => 'If a member\'s name is shown large, like a college, that line ends with a bracket. If a college is missing and its members are listed under the college before it, the college line does not end with a closing bracket. Go back and correct the line.',
            ),
        ),
        'after' => '<h3>Careful</h3><ul><li>Type the list only in the <strong>Members-only content</strong> box. Do not paste members\' names into the large text box at the top of the screen: that box is for ordinary page text.</li><li>Quicker way in: while you are logged in, open <em>Who Went Where</em> on the website and click <strong>Edit Page</strong> in the dark bar at the very top.</li></ul>',
    );

    /* ---- 10. See it as a visitor ---- */
    $t['see-as-visitor'] = array(
        'title' => '"See it as a visitor": check what a member who is not signed in sees',
        'blurb' => 'While you are logged in you see everything. This shows you the sign-in screen that members meet.',
        'time' => 'About 2 minutes',
        'need' => array('Your usual login. Any editor can do this.'),
        'start' => array($m, 'Open the Members page'),
        'intro' => '<p>Because you are logged in to the dashboard, the Members pages open for you without the members password. The website calls this <strong>Editor view</strong>. Members never see those words.</p>',
        'steps' => array(
            array(
                'do' => 'While you are logged in, go to the website and click <strong>Members</strong> in the menu at the top.',
                'see' => 'The Members library. A bar runs across the page with <em>Library, Connections, Calendar, Directory, Minutes, Forms, Who Went Where</em>. At its right-hand end are the words <strong>Editor view</strong> and a link, <strong>See it as a visitor</strong>.',
                'fig' => array('visitor-link', array(1 => '<strong>Editor view</strong> and the <strong>See it as a visitor</strong> link, at the right-hand end of the bar.')),
            ),
            array(
                'do' => 'Click <strong>See it as a visitor</strong>.',
                'see' => 'The screen a member sees before signing in: a box headed <strong>Members sign-in</strong>, with a <strong>Members password</strong> box and an <strong>Open the library</strong> button. The right-hand end of the bar now says <strong>Members only</strong>. No document can be opened.',
                'else' => 'If you see the library and the words <strong>Signed in</strong> instead, this browser has remembered the members password from an earlier test. Click <strong>Sign out</strong> at the right-hand end of the bar, then click <strong>See it as a visitor</strong> again.',
                'fig' => array('signin', array(1 => 'Where a member types the password.', 2 => 'The <strong>Open the library</strong> button.')),
            ),
            array(
                'do' => 'To go back to your normal view, click <strong>Library</strong> at the left-hand end of the bar.',
                'see' => 'The Members library, with <strong>Editor view</strong> at the right-hand end of the bar.',
            ),
        ),
        'after' => '<h3>Test the members password (optional)</h3><ol><li>Click <strong>See it as a visitor</strong>, type the members password, and click <strong>Open the library</strong>. The library opens and the bar says <strong>Editor view</strong> again. That is normal: because you are logged in, the website brings you back to your own view.</li><li>Click <strong>See it as a visitor</strong> once more. If the bar now says <strong>Signed in</strong>, the password worked. If the <strong>Members sign-in</strong> box comes back instead, it did not.</li><li>Click <strong>Sign out</strong> at the right-hand end of the bar to finish.</li></ol>'
            . '<h3>Good to know</h3><ul><li><strong>See it as a visitor</strong> works on every Members page. Use it on the Connections page to see exactly what a member meets there before signing in.</li><li>What a signed-in member sees is the same as your Editor view, except that the bar says <strong>Signed in</strong> and has a <strong>Sign out</strong> button.</li><li>Nothing you do here changes the website. It is only a way of looking.</li></ul>',
    );

    /* ---- 11. Form Entries ---- */
    $t['form-entries'] = array(
        'title' => 'Where online forms land, and how to download the list',
        'blurb' => 'Every online form is saved under Form Entries. Download any form\'s full list as a spreadsheet.',
        'time' => 'About 3 minutes',
        'need' => array('Your usual login. Any editor can do this.'),
        'start' => array(admin_url('edit.php?post_type=aauw_entry'), 'Open Form Entries'),
        'intro' => '<p>The website has five online forms: the Branch Membership Application, the Community Member Form, the Book Sale Volunteer Sign-up, the Reimbursement Request, and the Travel Expense Report. When someone sends one, two things happen:</p><ul><li>It is <strong>emailed</strong> to the officers named in <strong>Site Settings</strong>, under <em>Online forms</em>. The email carries a spreadsheet of every entry so far.</li><li>It is <strong>saved</strong> in the dashboard, under <strong>Form Entries</strong>, in case an email goes astray.</li></ul>',
        'steps' => array(
            array(
                'do' => 'In the dark menu on the left, click <strong>Form Entries</strong>.',
                'see' => 'A list of every form that has been sent in, newest first. Above the list is a note headed <strong>Spreadsheets</strong>, with one button for each form. The number in brackets on each button is how many entries that form has.',
                'fig' => array('entries-top', array(
                    1 => 'The <strong>Spreadsheets</strong> note.',
                    2 => 'One button for each form. The number in brackets is how many have been sent in.',
                )),
            ),
            array(
                'do' => 'Click the button for the form you want, for example <strong>Book Sale Volunteer Sign-up</strong>.',
                'see' => 'A file is saved to the <strong>Downloads</strong> folder on your computer. Its name starts with <em>AAUW-Ann-Arbor</em> and ends with <em>entries.csv</em>.',
                'else' => 'Nothing seems to happen? Look for the download at the bottom or the top right of your browser window, or open your <strong>Downloads</strong> folder.',
            ),
            array(
                'do' => 'Open the file by double-clicking it.',
                'see' => 'A spreadsheet, opened in Excel (or Numbers on a Mac). Each row is one person. Each column is one question on the form. To use Google Sheets instead, open Google Sheets, click <strong>File</strong>, then <strong>Import</strong>, and choose the file.',
            ),
        ),
        'after' => '<h3>Read one entry</h3><ol><li>In <strong>Form Entries</strong>, move your mouse over an entry and click the small link <strong>View</strong>.</li><li>You see every answer, and any receipts that were attached. Entries cannot be changed.</li><li>Click <strong>Back to all entries</strong> when you have finished.</li></ol>'
            . '<h3>Show one form only</h3><p>Above the list, click the box that says <strong>All forms</strong>, choose a form, and click <strong>Filter</strong>.</p>'
            . '<h3>Careful</h3><ul><li>These spreadsheets hold names, addresses, and phone numbers. Keep them to yourself and the officer who needs them, and delete the file from your <strong>Downloads</strong> folder when you have finished.</li><li>To change which officers receive a form, a Super Editor opens <strong>Site Settings</strong> and scrolls to <em>Online forms</em>.</li><li>Messages from the <strong>Contact</strong> page are kept somewhere else: under <strong>Messages</strong> in the left menu.</li></ul>',
    );

    return $t;
}

function aauw_help_tutorial_exists($slug) { $t = aauw_help_tutorials(); return isset($t[$slug]); }
function aauw_help_tutorial_url($slug) { return admin_url('admin.php?page=aauw-guide&tab=guide&topic=' . $slug); }

/* ---------------------------------------------------------------------------------------------
 * Drawing
 * ------------------------------------------------------------------------------------------- */
function aauw_help_tutorial_css() {
    static $done = false;
    if ($done) return;
    $done = true;
    echo '<style>
.aauw-tut{font-size:16px;line-height:1.6;color:#1d2327;max-width:820px}
.aauw-tut *{box-sizing:border-box}
.aauw-tut p,.aauw-tut li{font-size:16px;line-height:1.6}
.aauw-tut h2.aauw-tut__h{font-size:27px;line-height:1.2;margin:8px 0 8px;color:#0B2346;font-weight:600}
.aauw-tut h3{font-size:18px;margin:26px 0 8px;color:#0B2346}
.aauw-tut__lede{font-size:17px;color:#3c434a;margin:0 0 14px}
.aauw-tut__bar{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px 16px;margin:0 0 14px;font-size:15px}
.aauw-tut__bar a{text-decoration:none}
.aauw-tut__facts{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 16px;padding:0;list-style:none}
.aauw-tut__facts li{background:#eef2f7;border-radius:999px;padding:3px 13px;font-size:14px;margin:0;color:#0B2346;font-weight:600}
.aauw-tut__need{background:#f6f7f7;border:1px solid #dcdcde;border-radius:8px;padding:14px 18px;margin:0 0 6px}
.aauw-tut__need b{display:block;margin-bottom:4px;font-size:15px;text-transform:uppercase;letter-spacing:.06em;color:#50575e}
.aauw-tut__need ul{margin:0 0 0 1.2em;list-style:disc}
.aauw-tut__need li{margin:0 0 3px}
.aauw-tut .button{white-space:normal;height:auto;min-height:32px;line-height:1.4;padding:6px 14px;max-width:100%}
.aauw-tut ul{list-style:disc;margin:0 0 12px 1.3em}
.aauw-tut ul.aauw-tut__facts{list-style:none;margin:0 0 16px}
.aauw-tut ol{margin:0 0 12px 1.5em}
.aauw-tut__note{background:#f0f6fc;border-left:4px solid #246CB4;padding:12px 16px;margin:14px 0;border-radius:0 6px 6px 0}
.aauw-tut__note--warn{background:#fcf3ef;border-left-color:#C23A09}
.aauw-tut__quote{background:#fbf9f4;border:1px solid #e6dfcf;border-radius:8px;margin:10px 0 14px;padding:14px 18px;font-size:16px;line-height:1.6}
.aauw-type{font-family:Consolas,Monaco,monospace;font-size:15px;background:#f0f0f1;border:1px solid #dcdcde;border-radius:4px;padding:1px 7px;white-space:normal}
.aauw-part{margin:30px 0 0;padding:18px 0 0;border-top:3px solid #0B2346}
.aauw-part>h3{font-size:21px;margin:0 0 4px}
.aauw-part__n{display:inline-block;font-size:13px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#C23A09;margin:0 0 2px}
.aauw-steps{margin:10px 0 0;padding:0;list-style:none}
.aauw-step{display:grid;grid-template-columns:42px minmax(0,1fr);gap:0 14px;padding:18px 0 14px;border-top:1px solid #dcdcde;margin:0}
.aauw-steps .aauw-step:first-child{border-top:0}
.aauw-step__n{width:40px;height:40px;border-radius:50%;background:#0B2346;color:#fff;font-weight:700;font-size:18px;display:flex;align-items:center;justify-content:center}
.aauw-step__do{font-size:17px;line-height:1.5;font-weight:600;margin:6px 0 8px;color:#1d2327}
.aauw-step__do strong{color:#0B2346;font-weight:800}
.aauw-step__more p,.aauw-step__more li{color:#2c3338}
.aauw-step__see,.aauw-step__else{margin:8px 0;padding:9px 14px;border-radius:6px}
.aauw-step__see{background:#f1f8f1;border-left:4px solid #2E7D32}
.aauw-step__else{background:#fcf3ef;border-left:4px solid #C23A09}
.aauw-step__see b.k,.aauw-step__else b.k{display:block;font-size:13px;letter-spacing:.06em;text-transform:uppercase;margin-bottom:1px}
.aauw-step__see b.k{color:#1e5c22}.aauw-step__else b.k{color:#9a2d06}
.aauw-step__link{margin:8px 0}
.aauw-fig{margin:14px 0 8px}
.aauw-fig__frame{background:#f6f7f7;border:1px solid #dcdcde;border-radius:8px;padding:12px}
.aauw-fig__frame.gl{padding-left:46px}.aauw-fig__frame.gr{padding-right:46px}.aauw-fig__frame.gt{padding-top:46px}.aauw-fig__frame.gb{padding-bottom:46px}
.aauw-fig__pic{position:relative}
.aauw-fig__zoom{display:block;cursor:zoom-in}
.aauw-fig__pic img{display:block;width:100%;height:auto;border:1px solid #c3c4c7;border-radius:3px;background:#fff}
.aauw-fig figcaption{font-size:14px;color:#50575e;margin:8px 2px 0}
.aauw-dot{display:inline-flex;flex:none;width:26px;height:26px;border-radius:50%;background:#C23A09;color:#fff;font:700 14px/1 -apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;align-items:center;justify-content:center}
.aauw-fig__pic .aauw-dot{position:absolute}
.aauw-fig__pic .aauw-dot:after{content:"";position:absolute;background:#C23A09}
.aauw-fig__pic .aauw-dot.l{left:-38px;transform:translateY(-50%)}
.aauw-fig__pic .aauw-dot.l:after{left:100%;top:12px;width:11px;height:2px}
.aauw-fig__pic .aauw-dot.r{right:-38px;transform:translateY(-50%)}
.aauw-fig__pic .aauw-dot.r:after{right:100%;top:12px;width:11px;height:2px}
.aauw-fig__pic .aauw-dot.t{top:-38px;transform:translateX(-50%)}
.aauw-fig__pic .aauw-dot.t:after{top:100%;left:12px;height:11px;width:2px}
.aauw-fig__pic .aauw-dot.b{bottom:-38px;transform:translateX(-50%)}
.aauw-fig__pic .aauw-dot.b:after{bottom:100%;left:12px;height:11px;width:2px}
.aauw-tut .aauw-fig__key{list-style:none;margin:10px 0 0;padding:0}
.aauw-tut .aauw-fig__key li{display:grid;grid-template-columns:26px minmax(0,1fr);gap:10px;margin:0 0 7px;font-size:15px;line-height:1.5}
.aauw-tut__table{width:100%;border-collapse:collapse;margin:8px 0 16px;font-size:15px}
.aauw-tut__table th{text-align:left;background:#0B2346;color:#fff;padding:8px 12px;font-size:14px}
.aauw-tut__table td{border-bottom:1px solid #dcdcde;padding:10px 12px;vertical-align:top;font-size:15px;line-height:1.5}
.aauw-tut__table .s{color:#50575e;font-size:13px}
.aauw-tut__help{background:#0B2346;color:#fff;border-radius:10px;padding:16px 20px;margin:28px 0 0}
.aauw-tut__help p{margin:0 0 10px;color:#fff}
.aauw-tut .aauw-tut__help .button{background:#fff;border-color:#fff;color:#0B2346;font-weight:600}
.aauw-tut__nav{display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;margin:22px 0 0}
.aauw-tutset__intro{font-size:16px;max-width:760px}
.aauw-tutlist{list-style:none;margin:14px 0 6px;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:12px}
.aauw-tutlist li{margin:0}
.aauw-tutlist a{display:grid;grid-template-columns:38px minmax(0,1fr);gap:0 12px;height:100%;padding:14px 16px;border:1px solid #c3c4c7;border-radius:10px;background:#fff;text-decoration:none;color:#1d2327;box-sizing:border-box}
.aauw-tutlist a:hover,.aauw-tutlist a:focus{border-color:#0B2346;box-shadow:0 3px 12px rgba(11,35,70,.12)}
.aauw-tutlist .n{width:36px;height:36px;border-radius:50%;background:#0B2346;color:#fff;font-weight:700;font-size:16px;display:flex;align-items:center;justify-content:center}
.aauw-tutlist b{display:block;font-size:16px;line-height:1.35;color:#0B2346;margin:0 0 3px}
.aauw-tutlist .d{display:block;font-size:14px;line-height:1.45;color:#3c434a}
.aauw-tutlist .tm{display:block;font-size:13px;color:#646970;margin-top:5px}
.aauw-tutlist li.soon a{background:#f6f7f7;border-style:dashed}
.aauw-tutlist li.soon .n{background:#8c8f94}
.aauw-tutlist li.soon .tm{color:#9a2d06;font-weight:700;text-transform:uppercase;letter-spacing:.06em;font-size:12px}
.aauw-kinds{width:100%;max-width:760px;border-collapse:collapse;margin:8px 0 6px;font-size:15px}
.aauw-kinds th{text-align:left;padding:7px 10px;border-bottom:2px solid #0B2346;font-size:14px}
.aauw-kinds td{padding:7px 10px;border-bottom:1px solid #dcdcde;font-size:15px;vertical-align:top}
@media (max-width:700px){
.aauw-tutlist{grid-template-columns:1fr}
.aauw-step{grid-template-columns:34px minmax(0,1fr);gap:0 10px}
.aauw-step__n{width:32px;height:32px;font-size:15px}
.aauw-fig__frame{padding:8px}
.aauw-fig__frame.gl{padding-left:36px}.aauw-fig__frame.gr{padding-right:36px}.aauw-fig__frame.gt{padding-top:36px}.aauw-fig__frame.gb{padding-bottom:36px}
.aauw-fig__pic .aauw-dot{width:20px;height:20px;font-size:11px}
.aauw-fig__pic .aauw-dot.l{left:-28px}.aauw-fig__pic .aauw-dot.r{right:-28px}.aauw-fig__pic .aauw-dot.t{top:-28px}.aauw-fig__pic .aauw-dot.b{bottom:-28px}
.aauw-fig__pic .aauw-dot.l:after,.aauw-fig__pic .aauw-dot.r:after{top:9px;width:7px}
.aauw-fig__pic .aauw-dot.t:after,.aauw-fig__pic .aauw-dot.b:after{left:9px;height:7px}
.aauw-tut__table thead{display:none}
.aauw-tut__table,.aauw-tut__table tbody,.aauw-tut__table tr,.aauw-tut__table td{display:block;width:100%}
.aauw-tut__table tr{border:1px solid #dcdcde;border-radius:8px;margin:0 0 10px;padding:4px 0}
.aauw-tut__table td{border:0;padding:6px 12px}
.aauw-tut__table td:nth-child(2):before{content:"Where it appears: ";font-weight:700}
.aauw-tut__table td:nth-child(3):before{content:"If you leave it empty: ";font-weight:700}
}
@media print{
#adminmenumain,#wpadminbar,#wpfooter,#screen-meta,#screen-meta-links,.nav-tab-wrapper,.notice,.update-nag,.aauw-tut__bar,.aauw-tut__nav,.aauw-step__link,.aauw-tut__start{display:none!important}
html.wp-toolbar{padding-top:0!important}#wpcontent,#wpbody-content{margin-left:0!important;padding:0!important}
.aauw-step,.aauw-fig,.aauw-tut__need,.aauw-tut__note{break-inside:avoid;page-break-inside:avoid}
.aauw-tut{max-width:none}
}
</style>';
}

/** The list of tutorials, shown on the Documentation tab. */
function aauw_help_tutorials_index() {
    aauw_help_tutorial_css();
    $all = aauw_help_tutorials();
    echo '<div class="aauw-tut" style="max-width:none">';
    foreach (aauw_help_tutorial_sets() as $set) {
        echo '<h2 style="margin-top:0">' . esc_html($set['title']) . ': step-by-step tutorials</h2><p class="aauw-tutset__intro">' . $set['intro'] . '</p><ol class="aauw-tutlist">';
        $n = 0;
        foreach ($set['items'] as $slug) {
            if (!isset($all[$slug])) continue;
            $x = $all[$slug]; $soon = !empty($x['soon']);
            if (!$soon) $n++;
            echo '<li' . ($soon ? ' class="soon"' : '') . '><a href="' . esc_url(aauw_help_tutorial_url($slug)) . '"><span class="n" aria-hidden="true">' . ($soon ? '…' : $n) . '</span><span><b>' . esc_html($x['title']) . '</b><span class="d">' . esc_html($x['blurb']) . '</span><span class="tm">' . esc_html($x['time']) . '</span></span></a></li>';
        }
        echo '</ol>';
    }
    $kinds = function_exists('aauw_doc_kinds') ? aauw_doc_kinds() : array();
    if ($kinds) {
        $where = array(
            'connections' => 'Members, then <strong>Connections</strong>. The newest issue is also shown large at the top of that page and on the front page of the Members library.',
            'calendar' => 'Only for a printable PDF of the calendar, if you want to offer one. It appears under <strong>Calendars to print</strong> below the calendar. The monthly calendar itself is not a file: it is added under <strong>Members Library</strong>, then <strong>Interest Group Calendar</strong> (see the tutorial above).',
            'directory' => 'Members, then <strong>Directory</strong>. The newest one is the current edition.',
            'minutes' => 'Members, then <strong>Minutes</strong>, grouped by branch year.',
            'form' => 'Members, then <strong>Forms</strong>, under <em>Forms to print</em>.',
            'other' => 'At the bottom of the front page of the Members library, under <strong>More documents</strong>. Members can also find it with the search box there.',
        );
        echo '<h3>Which kind of document goes where</h3><p>When you add a document you choose its <strong>Kind</strong>. The kind decides where members find it.</p><table class="aauw-kinds"><thead><tr><th>Kind</th><th>Where members find it</th></tr></thead><tbody>';
        foreach ($kinds as $k => $v) if (isset($where[$k])) echo '<tr><td><strong>' . esc_html($v[0]) . '</strong></td><td>' . $where[$k] . '</td></tr>';
        echo '</tbody></table>';
    }
    echo '</div>';
}

function aauw_help_steps_html($steps) {
    $h = '<ol class="aauw-steps">'; $n = 0;
    foreach ($steps as $s) {
        $n++;
        $h .= '<li class="aauw-step"><div class="aauw-step__n" aria-hidden="true">' . $n . '</div><div><p class="aauw-step__do"><span class="screen-reader-text">Step ' . $n . '. </span>' . $s['do'] . '</p>';
        if (!empty($s['more'])) $h .= '<div class="aauw-step__more">' . $s['more'] . '</div>';
        if (!empty($s['link'])) $h .= '<p class="aauw-step__link"><a class="button" href="' . esc_url($s['link'][0]) . '" target="_blank" rel="noopener">' . esc_html($s['link'][1]) . ' (opens in a new tab)</a></p>';
        if (!empty($s['see'])) $h .= '<div class="aauw-step__see"><b class="k">You should see</b>' . $s['see'] . '</div>';
        if (!empty($s['fig'])) $h .= aauw_help_figure($s['fig'][0], isset($s['fig'][1]) ? $s['fig'][1] : array(), isset($s['fig'][2]) ? $s['fig'][2] : '');
        if (!empty($s['else'])) $h .= '<div class="aauw-step__else"><b class="k">If it looks different</b>' . $s['else'] . '</div>';
        $h .= '</div></li>';
    }
    return $h . '</ol>';
}

/** One tutorial on its own page. */
function aauw_help_tutorial_page($slug) {
    $all = aauw_help_tutorials();
    if (!isset($all[$slug])) return;
    $x = $all[$slug];
    aauw_help_tutorial_css();
    $back = admin_url('admin.php?page=aauw-guide&tab=guide');
    echo '<div class="aauw-tut">';
    echo '<div class="aauw-tut__bar"><a href="' . esc_url($back) . '">&larr; All tutorials</a>' . (empty($x['soon']) ? '<button type="button" class="button" onclick="window.print()">Print this tutorial</button>' : '') . '</div>';
    echo '<h2 class="aauw-tut__h">' . esc_html($x['title']) . '</h2><p class="aauw-tut__lede">' . esc_html($x['blurb']) . '</p>';
    if (empty($x['soon'])) {
        $count = 0;
        if (!empty($x['parts'])) foreach ($x['parts'] as $p) $count += count($p['steps']); else $count = count($x['steps']);
        echo '<ul class="aauw-tut__facts"><li>' . esc_html($x['time']) . '</li><li>' . (int) $count . ' short steps</li></ul>';
    }
    if (!empty($x['need'])) { echo '<div class="aauw-tut__need"><b>Before you start, you need</b><ul>'; foreach ($x['need'] as $li) echo '<li>' . $li . '</li>'; echo '</ul></div>'; }
    if (!empty($x['intro'])) echo $x['intro'];
    if (!empty($x['start'])) echo '<p class="aauw-tut__start"><a class="button button-primary" href="' . esc_url($x['start'][0]) . '" target="_blank" rel="noopener">' . esc_html($x['start'][1]) . ' (opens in a new tab)</a> <span style="color:#50575e;font-size:14px">Keep this page open and follow the steps in the other tab.</span></p>';
    if (!empty($x['parts'])) {
        $letters = array('A', 'B', 'C', 'D', 'E');
        foreach ($x['parts'] as $i => $p) {
            echo '<section class="aauw-part"><span class="aauw-part__n">Part ' . $letters[$i] . '</span><h3>' . esc_html($p['title']) . '</h3>' . (isset($p['intro']) ? $p['intro'] : '') . aauw_help_steps_html($p['steps']);
            if (!empty($p['after'])) echo $p['after'];
            if (!empty($p['after_fig'])) echo aauw_help_figure($p['after_fig'][0], $p['after_fig'][1]);
            echo '</section>';
        }
    } elseif (!empty($x['steps'])) echo aauw_help_steps_html($x['steps']);
    if (!empty($x['after'])) echo $x['after'];
    if (!empty($x['after_figs'])) foreach ($x['after_figs'] as $af) echo aauw_help_figure($af[0], $af[1], isset($af[2]) ? $af[2] : '');
    echo '<div class="aauw-tut__help"><p><strong>Stuck, or the screen does not match these steps?</strong> Click <strong>Help Desk</strong> in the left menu and send a request. Say which step you were on and what you saw.</p><a class="button" href="' . esc_url(admin_url('admin.php?page=aauw-requests')) . '">Open the Help Desk</a></div>';
    echo '<div class="aauw-tut__nav">';
    $order = array();
    foreach (aauw_help_tutorial_sets() as $set) foreach ($set['items'] as $s) if (isset($all[$s]) && empty($all[$s]['soon'])) $order[] = $s;
    $i = array_search($slug, $order, true);
    if ($i !== false && $i > 0) echo '<a class="button" href="' . esc_url(aauw_help_tutorial_url($order[$i - 1])) . '">&larr; ' . esc_html($all[$order[$i - 1]]['title']) . '</a>'; else echo '<span></span>';
    if ($i !== false && $i < count($order) - 1) echo '<a class="button" href="' . esc_url(aauw_help_tutorial_url($order[$i + 1])) . '">' . esc_html($all[$order[$i + 1]]['title']) . ' &rarr;</a>';
    echo '</div><p style="margin-top:14px"><a href="' . esc_url($back) . '">&larr; All tutorials</a></p></div>';
}
