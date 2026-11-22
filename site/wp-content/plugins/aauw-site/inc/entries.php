<?php
if (!defined('ABSPATH')) exit;

/**
 * Form Entries: the dashboard screen for everything sent through the online forms.
 * One tab per form, a list of entries, a full view of each, the attached files, a spreadsheet download
 * (Excel or CSV) of every entry for the form, and a "send again" button that re-emails an entry to its officers.
 * Editors and Super Editors can see it; the people who receive the emails do not need a login.
 */
add_action('admin_menu', function () {
    add_menu_page('Form Entries', 'Form Entries', 'edit_pages', 'aauw-entries', 'aauw_entries_screen', 'dashicons-feedback', 27);
});

function aauw_entries_screen() {
    if (!current_user_can('edit_pages')) return;
    $forms = aauw_online_forms();
    $cur = isset($_GET['form']) && isset($forms[sanitize_key($_GET['form'])]) ? sanitize_key($_GET['form']) : key($forms);
    $form = aauw_online_form($cur);
    echo '<div class="wrap"><h1>Form Entries</h1>';
    if (!empty($_GET['deleted'])) echo '<div class="notice notice-success is-dismissible"><p>The entry was deleted.</p></div>';
    if (!empty($_GET['resent'])) echo '<div class="notice notice-success is-dismissible"><p>The entry was emailed again to ' . esc_html(implode(', ', aauw_form_recipients($form['to']))) . '.</p></div>';
    echo '<p style="max-width:760px">Everything sent through the online forms, newest first. Each submission was also emailed to the people named in <a href="' . esc_url(admin_url('admin.php?page=aauw-settings')) . '">Site Settings</a>, with the spreadsheet attached. Download the spreadsheet here any time; it opens in Excel, Numbers, or Google Sheets.</p>';
    echo '<h2 class="nav-tab-wrapper">';
    foreach ($forms as $k => $f) {
        $n = count(aauw_entries_list($k));
        echo '<a class="nav-tab' . ($k === $cur ? ' nav-tab-active' : '') . '" href="' . esc_url(admin_url('admin.php?page=aauw-entries&form=' . $k)) . '">' . esc_html($f['short']) . ' <span class="count">(' . $n . ')</span></a>';
    }
    echo '</h2>';
    if (!empty($_GET['entry'])) { aauw_entries_view($form, (int) $_GET['entry']); echo '</div>'; return; }
    $ids = array_reverse(aauw_entries_list($cur));
    $export = wp_nonce_url(admin_url('admin-post.php?action=aauw_entries_export&form=' . $cur), 'aauw_entries_export');
    echo '<p style="margin:14px 0"><a class="button button-primary" href="' . esc_url($export . '&format=xlsx') . '">Download spreadsheet (Excel)</a> <a class="button" href="' . esc_url($export . '&format=csv') . '">Download as CSV</a> <span style="color:#50575e;margin-left:8px">Goes to: ' . esc_html(implode(', ', aauw_form_recipients($form['to']))) . '</span></p>';
    if (!$ids) { echo '<p>No ' . esc_html(strtolower($form['short'])) . ' entries yet. The form is at <a href="' . esc_url(aauw_oform_page_url($cur)) . '">' . esc_html(aauw_oform_page_url($cur)) . '</a>.</p></div>'; return; }
    echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:170px">Received</th><th>Name</th><th>Email</th><th>Phone</th><th style="width:90px">Files</th><th style="width:150px"></th></tr></thead><tbody>';
    foreach ($ids as $id) {
        $d = aauw_entry_data($id); $files = aauw_entry_files($id);
        $view = admin_url('admin.php?page=aauw-entries&form=' . $cur . '&entry=' . $id);
        echo '<tr><td>' . esc_html(get_the_date('M j, Y g:i a', $id)) . '</td><td><a href="' . esc_url($view) . '"><strong>' . esc_html(get_post_meta($id, '_aauw_name', true)) . '</strong></a></td><td>' . esc_html($d['email'] ?? '') . '</td><td>' . esc_html($d['phone'] ?? '') . '</td><td>' . ($files ? count($files) : '') . '</td><td><a href="' . esc_url($view) . '">View</a></td></tr>';
    }
    echo '</tbody></table></div>';
}

