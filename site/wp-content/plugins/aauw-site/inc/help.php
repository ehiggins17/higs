<?php
if (!defined('ABSPATH')) exit;

/**
 * Help and Guide: the help screen, laid out like "Theme Support" on the AAUW-hosted sites,
 * with the same four tabs: Documentation, FAQs, Video Tutorials, Contact Support.
 */
function aauw_help_faqs() {
    return array(
        array('I made a change but the site looks the same.', 'First, check that you clicked <strong>Update</strong>. Then refresh the public page: hold the Shift key and click your browser\'s reload button.'),
        array('The text I pasted looks strange.', 'Select it and click the eraser in the toolbar (Clear formatting). To paste with no formatting at all, press Ctrl + Shift + V (Cmd + Shift + V on a Mac).'),
        array('A page looks broken after I saved.', 'Edit the page. In the Publish box, click <strong>Browse</strong> beside Revisions, slide back to the earlier version, and click <strong>Restore This Revision</strong>.'),
        array('The homepage is showing the wrong program.', 'Open that program and check its <strong>Date</strong>. The homepage always shows the nearest date in the future.'),
        array('My photo is too big, too small, or on the wrong side.', 'Click the photo in the editor and use the small buttons that appear above it.'),
        array('It says someone else is editing this page.', 'Another editor has it open. Click <strong>Go back</strong> and try later, or give them a call. Taking over can lose their unsaved work.'),
        array('I do not see Appearance or Site Settings.', 'Your login is an Editor, not a Super Editor. Ask the website coordinator if you need menus or settings.'),
        array('My new page is not in the menu.', 'Publishing a page does not add it to a menu. Go to <strong>Appearance</strong>, then <strong>Menus</strong>, tick the page, click <strong>Add to Menu</strong>, drag it into place, and click <strong>Save Menu</strong>.'),
        array('A member says the password does not work.', 'Capital letters do not matter, so the usual cause is an old password, or one letter typed wrongly. The current password is in <strong>Site Settings</strong>, under <em>Members area</em> (a Super Editor can read it there), and it is printed in the latest <em>Connections</em>. After 12 wrong tries in one hour the website asks the member to wait an hour before trying again.'),
        array('I was logged out.', 'For safety the site logs you out after two weeks, or after 30 days if you ticked Remember Me. Simply log in again.'),
        array('I cannot move the Home page to the Trash.', 'That is deliberate. The Home page and the Programs page are protected because the rest of the site depends on them.'),
        array('We hold the same event every year. Do I have to type it all again?', 'No. Click <strong>Programs</strong>, move your mouse over last year\'s program, and click <strong>Copy to a new draft</strong>. Change the title, pick the new date, and click <strong>Publish</strong>.'),
        array('Can I prepare something now and have it appear later?', 'Yes. In the Publish box, click <strong>Edit</strong> beside <em>Publish immediately</em>, choose the day and time, click <strong>OK</strong>, and then click <strong>Schedule</strong>.'),
        array('How many people visit the website?', 'Click <strong>Dashboard</strong>, then <strong>Analytics</strong>. Your own visits are not counted while you are logged in.'),
        array('How do people reserve lunch for a program?', 'The homepage card and the page of each monthly branch program show an <strong>Email the Social Chair</strong> button. It opens an email to the Social Chair with the program already filled in. (If you give a program a link of its own under <em>Registration / Important Links</em>, that link takes the button\'s place.) To change the address, go to <strong>Site Settings</strong>, then <em>Contact forms</em>.'),
        array('Where do the online forms go?', 'Membership applications, community member forms, book sale sign-ups, reimbursement requests, and travel expense reports are saved under <strong>Form Entries</strong> and emailed to the officers listed in <strong>Site Settings</strong>, under <em>Online forms</em>. Each email carries the completed form and a spreadsheet of every entry so far.'),
        array('How do I get the list of everyone who filled in a form?', 'Click <strong>Form Entries</strong>. At the top, click the button for the form you want. A spreadsheet downloads; it opens in Excel or Google Sheets.'),
        array('An officer changed. How do I change who receives messages?', 'Go to <strong>Site Settings</strong>. Under <em>Contact forms</em>, each line is the title visitors see, then a | and the email address. Change the address, and click <strong>Save settings</strong>. Form recipients are just below, under <em>Online forms</em>.'),
        array('How do I add this month\'s Connections newsletter?', 'Click <strong>Members Library</strong>, then <strong>Add a member document</strong>. Type the title (for example, December 2026 AAUW Ann Arbor Connections), choose <em>Connections newsletter</em> and the date, choose the PDF, and click <strong>Publish</strong>. It appears at the top of the Connections shelf, and on the library\'s front page as the latest issue. Minutes, the directory, and printable forms are added the same way.'),
        array('How do members get into the Members area?', 'With one members password, set in <strong>Site Settings</strong> under <em>Members area</em> and printed in Connections. A member types it once and stays signed in on that device for 30 days. To change it, type a new one there and click <strong>Save settings</strong>; everyone is asked for the new password on their next visit.'),
        array('Can anyone open a member document if they have its link?', 'No. Member documents are kept in a private folder, and the website hands them only to someone who has signed in with the members password.'),
        array('Is there a step-by-step for the Members area, with pictures?', 'Yes. Click the <strong>Documentation</strong> tab above and look under <em>Members area: step-by-step tutorials</em>. Each one can be printed.'),
        array('I added the wrong file to a member document.', 'Click <strong>Members Library</strong> and click the title of the document. Under <em>Replace with a new file</em>, click <strong>Choose File</strong>, pick the correct file, and click <strong>Update</strong>. The wrong file is removed and members get the correct one from then on.'),
        array('A newsletter says "Not added yet" on the Members page.', 'That document has no file. Click <strong>Members Library</strong>; it shows <em>No file yet</em> in red in the File column. Click its title, choose the file beside <strong>File</strong>, and click <strong>Update</strong>. If the file is too large for the website, a red message at the top says so after you click Update: save the PDF again at a smaller size (<em>Reduce file size</em>), then choose it once more.'),
        array('I started a member document and did not finish it. Where is it?', 'It is kept as a draft, which members cannot see. Click <strong>Members Library</strong>. It is in the list with the word <em>Draft</em> after its title; to see only unfinished documents, click <strong>Draft</strong> (or <strong>Drafts</strong>) in the row of links above the list. Click its title to finish it and click <strong>Publish</strong>, or move your mouse over it and click <strong>Trash</strong>.'),
        array('Where do members find a document that is not a newsletter, minutes, a form, or the directory?', 'Add it with the kind <em>Other member document</em>. It is listed at the bottom of the front page of the Members library, under <strong>More documents</strong>, and members can also find it with the search box there.'),
        array('Can members still print the interest group calendar?', 'Yes. The calendar page has a <strong>Print</strong> button. If you would also like to offer a ready-made PDF, add it under <strong>Members Library</strong> with the kind <em>Printable calendar (PDF only)</em>; it appears under <em>Calendars to print</em>, below the calendar.'),
        array('The new issue is not at the top of the Connections page.', 'The website puts the newest <strong>Date</strong> first. Click <strong>Members Library</strong>, click the new issue, choose a day in the right month in the <strong>Date</strong> box, and click <strong>Update</strong>.'),
        array('I typed a blurb and added a photo, but they do not show.', 'The blurb, the "In this issue" list, and the feature photo are shown only for the newest issue of Connections, at the top of the Connections page. Older issues on the shelf show their title and one-line summary only.'),
        array('How do I take a member document down?', 'Click <strong>Members Library</strong>, move your mouse over the document, and click <strong>Trash</strong>. Members can no longer see it. It waits in the Trash for 30 days: click <strong>Trash</strong> above the list, then <strong>Restore</strong>, then open the document and click <strong>Publish</strong> to put it back.'),
        array('Where do I put the Program and Directory?', 'Only in <strong>Members Library</strong>, with the kind <em>Program and directory</em>. It holds members\' addresses and phone numbers, so never add it under <strong>Media</strong> or attach it to an ordinary page; files there can be opened by anyone.'),
        array('How do I add this month\'s interest group calendar?', 'Click <strong>Members Library</strong>, then <strong>Interest Group Calendar</strong>, then <strong>Add a calendar month</strong>. Check the month, paste the calendar text from the newsletter document into the big box, look over the preview underneath, and click <strong>Publish</strong>. The step-by-step tutorial, with pictures, is on the <strong>Documentation</strong> tab.'),
        array('The calendar preview says "Please check". What do I do?', 'Read each line in the yellow box. It names the group and says what to look at, for example a date and a weekday that do not agree. Correct the words in the <strong>Calendar text</strong> box above it; the preview changes by itself. If the text was copied from the finished PDF, its two columns may have been mixed together: copy it again from the newsletter document instead. You can publish with things left to check.'),
        array('A group is missing from the calendar.', 'Open the month under <strong>Members Library</strong>, then <strong>Interest Group Calendar</strong>. In the <strong>Calendar text</strong> box, make sure the group\'s name is on a line of its own, with an empty line above it, and that its lines begin with <em>When:</em>, <em>Where:</em>, and <em>RSVP:</em>. A group with no date this month is listed under the calendar, in <em>Also this month</em>, not on a day.'),
        array('Do I add the monthly branch program to the calendar too?', 'No. Branch programs appear on the members\' calendar by themselves, from <strong>Programs</strong> in the left menu.'),
        array('How do I see the Members pages the way a member does?', 'While you are logged in, open the Members page on the website and click <strong>See it as a visitor</strong> at the right-hand end of the bar. You see the sign-in screen members meet. Click <strong>Library</strong> in the bar to return to your own view.'),
        array('How do I update the "Who Went Where" list?', 'Click <strong>Pages</strong>, find <em>Who Went Where</em>, and click <strong>Edit</strong>. Scroll down to the box <em>Members-only content</em>. Each college is on its own line and ends with its state in brackets; the members are listed under it, one on each line. Click <strong>Update</strong>.'),
        array('I need something I cannot do myself.', 'Click <strong>Help Desk</strong> in the left menu, then <strong>Submit a request</strong>. Say which page it is on and what should change. You can follow the request there until it is completed.'),
        array('I deleted a page by mistake.', 'It waits in the Trash for 30 days. Click <strong>Pages</strong>, click <strong>Trash</strong> above the list, move your mouse over the page, and click <strong>Restore</strong>.'),
    );
}

