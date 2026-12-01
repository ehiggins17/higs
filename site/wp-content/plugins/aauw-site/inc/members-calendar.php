<?php
if (!defined('ABSPATH')) exit;

/**
 * Interest group calendar (Members area).
 *
 * - Editors add one "calendar month" per month (Members Library > Interest Group Calendar): they pick the month and
 *   paste the calendar text from the newsletter. The website reads the text into meetings and shows, on the edit
 *   screen, what it understood and anything it could not read.
 * - Members see an interactive monthly calendar at /members/interest-group-calendar/ (drawn by the theme:
 *   templates/members.php calls aauw_cal_render(); css/members-calendar.css; js/members-calendar.js).
 * - The branch's own programs (inc/programs.php) appear on the calendar automatically.
 *
 * PRIVACY: the calendar text holds members' home addresses, emails and phone numbers. It is kept in private fields
 * of a record type that is not public, not searchable and not in the REST API, and it is only ever printed for
 * signed-in members (aauw_member_ok()). The calendar-file download checks the same thing.
 */

if (!defined('AAUW_CAL_PARSER')) define('AAUW_CAL_PARSER', 9);   // raise this number whenever the reading rules change, so saved months are read again
if (!defined('AAUW_CAL_TYPE')) define('AAUW_CAL_TYPE', 'aauw_calmonth');

/* ---------------------------------------------------------------------------------------------
 * Small helpers
 * ------------------------------------------------------------------------------------------- */