function aauw_entries_view($form, $id) {
    if (get_post_type($id) !== 'aauw_entry' || get_post_meta($id, '_aauw_form', true) !== $form['key']) { echo '<p>That entry was not found.</p>'; return; }
    $d = aauw_entry_data($id); $files = aauw_entry_files($id);
    $back = admin_url('admin.php?page=aauw-entries&form=' . $form['key']);
    echo '<p style="margin:14px 0"><a href="' . esc_url($back) . '">&larr; All ' . esc_html(strtolower($form['short'])) . ' entries</a></p>';
    echo '<div style="background:#fff;border:1px solid #c3c4c7;padding:18px 22px;max-width:860px">';
    echo '<p style="margin-top:0;color:#50575e">Received ' . esc_html(get_the_date('l, F j, Y \a\t g:i a', $id)) . '. Entry #' . (int) $id . '.</p>';
    echo '<table class="widefat striped" style="max-width:820px"><tbody>';
    foreach (aauw_oform_pairs($form, $d, array()) as $label => $v) echo '<tr><th style="width:36%;vertical-align:top">' . esc_html($label) . '</th><td>' . ($v === '' ? '<span style="color:#8c8f94">—</span>' : nl2br(esc_html($v))) . '</td></tr>';
    if ($files) {
        echo '<tr><th>Attached files</th><td>';
        foreach ($files as $i => $x) echo '<a href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=aauw_entry_file&entry=' . $id . '&i=' . $i), 'aauw_entry_file_' . $id)) . '">' . esc_html($x['name']) . '</a><br>';
        echo '</td></tr>';
    }
    echo '</tbody></table>';
    $resend = wp_nonce_url(admin_url('admin-post.php?action=aauw_entry_resend&entry=' . $id), 'aauw_entry_resend_' . $id);
    $delete = wp_nonce_url(admin_url('admin-post.php?action=aauw_entry_delete&entry=' . $id), 'aauw_entry_delete_' . $id);
    echo '<p style="margin:18px 0 0"><a class="button" href="' . esc_url($resend) . '">Email this entry again</a> <a class="button-link-delete" style="margin-left:14px" href="' . esc_url($delete) . '" onclick="return confirm(\'Delete this entry and its files? This cannot be undone.\')">Delete entry</a></p>';
    echo '</div>';
}

/** Where a form lives on the public site (the page holding its shortcode). */
function aauw_oform_page_url($form_key) {
    $pages = get_posts(array('post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 's' => 'form="' . $form_key . '"', 'fields' => 'ids'));
    return $pages ? get_permalink($pages[0]) : home_url('/');
}

add_action('admin_post_aauw_entries_export', function () {
    if (!current_user_can('edit_pages') || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'aauw_entries_export')) wp_die('Not allowed.');
    $form = aauw_online_form(sanitize_key($_GET['form'] ?? '')); if (!$form) wp_die('Unknown form.');
    $rows = aauw_entries_rows($form);
    $base = sanitize_file_name(strtolower(str_replace(' ', '-', $form['title']))) . '-' . gmdate('Y-m-d');
    nocache_headers();
    if (($_GET['format'] ?? 'xlsx') === 'xlsx' && class_exists('ZipArchive')) {
        $tmp = wp_tempnam('aauw.xlsx');
        if (aauw_xlsx_write($tmp, $form['title'], $rows)) {
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); header('Content-Disposition: attachment; filename="' . $base . '.xlsx"'); header('Content-Length: ' . filesize($tmp));
            readfile($tmp); @unlink($tmp); exit;
        }
    }
    header('Content-Type: text/csv; charset=UTF-8'); header('Content-Disposition: attachment; filename="' . $base . '.csv"');
    echo "\xEF\xBB\xBF"; $out = fopen('php://output', 'w'); foreach ($rows as $r) fputcsv($out, $r); fclose($out); exit;
});

add_action('admin_post_aauw_entry_file', function () {
    $id = (int) ($_GET['entry'] ?? 0); $i = (int) ($_GET['i'] ?? -1);
    if (!current_user_can('edit_pages') || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'aauw_entry_file_' . $id)) wp_die('Not allowed.');
    $files = aauw_entry_files($id); if (!isset($files[$i])) wp_die('No such file.');
    $path = aauw_oform_file_path($files[$i]['rel']); if (!file_exists($path)) wp_die('The file is no longer on the server.');
    nocache_headers(); header('Content-Type: ' . $files[$i]['type']); header('Content-Disposition: inline; filename="' . $files[$i]['name'] . '"'); header('Content-Length: ' . filesize($path)); header('X-Content-Type-Options: nosniff');
    readfile($path); exit;
});

add_action('admin_post_aauw_entry_resend', function () {
    $id = (int) ($_GET['entry'] ?? 0);
    if (!current_user_can('edit_pages') || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'aauw_entry_resend_' . $id)) wp_die('Not allowed.');
    $form = aauw_online_form(get_post_meta($id, '_aauw_form', true)); if (!$form) wp_die('Unknown form.');
    $files = array(); foreach (aauw_entry_files($id) as $x) $files[] = array_merge($x, array('path' => aauw_oform_file_path($x['rel'])));
    aauw_oform_notify($form, $id, aauw_entry_data($id), $files);
    wp_safe_redirect(admin_url('admin.php?page=aauw-entries&form=' . $form['key'] . '&entry=' . $id . '&resent=1')); exit;
});

add_action('admin_post_aauw_entry_delete', function () {
    $id = (int) ($_GET['entry'] ?? 0);
    if (!current_user_can('delete_others_posts') || !wp_verify_nonce($_GET['_wpnonce'] ?? '', 'aauw_entry_delete_' . $id)) wp_die('Not allowed.');
    $key = get_post_meta($id, '_aauw_form', true);
    foreach (aauw_entry_files($id) as $x) { $p = aauw_oform_file_path($x['rel']); if (file_exists($p)) @unlink($p); }
    wp_delete_post($id, true);
    wp_safe_redirect(admin_url('admin.php?page=aauw-entries&form=' . sanitize_key($key) . '&deleted=1')); exit;
});
