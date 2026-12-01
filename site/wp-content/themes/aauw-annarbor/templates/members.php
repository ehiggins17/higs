<?php
/* The Members area: a members' library. Used automatically for the Members page and every page under it. */
if (!defined('ABSPATH')) exit;

$ML = array(
    'home' => home_url('/members/'),
    'ok' => aauw_fn('aauw_member_ok') && aauw_member_ok(),
    'editor' => aauw_fn('aauw_member_is_editor') && aauw_member_is_editor(),
    'img' => home_url('/img/hub/'),
);
$page_id = get_queried_object_id();
$slug = get_post_field('post_name', $page_id);
$view = $slug === 'members' ? 'library' : $slug;
$here = get_permalink($page_id);

function aauw_ml_icon($k) {
    $p = array(
        'library' => '<path d="M3 10.5 12 3l9 7.5V21H3z"/><path d="M9 21v-6h6v6"/>',
        'connections' => '<path d="M4 4h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4z"/><path d="M8 8h6M8 12h6M8 16h4"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'directory' => '<path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 0-3 3z"/><path d="M8 20V4"/>',
        'minutes' => '<path d="M9 4h8l3 3v13H9z"/><path d="M12 10h5M12 14h5M4 8v12h5"/>',
        'forms' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/>',
        'people' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.2a3 3 0 0 1 0 5.6M18 14.5a5.5 5.5 0 0 1 3 5.5"/>',
        'read' => '<path d="M2 5.5C5 4 8.5 4 12 6c3.5-2 7-2 10-.5V19c-3-1.500-6.500-1.500-10 .500-3.500-2-7-2-10-.500z"/><path d="M12 6v13.500"/>',
        'down' => '<path d="M12 4v11M7 11l5 5 5-5M5 20h14"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.600-3.600"/>',
        'lock' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
    );
    return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . (isset($p[$k]) ? $p[$k] : '') . '</svg>';
}
function aauw_ml_sections() {
    return array(
        'library' => array('Library', '', 'library'),
        'connections' => array('Connections', 'connections/', 'connections'),
        'interest-group-calendar' => array('Calendar', 'interest-group-calendar/', 'calendar'),
        'program-and-directory' => array('Directory', 'program-and-directory/', 'directory'),
        'board-meeting-minutes' => array('Minutes', 'board-meeting-minutes/', 'minutes'),
        'forms' => array('Forms', 'forms/', 'forms'),
        'who-went-where' => array('Who Went Where', 'who-went-where/', 'people'),
    );
}
function aauw_ml_short($d) { return $d['kind'] === 'connections' ? trim(preg_replace('/\s*AAUW(\s|-)*(AA-)?\s*Ann Arbor Connections$|\s*Ann Arbor Connections$/i', '', $d['title'])) : $d['title']; }
/** Read and Download buttons for one document, or a quiet "not added yet". */
function aauw_ml_actions($d, $small = true) {
    if (!$d['file']) return '<span class="mlib-soon">Not added yet</span>';
    $s = $small ? ' mbtn--sm' : '';
    return '<button type="button" class="mbtn mbtn--red' . $s . '" data-read="' . esc_url($d['read']) . '" data-dl="' . esc_url($d['download']) . '" data-title="' . esc_attr($d['title']) . '" data-ext="' . esc_attr($d['ext']) . '">' . aauw_ml_icon('read') . ' Read</button>'
         . '<a class="mbtn mbtn--line' . $s . '" href="' . esc_url($d['download']) . '" download>' . aauw_ml_icon('down') . ' Download<span class="mbtn__size"> ' . esc_html($d['size']) . '</span></a>';
}
function aauw_ml_cover($d, $label = 'Connections') {
    if ($d['cover']) return '<img src="' . esc_url($d['cover']) . '" alt="" loading="lazy">';
    return '<span class="t"><small>' . esc_html($label) . '</small><b>' . esc_html(aauw_ml_short($d)) . '</b><span>AAUW Ann Arbor</span></span>';
}
function aauw_ml_hero($photo, $eyebrow, $title, $lede, $crumb = '', $extra = '', $tall = false) {
    global $ML;
    echo '<section class="mhero' . ($tall ? '' : ' mhero--short') . '"><img class="bg" src="' . esc_url($ML['img'] . $photo) . '" alt=""><div class="wrap">' . '<div>';
    if ($crumb !== '') echo '<div class="mcrumbs"><a href="' . esc_url($ML['home']) . '">Members library</a><span aria-hidden="true">›</span><span>' . esc_html($crumb) . '</span></div>';
    echo '<span class="meyebrow">' . esc_html($eyebrow) . '</span><h1>' . wp_kses($title, array('em' => array())) . '</h1>' . ($lede !== '' ? '<p>' . wp_kses($lede, array('em' => array())) . '</p>' : '') . '</div>' . $extra . '</div></section>';
}

