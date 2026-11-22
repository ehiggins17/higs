<?php
if (!defined('ABSPATH')) exit;

/**
 * One-time content updates. Page text, new pages, menu entries, and settings live in the database, not in
 * files, so each change the branch asks for is written here as a small, exact edit and applied once when the
 * updated plugin first runs. Every edit is a precise text match: if an editor has already changed a sentence,
 * the edit is skipped and noted, never forced. What happened is listed under Site Settings for administrators.
 */
define('AAUW_CONTENT_VERSION', 2);

add_action('init', function () {
    if (wp_installing() || (int) get_option('aauw_content_version', 1) >= AAUW_CONTENT_VERSION) return;
    if (get_transient('aauw_content_update_lock')) return;
    set_transient('aauw_content_update_lock', 1, 5 * MINUTE_IN_SECONDS);
    $log = array();
    for ($v = (int) get_option('aauw_content_version', 1) + 1; $v <= AAUW_CONTENT_VERSION; $v++) {
        $fn = 'aauw_content_update_' . $v;
        if (function_exists($fn)) { $log[$v] = $fn(); update_option('aauw_content_version', $v); }
    }
    $all = get_option('aauw_content_update_log', array()); if (!is_array($all)) $all = array();
    update_option('aauw_content_update_log', $all + $log);
    delete_transient('aauw_content_update_lock');
}, 99);