function aauw_cal_month_names() {
    return array(1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December');
}
function aauw_cal_month_num($word) {
    $map = array('jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'may' => 5, 'jun' => 6, 'jul' => 7, 'aug' => 8, 'sep' => 9, 'oct' => 10, 'nov' => 11, 'dec' => 12);
    $w = strtolower(substr(trim((string) $word), 0, 3));
    return isset($map[$w]) ? $map[$w] : 0;
}
function aauw_cal_valid_ym($ym) { return is_string($ym) && preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $ym) === 1; }
function aauw_cal_ym_label($ym) { $n = aauw_cal_month_names(); return aauw_cal_valid_ym($ym) ? $n[(int) substr($ym, 5, 2)] . ' ' . substr($ym, 0, 4) : ''; }
function aauw_cal_weekday_names() { return array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'); }
/** Day of the week (0 = Sunday) for a date, worked out without relying on the server's time zone. */
function aauw_cal_dow($y, $m, $d) { return (int) gmdate('w', gmmktime(12, 0, 0, (int) $m, (int) $d, (int) $y)); }
function aauw_cal_days_in($y, $m) { return (int) gmdate('t', gmmktime(12, 0, 0, (int) $m, 1, (int) $y)); }
function aauw_cal_len($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function aauw_cal_ucfirst($s) { $s = (string) $s; return $s === '' ? '' : strtoupper(substr($s, 0, 1)) . substr($s, 1); }

/** Topics the groups are colour-coded by. key => label. "program" is the branch's own programs. */
function aauw_cal_categories() {
    return array(
        'books'   => 'Books and reading',
        'ideas'   => 'Learning and discussion',
        'table'   => 'Food and friends',
        'games'   => 'Games',
        'arts'    => 'Arts and outdoors',
        'program' => 'Branch programs',
    );
}
function aauw_cal_category($name) {
    $n = strtolower((string) $name);
    if (preg_match('/book|read|classic|biblio|literature|fiction|poetry|novel/', $n)) return 'books';
    if (preg_match('/gourmet|dining|feast|friendship|lunch|dinner|supper|coffee|brunch|wine/', $n)) return 'table';
    if (preg_match('/bridge|mah|scrabble|game|euchre|canasta|cards|puzzle/', $n)) return 'games';
    if (preg_match('/\barts?\b|craft|garden|golf|walk|hik|music|theat|film|movie|knit|stitch|quilt|bird/', $n)) return 'arts';
    return 'ideas';
}
/** Group names the website recognises straight away. Any other group is picked up from how the text is laid out. */
function aauw_cal_known_groups() {
    $names = array(
        'Afternoon Book Review', 'Afternoon Bridge', 'Afternoon Mystery Readers', 'Americana', 'Bibliomaniacs',
        'Book Exchange East & West', 'Book Exchanges', 'Book Exchange', 'Classic Literature', 'Contemporary Classics', 'Creative Arts',
        'Evening Book Discussion', 'Friendship Circle', 'Gardening', 'Genealogy', 'Golf with Friends', 'Golf Beginner',
        'Gourmet Arts', 'Great Decisions', 'History Book Discussion', 'International Dining Out', 'Local Issues',
        'Mah-Jongg', 'Moveable Feast', 'Mystery Readers', 'Scrabble', 'Smart Living', 'Travelogue',
    );
    return function_exists('apply_filters') ? (array) apply_filters('aauw_cal_known_groups', $names) : $names;
}
function aauw_cal_known_patterns() {
    static $out = null; if ($out !== null) return $out;
    $names = aauw_cal_known_groups();
    usort($names, function ($a, $b) { return strlen($b) - strlen($a); });
    $out = array();
    foreach ($names as $n) {
        $parts = array();
        foreach (preg_split('/[\s\-]+/', trim($n)) as $w) { if ($w === '') continue; $parts[] = ($w === '&' || strtolower($w) === 'and') ? '(?:&|and)' : preg_quote($w, '/'); }
        if ($parts) $out[] = array($n, '/^(' . implode('[\s\-\x{2010}-\x{2015}]*', $parts) . ')(?![\p{L}\p{N}])(.*)$/iu');
    }
    return $out;
}
function aauw_cal_slug($s) {
    $s = strtolower(trim((string) $s)); $s = str_replace('&', ' and ', $s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string) $s, '-');
}
/** One steady key per group, so "Travelogue." one month and "Travelogue" the next are the same group. */
function aauw_cal_group_key($name) {
    foreach (aauw_cal_known_patterns() as $k) if (preg_match($k[1], (string) $name)) return aauw_cal_slug($k[0]);
    $short = aauw_cal_slug(preg_replace('/[:.].*$/u', '', (string) $name));
    return $short !== '' ? $short : aauw_cal_slug($name);
}

/* ---------------------------------------------------------------------------------------------
 * Reading the pasted text
 * ------------------------------------------------------------------------------------------- */

/** Contacts in a piece of text such as "Kim kimclark@cs.com 734.276.0501 and Polly Pan ppan@x.net". */
function aauw_cal_parse_contacts($text, $role = '') {
    $out = array(); $text = trim((string) $text); if ($text === '') return $out;
    $re_email = '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i'; $re_phone = '/\(?\b\d{3}\)?[.\-\s]\s?\d{3}[.\-\s]\d{4}\b/';
    foreach (preg_split('/\s+(?:and|&)\s+|\s*;\s*/i', $text) as $c) {
        $c = trim((string) $c); if ($c === '') continue;
        $email = preg_match($re_email, $c, $m) ? rtrim($m[0], '.') : '';
        $phone = preg_match($re_phone, $c, $m2) ? $m2[0] : '';
        $name = (string) preg_replace(array($re_email, $re_phone), ' ', $c);
        $name = trim((string) preg_replace('/\s{2,}/', ' ', $name), " \t,;:.-()");
        $name = trim((string) preg_replace('/^(?:(?:and|or|at|to|with|call|email|contact)\s+)+/i', '', $name));
        $name = trim((string) preg_replace('/\s+(?:and|or|at)$/i', '', $name), " \t,;:.-()");
        $digits = (string) preg_replace('/\D+/', '', $phone);
        if ($name === '' && $email === '' && $digits === '') continue;
        $out[] = array('name' => $name, 'email' => $email, 'phone' => strlen($digits) === 10 ? substr($digits, 0, 3) . '-' . substr($digits, 3, 3) . '-' . substr($digits, 6) : '', 'tel' => strlen($digits) === 10 ? '+1' . $digits : '', 'role' => (string) $role);
    }
    return $out;
}

/** A "Where" line: Zoom or a place, the street address, the town, and words to hand to a map. */
function aauw_cal_parse_where($where) {
    $r = array('mode' => 'person', 'place' => '', 'address' => '', 'city' => '', 'map' => '');
    $w = trim((string) $where, " \t,;"); if ($w === '') return $r;
    if (preg_match('/\b(zoom|online|virtual(?:ly)?|video\s*call|google\s*meet|microsoft\s*teams)\b/i', $w) && !preg_match('/\d{2,6}\s+[A-Za-z]/', $w)) { $r['mode'] = 'zoom'; $r['place'] = $w; return $r; }
    if (preg_match('/^(.*?)(?<![\p{L}\p{N}])(\d{1,6}(?:\s+[\p{L}\p{N}]|[NSEW]\.).*)$/u', $w, $m)) { $r['place'] = trim($m[1], " \t,;:-"); $r['address'] = trim($m[2], " \t,;"); }
    else $r['place'] = $w;
    $street = $r['address'];
    if ($street !== '') {
        $parts = array_map('trim', explode(',', $street));
        $last = end($parts);
        if (count($parts) > 1 && $last !== '' && !preg_match('/\d/', $last) && !preg_match('/^(?:apt|suite|ste|unit|room|rm|bldg|building|floor)\b/i', $last)) {
            $r['city'] = $last; array_pop($parts); $street = implode(', ', $parts);
        }
        $city = trim((string) preg_replace('/\s*\(.*?\)\s*/', ' ', $r['city']));
        $street = (string) preg_replace('/(\d)([A-Za-z]\.)/', '$1 $2', $street);   // "121W. Washington" is "121 W. Washington" to a map
        $r['map'] = $street . ', ' . ($city !== '' ? $city : 'Ann Arbor') . ', MI';
    } elseif ($r['place'] !== '' && !preg_match('/(?:\x{2019}|\')s?(?:\s|$)/u', $r['place'])) {
        $r['map'] = $r['place'] . ', Ann Arbor, MI';   // a named venue with no street number; a first name ("Candy's") is left alone
    }
    return $r;
}

/** A "When" line: the date or dates, the starting time, and whatever else it says ("note time change"). */
function aauw_cal_parse_when($when, $Y, $M) {
    $r = array('dates' => array(), 'time' => '', 'end' => '', 'note' => '', 'flags' => array(), 'recur' => '');
    $Y = (int) $Y; $M = (int) $M; $names = aauw_cal_month_names(); $wd = aauw_cal_weekday_names();
    $work = ' ' . trim((string) $when) . ' ';
    $months = 'jan(?:uary)?|feb(?:ruary)?|mar(?:ch)?|apr(?:il)?|may|june?|july?|aug(?:ust)?|sept?(?:ember)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?';
    $days = 'sun(?:day)?|mon(?:day)?|tue(?:s|sday)?|wed(?:s|nesday)?|thu(?:r|rs|rsday)?|fri(?:day)?|sat(?:urday)?';
    $dow_of = function ($word) { $k = strtolower(substr((string) $word, 0, 3)); $map = array('sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6); return isset($map[$k]) ? $map[$k] : -1; };
    $add = function ($mon, $day, $said) use (&$r, $Y, $M, $names, $wd) {
        $y = $Y; $mon = (int) $mon; $day = (int) $day;
        if ($mon !== $M) { if ($M >= 11 && $mon <= 2) $y = $Y + 1; elseif ($M <= 2 && $mon >= 11) $y = $Y - 1; }
        if ($mon < 1 || $mon > 12 || $day < 1 || $day > aauw_cal_days_in($y, $mon)) { $r['flags'][] = 'There is no ' . (isset($names[$mon]) ? $names[$mon] : 'month') . ' ' . $day . '. Please check the date.'; return; }
        $ymd = sprintf('%04d-%02d-%02d', $y, $mon, $day);
        if (in_array($ymd, $r['dates'], true)) return;
        $r['dates'][] = $ymd;
        $real = aauw_cal_dow($y, $mon, $day);
        if ($said >= 0 && $said !== $real) $r['flags'][] = $names[$mon] . ' ' . $day . ', ' . $y . ' is a ' . $wd[$real] . ', but the text says ' . $wd[$said] . '. Please check which is right.';
        if ($mon !== $M) $r['flags'][] = $names[$mon] . ' ' . $day . ' is not in ' . $names[$M] . '. It is shown on that date anyway.';
    };

    // 1. "Monday, November 2", "Nov. 10 and 24"
    $re = '/(?:\b(' . $days . ')\b\.?,?\s+)?\b(' . $months . ')\b\.?\s+(\d{1,2})(?:st|nd|rd|th)?\b(?!\s*:\d)((?:\s*(?:,\s*and|,|and|&)\s*\d{1,2}(?:st|nd|rd|th)?\b(?!\s*(?::\d|[ap]\b|[ap]\.?\s*m\b|,?\s*20\d\d)))*)(?:,?\s*20\d{2}\b)?/i';
    if (preg_match_all($re, $work, $mm, PREG_SET_ORDER)) {
        foreach ($mm as $m) {
            $mon = aauw_cal_month_num($m[2]);
            $add($mon, $m[3], $m[1] !== '' ? $dow_of($m[1]) : -1);
            if (!empty($m[4]) && preg_match_all('/\d{1,2}/', $m[4], $more)) foreach ($more[0] as $d2) $add($mon, $d2, -1);
            $work = str_replace($m[0], ' ', $work);
        }
    }
    // 2. "11/4"
    if (!$r['dates'] && preg_match_all('/\b(\d{1,2})\/(\d{1,2})(?:\/\d{2,4})?\b/', $work, $mm, PREG_SET_ORDER)) {
        foreach ($mm as $m) { $add($m[1], $m[2], -1); $work = str_replace($m[0], ' ', $work); }
    }
    // 3. "Monday the 16th"
    if (!$r['dates'] && preg_match('/(?:\b(' . $days . ')\b\.?,?\s+)?(?:the\s+)?\b(\d{1,2})(?:st|nd|rd|th)\b(?!\s+(?:' . $days . '))/i', $work, $m)) {
        $add($M, $m[2], $m[1] !== '' ? $dow_of($m[1]) : -1); $work = str_replace($m[0], ' ', $work);
    }
    // 4. "first and third Fridays", "Tuesdays", "every Tuesday"
    if (!$r['dates']) {
        $ord = 'first|second|third|fourth|fifth|last|1st|2nd|3rd|4th|5th';
        $in_month = function ($dow) use ($Y, $M) { $out = array(); for ($d = 1, $n = aauw_cal_days_in($Y, $M); $d <= $n; $d++) if (aauw_cal_dow($Y, $M, $d) === $dow) $out[] = $d; return $out; };
        if (preg_match('/\b((?:(?:' . $ord . ')\s*(?:,|and|&)?\s*)+)(' . $days . ')s?\b/i', $work, $m) && $dow_of($m[2]) >= 0) {
            $all = $in_month($dow_of($m[2])); $pos = array('first' => 0, '1st' => 0, 'second' => 1, '2nd' => 1, 'third' => 2, '3rd' => 2, 'fourth' => 3, '4th' => 3, 'fifth' => 4, '5th' => 4);
            preg_match_all('/' . $ord . '/i', $m[1], $os);
            foreach ($os[0] as $o) { $o = strtolower($o); $i = $o === 'last' ? count($all) - 1 : $pos[$o]; if (isset($all[$i])) $add($M, $all[$i], -1); }
            $r['recur'] = trim($m[0]); $work = str_replace($m[0], ' ', $work);
        } elseif (preg_match('/\bevery\s+other\b/i', $work)) {
            $r['flags'][] = 'The website cannot tell which weeks "every other" means. Please write the dates, for example "Tuesday, ' . $names[$M] . ' 10".';
        } elseif (preg_match('/\b(?:every|each)\s+(' . $days . ')\b|\b(sun|mon|tues|wednes|thurs|fri|satur)days\b/i', $work, $m)) {
            $dw = $dow_of($m[1] !== '' ? $m[1] : $m[2]);
            foreach ($in_month($dw) as $d) $add($M, $d, -1);
            $r['recur'] = 'Every ' . $wd[$dw]; $work = str_replace($m[0], ' ', $work);
        }
    }
    sort($r['dates']);
    $work = (string) preg_replace('/\b(?:' . $days . ')s?\b\.?/i', ' ', $work);

    // The time: the first of "1-3p", "noon", "11:30a", "7 pm"; or "at 2" with no am/pm.
    $to24 = function ($h, $min, $ap) { $h = ((int) $h) % 12; if (strtolower($ap) === 'p') $h += 12; return sprintf('%02d:%02d', $h, (int) $min); };
    $cands = array();
    if (preg_match('/\b(\d{1,2})(?::(\d{2}))?\s*(?:([ap])\.?(?:\s*m\b\.?)?)?\s*(?:-|\x{2013}|\x{2014}|\bto\b|\buntil\b)\s*(\d{1,2})(?::(\d{2}))?\s*([ap])(?:\.?\s*m\b\.?|\b)/iu', $work, $m, PREG_OFFSET_CAPTURE) && (int) $m[1][0] >= 1 && (int) $m[1][0] <= 12 && (int) $m[4][0] >= 1 && (int) $m[4][0] <= 12) {
        $eap = strtolower($m[6][0]); $sap = isset($m[3][0]) && $m[3][0] !== '' ? strtolower($m[3][0]) : '';
        if ($sap === '') { $sh = (int) $m[1][0] % 12; $eh = (int) $m[4][0] % 12; $sap = ($eap === 'p' && $sh > $eh) ? 'a' : $eap; }
        $cands[] = array($m[0][1], strlen($m[0][0]), $to24($m[1][0], isset($m[2][0]) ? $m[2][0] : 0, $sap), $to24($m[4][0], isset($m[5][0]) ? $m[5][0] : 0, $eap), false);
    }
    if (preg_match('/\b(?:12\s*)?(noon|midday)\b/i', $work, $m, PREG_OFFSET_CAPTURE)) $cands[] = array($m[0][1], strlen($m[0][0]), '12:00', '', false);
    if (preg_match('/\b(\d{1,2})(?::(\d{2}))?\s*([ap])(?:\.?\s*m\b\.?|\b)/i', $work, $m, PREG_OFFSET_CAPTURE) && (int) $m[1][0] >= 1 && (int) $m[1][0] <= 12) $cands[] = array($m[0][1], strlen($m[0][0]), $to24($m[1][0], isset($m[2][0]) ? $m[2][0] : 0, $m[3][0]), '', false);
    if (!$cands && preg_match('/(?:\bat|@)\s*(\d{1,2})(?::(\d{2}))?(?![\d:\/])/i', $work, $m, PREG_OFFSET_CAPTURE) && (int) $m[1][0] >= 1 && (int) $m[1][0] <= 12) {
        $h = (int) $m[1][0]; $cands[] = array($m[0][1], strlen($m[0][0]), $to24($h, isset($m[2][0]) ? $m[2][0] : 0, ($h >= 8 && $h <= 11) ? 'a' : 'p'), '', true);
    }
    if ($cands) {
        usort($cands, function ($a, $b) { return $a[0] === $b[0] ? $b[1] - $a[1] : $a[0] - $b[0]; });
        $c = $cands[0]; $r['time'] = $c[2]; $r['end'] = $c[3];
        if ($r['end'] !== '' && $r['end'] <= $r['time']) $r['end'] = '';
        if ($c[4]) $r['flags'][] = 'The time has no "a" or "p" after it, so it was read as ' . aauw_cal_time_label($r['time']) . '. Add "a" or "p" to be sure.';
        $work = substr($work, 0, $c[0]) . ' ' . substr($work, $c[0] + $c[1]);
    }
    // Whatever is left is a note: "note time change", "optional lunch at 11:30a", "weather permitting".
    $note = trim((string) preg_replace('/\s{2,}/', ' ', $work));
    $note = (string) preg_replace('/^(?:[\s,;:.\-\x{2013}\x{2014}(]|\b(?:at|on|from|starting)\b(?=[\s,;:.\-\x{2013}\x{2014})]*(?:$|[,;:.\-\x{2013}\x{2014}(])))+/iu', '', $note);
    $note = (string) preg_replace('/^(?:at|on)\s*$/i', '', trim($note));
    $note = trim($note, " \t,;:.-\xE2\x80\x93\xE2\x80\x94");
    if (substr_count($note, '(') !== substr_count($note, ')')) $note = trim(str_replace(array('(', ')'), '', $note));
    elseif (strlen($note) > 1 && $note[0] === '(' && substr($note, -1) === ')' && substr_count($note, '(') === 1) $note = trim(substr($note, 1, -1));
    $note = (string) preg_replace('/\s+,/', ',', (string) preg_replace('/,(?:\s*,)+/', ',', $note));
    $r['note'] = trim($note, " \t,;:.-");
    return $r;
}
function aauw_cal_time_label($hm) {
    if (!preg_match('/^(\d{2}):(\d{2})$/', (string) $hm, $m)) return '';
    $h = (int) $m[1]; $min = $m[2];
    if ($h === 12 && $min === '00') return 'noon';
    $ap = $h >= 12 ? 'pm' : 'am'; $h12 = $h % 12; if ($h12 === 0) $h12 = 12;
    return $h12 . ($min === '00' ? '' : ':' . $min) . ' ' . $ap;
}
function aauw_cal_date_label($ymd, $long = true) {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $ymd, $m)) return '';
    $n = aauw_cal_month_names(); $w = aauw_cal_weekday_names(); $dow = aauw_cal_dow($m[1], $m[2], $m[3]);
    return $long ? $w[$dow] . ', ' . $n[(int) $m[2]] . ' ' . (int) $m[3] : substr($w[$dow], 0, 3) . ', ' . substr($n[(int) $m[2]], 0, 3) . ' ' . (int) $m[3];
}

/**
 * Reads one month of pasted calendar text.
 * Returns: events (meetings with a date), nodate (groups with no date this month), flags (things for the editor to check),
 * unused (lines that were not used), groups (how many groups were found), heading (the month named in the pasted heading, if any).
 */
function aauw_cal_parse($text, $ym) {
    $out = array('events' => array(), 'nodate' => array(), 'flags' => array(), 'unused' => array(), 'groups' => 0, 'heading' => '');
    if (!aauw_cal_valid_ym($ym)) return $out;
    $Y = (int) substr($ym, 0, 4); $M = (int) substr($ym, 5, 2); $mnames = aauw_cal_month_names();
    $text = (string) $text;
    if (function_exists('wp_check_invalid_utf8')) $text = wp_check_invalid_utf8($text, true);
    $text = str_replace(array("\r\n", "\r"), "\n", $text);
    $text = str_replace(array("\xC2\xA0", "\t", "\xE2\x80\x8B", "\xEF\xBB\xBF", "\xE2\x80\xAF", "\xE2\x80\x89"), array(' ', ' ', '', '', ' ', ' '), $text);

    $rows = array(); $blank = true; $total = 0; $after = 0;
    foreach (explode("\n", $text) as $l) {
        $l = trim((string) preg_replace('/ {2,}/', ' ', $l));
        $l = trim((string) preg_replace('/^[\x{2022}\x{25CF}\x{25AA}\x{25E6}\x{00B7}\*]\s*/u', '', $l));
        if ($l === '') { $blank = true; continue; }
        $rows[] = array($l, $blank); $total++; if ($blank) $after++; $blank = false;
    }
    $use_blank = $total > 0 && $after <= $total * 0.6;   // if nearly every line has an empty line above it, empty lines mean nothing

    $re_email = '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i'; $re_phone = '/\(?\b\d{3}\)?[.\-\s]\s?\d{3}[.\-\s]\d{4}\b/';
    $re_label = '/^(what|when|where|rsvp(?:\s+[a-z][a-z ]{0,22})?|contacts?|hosts?|hostess(?:es)?|leaders?|topic|book|notes?|bring|east|west|north|south|[a-z]+\s+meeting)\s*:\s*(.*)$/iu';
    $status = 'no\s+(?:meetings?|update|report|news|information|info)\b.*|not\s+meeting\b.*|see\s+you\b.*|on\s+(?:hiatus|break|vacation)\b.*|(?:summer|winter|holiday)\s+break\b.*|cancel+ed\b.*|will\s+(?:resume|not\s+meet)\b.*|resum(?:es|ing)\b.*|tb[ad]\b.*|to\s+be\s+(?:announced|determined)\b.*|meets?\s+(?:twice|once|every|each|weekly|monthly|bi|on|the|first|second|third|fourth|last|1st|2nd|3rd|4th)\b.*|now\s+meeting\b.*|note\s*:.*';
    $re_status = '/^(?:' . $status . ')$/iu';
    $re_head_status = '/^(.{2,70}?)[.:,]?\s+((?:' . $status . '))$/iu';
    $re_head_quiet = '/^(\p{Lu}.{1,48}?)[.:,]?\s+((?:no\s+(?:meetings?|update)\b.*|meets?\s+twice\b.*|see\s+you\s+in\b.*|on\s+hiatus\b.*))$/iu';

    $groups = array(); $g = -1; $b = -1; $last = '';
    $new_group = function ($name, $note, $known) use (&$groups, &$g, &$b, &$last) {
        $note = trim((string) preg_replace('/^note\s*:\s*/i', '', trim((string) $note)));
        $groups[] = array('name' => trim((string) $name), 'known' => (bool) $known, 'note' => $note, 'blocks' => array(), 'contacts' => array(), 'extras' => array());
        $g = count($groups) - 1; $b = -1; $last = 'header';
    };
    $new_block = function () use (&$groups, &$g, &$b) {
        $groups[$g]['blocks'][] = array('what' => '', 'when' => '', 'where' => '', 'rsvp' => '', 'rsvp_label' => '', 'two_where' => false);
        $b = count($groups[$g]['blocks']) - 1;
    };

    foreach ($rows as $row) {
        $l = $row[0]; $after_blank = $row[1];
        if (preg_match('/^[\-\x{2013}\x{2014}\s]*(?:page\s*)?\d{1,3}[\-\x{2013}\x{2014}\s]*$/iu', $l)) continue;   // a page number
        if (preg_match('/interest\s+groups?\s+calendar/i', $l)) {
            if (preg_match('/\b([A-Za-z]{3,9})\.?,?\s+(20\d{2})\b/', $l, $m) && aauw_cal_month_num($m[1])) $out['heading'] = sprintf('%04d-%02d', $m[2], aauw_cal_month_num($m[1]));
            // Anything pasted above the heading that is not a meeting (a headline, a photo caption) is set aside.
            $real = false; foreach ($groups as $gg) if ($gg['blocks'] || $gg['contacts']) { $real = true; break; }
            if (!$real) { foreach ($groups as $gg) { $out['unused'][] = trim($gg['name'] . ' ' . $gg['note']); } $groups = array(); $g = -1; $b = -1; $last = ''; }
            continue;
        }
        if (preg_match('/^locations?\s+are\s+in\b|click\s+on\s+the\s+links?\b/i', $l)) continue;

        /* A line that starts with What: When: Where: RSVP: and so on. */
        if (preg_match($re_label, $l, $m)) {
            if ($g < 0) { $out['unused'][] = $l; continue; }
            $lab = strtolower(trim((string) preg_replace('/\s+/', ' ', $m[1]))); $val = trim($m[2]);
            if ($lab === 'what') {
                if ($b >= 0 && $groups[$g]['blocks'][$b]['what'] !== '' && ($groups[$g]['blocks'][$b]['when'] !== '' || $groups[$g]['blocks'][$b]['where'] !== '' || $groups[$g]['blocks'][$b]['rsvp'] !== '')) $new_block();
                if ($b < 0) $new_block();
                $groups[$g]['blocks'][$b]['what'] = trim($groups[$g]['blocks'][$b]['what'] . ' ' . $val); $last = 'what';
            } elseif ($lab === 'when') {
                if ($b >= 0 && ($groups[$g]['blocks'][$b]['when'] !== '' || $groups[$g]['blocks'][$b]['rsvp'] !== '')) $new_block();   // a second meeting for the same group
                if ($b < 0) $new_block();
                $groups[$g]['blocks'][$b]['when'] = $val; $last = 'when';
            } elseif ($lab === 'where') {
                if ($b >= 0 && $groups[$g]['blocks'][$b]['where'] !== '') { $two = $groups[$g]['blocks'][$b]['rsvp'] === ''; $new_block(); $groups[$g]['blocks'][$b]['two_where'] = $two; }
                if ($b < 0) $new_block();
                $groups[$g]['blocks'][$b]['where'] = $val; $last = 'where';
            } elseif (strpos($lab, 'rsvp') === 0) {
                if ($b < 0) $new_block();
                if ($groups[$g]['blocks'][$b]['rsvp'] !== '') $groups[$g]['blocks'][$b]['rsvp'] .= ' and ' . $val;
                else { $groups[$g]['blocks'][$b]['rsvp'] = $val; $groups[$g]['blocks'][$b]['rsvp_label'] = trim((string) preg_replace('/\s+/', ' ', $m[1])); }
                $last = 'rsvp';
            } elseif (preg_match('/^(contacts?|hosts?|hostess(?:es)?|leaders?|east|west|north|south)$/', $lab)) {
                $groups[$g]['contacts'][] = array(preg_match('/^contacts?$/', $lab) ? '' : aauw_cal_ucfirst($lab), $val); $last = 'contact';
            } elseif (preg_match('/^notes?$/', $lab)) {
                $groups[$g]['note'] = trim($groups[$g]['note'] . ' ' . $val); $last = 'gnote';
            } else {
                $groups[$g]['extras'][] = array(aauw_cal_ucfirst($lab), $val); $last = 'extra';
            }
            continue;
        }

        /* A line with no label: a group name, a contact, or the rest of the line above. */
        $has_contact = preg_match($re_email, $l) || preg_match($re_phone, $l);
        $starts_and = (bool) preg_match('/^(?:and|&)\s+/i', $l);
        $known = null;
        foreach (aauw_cal_known_patterns() as $p) if (preg_match($p[1], $l, $km)) { $known = array($km[1], trim($km[2])); break; }
        if ($known && !($has_contact && $last === 'rsvp')) {
            $rest = trim($known[1], " \t.,:;-\xE2\x80\x93\xE2\x80\x94");
            if ($rest === '') $new_group($known[0], '', true);
            elseif (preg_match($re_status, $rest)) $new_group($known[0], $rest, true);
            elseif ($has_contact) { $new_group($known[0], '', true); $groups[$g]['contacts'][] = array('', $rest); $last = 'contact'; }
            else $new_group(rtrim($l, '.'), '', true);   // "Contemporary Classics: Best Short Fiction of the 21st Century"
            continue;
        }
        if ($has_contact || ($starts_and && ($last === 'rsvp' || $last === 'contact'))) {
            if ($g < 0) { $out['unused'][] = $l; continue; }
            if ($last === 'rsvp' && $b >= 0) $groups[$g]['blocks'][$b]['rsvp'] .= (preg_match('/\b(?:and|&)$/i', $groups[$g]['blocks'][$b]['rsvp']) || $starts_and ? ' ' : ' and ') . $l;
            elseif ($last === 'what' && $b >= 0) $groups[$g]['blocks'][$b]['what'] .= ' ' . $l;
            elseif ($last === 'extra') $groups[$g]['extras'][count($groups[$g]['extras']) - 1][1] .= ' ' . $l;
            elseif (($last === 'where' || $last === 'when') && $b >= 0 && $groups[$g]['blocks'][$b]['rsvp'] === '') { $groups[$g]['blocks'][$b]['rsvp'] = $l; $groups[$g]['blocks'][$b]['rsvp_label'] = 'RSVP'; $last = 'rsvp'; }
            else { $groups[$g]['contacts'][] = array('', $l); $last = 'contact'; }
            continue;
        }
        if ($starts_and && $g >= 0 && ($last === 'what' || $last === 'extra')) {
            if ($last === 'what' && $b >= 0) $groups[$g]['blocks'][$b]['what'] .= ' ' . $l; else $groups[$g]['extras'][count($groups[$g]['extras']) - 1][1] .= ' ' . $l;
            continue;
        }
        $short = aauw_cal_len($l) <= 80; $is_head = false;
        if ($g < 0) $is_head = aauw_cal_len($l) <= 60 && (!preg_match('/[.!?]$/', $l) || preg_match($re_head_status, $l));
        elseif ($use_blank && $after_blank && $short && !preg_match($re_status, $l)) $is_head = true;
        elseif ($last === 'what' && $b >= 0 && $short && preg_match($re_status, $groups[$g]['blocks'][$b]['what']) && !preg_match('/[.!?,;]$/', $l) && preg_match('/^\p{Lu}/u', $l)) $is_head = true;   // "What: No meeting in May" is a whole thought, so this is the next group
        elseif ($last === 'what' || $last === 'extra') $is_head = (bool) preg_match($re_head_quiet, $l);
        elseif ($last === 'header' || $last === 'gnote') $is_head = $short && $groups[$g]['note'] !== '' && !preg_match($re_status, $l);
        else $is_head = $short;
        if ($is_head) {
            if (preg_match($re_head_status, $l, $hm)) $new_group($hm[1], $hm[2], false); else $new_group(rtrim($l, '.:'), '', false);
            continue;
        }
        if ($g < 0) { $out['unused'][] = $l; continue; }
        if ($last === 'what' && $b >= 0) $groups[$g]['blocks'][$b]['what'] .= ' ' . $l;
        elseif ($last === 'extra') $groups[$g]['extras'][count($groups[$g]['extras']) - 1][1] .= ' ' . $l;
        elseif ($last === 'header' || $last === 'gnote') { $groups[$g]['note'] = trim($groups[$g]['note'] . ' ' . $l); $last = 'gnote'; }
        elseif ($last === 'when' && $b >= 0) $groups[$g]['blocks'][$b]['when'] .= ' ' . $l;
        elseif ($last === 'where' && $b >= 0) $groups[$g]['blocks'][$b]['where'] .= ' ' . $l;
        else $out['unused'][] = $l;
    }

    /* Turn the groups into meetings. */
    $n = 0; $flag = function ($group, $msg) use (&$out) { $out['flags'][] = array('group' => $group, 'msg' => $msg); };
    $quiet = '/^(?:no\b|not\s+meeting|see\s+you|on\s+(?:hiatus|break|vacation)|cancel|(?:summer|winter|holiday)\s+break|will\s+not|tb[ad]\b|to\s+be\s+)/i';
    if ($out['heading'] !== '' && $out['heading'] !== $ym) $flag('', 'The pasted heading says ' . aauw_cal_ym_label($out['heading']) . ', but the month chosen above is ' . aauw_cal_ym_label($ym) . '. Please make sure they match.');
    $prev = '';
    foreach ($groups as $grp) {   // the newsletter lists groups A to Z; a break in that order usually means two columns were mixed in copying
        $nm = strtolower($grp['name']); if ($nm === '') continue;
        if ($prev !== '' && strcmp($nm, strtolower($prev)) < 0) { $flag('', 'The groups are usually in A to Z order, but "' . $grp['name'] . '" comes after "' . $prev . '". If this text was copied from a PDF, its two columns may have been mixed together. Please look over the groups below with care, or copy the text from the original newsletter document instead.'); break; }
        $prev = $grp['name'];
    }
    foreach ($groups as $grp) {
        $name = $grp['name']; if ($name === '') continue;
        $key = aauw_cal_group_key($name); $cat = aauw_cal_category($name);
        $gcontacts = array(); foreach ($grp['contacts'] as $c) foreach (aauw_cal_parse_contacts($c[1], $c[0]) as $pc) $gcontacts[] = $pc;
        $first_what = ''; foreach ($grp['blocks'] as $blk) if ($blk['what'] !== '') { $first_what = $blk['what']; break; }
        $dated = 0; $loose = array(); $mine = array();
        foreach ($grp['blocks'] as $bi => $blk) {
            $what = $blk['what']; if ($what === '' && $bi > 0) $what = $first_what;   // "Meets twice a month": one What line covers both meetings
            $where = aauw_cal_parse_where($blk['where']);
            $contacts = array(); $rsvp_note = '';
            if ($blk['rsvp'] !== '') {
                if (!preg_match($re_email, $blk['rsvp']) && !preg_match($re_phone, $blk['rsvp'])) $rsvp_note = $blk['rsvp'];
                else $contacts = aauw_cal_parse_contacts($blk['rsvp']);
            }
            $rsvp_label = $blk['rsvp_label'] !== '' ? 'RSVP' . substr($blk['rsvp_label'], 4) : '';
            if ($blk['two_where']) $flag($name, 'There are two "Where" lines for one meeting. The lines may be out of order; please check this group.');
            $when = $blk['when'] !== '' ? aauw_cal_parse_when($blk['when'], $Y, $M) : null;
            if ($when) foreach ($when['flags'] as $f) $flag($name, $f);
            if ($when && $when['dates']) {
                foreach ($when['dates'] as $ymd) {
                    $n++; $dated++;
                    $ev = array(
                        'id' => 'g' . $ym . '-' . $n, 'src' => 'group', 'rec' => $ym, 'key' => $key, 'title' => $name, 'cat' => $cat,
                        'date' => $ymd, 'time' => $when['time'], 'end' => $when['end'], 'when_note' => $when['note'], 'recur' => $when['recur'],
                        'mode' => $where['mode'], 'what' => $what, 'gnote' => $grp['note'],
                        'place' => $where['place'], 'address' => $where['address'], 'city' => $where['city'], 'map' => $where['map'],
                        'rsvp_label' => $rsvp_label, 'rsvp_note' => $rsvp_note, 'contacts' => array_merge($contacts, $gcontacts), 'extras' => $grp['extras'],
                    );
                    $mine[] = count($out['events']); $out['events'][] = $ev;
                    $nice = aauw_cal_date_label($ymd, false);
                    if ($when['time'] === '') $flag($name, 'No starting time was found for ' . $nice . '. Members will see the date without a time.');
                    if ($blk['where'] === '') $flag($name, 'No "Where" line was found for ' . $nice . '.');
                }
                continue;
            }
            if ($when) $flag($name, 'The website could not find a date in "When: ' . $blk['when'] . '". This meeting is listed without a date.');
            elseif ($blk['where'] !== '') $flag($name, 'This group has a "Where" line but no "When" line above it, so it is listed without a date.');
            $loose[] = array('what' => $what, 'when' => $blk['when'], 'where' => $where, 'where_raw' => $blk['where'], 'contacts' => $contacts, 'rsvp_note' => $rsvp_note, 'rsvp_label' => $rsvp_label);
        }
        if ($dated && $loose) {   // a second "What" under a group that does meet: keep its words with the meetings
            $keep = array();
            foreach ($loose as $lb) { if ($lb['when'] === '' && $lb['where_raw'] === '' && !$lb['contacts'] && $lb['what'] !== '' && $lb['what'] !== $first_what) { foreach ($mine as $i) $out['events'][$i]['extras'][] = array('Also', $lb['what']); } else $keep[] = $lb; }
            $loose = $keep;
        }
        if (!$dated || $loose) {
            $note = $grp['note']; $whats = array(); $whens = array(); $places = array(); $contacts = $gcontacts; $rsvp_note = '';
            foreach ($loose as $lb) {
                if ($lb['what'] !== '' && !in_array($lb['what'], $whats, true)) $whats[] = $lb['what'];
                if ($lb['when'] !== '') $whens[] = $lb['when'];
                if ($lb['where_raw'] !== '') $places[] = $lb['where_raw'];
                foreach ($lb['contacts'] as $c) $contacts[] = $c;
                if ($lb['rsvp_note'] !== '') $rsvp_note = $lb['rsvp_note'];
            }
            $status = '';
            if ($note !== '' && preg_match($quiet, $note)) { $status = $note; $note = ''; }
            if ($status === '') foreach ($whats as $i => $w) if (preg_match($quiet, $w)) { $status = $w; unset($whats[$i]); break; }
            $n++;
            $out['nodate'][] = array(
                'id' => 'n' . $ym . '-' . $n, 'key' => $key, 'title' => $name, 'cat' => $cat, 'status' => $status, 'note' => $note,
                'what' => implode(' ', $whats), 'when_raw' => implode('; ', $whens), 'where_raw' => implode('; ', $places),
                'rsvp_note' => $rsvp_note, 'contacts' => $contacts, 'extras' => $grp['extras'], 'partial' => $dated > 0,
            );
            if (!$dated && !$grp['known'] && !$grp['blocks'] && !$grp['contacts'] && !$grp['extras'] && ($grp['note'] === '' || !preg_match($re_status, $grp['note']))) $flag($name, 'Is "' . $name . '" a group? Nothing was found under it. If it belongs to the line above, join the two lines.');
        }
        $out['groups']++;
    }
    usort($out['events'], function ($a, $b) { $x = strcmp($a['date'] . ($a['time'] === '' ? '00:00' : $a['time']), $b['date'] . ($b['time'] === '' ? '00:00' : $b['time'])); return $x !== 0 ? $x : strcmp($a['title'], $b['title']); });
    if ($total > 0 && !$out['groups']) $flag('', 'No groups were found in this text. Each group needs its name on a line of its own, followed by lines that begin with What:, When:, Where: and RSVP:.');
    return $out;
}

/* ---------------------------------------------------------------------------------------------
 * The record type: one per month. Private: not public, not searchable, not in the REST API, feeds or sitemap.
 * ------------------------------------------------------------------------------------------- */
add_action('init', function () {
    register_post_type(AAUW_CAL_TYPE, array(
        'labels' => array('name' => 'Interest Group Calendar', 'singular_name' => 'Calendar Month', 'add_new' => 'Add a calendar month', 'add_new_item' => 'Add a calendar month', 'edit_item' => 'Edit calendar month', 'new_item' => 'New calendar month', 'all_items' => 'Interest Group Calendar', 'menu_name' => 'Interest Group Calendar', 'search_items' => 'Search months', 'not_found' => 'No calendar months yet. Click "Add a Month" to add the first one.', 'not_found_in_trash' => 'No calendar months in the Trash.'),
        'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=aauw_doc',
        'show_in_nav_menus' => false, 'show_in_admin_bar' => false, 'show_in_rest' => false, 'has_archive' => false, 'rewrite' => false, 'query_var' => false,
        'supports' => false, 'capability_type' => 'page', 'map_meta_cap' => true,
    ));
});
function aauw_cal_page_url($hash = '') { return home_url('/members/interest-group-calendar/') . ($hash !== '' ? '#' . $hash : ''); }

/** Published months, newest first: ym => array(id, ym, text, modified). If a month was added twice, the one saved last is used. */
function aauw_cal_records() {
    $out = array();
    foreach (get_posts(array('post_type' => AAUW_CAL_TYPE, 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'modified', 'order' => 'DESC', 'suppress_filters' => true)) as $p) {
        $ym = (string) get_post_meta($p->ID, '_aauw_cal_ym', true);
        if (!aauw_cal_valid_ym($ym) || isset($out[$ym])) continue;
        $out[$ym] = array('id' => $p->ID, 'ym' => $ym, 'text' => (string) get_post_meta($p->ID, '_aauw_cal_text', true), 'modified' => $p->post_modified);
    }
    krsort($out);
    return $out;
}
/** One month's text, read into meetings. The result is remembered with the record until the text or the reading rules change. */
function aauw_cal_parsed($post_id, $ym, $text) {
    $hash = md5(AAUW_CAL_PARSER . '|' . $ym . '|' . $text);
    $c = get_post_meta($post_id, '_aauw_cal_cache', true);
    if (is_array($c) && isset($c['h'], $c['p']) && $c['h'] === $hash && is_array($c['p'])) return $c['p'];
    $p = aauw_cal_parse($text, $ym);
    update_post_meta($post_id, '_aauw_cal_cache', wp_slash(array('h' => $hash, 'p' => $p)));
    return $p;
}

/** The branch's own programs as calendar entries (one per day for a program that runs several days). */
function aauw_cal_program_events($from_ymd) {
    if (!function_exists('aauw_programs')) return array();
    $out = array();
    foreach (aauw_programs() as $p) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $p['date'])) continue;
        $end = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $p['end']) && $p['end'] >= $p['date'] ? $p['end'] : $p['date'];
        if ($end < $from_ymd) continue;
        $time = ''; $endt = '';
        if (function_exists('aauw_program_times')) { $t = aauw_program_times($p); if (!$t[2]) { $time = $t[0]->format('H:i'); $endt = $t[1]->format('H:i'); if ($endt <= $time) $endt = ''; } }
        $days = array(); $d = gmmktime(12, 0, 0, (int) substr($p['date'], 5, 2), (int) substr($p['date'], 8, 2), (int) substr($p['date'], 0, 4));
        while (count($days) < 14 && gmdate('Y-m-d', $d) <= $end) { $days[] = gmdate('Y-m-d', $d); $d += DAY_IN_SECONDS; }
        $url = (string) $p['url']; if ($url !== '' && $url[0] === '/') $url = home_url($url);
        $address = (string) $p['address']; $map = (string) $p['map'];
        if ($map === '' && ($address !== '' || $p['location'] !== '')) $map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(trim($p['location'] . ($address !== '' ? ', ' . $address : ', Ann Arbor, MI')));
        foreach ($days as $i => $ymd) {
            $out[] = array(
                'id' => 'p' . $p['id'] . (count($days) > 1 ? '-' . ($i + 1) : ''), 'src' => 'program', 'rec' => '', 'key' => 'branch-programs', 'title' => html_entity_decode(wp_strip_all_tags($p['title']), ENT_QUOTES, 'UTF-8'), 'cat' => 'program',
                'date' => $ymd, 'time' => $time, 'end' => $endt, 'when_note' => (string) $p['time'], 'recur' => '', 'mode' => 'program',
                'what' => (string) $p['speaker'], 'gnote' => (string) $p['type'], 'place' => (string) $p['location'], 'address' => $address, 'city' => '', 'map' => $map,
                'rsvp_label' => '', 'rsvp_note' => '', 'contacts' => array(), 'extras' => array(), 'url' => $url, 'link_text' => (string) $p['link_text'],
                'about' => html_entity_decode(wp_trim_words(wp_strip_all_tags((string) $p['excerpt']), 40), ENT_QUOTES, 'UTF-8'), 'span' => count($days) > 1 ? array($i + 1, count($days)) : null, 'pid' => (int) $p['id'],
            );
        }
    }
    return $out;
}