get_header();
$docs_all = $ML['ok'] && aauw_fn('aauw_docs') ? aauw_docs() : array();
$by = array(); foreach ($docs_all as $d) $by[$d['kind']][] = $d;
$get = function ($k) use ($by) { return isset($by[$k]) ? $by[$k] : array(); };
echo '<div class="mlib">';

/* ---------- Section bar (stays at the top while reading) ---------- */
echo '<nav class="msecnav" aria-label="Members library"><div class="wrap"><div class="msecnav__links">';
foreach (aauw_ml_sections() as $k => $s) echo '<a href="' . esc_url($ML['home'] . $s[1]) . '"' . ($view === $k || ($k === 'forms' && get_post_field('post_parent', $page_id) && get_post_field('post_name', get_post_field('post_parent', $page_id)) === 'forms') ? ' aria-current="page"' : '') . '>' . aauw_ml_icon($s[2]) . esc_html($s[0]) . '</a>';
echo '</div><div class="msecnav__who">';
if ($ML['editor'] && empty($_GET['as_visitor'])) echo '<span>Editor view</span> <a href="' . esc_url(add_query_arg('as_visitor', '1', $here)) . '">See it as a visitor</a>';
elseif ($ML['ok']) echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="aauw_member_logout"><span>Signed in</span> <button type="submit">Sign out</button></form>';
else echo '<span>' . aauw_ml_icon('lock') . ' Members only</span>';
echo '</div></div></nav>';