function aauw_help_page() {
    $tabs = array('guide' => 'Documentation', 'faq' => 'FAQs', 'videos' => 'Video Tutorials', 'ask' => 'Contact Support');
    $tab = isset($_GET['tab']) && isset($tabs[$_GET['tab']]) ? sanitize_key($_GET['tab']) : 'guide';
    echo '<div class="wrap" style="max-width:900px"><h1>Help and Guide</h1>';
    echo '<h2 class="nav-tab-wrapper">';
    foreach ($tabs as $k => $label) echo '<a class="nav-tab' . ($k === $tab ? ' nav-tab-active' : '') . '" href="' . esc_url(admin_url('admin.php?page=aauw-guide&tab=' . $k)) . '">' . esc_html($label) . '</a>';
    echo '</h2><div style="background:#fff;border:1px solid #c3c4c7;border-top:0;padding:20px 26px 26px;font-size:14px;line-height:1.65">';
    $topic = isset($_GET['topic']) ? sanitize_key($_GET['topic']) : '';
    if ($tab === 'guide' && $topic !== '' && function_exists('aauw_help_tutorial_exists') && aauw_help_tutorial_exists($topic)) {
        aauw_help_tutorial_page($topic);   // one step-by-step tutorial on its own page (inc/help-tutorials.php)
    } elseif ($tab === 'guide') {
        $pdf = AAUW_SITE_DIR . 'guide/AAUW-Website-Editors-Guide.pdf';
        if (file_exists($pdf)) {
            echo '<p style="font-size:15px">The <strong>Website Editor\'s Guide</strong> walks through every task one step at a time, with a picture of each screen. It is made to be printed.</p>';
            echo '<p><a class="button button-primary button-hero" href="' . esc_url(AAUW_SITE_URL . 'guide/AAUW-Website-Editors-Guide.pdf') . '" target="_blank" rel="noopener">Open the Website Editor\'s Guide (PDF)</a></p><hr style="margin:22px 0">';
        }
        if (function_exists('aauw_help_tutorials_index')) { aauw_help_tutorials_index(); echo '<hr style="margin:26px 0 22px">'; }
        echo '<h2 style="margin-top:0">The short version</h2>';
        $file = AAUW_SITE_DIR . 'guide.html';
        if (file_exists($file)) echo wp_kses_post(file_get_contents($file));
    } elseif ($tab === 'faq') {
        echo '<h2 style="margin-top:0">Frequently asked questions</h2>';
        foreach (aauw_help_faqs() as $qa) echo '<details style="border-bottom:1px solid #dcdcde;padding:10px 0"><summary style="cursor:pointer;font-weight:600;font-size:15px">' . esc_html($qa[0]) . '</summary><p style="margin:8px 0 2px 18px">' . wp_kses_post($qa[1]) . '</p></details>';
    } elseif ($tab === 'videos') {
        echo '<h2 style="margin-top:0">Video tutorials</h2>';
        $list = AAUW_SITE_DIR . 'guide/videos/videos.json';
        $videos = file_exists($list) ? json_decode(file_get_contents($list), true) : array();
        if ($videos) {
            echo '<p>Short videos recorded on this website. Each one shows the screen while a task is done, with a voice explaining each step and the same words written at the bottom. Turn your sound on, or read along.</p>';
            foreach ($videos as $v) {
                if (empty($v['file']) || !file_exists(AAUW_SITE_DIR . 'guide/videos/' . basename($v['file']))) continue;
                echo '<h3 style="margin:26px 0 4px">' . esc_html($v['title']) . '</h3>';
                if (!empty($v['blurb'])) echo '<p style="margin:0 0 8px;color:#50575e">' . esc_html($v['blurb']) . '</p>';
                $vfile = AAUW_SITE_DIR . 'guide/videos/' . basename($v['file']);
                echo '<video controls preload="metadata" style="width:100%;max-width:820px;border:1px solid #c3c4c7;border-radius:6px;background:#000" src="' . esc_url(AAUW_SITE_URL . 'guide/videos/' . basename($v['file']) . '?v=' . (int) filemtime($vfile)) . '"></video>';
            }
        } else echo '<p>Short videos recorded on this website will appear here. Until then, the <a href="' . esc_url(admin_url('admin.php?page=aauw-guide&tab=guide')) . '">Website Editor\'s Guide</a> shows every step with pictures.</p>';
    } elseif (function_exists('aauw_requests_ready') && aauw_requests_ready()) {
        echo '<h2 style="margin-top:0">Ask for help or a change</h2><p style="font-size:15px">Use the <strong>Help Desk</strong> to ask a question, report a problem, or ask for a change. You can follow each request from start to finish, and you get an email at every step.</p>';
        echo '<p><a class="button button-primary button-hero" href="' . esc_url(admin_url('admin.php?page=aauw-requests&tab=new')) . '">Submit a request</a> <a class="button button-hero" href="' . esc_url(admin_url('admin.php?page=aauw-requests')) . '">See my requests</a></p>';
    } else {
        if (isset($_GET['sent'])) echo '<div class="notice notice-success inline"><p>Thank you. Your request was sent, and a copy is saved under Messages.</p></div>';
        echo '<h2 style="margin-top:0">Ask for help</h2><p>Describe what you were trying to do and what happened. Your request goes to the site administrator, and a copy is kept under <strong>Messages</strong>.</p>';
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="aauw_help">';
        wp_nonce_field('aauw_help', 'aauw_help_nonce');
        echo '<p><label for="aauw-help-page"><strong>Which page or program?</strong></label><br><input type="text" id="aauw-help-page" name="help_page" class="regular-text" style="width:100%;max-width:520px"></p>';
        echo '<p><label for="aauw-help-msg"><strong>What happened?</strong></label><br><textarea id="aauw-help-msg" name="help_message" rows="7" style="width:100%;max-width:700px" required></textarea></p>';
        echo '<p><button class="button button-primary button-large" type="submit">Send request</button></p></form>';
    }
    echo '</div></div>';
}

add_action('admin_post_aauw_help', function () {
    if (!current_user_can('edit_pages') || !isset($_POST['aauw_help_nonce']) || !wp_verify_nonce($_POST['aauw_help_nonce'], 'aauw_help')) wp_die('Not allowed.');
    $u = wp_get_current_user();
    $where = sanitize_text_field(wp_unslash($_POST['help_page'] ?? ''));
    $msg = sanitize_textarea_field(wp_unslash($_POST['help_message'] ?? ''));
    if ($msg !== '') {
        $subject = 'Help request from ' . $u->display_name;
        $body = "From: {$u->display_name} ({$u->user_email})\nPage or program: {$where}\n\n{$msg}";
        wp_insert_post(array('post_type' => 'aauw_message', 'post_status' => 'private', 'post_title' => $subject, 'post_content' => nl2br(esc_html($body))));
        wp_mail(get_option('admin_email'), '[AAUW Ann Arbor website] ' . $subject, $body, array('Reply-To: ' . $u->display_name . ' <' . $u->user_email . '>'));
    }
    wp_safe_redirect(admin_url('admin.php?page=aauw-guide&tab=ask&sent=1')); exit;
});