/** Everything the calendar page needs. Only ever called for signed-in members. */
function aauw_cal_data() {
    static $data = null; if ($data !== null) return $data;
    $today = current_time('Y-m-d'); $tz = wp_timezone();
    $floor = gmdate('Y-m', gmmktime(12, 0, 0, (int) substr($today, 5, 2) - 12, 1, (int) substr($today, 0, 4)));   // months older than a year are left off the page
    $months = array(); $events = array();
    foreach (aauw_cal_records() as $ym => $rec) {
        if ($ym < $floor) continue;
        $p = aauw_cal_parsed($rec['id'], $ym, $rec['text']);
        $months[$ym] = array('label' => aauw_cal_ym_label($ym), 'posted' => true, 'updated' => mysql2date('F j', $rec['modified']), 'nodate' => $p['nodate'], 'id' => $rec['id']);
        foreach ($p['events'] as $e) $events[] = $e;
    }
    $first = $months ? min(array_keys($months)) : substr($today, 0, 7);
    if ($first > substr($today, 0, 7)) $first = substr($today, 0, 7);
    foreach (aauw_cal_program_events($first . '-01') as $e) $events[] = $e;
    foreach ($events as $i => $e) {
        $dt = date_create($e['date'] . ' ' . ($e['time'] !== '' ? $e['time'] : '00:00') . ':00', $tz);
        $events[$i]['ts'] = $dt ? $dt->getTimestamp() : 0;
        $ym = substr($e['date'], 0, 7);
        if (!isset($months[$ym])) $months[$ym] = array('label' => aauw_cal_ym_label($ym), 'posted' => false, 'updated' => '', 'nodate' => array(), 'id' => 0);
    }
    $cur = substr($today, 0, 7);
    if (!isset($months[$cur])) $months[$cur] = array('label' => aauw_cal_ym_label($cur), 'posted' => false, 'updated' => '', 'nodate' => array(), 'id' => 0);
    usort($events, function ($a, $b) { return $a['ts'] === $b['ts'] ? strcmp($a['title'], $b['title']) : ($a['ts'] < $b['ts'] ? -1 : 1); });
    ksort($months);
    $data = array('today' => $today, 'months' => $months, 'events' => $events);
    return $data;
}

