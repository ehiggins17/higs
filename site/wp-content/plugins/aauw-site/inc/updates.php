<?php
if (!defined('ABSPATH')) exit;

/**
 * One-time content updates. Page text, page headers, programs and menu entries live in the database, not in
 * files, so each change the branch asks for is written here as a small, exact edit and applied once when the
 * updated plugin first runs. Every text edit is an exact match: if an editor has already changed a sentence,
 * the edit is skipped and noted, never forced. What happened is listed at the top of Site Settings for administrators.
 */
define('AAUW_CONTENT_VERSION', 2);

add_action('init', function () {
    if (wp_installing() || (int) get_option('aauw_content_version', 0) >= AAUW_CONTENT_VERSION) return;
    if (get_transient('aauw_content_update_lock')) return;
    set_transient('aauw_content_update_lock', 1, 5 * MINUTE_IN_SECONDS);
    $log = array();
    for ($v = (int) get_option('aauw_content_version', 0) + 1; $v <= AAUW_CONTENT_VERSION; $v++) {
        $fn = 'aauw_content_update_' . $v;
        if (function_exists($fn)) { $log[$v] = $fn(); update_option('aauw_content_version', $v); }
    }
    $all = get_option('aauw_content_update_log', array()); if (!is_array($all)) $all = array();
    update_option('aauw_content_update_log', $all + $log);
    delete_transient('aauw_content_update_lock');
}, 99);

/** Replace exact text in a page's content. Logs one line saying how many of the edits were made. */
function aauw_page_edit($page, $pairs, &$log, $what = '') {
    $post = is_numeric($page) ? get_post($page) : get_page_by_path($page);
    if (!$post) { $log[] = 'Page "' . $page . '" not found; ' . $what . ' skipped.'; return; }
    $c = $post->post_content; $made = 0; $missed = array();
    foreach ($pairs as $i => $pair) {
        if (strpos($c, $pair[0]) !== false) { $c = str_replace($pair[0], $pair[1], $c); $made++; }
        elseif (strpos($c, $pair[1]) !== false) { $made++; } // already done
        else $missed[] = $i + 1;
    }
    if ($c !== $post->post_content) wp_update_post(array('ID' => $post->ID, 'post_content' => wp_slash($c)));
    $log[] = $post->post_title . ': ' . $made . ' of ' . count($pairs) . ' text edits' . ($missed ? ' (text not found for #' . implode(', #', $missed) . ', left as is)' : '') . ($what ? ' — ' . $what : '') . '.';
}
/** Replace exact text inside a page header field (the Page Header box: intro, facts, stats, description). */
function aauw_meta_edit($page, $key, $pairs, &$log) {
    $post = is_numeric($page) ? get_post($page) : get_page_by_path($page);
    if (!$post) return;
    $v = (string) get_post_meta($post->ID, '_aauw_' . $key, true); $new = $v; $made = 0;
    foreach ($pairs as $pair) { if (strpos($new, $pair[0]) !== false) { $new = str_replace($pair[0], $pair[1], $new); $made++; } elseif (strpos($new, $pair[1]) !== false) $made++; }
    if ($new !== $v) update_post_meta($post->ID, '_aauw_' . $key, wp_slash($new));
    $log[] = $post->post_title . ' header (' . $key . '): ' . $made . ' of ' . count($pairs) . ' edits.';
}

/* ===================================================================================================
 * Update 1: the corrections from the branch review of 30 November 2026 (Kathy Evans's email of 1 December).
 * =================================================================================================== */
