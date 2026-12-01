<?php
if (!defined('ABSPATH')) exit;

/**
 * The look of every email the website sends about a form: one branded layout, built from tables and
 * inline styles so it holds together in Gmail, Yahoo, Comcast, AOL, Outlook, and on a phone.
 */
function aauw_email_colors() {
    return array('navy' => '#0B2346', 'navy2' => '#14335F', 'red' => '#C23A09', 'salmon' => '#F0A07E', 'ink' => '#161B26', 'body' => '#2B3340', 'muted' => '#5C6370', 'line' => '#DDE2EA', 'mist' => '#F2F4F8', 'page' => '#E9EDF2', 'green' => '#1E7B34', 'greenbg' => '#EAF6EC');
}
function aauw_email_font($serif = false) { return $serif ? "Georgia,'Times New Roman',serif" : "Arial,Helvetica,sans-serif"; }

/** A solid button that works without images. */
function aauw_email_button($label, $url, $primary = true) {
    $c = aauw_email_colors();
    $bg = $primary ? $c['red'] : '#FFFFFF'; $fg = $primary ? '#FFFFFF' : $c['navy']; $bd = $primary ? $c['red'] : $c['navy'];
    return '<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="display:inline-table;margin:0 8px 8px 0"><tr><td bgcolor="' . $bg . '" style="border-radius:6px;border:2px solid ' . $bd . '"><a href="' . esc_url($url) . '" style="display:inline-block;padding:11px 20px;font-family:' . aauw_email_font() . ';font-size:15px;font-weight:bold;color:' . $fg . ';text-decoration:none;border-radius:6px">' . esc_html($label) . '</a></td></tr></table>';
}
/** Small caps heading with a short red rule, used above each group of answers. */
function aauw_email_heading($text) {
    $c = aauw_email_colors();
    return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:30px 0 6px"><tr><td style="font-family:' . aauw_email_font() . ';font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:bold;color:' . $c['red'] . ';padding-bottom:8px;border-bottom:2px solid ' . $c['navy'] . '">' . esc_html($text) . '</td></tr></table>';
}
/** Label and answer rows. $rows = array(array(label, html)), the html already escaped. */
function aauw_email_rows($rows) {
    $c = aauw_email_colors();
    $h = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">';
    foreach ($rows as $r) {
        $h .= '<tr><td class="aauw-l" width="38%" valign="top" style="padding:11px 14px 11px 0;border-bottom:1px solid ' . $c['line'] . ';font-family:' . aauw_email_font() . ';font-size:13px;line-height:1.45;color:' . $c['muted'] . '">' . esc_html($r[0]) . '</td>'
            . '<td class="aauw-v" valign="top" style="padding:11px 0;border-bottom:1px solid ' . $c['line'] . ';font-family:' . aauw_email_font() . ';font-size:15px;line-height:1.5;color:' . $c['ink'] . ';word-break:break-word">' . $r[1] . '</td></tr>';
    }
    return $h . '</table>';
}
function aauw_email_blank() { $c = aauw_email_colors(); return '<span style="color:#9AA3B0">Not provided</span>'; }
/** Two or three "at a glance" facts in a row of tinted boxes. */
function aauw_email_glance($cards) {
    $c = aauw_email_colors(); $cards = array_values(array_filter($cards, function ($x) { return isset($x[1]) && $x[1] !== ''; }));
    if (!$cards) return '';
    $w = floor(100 / count($cards));
    $h = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0 0"><tr>';
    foreach ($cards as $i => $card) {
        $h .= '<td class="aauw-g" width="' . $w . '%" valign="top" style="padding:' . ($i ? '0 0 0 10px' : '0') . '"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td bgcolor="' . $c['mist'] . '" style="background:' . $c['mist'] . ';border-radius:8px;padding:14px 16px;border-left:4px solid ' . $c['red'] . '">'
            . '<div style="font-family:' . aauw_email_font() . ';font-size:11px;letter-spacing:1.5px;text-transform:uppercase;font-weight:bold;color:' . $c['muted'] . '">' . esc_html($card[0]) . '</div>'
            . '<div style="font-family:' . aauw_email_font(true) . ';font-size:19px;line-height:1.25;color:' . $c['navy'] . ';padding-top:4px">' . esc_html($card[1]) . '</div></td></tr></table></td>';
    }
    return $h . '</tr></table>';
}
/** A tinted note: green for a confirmation, grey-blue otherwise. */
function aauw_email_note($html, $kind = 'info') {
    $c = aauw_email_colors(); $bg = $kind === 'ok' ? $c['greenbg'] : $c['mist']; $bar = $kind === 'ok' ? $c['green'] : $c['navy'];
    return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0 0"><tr><td bgcolor="' . $bg . '" style="background:' . $bg . ';border-left:4px solid ' . $bar . ';border-radius:0 8px 8px 0;padding:14px 18px;font-family:' . aauw_email_font() . ';font-size:14px;line-height:1.55;color:' . $c['body'] . '">' . $html . '</td></tr></table>';
}