/* ---------------------------------------------------------------------------------------------
 * "Add to my calendar": a calendar file for one meeting, a whole month, or a chosen list. Members only.
 * ------------------------------------------------------------------------------------------- */
function aauw_cal_ics_url($args = array()) { return add_query_arg(array_merge(array('action' => 'aauw_cal_ics'), $args), admin_url('admin-post.php')); }
function aauw_cal_ics_escape($t) { return str_replace(array('\\', ';', ',', "\r\n", "\n", "\r"), array('\\\\', '\;', '\,', '\n', '\n', ''), wp_strip_all_tags((string) $t)); }
function aauw_cal_ics_fold($line) {
    $out = '';
    while (strlen($line) > 73) { $cut = 73; while ($cut > 60 && (ord($line[$cut]) & 0xC0) === 0x80) $cut--; $out .= substr($line, 0, $cut) . "\r\n "; $line = substr($line, $cut); }
    return $out . $line . "\r\n";
}
function aauw_cal_ics($events, $name) {
    $tz = wp_timezone(); $utc = new DateTimeZone('UTC'); $host = wp_parse_url(home_url(), PHP_URL_HOST);
    $lines = array('BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//AAUW Ann Arbor//Interest Group Calendar//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH', 'X-WR-CALNAME:' . aauw_cal_ics_escape($name));
    $seen = array();
    foreach ($events as $e) {
        $is_prog = $e['src'] === 'program';
        if ($is_prog) { if (isset($seen[$e['pid']])) continue; $seen[$e['pid']] = 1; }   // a program that runs several days is one entry
        $lines[] = 'BEGIN:VEVENT';
        $lines[] = 'UID:aauw-' . preg_replace('/[^a-z0-9\-]/', '', strtolower($is_prog ? 'program-' . $e['pid'] : $e['id'] . '-' . $e['key'] . '-' . $e['date'])) . '@' . $host;
        $lines[] = 'DTSTAMP:' . gmdate('Ymd\THis\Z');
        if ($is_prog && function_exists('aauw_program') && function_exists('aauw_program_times')) {
            $t = aauw_program_times(aauw_program($e['pid']));
            if ($t[2]) { $lines[] = 'DTSTART;VALUE=DATE:' . $t[0]->format('Ymd'); $lines[] = 'DTEND;VALUE=DATE:' . $t[1]->format('Ymd'); }
            else { $s = clone $t[0]; $x = clone $t[1]; $lines[] = 'DTSTART:' . $s->setTimezone($utc)->format('Ymd\THis\Z'); $lines[] = 'DTEND:' . $x->setTimezone($utc)->format('Ymd\THis\Z'); }
        } elseif ($e['time'] === '') {
            $s = date_create($e['date'] . ' 00:00:00', $tz); $x = clone $s; $x->modify('+1 day');
            $lines[] = 'DTSTART;VALUE=DATE:' . $s->format('Ymd'); $lines[] = 'DTEND;VALUE=DATE:' . $x->format('Ymd');
        } else {
            $s = date_create($e['date'] . ' ' . $e['time'] . ':00', $tz);
            if ($e['end'] !== '') $x = date_create($e['date'] . ' ' . $e['end'] . ':00', $tz); else { $x = clone $s; $x->modify('+2 hours'); }   // the newsletter gives no ending time; two hours is assumed
            $lines[] = 'DTSTART:' . $s->setTimezone($utc)->format('Ymd\THis\Z'); $lines[] = 'DTEND:' . $x->setTimezone($utc)->format('Ymd\THis\Z');
        }
        $where = $e['mode'] === 'zoom' ? 'Zoom' : trim($e['place'] . ($e['address'] !== '' ? ($e['place'] !== '' ? ', ' : '') . $e['address'] : ''));
        if ($e['mode'] === 'person' && $e['address'] !== '' && $e['city'] === '') $where .= ', Ann Arbor, MI';
        elseif ($e['mode'] === 'person' && $e['city'] !== '') $where .= ', MI';
        $d = array();
        if ($e['what'] !== '') $d[] = ($is_prog ? '' : 'What: ') . $e['what'];
        if ($is_prog && $e['when_note'] !== '') $d[] = $e['when_note'];
        if (!$is_prog && $e['when_note'] !== '') $d[] = 'Note: ' . $e['when_note'];
        if ($e['mode'] === 'zoom') $d[] = 'This meeting is on Zoom. Ask the contact below for the link.';
        foreach ($e['contacts'] as $c) $d[] = ($e['rsvp_label'] !== '' ? $e['rsvp_label'] : 'Contact') . ($c['role'] !== '' ? ' (' . $c['role'] . ')' : '') . ': ' . trim($c['name'] . ' ' . $c['email'] . ' ' . $c['phone']);
        if ($e['rsvp_note'] !== '') $d[] = 'RSVP: ' . $e['rsvp_note'];
        foreach ($e['extras'] as $x2) $d[] = $x2[0] . ': ' . $x2[1];
        if ($is_prog && !empty($e['url'])) $d[] = $e['url'];
        $d[] = $is_prog ? 'AAUW Ann Arbor branch program.' : 'From the AAUW Ann Arbor interest group calendar. Times can change; check the latest Connections.';
        $lines[] = 'SUMMARY:' . aauw_cal_ics_escape(($is_prog ? 'AAUW: ' : 'AAUW ') . $e['title']);
        if ($where !== '') $lines[] = 'LOCATION:' . aauw_cal_ics_escape($where);
        $lines[] = 'DESCRIPTION:' . aauw_cal_ics_escape(implode("\n", $d));
        if ($is_prog && !empty($e['url'])) $lines[] = 'URL:' . esc_url_raw($e['url']);
        $lines[] = 'END:VEVENT';
    }
    $lines[] = 'END:VCALENDAR';
    $out = ''; foreach ($lines as $l) $out .= aauw_cal_ics_fold($l);
    return $out;
}
add_action('admin_post_nopriv_aauw_cal_ics', 'aauw_cal_ics_download');
add_action('admin_post_aauw_cal_ics', 'aauw_cal_ics_download');
function aauw_cal_ics_download() {
    if (!function_exists('aauw_member_ok') || !aauw_member_ok()) { wp_safe_redirect(home_url('/members/')); exit; }
    $data = aauw_cal_data();
    $ym = isset($_GET['ym']) ? sanitize_text_field(wp_unslash($_GET['ym'])) : '';
    $ids = array();
    if (isset($_GET['ev'])) $ids[] = sanitize_text_field(wp_unslash($_GET['ev']));
    if (isset($_GET['ids'])) foreach (explode(',', sanitize_text_field(wp_unslash($_GET['ids']))) as $x) if ($x !== '') $ids[] = $x;
    $ids = array_slice(array_values(array_filter($ids, function ($x) { return preg_match('/^[a-z0-9\-]{2,40}$/', $x) === 1; })), 0, 200);
    $pick = array();
    foreach ($data['events'] as $e) {
        if ($ids) { if (in_array($e['id'], $ids, true)) $pick[] = $e; }
        elseif (aauw_cal_valid_ym($ym) && substr($e['date'], 0, 7) === $ym) $pick[] = $e;
    }
    if (!$pick) wp_die('There is nothing on the calendar to add for that choice.', 'Nothing to add', array('response' => 404, 'back_link' => true));
    if (count($pick) === 1) { $name = $pick[0]['title']; $file = 'aauw-' . aauw_cal_slug($pick[0]['key'] === 'branch-programs' ? 'program' : $pick[0]['key']) . '-' . $pick[0]['date'] . '.ics'; }
    else { $m = substr($pick[0]['date'], 0, 7); $name = 'AAUW Ann Arbor, ' . aauw_cal_ym_label($m); $file = 'aauw-calendar-' . $m . '.ics'; }
    nocache_headers();
    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $file . '"');
    header('X-Robots-Tag: noindex, nofollow');
    echo aauw_cal_ics($pick, $name);
    exit;
}