function aauw_content_update_1() {
    $log = array();

    // 1. The December program, first on the homepage. Text from the December Connections, as Kathy sent it.
    if (!get_page_by_path('december-2026', OBJECT, 'program')) {
        $id = wp_insert_post(wp_slash(array(
            'post_type' => 'program', 'post_status' => 'publish', 'post_name' => 'december-2026', 'post_title' => '2026 Winter Banquet',
            'post_excerpt' => 'Celebrate our AAUW scholars and a new Named Gift Honoree, and hear Washtenaw County Commissioner Andy LaBarre on how the county is preparing for cuts to HUD and Medicaid.',
            'post_content' => '<h2>Join us</h2>
<p>Celebrate our AAUW scholars and a new Named Gift Honoree, and donate to our branch missions.</p>
<p>Hear our President\'s Choice speaker, <strong>Washtenaw County Commissioner Andy LaBarre</strong>. He will give a general update on county government, including how the county is preparing for cuts to HUD and Medicaid.</p>
<h2>How the afternoon works</h2>
<ol>
<li><strong>Lunch at 11:30 am (by reservation).</strong> Banquets require advance reservations and prepayment. Watch for an email with reservation details, or email the Social Chair.</li>
<li><strong>Program.</strong> The celebration and the talk follow lunch.</li>
</ol>',
        )));
        if ($id && !is_wp_error($id)) {
            foreach (array('date' => '2026-12-16', 'time_text' => 'Lunch 11:30 am (by reservation) · Program follows', 'speaker' => 'President\'s Choice speaker: Washtenaw County Commissioner Andy LaBarre', 'card_word' => 'Winter Banquet', 'card_sub' => 'December 16 · Ann Arbor City Club', 'link_text' => 'About the banquet') as $k => $v) update_post_meta($id, '_aauw_' . $k, wp_slash($v));
            $term = get_term_by('slug', 'branch-program', 'program_type'); if ($term) wp_set_object_terms($id, array((int) $term->term_id), 'program_type');
            $log[] = 'Program "2026 Winter Banquet" (December 16) created; it now leads the homepage.';
        } else $log[] = 'The December program could not be created.';
    } else $log[] = 'The December program already exists.';

    // 2. Member and interest-group counts: more than 200 members, 22 interest groups.
    aauw_page_edit('home', array(
        array('<p>More than 35 small groups: book discussions, bridge and Mah-Jongg, gardening, genealogy, gourmet dinners, Great Decisions, golf. Join as many as you like.</p>', '<p>Twenty-two small groups: book discussions, bridge and Mah-Jongg, gardening, genealogy, gourmet dinners, Great Decisions, golf. Join as many as you like.</p>'),
        array('<li>Any of 35+ interest groups at no extra charge</li>', '<li>Any of 22 interest groups at no extra charge</li>'),
    ), $log, 'item 2');
    aauw_meta_edit('home', 'intro', array(array('Some 300 intellectually curious women, 35 small interest groups,', 'Some 200-plus intellectually curious women, 22 interest groups,')), $log);
    aauw_meta_edit('home', 'description', array(array('300 members, free monthly programs, 35+ interest groups,', 'more than 200 members, free monthly programs, 22 interest groups,')), $log);
    aauw_meta_edit('home', 'stats', array(array('300 | Members across Washtenaw County', '200+ | Members across Washtenaw County'), array('35+ | Interest groups, most meeting monthly', '22 | Interest groups, most meeting monthly')), $log);
    aauw_page_edit('join', array(array('<li>Any of 35+ interest groups at no extra charge</li>', '<li>Any of 22 interest groups at no extra charge</li>')), $log, 'item 2');
    aauw_page_edit('about', array(
        array('<li>More than 35 small interest groups covering a wide range of topics and activities</li>', '<li>Twenty-two small interest groups covering a wide range of topics and activities</li>'),
        array('<dd>About 300</dd>', '<dd>More than 200</dd>'),
    ), $log, 'item 2');
    aauw_meta_edit('about', 'intro', array(array('a vibrant group of some 300 members', 'a vibrant group of some 200-plus members')), $log);
    aauw_meta_edit('about', 'facts', array(array('300 | Members', '200+ | Members'), array('35+ | Interest groups', '22 | Interest groups')), $log);
    aauw_page_edit('activities', array(array('<p>More than 35 small groups meeting monthly from fall to spring.</p>', '<p>Twenty-two small groups meeting monthly from fall to spring.</p>')), $log, 'item 2');
    aauw_meta_edit('activities', 'intro', array(array('more than 35 interest groups', '22 interest groups')), $log);
    aauw_meta_edit('activities', 'facts', array(array('35+ | Interest groups', '22 | Interest groups')), $log);
    aauw_page_edit('give', array(array('Local businesses reach 300 engaged households', 'Local businesses reach more than 200 engaged households')), $log, 'item 2');

    // 3. How lunch works: nine programs, September through May; lunch payment goes with the reservation to the Social Chair.
    aauw_meta_edit('home', 'month_intro', array(array('An optional reserved lunch comes first. The talk that follows is free, and you do not need to be a member.', 'There are nine monthly programs, September through May. An optional lunch comes first; payment for it is included with a reservation to our Social Chair. The talk that follows is free, and you do not need to be a member.')), $log);
    aauw_page_edit('programs', array(array('<li><strong>Lunch (optional, by reservation).</strong> Members and guests who reserve a lunch gather first. Reservation details go out in <em>Connections</em> and by email each month.</li>', '<li><strong>Lunch (optional, by reservation).</strong> Nine monthly programs, September through May. Payment for the optional lunch is included with a reservation to our Social Chair; details go out in <em>Connections</em> and by email each month.</li>')), $log, 'item 3');
    aauw_meta_edit('programs', 'intro', array(array('A reserved, paid lunch comes first; the program that follows is free.', 'An optional lunch comes first, with payment included in a reservation to our Social Chair; the program that follows is free.')), $log);

    // 4. The sorting site changes every year: no street address for it.
    aauw_page_edit('home', array(
        array('sort tens of thousands of donated books at 2980 Packard Street. In September', 'sort tens of thousands of donated books at the summer collection site. In September'),
        array('<p>Members collect books all summer at 2980 Packard Street, sort them by hand, and sell them each September.', '<p>Members collect books all summer at a site announced each spring, sort them by hand, and sell them each September.'),
        array('<span class="fbtile__kicker">Book drop-off · 2980 Packard St</span>', '<span class="fbtile__kicker">Book drop-off · summer collection site</span>'),
        array('Book drop-off at 2980 Packard Street, Mondays, Thursdays, and Saturdays, 10 AM to 2 PM.', 'Book drop-off at the summer collection site, Mondays, Thursdays, and Saturdays, 10 AM to 2 PM.'),
    ), $log, 'item 4');
    aauw_page_edit('book-sale', array(
        array('Collection ran June 15 to July 25 at 2980 Packard Street, and members sorted all summer.', 'Collection ran June 15 to July 25, and members sorted all summer.'),
        array('<p>Drop books at our sorting site, <strong>2980 Packard Street, Ann Arbor</strong>, Mondays, Thursdays, and Saturdays, 10 AM to 2 PM.', '<p>Drop books at the collection site announced each spring in <em>Connections</em> and on this page, Mondays, Thursdays, and Saturdays, 10 AM to 2 PM.'),
        array('<p>Collection runs from mid-June through late July at <strong>2980 Packard Street, Ann Arbor, MI 48108</strong>. In 2026 the hours were', '<p>Collection runs from mid-June through late July at a site announced each spring. In 2026 the hours were'),
    ), $log, 'item 4');
    aauw_page_edit('give', array(array('Bring books in good condition to 2980 Packard Street during summer collection.', 'Bring books in good condition to the collection site during summer collection; the address is announced each spring.')), $log, 'item 4');

    // 5. Branch history: Bibliomaniacs continues; the Inglis Recorder Players merged with the Ann Arbor Recorder Players in 2017.
    $inglis = array('<li><time>1972–1977</time>Bibliomaniacs (1972) and the Inglis Recorder Players (1977) begin; both interest groups are still active.</li>', '<li><time>1972–1977</time>Bibliomaniacs (1972) and the Inglis Recorder Players (1977) begin. Bibliomaniacs is still active; the Inglis Recorder Players merged with the Ann Arbor Recorder Players in 2017, who continue today.</li>');
    aauw_page_edit('about/history', array($inglis, array('while others, like Bibliomaniacs (1972), and the Inglis Recorder Players (1977) are still with us.', 'while others, like Bibliomaniacs (1972), are still with us; the Inglis Recorder Players (1977) merged with the Ann Arbor Recorder Players in 2017 and continue under that name.')), $log, 'item 5');
    aauw_page_edit('about', array($inglis), $log, 'item 5');

    // 6 and 8. Officers: Susan Pritts has resigned; no stray comma after Marcella Haghgooie.
    aauw_page_edit('about/officers', array(
        array('<td>Susan Pritts, Pat Drabant</td>', '<td>Pat Drabant</td>'),
        array('Marcella Haghgooie,</td>', 'Marcella Haghgooie</td>'),
    ), $log, 'items 6 and 8');

    // 7. Interest groups missing from the list (they appear in the October and November calendars). Descriptions are short
    //    until the groups send their own; the Directory (page 41) is the list to check against.
    $cc = '<article class="group"><h3>Contemporary Classics: Best Short Fiction of the 21st Century</h3><p class="when">4th Wednesday, 1:00 PM, with an optional lunch at 11:30 AM</p><p>We read and discuss the best short fiction of the 21st century, one story or a pair of related pieces each month, with a member leading the conversation. Current selections and the meeting place are in the <em>Connections</em> calendar.</p></article>';
    $tail = '<article class="group"><h3>Scrabble</h3><p class="when">Monthly; see the <em>Connections</em> calendar for the date</p><p>Friendly games of Scrabble over coffee, usually at the Grand Traverse Pie Company on North Zeeb Road. New players are welcome.</p></article>
<article class="group"><h3>Smart Living</h3><p class="when">1st Thursday, 4:00 PM, in person or on Zoom</p><p>Practical sessions on managing everyday life well: protecting yourself from fraud and scams, technology, finances, and health, led by members and guest speakers.</p></article>
<article class="group"><h3>Travelogue</h3><p class="when">Monthly, Monday evening at 7:30 PM, in members\' homes</p><p>Members share the stories and photographs of a recent journey, from a passage through the Panama Canal to a walk across Europe. Bring your questions and your own travel plans.</p></article>';
    aauw_page_edit('interest-groups', array(
        array('<article class="group"><h3>Creative Arts</h3>', $cc . "\n" . '<article class="group"><h3>Creative Arts</h3>'),
        array('<h3>Golf Beginner</h3>', '<h3>Golf with Friends</h3>'),
        array('We would love to have you join us!</p></article>' . "\n" . '</div>', 'We would love to have you join us!</p></article>' . "\n" . $tail . "\n" . '</div>'),
    ), $log, 'item 7: Contemporary Classics, Scrabble, Smart Living, Travelogue added; Golf renamed');

    return $log;
}