if (!$ML['ok']) {
    /* ---------- Locked: sign in with the members password ---------- */
    $set = aauw_fn('aauw_member_pw') && aauw_member_pw() !== '';
    $card = '<div class="mgate">' . '<h2>' . aauw_ml_icon('lock') . ' Members sign-in</h2>';
    if (isset($_GET['mw'])) $card .= '<p class="mgate__err" role="alert">' . ($_GET['mw'] === 'wait' ? 'Too many tries. Please wait an hour, or call ' . esc_html(aauw_o('phone')) . '.' : 'That password did not match. Please try again; capital letters do not matter.') . '</p>';
    if (isset($_GET['out'])) $card .= '<p class="mgate__ok" role="status">You are signed out.</p>';
    if ($set) $card .= '<p class="mgate__lead"><strong>This content is password protected.</strong> Please click below to enter password.</p><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="aauw_member_login"><input type="hidden" name="back" value="' . esc_url(remove_query_arg(array('mw', 'out', 'as_visitor'), $here)) . '"><label for="mpw">Members password</label><input id="mpw" name="members_password" type="password" autocomplete="current-password" required><button class="mbtn mbtn--red" type="submit">Open the library</button></form><p class="mgate__hint">The password is printed in each issue of <em>Connections</em>. You stay signed in on this device for 30 days.</p>';
    else $card .= '<p>The members library is being set up. Please check back soon.</p>';
    $card .= '<p class="mgate__hint">Forgot it, or not receiving <em>Connections</em>? <a href="' . esc_url(home_url('/contact/')) . '">Contact the Website Coordinator</a> or call ' . esc_html(aauw_o('phone')) . '.</p></div>';
    aauw_ml_hero('members.jpg', 'Members', 'Everything the branch sends you, <em>in one place.</em>', 'Every issue of <em>Connections</em>, the interest group calendar, the program and directory, board minutes, and the forms you need. For members of AAUW Ann Arbor.', '', $card, true);
    echo '<section class="msection"><div class="wrap"><div class="mhead"><div><h2>Inside the library</h2><p>Sign in above to read in your browser or download to keep.</p></div></div><div class="mgrid">';
    foreach (array(array('connections', 'Connections newsletter', 'Every monthly issue, shelved by branch year.'), array('calendar', 'Interest group calendar', 'When and where each group meets this month.'), array('directory', 'Program and directory', 'The yearly book of programs, officers, and members.'), array('minutes', 'Board meeting minutes', 'Minutes and reports, newest first.'), array('forms', 'Forms', 'Reimbursement, travel, and website update requests, online or on paper.'), array('people', 'Who Went Where', 'Where our members went to college.')) as $t)
        echo '<div class="mtile mtile--locked"><span class="tx"><span class="mtile__ic">' . aauw_ml_icon($t[0]) . '</span><h3>' . esc_html($t[1]) . '</h3><p>' . esc_html($t[2]) . '</p></span></div>';
    echo '</div></div></section>';
} elseif ($view === 'library') {
    /* ---------- Library home ---------- */
    $issues = $get('connections'); $latest = null; foreach ($issues as $d) if ($d['file']) { $latest = $d; break; } if (!$latest && $issues) $latest = $issues[0];
    $feature = '';
    if ($latest) $feature = '<div class="mfeature"><span class="mcover">' . aauw_ml_cover($latest) . '</span><div><span class="k">Latest issue</span><h2><em>Connections</em>, ' . esc_html(aauw_ml_short($latest)) . '</h2>' . ($latest['note'] ? '<p>' . esc_html($latest['note']) . '</p>' : '') . '<div class="mbtns">' . aauw_ml_actions($latest) . '</div></div></div>';
    $search = '<div class="msearch">' . aauw_ml_icon('search') . '<label class="sr-only" for="mq">Search the library</label><input id="mq" type="search" placeholder="Search issues, minutes, and forms" autocomplete="off"></div><div class="mresults" id="mresults" hidden></div>';
    echo '<section class="mhero"><img class="bg" src="' . esc_url($ML['img'] . 'members.jpg') . '" alt=""><div class="wrap"><div><span class="meyebrow">Members library</span><h1>Everything the branch sends you, <em>in one place.</em></h1><p>Read in your browser or download to keep. New issues of <em>Connections</em> appear here each month.</p>' . $search . '</div>' . $feature . '</div></section>';
    $n = function ($k) use ($get) { return count($get($k)); };
    $first = function ($k) use ($get) { $a = $get($k); return $a ? $a[0] : null; };
    $tile = function ($href, $photo, $title, $text, $meta, $badge = '') use ($ML) {
        return '<a class="mtile" href="' . esc_url($ML['home'] . $href) . '">' . ($badge ? '<span class="mbadge">' . esc_html($badge) . '</span>' : '') . '<span class="ph"><img src="' . esc_url($ML['img'] . $photo) . '" alt="" loading="lazy"></span><span class="tx"><h3>' . esc_html($title) . '</h3><p>' . esc_html($text) . '</p><span class="meta"><b>' . esc_html($meta) . '</b><span>Open →</span></span></span></a>';
    };
    $new = $latest && $latest['ts'] > time() - 35 * DAY_IN_SECONDS ? 'New issue' : '';
    echo '<section class="msection"><div class="wrap"><div class="mgroups">';
    echo '<div class="mgroup"><div class="mgroup__head"><h2>Read</h2><span>What arrives every month</span></div><div class="mgrid">'
        . $tile('connections/', 'coffee-md.jpg', 'Connections newsletter', 'Every issue, shelved by branch year. Read online or download.', $n('connections') . ' issues' . ($latest ? ', latest ' . aauw_ml_short($latest) : ''), $new)
        . $tile('interest-group-calendar/', 'friends-md.jpg', 'Interest group calendar', 'Every group meeting and branch program, day by day. See where to go and who to call.', aauw_fn('aauw_cal_render') ? 'Updated every month' :($first('calendar') ? $first('calendar')['title'] : 'In each issue of Connections'))
        . '</div></div>';
    echo '<div class="mgroup"><div class="mgroup__head"><h2>Look up</h2><span>Who\'s who, and where</span></div><div class="mgrid">'
        . $tile('program-and-directory/', 'table-md.jpg', 'Program and directory', 'The yearly book: programs, officers, every member, and our advertisers.', $first('directory') ? $first('directory')['title'] : 'Annual edition')
        . $tile('who-went-where/', 'graduate-md.jpg', 'Who Went Where', 'Where our members went to college and university.', 'Search by college or by name')
        . '</div></div>';
    echo '<div class="mgroup"><div class="mgroup__head"><h2>Branch business</h2><span>Minutes and forms</span></div><div class="mgrid">'
        . $tile('board-meeting-minutes/', 'boardroom-md.jpg', 'Board meeting minutes', 'Minutes and reports, newest first, grouped by year.', $n('minutes') . ' meetings on file')
        . $tile('forms/', 'panel-md.jpg', 'Forms', 'Reimbursement requests, travel expense reports, and website update requests filled in online, plus printable forms.', '3 online forms' . ($n('form') ? ', ' . $n('form') . ' to print' : ''))
        . '</div></div>';
    echo '</div>';
    /* Anything filed as "Other member document" (bylaws, policies, one-off papers) is listed here. */
    $others = $get('other');
    if ($others) { echo '<div class="mhead" style="margin-top:2.8rem"><div><h2>More documents</h2></div></div><div class="mrows">'; foreach ($others as $d) echo '<div class="mrow"><div><b>' . esc_html($d['title']) . '</b><span>' . esc_html(trim(($d['ts'] ? date_i18n('F Y', $d['ts']) : '') . ($d['note'] ? ' · ' . $d['note'] : ''), ' ·')) . '</span></div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>'; echo '</div>'; }
    echo '</div></section>';
} elseif ($view === 'connections') {
    $issues = $get('connections'); $years = array(); foreach ($issues as $d) $years[$d['year']][] = $d;
    aauw_ml_hero('coffee.jpg', 'Read', 'The newsletter, every issue', 'Pick an issue to read it in your browser, or download it to keep. Issues are shelved by branch year, September to August. Through December 2026 each issue also holds that month\'s Interest Group Calendar; from January 2027 the calendar has its own page.', 'Connections');
    $chips = '<div class="mchips"><div class="wrap"><span class="l">Branch year</span><button type="button" data-year="all" aria-pressed="true">All ' . count($issues) . ' issues</button>';
    foreach ($years as $y => $list) $chips .= '<button type="button" data-year="' . esc_attr($y) . '" aria-pressed="false">' . esc_html($y) . '</button>';
    $chips .= '</div></div>';
    /* The newest issue that has a file, showcased above the shelves. */
    $top = null; foreach ($issues as $d) if ($d['file']) { $top = $d; break; }
    if ($top) {
        $facts = array_filter(array($top['pages'] ? $top['pages'] . ($top['pages'] === 1 ? ' page' : ' pages') : '', $top['ext'], 'Read it here or download it to keep'));
        echo '<section class="mshow" data-showcase="' . esc_attr($top['year']) . '"><div class="wrap"><div class="mshow__card' . ($top['photo'] ? ' mshow__card--photo' : '') . '">';
        echo '<div class="mshow__media">' . ($top['photo'] ? '<figure class="mshow__photo"><img src="' . esc_url($top['photo']) . '" alt="' . esc_attr($top['photo_cap']) . '">' . ($top['photo_cap'] ? '<figcaption>' . esc_html($top['photo_cap']) . '</figcaption>' : '') . '</figure>' : '')
            . '<button type="button" class="mshow__cover mcover" data-read="' . esc_url($top['read']) . '" data-dl="' . esc_url($top['download']) . '" data-title="' . esc_attr($top['title']) . '" data-ext="' . esc_attr($top['ext']) . '" aria-label="Read the ' . esc_attr(aauw_ml_short($top)) . ' issue">' . aauw_ml_cover($top) . '</button></div>';
        echo '<div class="mshow__text"><span class="mshow__k"><b>Latest issue</b> ' . esc_html(aauw_ml_short($top)) . '</span><h2>' . esc_html($top['note'] !== '' ? $top['note'] : 'Connections, ' . aauw_ml_short($top)) . '</h2>';
        if ($top['blurb'] !== '') echo '<p class="mshow__blurb">' . esc_html($top['blurb']) . '</p>';
        if ($top['inside']) { echo '<div class="mshow__inside"><h3>In this issue</h3><ul>'; foreach ($top['inside'] as $li) echo '<li>' . esc_html($li) . '</li>'; echo '</ul></div>'; }
        echo '<div class="mbtns">' . aauw_ml_actions($top, false) . '</div>' . ($facts ? '<p class="mshow__facts">' . esc_html(implode(' · ', $facts)) . '</p>' : '') . '</div>';
        echo '</div></div></section>';
    }
    echo $chips . '<section class="msection"><div class="wrap">';
    if (!$issues) echo '<p class="mempty">No issues have been added yet.</p>';
    $newest = $top ? $top['id'] : 0;
    foreach ($years as $y => $list) {
        echo '<div class="myear" data-year="' . esc_attr($y) . '"><h2 class="myear__h">' . esc_html($y) . ' <small>' . count($list) . (count($list) === 1 ? ' issue' : ' issues') . '</small></h2><div class="mshelf">';
        foreach ($list as $d) echo '<figure class="missue">' . ($d['id'] === $newest && $d['file'] ? '<span class="mpill">New</span>' : '') . '<span class="mcover' . ($d['file'] ? '' : ' mcover--soon') . '">' . aauw_ml_cover($d) . '</span><figcaption>' . esc_html(aauw_ml_short($d)) . ($d['note'] ? '<span>' . esc_html($d['note']) . '</span>' : (($d['ts'] && $d['ts'] < strtotime('2027-01-01 12:00:00')) ? '<span>Includes the Interest Group Calendar</span>' : '')) . '</figcaption><div class="mbtns">' . aauw_ml_actions($d) . '</div></figure>';
        echo '</div></div>';
    }
    echo '</div></section>';
} elseif ($view === 'interest-group-calendar') {
    $cals = $get('calendar'); $issues = $get('connections'); $latest_issue = null; foreach ($issues as $d) if ($d['file']) { $latest_issue = $d; break; }
    if (aauw_fn('aauw_cal_render')) {
        /* The interactive calendar (plugin: inc/members-calendar.php; css/members-calendar.css; js/members-calendar.js). */
        aauw_cal_render(array('home' => $ML['home'], 'editor' => $ML['editor']));
        if ($cals) { echo '<section class="msection"><div class="wrap"><h2 class="myear__h">Calendars to print</h2><div class="mrows">'; foreach ($cals as $d) echo '<div class="mrow"><div><b>' . esc_html($d['title']) . '</b>' . ($d['note'] ? '<span>' . esc_html($d['note']) . '</span>' : '') . '</div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>'; echo '</div></div></section>'; }
    } else {
    aauw_ml_hero('friends.jpg', 'Read', 'Interest group calendar', 'When and where each interest group meets this month, with hosts and what to bring.', 'Interest group calendar');
    echo '<section class="msection"><div class="wrap">';
    if ($cals) {
        $c = $cals[0];
        echo '<div class="mdoc"><span class="mcover">' . aauw_ml_cover($c, 'Calendar') . '</span><div><span class="meyebrow meyebrow--dark">This month</span><h2>' . esc_html($c['title']) . '</h2>' . ($c['note'] ? '<p>' . esc_html($c['note']) . '</p>' : '') . '<div class="mbtns">' . aauw_ml_actions($c, false) . '</div></div></div>';
        if (count($cals) > 1) { echo '<h2 class="myear__h">Earlier months</h2><div class="mrows">'; foreach (array_slice($cals, 1) as $d) echo '<div class="mrow"><div><b>' . esc_html($d['title']) . '</b></div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>'; echo '</div>'; }
    } else {
        echo '<div class="mdoc mdoc--note"><div><span class="meyebrow meyebrow--dark">Where to find it</span><h2>The calendar is printed in each issue of <em>Connections</em></h2><p>Open the latest issue and turn to the calendar pages. When the calendar is posted on its own, it will appear here.</p><div class="mbtns">' . ($latest_issue ? aauw_ml_actions($latest_issue, false) : '<a class="mbtn mbtn--red" href="' . esc_url($ML['home'] . 'connections/') . '">Go to Connections</a>') . '</div></div></div>';
    }
    echo '</div></section>';
    }
    /* Before 2027 the calendar was printed inside each issue of Connections (branch request, Dec 2026). */
    $older = array(); foreach ($issues as $d) if ($d['ts'] && $d['ts'] < strtotime('2027-01-01 12:00:00') && $d['file']) $older[] = $d;
    if ($older) {
        echo '<section class="msection"><div class="wrap"><div class="mhead"><div><h2>Calendars through December 2026</h2><p>Until January 2027 the Interest Group Calendar was printed inside each issue of <em>Connections</em>. Open the issue for the month you need.</p></div></div><div class="mrows">';
        foreach ($older as $d) echo '<div class="mrow"><div><b>' . esc_html(aauw_ml_short($d)) . '</b><span>Inside that month\'s Connections</span></div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>';
        echo '</div></div></section>';
    }
} elseif ($view === 'program-and-directory') {
    $eds = $get('directory');
    aauw_ml_hero('table.jpg', 'Look up', 'Program and directory', 'The yearly book: the season\'s programs, officers and chairs, every member\'s contact details, the interest groups, and the advertisers who support the branch.', 'Program and directory');
    echo '<section class="msection"><div class="wrap">';
    if ($eds) {
        $c = $eds[0];
        echo '<div class="mdoc"><span class="mcover">' . aauw_ml_cover($c, 'AAUW Ann Arbor') . '</span><div><span class="meyebrow meyebrow--dark">Current edition</span><h2>' . esc_html($c['title']) . '</h2><p>' . esc_html($c['note'] ?: 'Please keep the directory within the branch. Corrections go to the Directory Editor through the contact form.') . '</p><div class="mbtns">' . aauw_ml_actions($c, false) . '</div></div></div>';
        if (count($eds) > 1) { echo '<h2 class="myear__h">Earlier editions</h2><div class="mrows">'; foreach (array_slice($eds, 1) as $d) echo '<div class="mrow"><div><b>' . esc_html($d['title']) . '</b></div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>'; echo '</div>'; }
    } else echo '<p class="mempty">The directory has not been added yet.</p>';
    echo '<p class="mnote">Looking for the businesses that support us? See <a href="' . esc_url(home_url('/advertisers-2025-2026/')) . '">this year\'s advertisers</a>.</p></div></section>';
} elseif ($view === 'board-meeting-minutes') {
    $mins = $get('minutes'); $years = array(); foreach ($mins as $d) $years[$d['year']][] = $d;
    aauw_ml_hero('boardroom.jpg', 'Branch business', 'Board meeting minutes', 'Newest first, grouped by branch year. Read in your browser or download.', 'Board meeting minutes');
    echo '<div class="mchips"><div class="wrap"><span class="l">Branch year</span><button type="button" data-year="all" aria-pressed="true">All</button>';
    foreach ($years as $y => $list) echo '<button type="button" data-year="' . esc_attr($y) . '" aria-pressed="false">' . esc_html($y) . '</button>';
    echo '</div></div><section class="msection msection--alt"><div class="wrap">';
    if (!$mins) echo '<p class="mempty">No minutes have been added yet.</p>';
    foreach ($years as $y => $list) {
        echo '<div class="myear myears" data-year="' . esc_attr($y) . '"><h3>' . esc_html($y) . '</h3><div class="mrows">';
        foreach ($list as $d) echo '<div class="mrow"><div><b>' . esc_html($d['title']) . '</b>' . ($d['note'] ? '<span>' . esc_html($d['note']) . '</span>' : '') . '</div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>';
        echo '</div></div>';
    }
    echo '</div></section>';
} elseif ($view === 'forms') {
    $forms = $get('form');
    aauw_ml_hero('panel.jpg', 'Branch business', 'Fill in online, or print', 'Online forms go straight to the officer who handles them, and you get a copy by email.', 'Forms');
    echo '<section class="msection"><div class="wrap"><div class="mhead"><div><h2>Fill in online</h2></div></div><div class="mgrid">';
    foreach (array(array('members/forms/reimbursement/', 'Reimbursement Request', 'Branch and Book Sale expenses you paid yourself. Attach receipts; the Finance Treasurer mails a check.'), array('members/forms/travel/', 'Travel Expense Report', 'After a convention or conference: your travel expenses and receipts, within 30 days.'), array('members/forms/website/', 'Website Update Request', 'Something on the website out of date, wrong, or missing? Send the correction to the Website Coordinator.'), array('book-sale/volunteer-sign-up/', 'Book Sale Volunteer Sign-up', 'Tell the co-chairs where and when you can help with the Used Book Sale.'), array('join/apply/', 'Membership application or renewal', 'Join or renew for the year. Takes about five minutes.')) as $f)
        if (get_page_by_path(trim($f[0], '/'))) echo '<a class="mtile mtile--plain" href="' . esc_url(home_url('/' . $f[0])) . '"><span class="tx"><span class="mtile__ic">' . aauw_ml_icon('forms') . '</span><h3>' . esc_html($f[1]) . '</h3><p>' . esc_html($f[2]) . '</p><span class="meta"><b>Fill in online →</b></span></span></a>';
    echo '</div>';
    if ($forms) { echo '<div class="mhead" style="margin-top:2.6rem"><div><h2>Forms to print</h2></div></div><div class="mrows">'; foreach ($forms as $d) echo '<div class="mrow"><div><b>' . esc_html($d['title']) . '</b>' . ($d['note'] ? '<span>' . esc_html($d['note']) . '</span>' : '') . '</div><div class="mbtns">' . aauw_ml_actions($d) . '</div></div>'; echo '</div>'; }
    echo '</div></section>';
} elseif ($view === 'who-went-where') {
    $raw = (string) get_post_meta($page_id, '_aauw_members_only', true); $colleges = array(); $cur = null; $people = 0;
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) { $line = trim($line); if ($line === '') continue; if (preg_match('/\)\s*$/', $line)) { $cur = $line; if (!isset($colleges[$cur])) $colleges[$cur] = array(); } elseif ($cur !== null) { $colleges[$cur][] = $line; $people++; } }
    aauw_ml_hero('graduate.jpg', 'Look up', 'Who Went Where', 'Where our members went to college and university. Type a college, a state, or a name.', 'Who Went Where');
    echo '<section class="msection"><div class="wrap">';
    if (!$colleges) echo '<p class="mempty">This list has not been added yet.</p>';
    else {
        echo '<div class="mwww__bar"><div class="msearch msearch--light">' . aauw_ml_icon('search') . '<label class="sr-only" for="mwq">Search colleges and members</label><input id="mwq" type="search" placeholder="Search a college, state, or name" autocomplete="off"></div><p id="mwcount" data-all="' . count($colleges) . ' colleges and universities">' . count($colleges) . ' colleges and universities</p></div><div class="mwww" id="mwww">';
        foreach ($colleges as $c => $names) { echo '<article class="mcollege"><h3>' . esc_html($c) . '</h3><ul>'; foreach ($names as $nm) echo '<li>' . esc_html($nm) . '</li>'; echo '</ul></article>'; }
        echo '</div><p class="mempty" id="mwnone" hidden>No college or member matches that search.</p>';
    }
    echo '</div></section>';
} else {
    /* Any other page under Members (for example the online forms) keeps its own content, inside the library. */
    $parent = get_post_field('post_parent', $page_id); $crumb = get_the_title($page_id);
    aauw_ml_hero('panel.jpg', aauw_m('eyebrow', $page_id) ?: 'Members', esc_html(aauw_m('headline', $page_id) ?: $crumb), esc_html(wp_strip_all_tags(aauw_m('intro', $page_id))), $crumb);
    echo '<section class="msection"><div class="wrap prose">'; while (have_posts()) { the_post(); echo aauw_content(); } echo '</div></section>';
}