/**
 * The whole email.
 * $a: preheader, eyebrow, title, subtitle, meta (array of array(label, value)), body (html), footnote (html).
 */
function aauw_email_shell($a) {
    $c = aauw_email_colors();
    $a = array_merge(array('preheader' => '', 'eyebrow' => '', 'title' => '', 'subtitle' => '', 'meta' => array(), 'body' => '', 'footnote' => ''), $a);
    $logo = home_url('/img/logo-lockup-sm.png');
    $h = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><meta name="supported-color-schemes" content="light"><title>' . esc_html($a['title']) . '</title>'
       . '<style>@media only screen and (max-width:620px){.aauw-wrap{width:100%!important}.aauw-pad{padding-left:20px!important;padding-right:20px!important}.aauw-title{font-size:27px!important}.aauw-meta td{display:block!important;width:100%!important;padding:8px 0!important;border-left:0!important}.aauw-l{display:block!important;width:100%!important;border-bottom:0!important;padding:12px 0 2px!important}.aauw-v{display:block!important;width:100%!important;padding:0 0 12px!important}.aauw-g{display:block!important;width:100%!important;padding:0 0 8px!important}}a{color:' . $c['red'] . '}</style></head>'
       . '<body style="margin:0;padding:0;background:' . $c['page'] . ';-webkit-text-size-adjust:100%">';
    if ($a['preheader'] !== '') $h .= '<div style="display:none;max-height:0;overflow:hidden;opacity:0;font-size:1px;line-height:1px;color:' . $c['page'] . '">' . esc_html($a['preheader']) . '</div>';
    $h .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="' . $c['page'] . '" style="background:' . $c['page'] . '"><tr><td align="center" style="padding:28px 12px">'
        . '<table role="presentation" class="aauw-wrap" width="640" cellpadding="0" cellspacing="0" border="0" style="width:640px;max-width:640px;background:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid ' . $c['line'] . '">';
    // Brand strip
    $h .= '<tr><td class="aauw-pad" bgcolor="#FFFFFF" style="padding:18px 36px 14px;border-bottom:1px solid ' . $c['line'] . '"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>'
        . '<td valign="middle"><a href="' . esc_url(home_url('/')) . '" style="text-decoration:none"><img src="' . esc_url($logo) . '" width="132" alt="AAUW Ann Arbor Inc. (MI) Branch" style="display:block;border:0;width:132px;height:auto;font-family:' . aauw_email_font() . ';font-size:16px;font-weight:bold;color:' . $c['navy'] . '"></a></td>'
        . '<td valign="middle" align="right" style="font-family:' . aauw_email_font() . ';font-size:11px;letter-spacing:2px;text-transform:uppercase;font-weight:bold;color:' . $c['muted'] . '">Website form</td></tr></table></td></tr>';
    // Navy headline band
    $h .= '<tr><td class="aauw-pad" bgcolor="' . $c['navy'] . '" style="background:' . $c['navy'] . ';padding:30px 36px 28px">';
    if ($a['eyebrow'] !== '') $h .= '<div style="font-family:' . aauw_email_font() . ';font-size:12px;letter-spacing:2.5px;text-transform:uppercase;font-weight:bold;color:' . $c['salmon'] . '">' . esc_html($a['eyebrow']) . '</div>';
    $h .= '<div class="aauw-title" style="font-family:' . aauw_email_font(true) . ';font-size:34px;line-height:1.12;color:#FFFFFF;padding-top:8px">' . esc_html($a['title']) . '</div>';
    if ($a['subtitle'] !== '') $h .= '<div style="font-family:' . aauw_email_font() . ';font-size:16px;line-height:1.5;color:#D6DEEA;padding-top:8px">' . esc_html($a['subtitle']) . '</div>';
    $h .= '</td></tr>';
    // Date stamp and reference strip
    if ($a['meta']) {
        $w = floor(100 / count($a['meta']));
        $h .= '<tr><td class="aauw-pad" bgcolor="' . $c['mist'] . '" style="background:' . $c['mist'] . ';padding:16px 36px;border-bottom:1px solid ' . $c['line'] . '"><table role="presentation" class="aauw-meta" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
        foreach ($a['meta'] as $i => $m) {
            $h .= '<td width="' . $w . '%" valign="top" style="padding:' . ($i ? '0 0 0 16px;border-left:1px solid ' . $c['line'] : '0 16px 0 0') . '"><div style="font-family:' . aauw_email_font() . ';font-size:10.5px;letter-spacing:1.5px;text-transform:uppercase;font-weight:bold;color:' . $c['muted'] . '">' . esc_html($m[0]) . '</div><div style="font-family:' . aauw_email_font() . ';font-size:14px;line-height:1.4;color:' . $c['ink'] . ';padding-top:3px">' . $m[1] . '</div></td>';
        }
        $h .= '</tr></table></td></tr>';
    }
    $h .= '<tr><td class="aauw-pad" style="padding:26px 36px 34px;font-family:' . aauw_email_font() . ';font-size:15px;line-height:1.6;color:' . $c['body'] . '">' . $a['body'] . '</td></tr>';
    // Footer
    $h .= '<tr><td class="aauw-pad" bgcolor="' . $c['navy'] . '" style="background:' . $c['navy'] . ';padding:22px 36px;font-family:' . aauw_email_font() . ';font-size:12.5px;line-height:1.6;color:#B9C6D8">'
        . '<div style="font-family:' . aauw_email_font(true) . ';font-size:16px;color:#FFFFFF">' . esc_html(aauw_opt('short_name')) . '</div>'
        . esc_html(aauw_opt('mail')) . ' &nbsp;·&nbsp; ' . esc_html(aauw_opt('phone')) . ' &nbsp;·&nbsp; <a href="' . esc_url(home_url('/')) . '" style="color:#FFFFFF">' . esc_html(preg_replace('#^https?://#', '', untrailingslashit(home_url('/')))) . '</a>'
        . ($a['footnote'] !== '' ? '<div style="padding-top:10px;color:#93A3BB">' . $a['footnote'] . '</div>' : '') . '</td></tr>';
    return $h . '</table></td></tr></table></body></html>';
}