/* The list of what was changed, for administrators, at the top of Site Settings. */
add_action('admin_notices', function () {
    if (!current_user_can('manage_options') || empty($_GET['page']) || $_GET['page'] !== 'aauw-settings') return;
    $all = get_option('aauw_content_update_log', array()); if (!$all) return;
    echo '<div class="notice notice-info"><p><strong>Content updates applied by this version of the site:</strong></p>';
    foreach ($all as $v => $lines) { echo '<p>Update ' . (int) $v . '</p><ul style="list-style:disc;padding-left:1.4em;margin-top:0">'; foreach ((array) $lines as $l) echo '<li>' . esc_html($l) . '</li>'; echo '</ul>'; }
    echo '</div>';
});

/* ===================================================================================================
 * Update 2: the Website Update Request form in the members area (Eric, 1 December 2026).
 * =================================================================================================== */
function aauw_content_update_2() {
    $log = array();
    $forms = get_page_by_path('members/forms');
    if (!$forms) { $log[] = 'Members › Forms page not found; the Website Update Request page was not created.'; return $log; }
    if (!get_page_by_path('members/forms/website')) {
        $id = wp_insert_post(wp_slash(array(
            'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $forms->ID, 'post_name' => 'website',
            'post_title' => 'Website Update Request', 'post_content' => '[aauw_online_form key="website"]', 'menu_order' => 30,
        )));
        $log[] = $id && !is_wp_error($id) ? 'Page "Website Update Request" created under Members › Forms.' : 'The Website Update Request page could not be created.';
    } else $log[] = 'Page "Website Update Request" already exists.';
    aauw_page_edit('members/forms', array(array(
        '<a class="card__link" href="/members/forms/travel/">Travel form →</a></article>',
        '<a class="card__link" href="/members/forms/travel/">Travel form →</a></article>' . "\n"
        . '<article class="card"><h3>Website Update Request</h3><p>Something on the website out of date, wrong, or missing? Send the correction to the Website Coordinator.</p><a class="card__link" href="/members/forms/website/">Website update form →</a></article>',
    )), $log, 'Website Update Request card');
    return $log;
}