if ($ML['ok']) {
    /* ---------- Reader, and the search index ---------- */
    echo '<div class="mreader" id="mreader" role="dialog" aria-modal="true" aria-label="Reader" hidden><div class="mreader__bar"><b id="mreader-title"></b><div class="mbtns"><button type="button" class="mbtn mbtn--ghost mbtn--sm" id="mreader-prev">‹ Newer</button><button type="button" class="mbtn mbtn--ghost mbtn--sm" id="mreader-next">Older ›</button><a class="mbtn mbtn--ghost mbtn--sm" id="mreader-dl" href="#" download>' . aauw_ml_icon('down') . ' Download</a><a class="mbtn mbtn--ghost mbtn--sm" id="mreader-tab" href="#" target="_blank" rel="noopener">Open in a new tab</a><button type="button" class="mbtn mbtn--white mbtn--sm" id="mreader-close">Close ×</button></div></div><div class="mreader__body"><iframe id="mreader-frame" title="Document"></iframe><p class="mreader__hint">If the document does not appear here, use <strong>Open in a new tab</strong> or <strong>Download</strong>.</p></div></div>';
    if ($view === 'library') {
        $kinds = aauw_fn('aauw_doc_kinds') ? aauw_doc_kinds() : array(); $idx = array();
        foreach ($docs_all as $d) $idx[] = array('t' => $d['title'], 'n' => $d['note'], 'k' => isset($kinds[$d['kind']]) ? $kinds[$d['kind']][1] : '', 'f' => $d['file'] ? 1 : 0, 'r' => $d['read'], 'd' => $d['download'], 'e' => $d['ext'], 'w' => $d['ts'] ? date_i18n('M Y', $d['ts']) : '');
        echo '<script>window.AAUW_LIBRARY=' . wp_json_encode($idx) . ';</script>';
    }
}
echo '</div>';
get_footer();