/** Replace exact text in a page. Returns one line per edit saying whether it was made. */
function aauw_page_edit($page_id, $pairs, &$log, $what = '') {
    $post = get_post($page_id);
    if (!$post || $post->post_type !== 'page') { $log[] = 'Page ' . $page_id . ' not found; ' . $what . ' skipped.'; return; }
    $c = $post->post_content; $made = 0; $missed = array();
    foreach ($pairs as $i => $pair) {
        if (strpos($c, $pair[0]) !== false) { $c = str_replace($pair[0], $pair[1], $c); $made++; }
        elseif (strpos($c, $pair[1]) !== false) { $made++; } // already done
        else $missed[] = $i + 1;
    }
    if ($c !== $post->post_content) wp_update_post(array('ID' => $page_id, 'post_content' => wp_slash($c)));
    $log[] = $post->post_title . ': ' . $made . ' of ' . count($pairs) . ' edits' . ($missed ? ' (text not found for #' . implode(', #', $missed) . ', left as is)' : '') . ($what ? ' — ' . $what : '') . '.';
}
/** Put a block at the start of a page unless it is already there. */
function aauw_page_prepend($page_id, $marker, $block, &$log) {
    $post = get_post($page_id); if (!$post) return;
    if (strpos($post->post_content, $marker) !== false) { $log[] = $post->post_title . ': online-form block already present.'; return; }
    wp_update_post(array('ID' => $page_id, 'post_content' => wp_slash($block . "\n" . $post->post_content)));
    $log[] = $post->post_title . ': online-form block added at the top.';
}
/** Create a page if its path is free. Returns the page ID either way. */
function aauw_page_create($slug, $parent, $title, $content, $meta, &$log, $password = '', $order = 0) {
    $path = ($parent ? get_page_uri($parent) . '/' : '') . $slug;
    $ex = get_page_by_path($path);
    if ($ex) { $log[] = 'Page "' . $title . '" already exists at /' . $path . '/.'; return $ex->ID; }
    $id = wp_insert_post(wp_slash(array('post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_parent' => $parent, 'post_content' => $content, 'post_password' => $password, 'menu_order' => $order, 'comment_status' => 'closed', 'ping_status' => 'closed')));
    if (!$id || is_wp_error($id)) { $log[] = 'Page "' . $title . '" could not be created.'; return 0; }
    foreach ($meta as $k => $v) update_post_meta($id, '_aauw_' . $k, wp_slash($v));
    $log[] = 'Page "' . $title . '" created at /' . $path . '/' . ($password ? ' (members password)' : '') . '.';
    return $id;
}
/** Add a page to the main menu right after the entry for another page. */
function aauw_menu_add_after($after_page_id, $new_page_id, $title, &$log) {
    $locs = get_nav_menu_locations(); $menu_id = !empty($locs['primary']) ? (int) $locs['primary'] : 0;
    if (!$menu_id || !$new_page_id) { $log[] = 'Menu entry for "' . $title . '" skipped: no main menu.'; return; }
    $items = wp_get_nav_menu_items($menu_id); if (!$items) return;
    foreach ($items as $it) if ($it->type === 'post_type' && (int) $it->object_id === (int) $new_page_id) { $log[] = 'Menu already has "' . $title . '".'; return; }
    // Prefer the entry inside a section (a page can appear both as a section heading and as its own first link).
    $anchor = null; foreach ($items as $it) if ($it->type === 'post_type' && (int) $it->object_id === (int) $after_page_id && ($anchor === null || ((int) $it->menu_item_parent && !(int) $anchor->menu_item_parent))) $anchor = $it;
    if (!$anchor) { $log[] = 'Menu entry for "' . $title . '" skipped: the entry it should follow is not in the menu.'; return; }
    $pos = (int) $anchor->menu_order + 1;
    foreach ($items as $it) if ((int) $it->menu_order >= $pos) wp_update_post(array('ID' => $it->ID, 'menu_order' => (int) $it->menu_order + 1));
    $r = wp_update_nav_menu_item($menu_id, 0, array('menu-item-object-id' => $new_page_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-parent-id' => (int) $anchor->menu_item_parent, 'menu-item-position' => $pos, 'menu-item-title' => $title));
    $log[] = is_wp_error($r) ? 'Menu entry for "' . $title . '" failed: ' . $r->get_error_message() : 'Menu entry "' . $title . '" added under ' . ($anchor->menu_item_parent ? 'the same section as' : 'the top level, after') . ' "' . $anchor->title . '".';
}

/* ===================================================================================================
 * Update 2: the changes the branch asked for on 22 November 2026, before going live.
 * =================================================================================================== */
function aauw_content_update_2() {
    $log = array();
    $pw = 'aauwaa1902'; // the members password, as used on the AAUW-hosted site
    $locked = '<strong>This content is password protected.</strong> Please click below to enter password.';

    // --- Join page (3: the $77 wording; 6: renewals; the dues breakdown; links to the online forms)
    $join = get_page_by_path('join');
    if ($join) aauw_page_edit($join->ID, array(
        array('New members who join at a program after September 1 pay the discounted <strong>$77</strong> Shape the Future rate.', 'New members joining at a Branch Program after September 1 pay the discounted <strong>$77</strong> Shape the Future rate.'),
        array('<li><strong>Download the form.</strong> Print the <a href="/join/membership-forms/">membership form</a>, and mail it with your dues to P.O. Box 2806, Ann Arbor, MI 48106.</li>', '<li><strong>Apply online, or on paper.</strong> <a href="/join/apply/">Fill in the membership application here</a>, or print the <a href="/join/membership-forms/">paper form</a>. Either way, mail your dues check to P.O. Box 2806, Ann Arbor, MI 48106.</li>'),
        array('<p>Current members renew online each spring through the email sent at the end of March.</p>', '<p>Current members renew their membership online.</p>'),
        array('$72 National (tax-deductible charitable contribution), $15 AAUW Michigan, $24 AAUW Ann Arbor Branch (tax-deductible).', '$76 National, $15 AAUW Michigan, and $24 AAUW Ann Arbor Branch; $100 of the $115 is a tax-deductible charitable contribution.'),
        array('<strong>Shape the Future.</strong> Discounted dues for new members joining at a branch program after September 1, 2026.', '<strong>Shape the Future.</strong> Discounted dues for new members joining at a Branch Program after September 1, 2026; $62 is tax-deductible.'),
        array('<strong>Community Member.</strong> Supports the mission but does not hold a qualifying degree. <a href="/join/membership-forms/">Application form</a>.', '<strong>Community Member.</strong> Supports the mission but does not hold a qualifying degree. <a href="/join/community-member/">Apply online</a> or <a href="/join/membership-forms/">print the form</a>.'),
    ), $log, 'items 3 and 6, dues breakdown, online-form links');
    if ($join) { // the facts on the Join page photo
        $facts = (string) get_post_meta($join->ID, '_aauw_facts', true);
        if (strpos($facts, 'New-member rate after Sept 1') !== false) { update_post_meta($join->ID, '_aauw_facts', str_replace('New-member rate after Sept 1', 'New members joining at a Branch Program after Sept 1', $facts)); $log[] = 'Join page photo facts: $77 line now says "New members joining at a Branch Program after Sept 1".'; }
    }
    // --- Home page: the same $77 qualifier and the current national dues (3)
    $home = get_post((int) get_option('page_on_front'));
    if ($home) aauw_page_edit($home->ID, array(
        array('New members who join at a branch program after September 1 pay a discounted $77; students join free.', 'New members joining at a Branch Program after September 1 pay a discounted $77; students join free.'),
        array('<li><strong>$72</strong>AAUW National, tax-deductible</li>', '<li><strong>$76</strong>AAUW National, tax-deductible</li>'),
    ), $log, 'item 3, national dues');

    // --- Membership Forms page (6: renewals; current application; online forms first)
    $mf = get_page_by_path('join/membership-forms');
    if ($mf) {
        aauw_page_prepend($mf->ID, 'form="membership"', '<p>Apply online in about five minutes, or print a form and mail it with your dues. Online applications go straight to the Membership Vice Presidents and the Dues Treasurer.</p>
<div class="btn-row" style="margin-bottom:2rem"><a class="btn btn--red" href="/join/apply/">Branch Membership Application</a><a class="btn btn--outline" href="/join/community-member/">Community Member Form</a></div>
<h2>Printable forms</h2>', $log);
        aauw_page_edit($mf->ID, array(
            array('<strong>2025-26 Membership Application</strong>', '<strong>2026–27 Branch Membership Application</strong>'),
            array('Existing members can renew their membership online via the email they were sent at the end of March.', 'Existing members can renew their membership online.'),
            array('Applying as a Community Member? <a href="https://silver-caribou-284529.hostingersite.com/wp-content/uploads/2026/11/Community-Membership-in-Branch-PDF.pdf" rel="noopener"><strong>Use this form</strong></a>.', 'Applying as a Community Member? <a href="/wp-content/uploads/2026/11/Community-Membership-in-Branch-PDF.pdf" rel="noopener"><strong>Print this form</strong></a>.'),
        ), $log, 'item 6, 2026–27 application');
    }

    // --- New pages for the online forms (4, 5, 11, 12, 13)
    $forms_page = get_page_by_path('members/forms'); $sale = get_page_by_path('book-sale');
    $apply = $join ? aauw_page_create('apply', $join->ID, 'Branch Membership Application', '[aauw_online_form form="membership"]', array('eyebrow' => 'Join Us', 'headstyle' => 'navy', 'intro' => 'Fill it in here in about five minutes, or print the paper form. Either way, your dues check goes to the Dues Treasurer.', 'description' => 'Apply online to join the AAUW Ann Arbor branch, for new and renewing members. Dues for 2026–27 are $115, or $77 for new members joining at a Branch Program after September 1.'), $log, '', 1) : 0;
    $community = $join ? aauw_page_create('community-member', $join->ID, 'Community Member Form', '[aauw_online_form form="community"]', array('eyebrow' => 'Join Us', 'headstyle' => 'navy', 'intro' => 'For supporters of the AAUW mission who do not hold a qualifying degree. Annual branch dues are $24.', 'description' => 'Join AAUW Ann Arbor as a community member: open to anyone who supports the mission of AAUW. Annual branch dues are $24.'), $log, '', 2) : 0;
    $volunteer = $sale ? aauw_page_create('volunteer-sign-up', $sale->ID, 'Book Sale Volunteer Sign-up', '[aauw_online_form form="booksale"]', array('eyebrow' => 'Used Book Sale', 'headstyle' => 'navy', 'intro' => 'Collecting, sorting, pricing, and three sale days in September. Tell the co-chairs where and when you can help.', 'description' => 'Volunteer for the AAUW Ann Arbor Used Book Sale: collecting and sorting books through the summer, and the sale days in September at Washtenaw Community College.'), $log, '', 9) : 0;
    $reimb = $forms_page ? aauw_page_create('reimbursement', $forms_page->ID, 'Reimbursement Request', '[aauw_online_form form="reimbursement"]', array('eyebrow' => 'Members · Forms', 'headstyle' => 'navy', 'intro' => 'For expenses you paid on behalf of the branch. Attach your receipts; the Finance Treasurer mails a check.', 'description' => 'AAUW Ann Arbor members: request reimbursement for branch expenses online.'), $log, $pw, 1) : 0;
    $travel = $forms_page ? aauw_page_create('travel', $forms_page->ID, 'Travel Request', '[aauw_online_form form="travel"]', array('eyebrow' => 'Members · Forms', 'headstyle' => 'navy', 'intro' => 'Ask the branch to help fund travel to an AAUW convention or NCCWSL. Send it before you travel.', 'description' => 'AAUW Ann Arbor members: request branch funding for travel to an AAUW event.'), $log, $pw, 2) : 0;

    // --- Members hub (9: Newsletter apart from the Interest Groups calendar; forms card)
    $members = get_page_by_path('members');
    $igc = $members ? aauw_page_create('interest-group-calendar', $members->ID, 'Interest Group Calendar', '<p>The monthly calendar showing when and where each interest group meets.</p>
<div class="callout"><p>' . $locked . '</p></div>
<p><a class="btn btn--navy arrow" href="https://annarbor-mi.aauw.net/members/connections-newsletters-and-interest-group-calendars/" rel="noopener">Open the Interest Group Calendar</a></p>
<p class="hint">Forgot the password or not receiving Connections? <a href="/contact/">Contact the Website Coordinator</a> or call 844-973-6287.</p>', array('eyebrow' => 'Members', 'headstyle' => 'navy', 'description' => 'The monthly calendar of AAUW Ann Arbor interest-group meetings, for members.'), $log, '', 2) : 0;
    if ($members) aauw_page_edit($members->ID, array(
        array('<article class="card"><h3><em>Connections</em> newsletter</h3><p>The monthly newsletter with the interest-group calendar, lunch reservations, and branch news.</p><a class="card__link" href="/members/connections/">Newsletter archive →</a></article>', '<article class="card"><h3><em>Connections</em> newsletter</h3><p>The monthly newsletter with lunch reservations and branch news.</p><a class="card__link" href="/members/connections/">Newsletter archive →</a></article>
<article class="card"><h3>Interest group calendar</h3><p>When and where each interest group meets this month.</p><a class="card__link" href="/members/interest-group-calendar/">Calendar →</a></article>'),
        array('<p>Membership renewal, reimbursement, and interest-group forms.</p><a class="card__link" href="/members/forms/">Forms →</a>', '<p>Reimbursement and travel requests online, plus membership and interest-group forms.</p><a class="card__link" href="/members/forms/">Forms →</a>'),
    ), $log, 'item 9');

    if ($members) { // the "Spring · Online renewal" fact on the Members page photo (same spirit as item 6)
        $facts = (string) get_post_meta($members->ID, '_aauw_facts', true);
        $new = implode("\n", array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $facts)), function ($l) { return stripos($l, 'Online renewal') === false; })));
        if ($new !== trim($facts)) { update_post_meta($members->ID, '_aauw_facts', $new); $log[] = 'Members page photo facts: "Spring · Online renewal" removed.'; }
    }
    $give = get_page_by_path('give'); // item 7, the same name on the Give page card
    if ($give) aauw_page_edit($give->ID, array(array('<h3>Advertise in our directory</h3>', '<h3>Directory/Website Advertising</h3>')), $log, 'item 7');

    // --- Connections page (9) and the password wording everywhere it appears (8)
    $conn = get_page_by_path('members/connections');
    if ($conn) {
        wp_update_post(array('ID' => $conn->ID, 'post_title' => 'Connections Newsletters'));
        aauw_page_edit($conn->ID, array(
            array('<p>The monthly <em>Connections</em> newsletter with the interest-group calendar, lunch reservations, and branch news.</p>', '<p>The monthly <em>Connections</em> newsletter with lunch reservations and branch news.</p>'),
            array('Open Connections Newsletters (Includes Interest Groups Calendar)', 'Open Connections Newsletters'),
        ), $log, 'item 9, title now "Connections Newsletters"');
    }
    $old_wording = '<strong>This content is password-protected.</strong> It is hosted on our official AAUW-hosted site. Enter the member password there to view it.';
    foreach (array('members/connections', 'members/forms', 'members/program-and-directory', 'members/board-meeting-minutes', 'members/who-went-where') as $path) {
        $pg = get_page_by_path($path);
        if ($pg) aauw_page_edit($pg->ID, array(array($old_wording, $locked)), $log, 'item 8');
    }
    if ($forms_page) aauw_page_prepend($forms_page->ID, '/members/forms/reimbursement/', '<h2>Fill in online</h2>
<div class="cards" style="margin-bottom:2rem">
<article class="card"><h3>Reimbursement Request</h3><p>For expenses you paid on behalf of the branch. Attach receipts; the Finance Treasurer mails a check.</p><a class="card__link" href="/members/forms/reimbursement/">Reimbursement form →</a></article>
<article class="card"><h3>Travel Request</h3><p>Ask the branch to help fund travel to an AAUW convention or NCCWSL.</p><a class="card__link" href="/members/forms/travel/">Travel form →</a></article>
</div>
<h2>Other forms</h2>', $log);

    // --- Book sale page: the Volunteer button goes to the sign-up form (11)
    if ($sale) aauw_page_edit($sale->ID, array(
        array('<a class="btn btn--white" href="/contact/">Tell us you\'d like to help</a>', '<a class="btn btn--white" href="/book-sale/volunteer-sign-up/">Sign up to volunteer</a>'),
    ), $log, 'item 11');

    // --- Menu entries
    if ($apply && $join) aauw_menu_add_after($join->ID, $apply, 'Apply online', $log);
    if ($igc && $conn) aauw_menu_add_after($conn->ID, $igc, 'Interest group calendar', $log);

    // --- Site Settings: lunch contact, who receives each form, the contact choices with emails (7), no more reservation form
    $s = get_option('aauw_settings', array()); if (!is_array($s)) $s = array();
    $set = array();
    if (empty($s['recipients']) || strpos($s['recipients'], '|') === false) { $s['recipients'] = aauw_default_recipients(); $set[] = 'contact choices with emails (Directory/Website Advertising)'; }
    foreach (array('social_title', 'social_email', 'lunch_link', 'membership_email', 'form_membership_to', 'form_community_to', 'form_booksale_to', 'form_reimbursement_to', 'form_travel_to', 'photo_notice') as $k) {
        if (empty($s[$k])) { $s[$k] = aauw_opt($k); $set[] = $k; }
    }
    unset($s['reserve_note'], $s['reserve_email']);
    update_option('aauw_settings', $s);
    $log[] = 'Site Settings filled in: ' . implode(', ', $set) . '.';
    return $log;
}

/* The list of what was changed, for administrators, at the bottom of Site Settings. */
add_action('admin_notices', function () {
    if (!current_user_can('manage_options') || empty($_GET['page']) || $_GET['page'] !== 'aauw-settings') return;
    $all = get_option('aauw_content_update_log', array()); if (!$all) return;
    echo '<div class="notice notice-info"><p><strong>Content updates applied by this version of the site:</strong></p>';
    foreach ($all as $v => $lines) { echo '<p>Update ' . (int) $v . '</p><ul style="list-style:disc;padding-left:1.4em;margin-top:0">'; foreach ((array) $lines as $l) echo '<li>' . esc_html($l) . '</li>'; echo '</ul>'; }
    echo '</div>';
});