/* ---------------------------------------------------------------------------------------------
 * The members' page (called by the theme inside the Members area)
 * ------------------------------------------------------------------------------------------- */
add_action('wp_enqueue_scripts', function () {
    if (!function_exists('aauw_is_members_page') || !aauw_is_members_page() || get_post_field('post_name', get_queried_object_id()) !== 'interest-group-calendar') return;
    if (!function_exists('aauw_member_ok') || !aauw_member_ok()) return;   // the sign-in screen needs none of this
    $ver = function ($rel) { $f = get_theme_file_path($rel); return file_exists($f) ? substr(md5_file($f), 0, 8) : '1'; };
    wp_enqueue_style('aauw-members-calendar', get_theme_file_uri('css/members-calendar.css'), array('aauw-members'), $ver('css/members-calendar.css'));
    wp_enqueue_script('aauw-members-calendar', get_theme_file_uri('js/members-calendar.js'), array(), $ver('js/members-calendar.js'), true);
}, 30);

function aauw_cal_icon($k) {
    $p = array(
        'prev' => '<path d="m15 5-7 7 7 7"/>', 'next' => '<path d="m9 5 7 7-7 7"/>',
        'month' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M9 14h.01M12 14h.01M15 14h.01M9 17h.01M12 17h.01"/>',
        'list' => '<path d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>',
        'filter' => '<path d="M4 6h16M7 12h10M10 18h4"/>',
        'star' => '<path d="m12 3.5 2.6 5.4 5.9.8-4.3 4.1 1 5.9L12 17l-5.2 2.700 1-5.900-4.300-4.100 5.900-.800z"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'print' => '<path d="M7 9V4h10v5M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v6H7z"/>',
        'add' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M12 13v5M9.5 15.500h5"/>',
    );
    return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . (isset($p[$k]) ? $p[$k] : '') . '</svg>';
}