/** Date stamp used everywhere: "Sunday, November 22, 2026 at 1:18 pm ET". */
function aauw_email_stamp($ts = null) {
    $tz = wp_timezone(); $abbr = wp_date('T', $ts, $tz);
    $abbr = in_array($abbr, array('EST', 'EDT'), true) ? 'Eastern' : $abbr;
    return wp_date('l, F j, Y', $ts, $tz) . ' at ' . wp_date('g:i a', $ts, $tz) . ' ' . $abbr;
}
/** "phone", "tablet" or "computer", from the browser's description of itself. */
function aauw_email_device() {
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
    if ($ua === '') return '';
    if (preg_match('/iPad|Tablet|(Android(?!.*Mobile))/i', $ua)) return 'a tablet';
    if (preg_match('/Mobi|iPhone|Android/i', $ua)) return 'a phone';
    return 'a computer';
}
/** A plain-text version travels with every HTML email, which helps it stay out of spam folders. */
function aauw_email_plain($html) {
    $t = preg_replace('#<(style|head|title)[^>]*>.*?</\1>#si', '', $html);
    $t = preg_replace('#<a [^>]*href="([^"]+)"[^>]*>(.*?)</a>#si', '$2 ($1)', $t);
    $t = preg_replace('#</(td|th)>\s*<(td|th)[^>]*>#i', ': ', $t);
    $t = preg_replace('#<(br|/tr|/p|/div|/li|/h\d|/table)[^>]*>#i', "\n", $t);
    $t = html_entity_decode(wp_strip_all_tags($t), ENT_QUOTES, 'UTF-8');
    $t = preg_replace("/[ \t\xC2\xA0]+/u", ' ', $t);
    return trim(preg_replace("/\n\s*\n+/", "\n\n", preg_replace("/ *\n */", "\n", $t)));
}
function aauw_send_html($to, $subject, $html, $headers = array(), $attachments = array()) {
    $plain = aauw_email_plain($html);
    $alt = function ($phpmailer) use ($plain) { $phpmailer->AltBody = $plain; };
    add_action('phpmailer_init', $alt);
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    $ok = wp_mail($to, $subject, $html, $headers, $attachments);
    remove_action('phpmailer_init', $alt);
    return $ok;
}