/** Draws the calendar. Prints nothing at all unless the visitor is a signed-in member. */
function aauw_cal_render($args = array()) {
    if (!function_exists('aauw_member_ok') || !aauw_member_ok()) return;
    $home = isset($args['home']) ? $args['home'] : home_url('/members/');
    $editor = !empty($args['editor']) && empty($_GET['as_visitor']) && current_user_can('edit_pages');
    $data = aauw_cal_data(); $cats = aauw_cal_categories();

    /* The matching Connections issue for each month, so members can open the printed calendar too. */
    $issues = array();
    if (function_exists('aauw_docs')) foreach (aauw_docs('connections') as $d) { $ym = substr((string) $d['date'], 0, 7); if ($d['file'] && !isset($issues[$ym])) $issues[$ym] = array('read' => $d['read'], 'dl' => $d['download'], 'title' => $d['title'], 'ext' => $d['ext']); }
    $months = array();
    foreach ($data['months'] as $ym => $m) {
        $months[$ym] = array('label' => $m['label'], 'posted' => $m['posted'], 'updated' => $m['updated'], 'nodate' => $m['nodate'], 'issue' => isset($issues[$ym]) ? $issues[$ym] : null);
        if ($editor) $months[$ym]['edit'] = $m['id'] ? get_edit_post_link($m['id'], 'raw') : admin_url('post-new.php?post_type=' . AAUW_CAL_TYPE . '&aauw_cal_ym=' . $ym);
    }
    $payload = array(
        'today' => $data['today'], 'tz' => wp_timezone_string(), 'months' => $months, 'events' => $data['events'], 'cats' => $cats,
        'ics' => aauw_cal_ics_url(), 'page' => aauw_cal_page_url(), 'editor' => $editor, 'phone' => function_exists('aauw_opt') ? (string) aauw_opt('phone') : '',
    );

    echo '<section class="mcal" id="mcal" data-view="month" aria-label="Interest group calendar"><div class="mcal__sky" aria-hidden="true"></div><div class="wrap">';

    /* Heading and "Next up" */
    echo '<header class="mcal-top"><div class="mcal-top__text"><div class="mcrumbs"><a href="' . esc_url($home) . '">Members library</a><span aria-hidden="true">›</span><span>Interest group calendar</span></div>';
    echo '<span class="meyebrow">Interest groups and branch programs</span><h1>What\'s on, <em>day by day.</em></h1>';
    echo '<p>Every interest group meeting and branch program on one calendar. Choose a day to see what is planned, where to go, and who to tell that you are coming.</p></div>';
    echo '<aside class="mcal-next" id="mcal-next" aria-labelledby="mcal-next-k" hidden><span class="mcal-next__k" id="mcal-next-k">Next up</span><div id="mcal-next-body"></div></aside></header>';

    /* Month bar */
    echo '<div class="mcal-bar"><div class="mcal-nav"><button type="button" class="mcal-ib" id="mcal-prev" aria-label="Previous month">' . aauw_cal_icon('prev') . '</button>';
    echo '<h2 class="mcal-month" id="mcal-month" aria-live="polite"></h2>';
    echo '<button type="button" class="mcal-ib" id="mcal-nextm" aria-label="Next month">' . aauw_cal_icon('next') . '</button>';
    echo '<button type="button" class="mcal-pill" id="mcal-today">Today</button></div>';
    echo '<div class="mcal-views" role="group" aria-label="Choose how to see the calendar"><button type="button" data-view="month" aria-pressed="true">' . aauw_cal_icon('month') . ' Month</button><button type="button" data-view="list" aria-pressed="false">' . aauw_cal_icon('list') . ' List</button></div></div>';
    echo '<div class="mcal-progress" id="mcal-progress" aria-hidden="true"><i></i></div>';

    /* Search and filters */
    echo '<div class="mcal-filters" id="mcal-filters"><button type="button" class="mcal-filters__toggle" id="mcal-ftoggle" aria-expanded="false" aria-controls="mcal-fbody">' . aauw_cal_icon('filter') . ' <span>Search and filter</span></button>';
    echo '<div class="mcal-filters__body" id="mcal-fbody"><div class="mcal-frow">';
    echo '<div class="mcal-search">' . aauw_cal_icon('search') . '<label class="sr-only" for="mcal-q">Search the calendar</label><input id="mcal-q" type="search" placeholder="Search a group, host, or place" autocomplete="off"></div>';
    echo '<div class="mcal-select"><label class="sr-only" for="mcal-group">Show one group</label><select id="mcal-group"><option value="">All groups</option></select></div>';
    echo '<button type="button" class="mcal-chip-btn mcal-mine" id="mcal-mine" aria-pressed="false">' . aauw_cal_icon('star') . ' My groups</button></div>';
    echo '<div class="mcal-frow"><span class="mcal-flabel" id="mcal-l-mode">Show</span><div class="mcal-chips" role="group" aria-labelledby="mcal-l-mode">';
    foreach (array('all' => 'Everything', 'person' => 'In person', 'zoom' => 'On Zoom', 'program' => 'Branch programs') as $k => $v) echo '<button type="button" class="mcal-chip-btn" data-mode="' . esc_attr($k) . '" aria-pressed="' . ($k === 'all' ? 'true' : 'false') . '">' . esc_html($v) . '</button>';
    echo '</div></div><div class="mcal-frow"><span class="mcal-flabel" id="mcal-l-cat">Topics</span><div class="mcal-chips mcal-legend" role="group" aria-labelledby="mcal-l-cat">';
    foreach ($cats as $k => $v) if ($k !== 'program') echo '<button type="button" class="mcal-chip-btn c-' . esc_attr($k) . '" data-cat="' . esc_attr($k) . '" aria-pressed="false"><i aria-hidden="true"></i>' . esc_html($v) . '</button>';
    echo '</div></div></div>';
    echo '<div class="mcal-statusrow"><p class="mcal-status" id="mcal-status" role="status" aria-live="polite"></p><button type="button" class="mcal-clear" id="mcal-clear" hidden>Clear search and filters</button></div></div>';

    /* The month, the list, and the groups with no date */
    echo '<div class="mcal-stage" id="mcal-stage"><div class="mcal-grid" id="mcal-grid"></div><div class="mcal-list" id="mcal-list"></div></div>';
    echo '<div class="mcal-nodate" id="mcal-nodate"></div><div class="mcal-actions" id="mcal-actions"></div>';

    /* Shown only until the page's script starts (or if it cannot run): this month as a plain list. */
    $cur = substr($data['today'], 0, 7);
    echo '<div class="mcal-static" id="mcal-static"><h2>' . esc_html(aauw_cal_ym_label($cur)) . '</h2>';
    $any = false;
    foreach ($data['events'] as $e) {
        if (substr($e['date'], 0, 7) !== $cur) continue; $any = true;
        $where = $e['mode'] === 'zoom' ? 'Zoom' : trim($e['place'] . ($e['address'] !== '' ? ($e['place'] !== '' ? ', ' : '') . $e['address'] : ''));
        $who = array(); foreach ($e['contacts'] as $c) $who[] = trim($c['name'] . ' ' . $c['email'] . ' ' . $c['phone']);
        echo '<p><strong>' . esc_html(aauw_cal_date_label($e['date']) . ($e['time'] !== '' ? ', ' . aauw_cal_time_label($e['time']) : '')) . '</strong><br>' . esc_html($e['title']) . ($e['what'] !== '' ? ': ' . esc_html($e['what']) : '') . ($where !== '' ? '<br>Where: ' . esc_html($where) : '') . ($who ? '<br>RSVP: ' . esc_html(implode('; ', $who)) : '') . '</p>';
    }
    if (!$any) echo '<p>The calendar for this month has not been added yet. It is printed in each issue of Connections.</p>';
    echo '</div>';

    if ($editor) echo '<p class="mcal-editor"><strong>For editors:</strong> <a id="mcal-edit" href="' . esc_url(admin_url('edit.php?post_type=' . AAUW_CAL_TYPE)) . '">Edit this month\'s calendar text</a> <a href="' . esc_url(admin_url('post-new.php?post_type=' . AAUW_CAL_TYPE)) . '">Add a month</a> <span>Members do not see this line.</span></p>';
    echo '</div>';

    /* The details panel */
    echo '<div class="mcal-shade" id="mcal-shade" hidden></div><div class="mcal-drawer" id="mcal-drawer" role="dialog" aria-modal="true" aria-labelledby="mcal-drawer-h" hidden><div class="mcal-drawer__bar"><div><span class="mcal-drawer__k" id="mcal-drawer-k"></span><h2 id="mcal-drawer-h" tabindex="-1"></h2></div><button type="button" class="mcal-drawer__close" id="mcal-drawer-close">' . aauw_cal_icon('close') . ' <span>Close</span></button></div><div class="mcal-drawer__body" id="mcal-drawer-body"></div><div class="mcal-drawer__foot"><button type="button" class="mcal-pill" id="mcal-day-prev">' . aauw_cal_icon('prev') . ' <span>Earlier</span></button><button type="button" class="mcal-pill" id="mcal-day-next"><span>Later</span> ' . aauw_cal_icon('next') . '</button></div></div>';
    echo '<div class="mcal-print" id="mcal-print"></div>';
    echo '<script type="application/json" id="mcal-data">' . wp_json_encode($payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    echo '</section>';
}

/* ---------------------------------------------------------------------------------------------
 * Dashboard: adding a month
 * ------------------------------------------------------------------------------------------- */
function aauw_cal_admin_screen() { $s = function_exists('get_current_screen') ? get_current_screen() : null; return $s && $s->post_type === AAUW_CAL_TYPE ? $s : null; }

/** What the website understood, as a table for the edit screen. */
function aauw_cal_preview_html($p, $ym) {
    $h = '';
    $n_ev = count($p['events']); $n_no = count($p['nodate']); $n_fl = count($p['flags']); $label = aauw_cal_ym_label($ym);
    if (!$n_ev && !$n_no && !$n_fl && !$p['unused']) return '<p class="aauw-calp__empty">Nothing to show yet. Paste the calendar text into the box above and this preview fills in by itself.</p>';
    $h .= '<div class="aauw-calp__sum"><span><b>' . $n_ev . '</b> ' . ($n_ev === 1 ? 'meeting' : 'meetings') . ' on the ' . esc_html($label) . ' calendar</span><span><b>' . $n_no . '</b> ' . ($n_no === 1 ? 'group' : 'groups') . ' with no date this month</span>'
        . ($n_fl ? '<span class="is-warn"><b>' . $n_fl . '</b> ' . ($n_fl === 1 ? 'thing' : 'things') . ' to check</span>' : '<span class="is-ok"><b>&#10003;</b> Nothing to check</span>') . '</div>';
    if ($n_fl) {
        $h .= '<div class="aauw-calp__flags"><h4>Please check</h4><ul>';
        foreach ($p['flags'] as $f) $h .= '<li>' . ($f['group'] !== '' ? '<strong>' . esc_html($f['group']) . ':</strong> ' : '') . esc_html($f['msg']) . '</li>';
        $h .= '</ul><p>To fix something, correct the text in the box above. The preview updates by itself. You can still publish with things left to check.</p></div>';
    }
    if ($n_ev) {
        $h .= '<h4>On the calendar</h4><div class="aauw-calp__scroll"><table class="widefat striped aauw-calp__table"><thead><tr><th>Date</th><th>Time</th><th>Group</th><th>Where</th><th>RSVP</th><th>What</th></tr></thead><tbody>';
        foreach ($p['events'] as $e) {
            $where = $e['mode'] === 'zoom' ? '<span class="aauw-calp__zoom">Zoom</span>' : esc_html(trim($e['place'] . ($e['address'] !== '' ? ($e['place'] !== '' ? ', ' : '') . $e['address'] : '')));
            if ($where === '') $where = '<span class="aauw-calp__miss">not given</span>';
            $who = array(); foreach ($e['contacts'] as $c) $who[] = esc_html(trim(($c['role'] !== '' ? $c['role'] . ': ' : '') . $c['name'])) . ($c['email'] !== '' ? '<br><small>' . esc_html($c['email']) . '</small>' : '') . ($c['phone'] !== '' ? '<br><small>' . esc_html($c['phone']) . '</small>' : '');
            if ($e['rsvp_note'] !== '') $who[] = esc_html($e['rsvp_note']);
            $h .= '<tr><td><strong>' . esc_html(aauw_cal_date_label($e['date'], false)) . '</strong></td><td>' . ($e['time'] !== '' ? esc_html(aauw_cal_time_label($e['time']) . ($e['end'] !== '' ? ' to ' . aauw_cal_time_label($e['end']) : '')) : '<span class="aauw-calp__miss">no time</span>') . ($e['when_note'] !== '' ? '<br><small>' . esc_html($e['when_note']) . '</small>' : '') . '</td><td>' . esc_html($e['title']) . ($e['gnote'] !== '' ? '<br><small>' . esc_html($e['gnote']) . '</small>' : '') . '</td><td>' . $where . '</td><td>' . ($who ? implode('<br>', $who) : '<span class="aauw-calp__miss">none</span>') . '</td><td>' . esc_html($e['what']) . '</td></tr>';
        }
        $h .= '</tbody></table></div>';
    }
    if ($n_no) {
        $h .= '<h4>No date this month</h4><p class="description">These groups are listed under the calendar, in "Also this month".</p><ul class="aauw-calp__nodate">';
        foreach ($p['nodate'] as $x) {
            $bits = array_filter(array($x['status'], $x['note'], $x['what'], $x['when_raw'] !== '' ? 'When: ' . $x['when_raw'] : ''));
            foreach ($x['extras'] as $ex) $bits[] = $ex[0] . ': ' . $ex[1];
            $who = array(); foreach ($x['contacts'] as $c) $who[] = trim(($c['role'] !== '' ? $c['role'] . ': ' : '') . $c['name']);
            $h .= '<li><strong>' . esc_html($x['title']) . '</strong>' . ($bits ? ' &mdash; ' . esc_html(implode(' · ', $bits)) : '') . ($who ? ' <small>(' . esc_html(implode(', ', array_filter($who))) . ')</small>' : '') . '</li>';
        }
        $h .= '</ul>';
    }
    if ($p['unused']) {
        $h .= '<h4>Lines the website did not use</h4><p class="description">Usually headings or notes that are not part of the calendar. If a group is in this list, put its name on a line of its own.</p><ul class="aauw-calp__unused">';
        foreach (array_slice($p['unused'], 0, 30) as $u) $h .= '<li>' . esc_html($u) . '</li>';
        $h .= '</ul>';
    }
    return $h;
}

add_action('add_meta_boxes_' . AAUW_CAL_TYPE, function () {
    add_meta_box('aauw_cal_box', 'Calendar month', 'aauw_cal_box', AAUW_CAL_TYPE, 'normal', 'high');
});
function aauw_cal_box($post) {
    wp_nonce_field('aauw_cal_save', 'aauw_cal_nonce');
    $ym = (string) get_post_meta($post->ID, '_aauw_cal_ym', true); $text = (string) get_post_meta($post->ID, '_aauw_cal_text', true);
    if (!aauw_cal_valid_ym($ym)) {
        // A new month: suggest the month after the newest one already added, or this month if there are none.
        $ym = isset($_GET['aauw_cal_ym']) && aauw_cal_valid_ym(sanitize_text_field(wp_unslash($_GET['aauw_cal_ym']))) ? sanitize_text_field(wp_unslash($_GET['aauw_cal_ym'])) : '';
        if ($ym === '') { $have = array_keys(aauw_cal_records()); $cur = current_time('Y-m'); if ($have && max($have) >= $cur) { $t = gmmktime(12, 0, 0, (int) substr(max($have), 5, 2) + 1, 1, (int) substr(max($have), 0, 4)); $ym = gmdate('Y-m', $t); } else $ym = $cur; }
    }
    $y = (int) substr($ym, 0, 4); $m = (int) substr($ym, 5, 2); $ynow = (int) current_time('Y');
    echo '<div class="aauw-cal-edit"><ol class="aauw-cal-steps"><li><strong>Choose the month.</strong></li><li><strong>Paste the calendar text</strong> from the newsletter into the big box.</li><li><strong>Look at the preview</strong> underneath. It shows what members will see.</li><li><strong>Click Publish</strong> (or Update) on the right.</li></ol>';
    echo '<p class="aauw-cal-row"><label for="aauw_cal_month"><strong>Month</strong></label> <select id="aauw_cal_month" name="aauw_cal_month">';
    foreach (aauw_cal_month_names() as $i => $nm) echo '<option value="' . $i . '"' . selected($m, $i, false) . '>' . esc_html($nm) . '</option>';
    echo '</select> <label for="aauw_cal_year" class="screen-reader-text">Year</label><select id="aauw_cal_year" name="aauw_cal_year">';
    for ($yy = min($y, $ynow - 1); $yy <= max($y, $ynow + 2); $yy++) echo '<option value="' . $yy . '"' . selected($y, $yy, false) . '>' . $yy . '</option>';
    echo '</select></p>';
    echo '<p><label for="aauw_cal_text"><strong>Calendar text</strong></label><br><span class="description">In the newsletter, select everything from the first group name to the last RSVP line, copy it, then click in this box and paste. Each group needs its name on a line of its own, then lines beginning with <code>What:</code> <code>When:</code> <code>Where:</code> <code>RSVP:</code>. A group that meets twice has two sets of When, Where and RSVP lines.</span></p>';
    echo '<textarea id="aauw_cal_text" name="aauw_cal_text" rows="18" class="large-text" spellcheck="false" placeholder="Afternoon Bridge&#10;When: Monday, November 9 at 1p&#10;Where: Ingrid Sheldon\'s, 1416 Folkstone Ct.&#10;RSVP: Ingrid ingrid@example.com 734.555.0100&#10;&#10;Golf with Friends See you in April!">' . esc_textarea($text) . '</textarea>';
    echo '<div class="aauw-calp" id="aauw-calp"><div class="aauw-calp__head"><h3>Preview: what the website understood</h3><span id="aauw-calp-state" aria-live="polite"></span></div><div id="aauw-calp-body">' . aauw_cal_preview_html(aauw_cal_parse($text, $ym), $ym) . '</div></div>';
    echo '<p class="description">Private: this text is shown only to signed-in members, on the Members page <em>Interest group calendar</em>. Branch programs are added to the calendar by themselves from the Programs list.</p></div>';
    ?>
<style>
.aauw-cal-edit{font-size:14px}.aauw-cal-steps{margin:.2em 0 1.2em 1.4em;display:grid;gap:.15em}.aauw-cal-row select{font-size:15px;min-height:36px}
#aauw_cal_text{font-family:Menlo,Consolas,monospace;font-size:13.5px;line-height:1.55;background:#fbfbfc}
.aauw-calp{margin:1.4em 0 1em;border:1px solid #c3c4c7;border-radius:8px;background:#fff;overflow:hidden}
.aauw-calp__head{display:flex;justify-content:space-between;align-items:center;gap:1em;padding:.7em 1em;background:#0B2346;color:#fff}.aauw-calp__head h3{margin:0;color:#fff;font-size:15px}#aauw-calp-state{font-size:13px;color:#F2B134}
#aauw-calp-body{padding:1em}#aauw-calp-body h4{margin:1.3em 0 .5em;font-size:14px}#aauw-calp-body.is-busy{opacity:.55}
.aauw-calp__sum{display:flex;flex-wrap:wrap;gap:.6em}.aauw-calp__sum span{background:#f0f3f8;border:1px solid #d8dde5;border-radius:999px;padding:.35em .9em}.aauw-calp__sum b{font-size:15px}
.aauw-calp__sum .is-warn{background:#fff6dd;border-color:#e2b93b}.aauw-calp__sum .is-ok{background:#e9f6ec;border-color:#8cc79a}
.aauw-calp__flags{margin-top:1em;background:#fff6dd;border-left:4px solid #dba617;padding:.2em 1em .6em;border-radius:0 6px 6px 0}.aauw-calp__flags ul{list-style:disc;margin:.3em 0 .6em 1.3em}.aauw-calp__flags li{margin:.3em 0}
.aauw-calp__scroll{overflow-x:auto}.aauw-calp__table td,.aauw-calp__table th{font-size:14px;line-height:1.45;vertical-align:top}.aauw-calp__table small{color:#50575e;font-size:13px}.aauw-calp__table td:first-child{white-space:nowrap}.aauw-calp__table td:nth-child(2){min-width:5.5em}
#minor-publishing #visibility{display:none}.aauw-cal-private{color:#1d2327}
.aauw-calp__miss{color:#b32d2e;font-style:italic}.aauw-calp__zoom{background:#e6f0fa;color:#1B528A;border-radius:4px;padding:.1em .45em;font-weight:600}
.aauw-calp__nodate,.aauw-calp__unused{margin:.3em 0 0 1.3em;list-style:disc}.aauw-calp__unused li{color:#50575e}.aauw-calp__empty{color:#50575e;margin:0}
</style>
<script>
(function () {
  var t = document.getElementById('aauw_cal_text'), mo = document.getElementById('aauw_cal_month'), yr = document.getElementById('aauw_cal_year');
  var body = document.getElementById('aauw-calp-body'), state = document.getElementById('aauw-calp-state'), timer = null, seq = 0;
  if (!t || !body) return;
  function run() {
    var mine = ++seq, x = new XMLHttpRequest(), f = new FormData();
    f.append('action', 'aauw_cal_preview'); f.append('_ajax_nonce', <?php echo wp_json_encode(wp_create_nonce('aauw_cal_preview')); ?>);
    f.append('text', t.value); f.append('month', mo.value); f.append('year', yr.value);
    state.textContent = 'Reading the text…'; body.className = 'is-busy';
    x.open('POST', <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>);
    x.onload = function () { if (mine !== seq) return; body.className = ''; if (x.status === 200 && x.responseText.indexOf('<') === 0) { body.innerHTML = x.responseText; state.textContent = 'Up to date'; } else state.textContent = 'The preview could not be updated. Save the month to see it.'; };
    x.onerror = function () { if (mine !== seq) return; body.className = ''; state.textContent = 'The preview could not be updated. Save the month to see it.'; };
    x.send(f);
  }
  function soon() { clearTimeout(timer); state.textContent = 'Reading the text…'; timer = setTimeout(run, 700); }
  t.addEventListener('input', soon); mo.addEventListener('change', soon); yr.addEventListener('change', soon);
})();
</script>
    <?php
}
add_action('wp_ajax_aauw_cal_preview', function () {
    check_ajax_referer('aauw_cal_preview');
    if (!current_user_can('edit_pages')) wp_die('Not allowed.', '', array('response' => 403));
    $ym = sprintf('%04d-%02d', isset($_POST['year']) ? (int) $_POST['year'] : 0, isset($_POST['month']) ? (int) $_POST['month'] : 0);
    $text = isset($_POST['text']) ? sanitize_textarea_field(wp_unslash($_POST['text'])) : '';
    nocache_headers(); header('Content-Type: text/html; charset=utf-8');
    echo aauw_cal_valid_ym($ym) ? aauw_cal_preview_html(aauw_cal_parse($text, $ym), $ym) : '<p class="aauw-calp__empty">Choose a month first.</p>';
    wp_die();
});
/* The record is named after its month ("November 2026"); editors never type a title. */
add_filter('wp_insert_post_data', function ($data, $postarr) {
    if ($data['post_type'] !== AAUW_CAL_TYPE || !isset($_POST['aauw_cal_nonce'], $_POST['aauw_cal_month'], $_POST['aauw_cal_year'])) return $data;
    $ym = sprintf('%04d-%02d', (int) $_POST['aauw_cal_year'], (int) $_POST['aauw_cal_month']);
    if (aauw_cal_valid_ym($ym)) { $data['post_title'] = aauw_cal_ym_label($ym); if (in_array($data['post_status'], array('publish', 'draft', 'pending', 'private', 'future'), true)) $data['post_name'] = 'calendar-' . $ym; }
    return $data;
}, 10, 2);
add_action('save_post_' . AAUW_CAL_TYPE, function ($id) {
    if (!isset($_POST['aauw_cal_nonce']) || !wp_verify_nonce($_POST['aauw_cal_nonce'], 'aauw_cal_save') || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($id) || !current_user_can('edit_page', $id)) return;
    $ym = sprintf('%04d-%02d', isset($_POST['aauw_cal_year']) ? (int) $_POST['aauw_cal_year'] : 0, isset($_POST['aauw_cal_month']) ? (int) $_POST['aauw_cal_month'] : 0);
    if (!aauw_cal_valid_ym($ym)) $ym = current_time('Y-m');
    $text = isset($_POST['aauw_cal_text']) ? sanitize_textarea_field(wp_unslash($_POST['aauw_cal_text'])) : '';
    update_post_meta($id, '_aauw_cal_ym', $ym);
    update_post_meta($id, '_aauw_cal_text', wp_slash($text));
    $p = aauw_cal_parse($text, $ym);
    update_post_meta($id, '_aauw_cal_cache', wp_slash(array('h' => md5(AAUW_CAL_PARSER . '|' . $ym . '|' . $text), 'p' => $p)));
    update_post_meta($id, '_aauw_cal_counts', array('events' => count($p['events']), 'nodate' => count($p['nodate']), 'flags' => count($p['flags'])));
    if (get_post_status($id) === 'publish') {
        foreach (get_posts(array('post_type' => AAUW_CAL_TYPE, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'exclude' => array($id), 'meta_key' => '_aauw_cal_ym', 'meta_value' => $ym)) as $other) {
            set_transient('aauw_cal_dup_' . get_current_user_id(), array($ym, $other), 120); break;
        }
    }
});
add_action('admin_notices', function () {
    $s = aauw_cal_admin_screen(); if (!$s) return;
    $dup = get_transient('aauw_cal_dup_' . get_current_user_id());
    if (is_array($dup)) { delete_transient('aauw_cal_dup_' . get_current_user_id()); echo '<div class="notice notice-warning"><p><strong>There are now two calendars for ' . esc_html(aauw_cal_ym_label($dup[0])) . '.</strong> Members see the one saved most recently. Please <a href="' . esc_url(get_edit_post_link($dup[1], 'raw')) . '">open the other one</a> and move it to the Trash, or change its month.</p></div>'; }
    if ($s->base === 'edit') echo '<div class="notice notice-info"><p><strong>Interest group calendar.</strong> One entry per month. To add a month, click <strong>Add a calendar month</strong>, choose the month, paste the calendar text from the newsletter, look over the preview, and click <strong>Publish</strong>. Members see it at once on the <a href="' . esc_url(aauw_cal_page_url()) . '">Interest group calendar</a> page. Branch programs appear on the calendar by themselves.</p></div>';
});
/* The Publish box says "Visibility: Public" for every kind of record, which is the wrong idea here: say who really sees it. */
add_action('post_submitbox_misc_actions', function ($post) {
    if ($post->post_type === AAUW_CAL_TYPE) echo '<div class="misc-pub-section aauw-cal-private"><span class="dashicons dashicons-lock" style="color:#8c8f94;margin-right:4px"></span>Seen by: <strong>signed-in members only</strong></div>';
});
add_filter('post_updated_messages', function ($msgs) {
    $link = ' <a href="' . esc_url(aauw_cal_page_url()) . '">See the calendar on the website</a>';
    $msgs[AAUW_CAL_TYPE] = array(0 => '', 1 => 'Calendar month updated.' . $link, 2 => '', 3 => '', 4 => 'Calendar month updated.', 5 => 'Calendar month restored from an earlier version.', 6 => 'Calendar month published. Members can see it now.' . $link, 7 => 'Calendar month saved.', 8 => 'Calendar month submitted.', 9 => 'Calendar month scheduled.', 10 => 'Draft saved. Members cannot see it until you click Publish.');
    return $msgs;
});
add_filter('manage_' . AAUW_CAL_TYPE . '_posts_columns', function ($cols) { return array('cb' => $cols['cb'], 'title' => 'Month', 'aauw_cal_n' => 'Meetings', 'aauw_cal_no' => 'Groups with no date', 'aauw_cal_fl' => 'To check', 'date' => 'Saved'); });
add_action('manage_' . AAUW_CAL_TYPE . '_posts_custom_column', function ($col, $id) {
    $c = get_post_meta($id, '_aauw_cal_counts', true); if (!is_array($c)) $c = array('events' => 0, 'nodate' => 0, 'flags' => 0);
    if ($col === 'aauw_cal_n') echo (int) $c['events'];
    if ($col === 'aauw_cal_no') echo (int) $c['nodate'];
    if ($col === 'aauw_cal_fl') echo (int) $c['flags'] ? '<span style="color:#996800;font-weight:600">' . (int) $c['flags'] . ' to check</span>' : '<span style="color:#1e7b34">All clear</span>';
}, 10, 2);
add_filter('manage_edit-' . AAUW_CAL_TYPE . '_sortable_columns', function ($c) { $c['title'] = 'aauw_cal_ym'; return $c; });
add_action('pre_get_posts', function ($q) {
    if (!is_admin() || !$q->is_main_query() || $q->get('post_type') !== AAUW_CAL_TYPE) return;
    if (!$q->get('orderby') || $q->get('orderby') === 'aauw_cal_ym') { $q->set('meta_key', '_aauw_cal_ym'); $q->set('orderby', 'meta_value'); if (!$q->get('order')) $q->set('order', 'DESC'); }
});
add_filter('post_row_actions', function ($actions, $post) {
    if ($post->post_type !== AAUW_CAL_TYPE) return $actions;
    unset($actions['inline hide-if-no-js'], $actions['view']);
    $ym = (string) get_post_meta($post->ID, '_aauw_cal_ym', true);
    if ($post->post_status === 'publish' && aauw_cal_valid_ym($ym)) $actions['aauw_see'] = '<a href="' . esc_url(aauw_cal_page_url($ym)) . '">See on the website</a>';
    return $actions;
}, 10, 2);
