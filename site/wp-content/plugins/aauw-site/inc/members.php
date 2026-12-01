<?php
if (!defined('ABSPATH')) exit;

/**
 * Members Library: newsletters, calendars, the directory, minutes, and forms for branch members.
 *
 * - One members password (Site Settings) unlocks the whole Members area for 30 days on that device.
 * - Editors add documents under "Members Library" in the dashboard: a title, a kind, a date, and the file.
 * - Files are kept in a folder the web cannot reach and are handed out only to signed-in members.
 * The pages themselves are drawn by the theme (templates/members.php).
 */

/* ---------------------------------------------------------------------------------------------
 * Signing in with the members password
 * ------------------------------------------------------------------------------------------- */
function aauw_member_pw() { return trim((string) aauw_opt('members_password')); }
function aauw_member_token() { return hash_hmac('sha256', 'member|' . aauw_member_pw(), wp_salt('auth')); }
function aauw_member_is_editor() { return is_user_logged_in() && current_user_can('edit_pages'); }
/** True for a visitor who has entered the members password, and for logged-in editors (who can preview the locked view with ?as_visitor=1). */
function aauw_member_ok() {
    if (aauw_member_is_editor() && empty($_GET['as_visitor'])) return true;
    if (aauw_member_pw() === '') return false;
    return isset($_COOKIE['aauw_member']) && hash_equals(aauw_member_token(), (string) $_COOKIE['aauw_member']);
}
function aauw_member_back_url() {
    $u = isset($_POST['back']) ? wp_unslash($_POST['back']) : (isset($_GET['back']) ? wp_unslash($_GET['back']) : '');
    $u = wp_validate_redirect($u, home_url('/members/'));
    return remove_query_arg(array('mw', 'out'), $u);
}
add_action('admin_post_nopriv_aauw_member_login', 'aauw_member_login');
add_action('admin_post_aauw_member_login', 'aauw_member_login');
function aauw_member_login() {
    $back = aauw_member_back_url();
    $key = 'aauw_mlogin_' . md5(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'x');
    $tries = (int) get_transient($key);
    $given = isset($_POST['members_password']) ? trim((string) wp_unslash($_POST['members_password'])) : '';
    if ($tries >= 12) { wp_safe_redirect(add_query_arg('mw', 'wait', $back)); exit; }
    if (aauw_member_pw() !== '' && $given !== '' && hash_equals(strtolower(aauw_member_pw()), strtolower($given))) {
        setcookie('aauw_member', aauw_member_token(), array('expires' => time() + 30 * DAY_IN_SECONDS, 'path' => '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax'));
        wp_safe_redirect($back); exit;
    }
    set_transient($key, $tries + 1, HOUR_IN_SECONDS);
    wp_safe_redirect(add_query_arg('mw', '1', $back)); exit;
}
add_action('admin_post_nopriv_aauw_member_logout', 'aauw_member_logout');
add_action('admin_post_aauw_member_logout', 'aauw_member_logout');
function aauw_member_logout() {
    setcookie('aauw_member', '', array('expires' => time() - DAY_IN_SECONDS, 'path' => '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax'));
    wp_safe_redirect(add_query_arg('out', '1', home_url('/members/'))); exit;
}
/** Members pages must never be stored by a shared cache or listed by search engines. */
add_action('template_redirect', function () {
    if (function_exists('aauw_is_members_page') && aauw_is_members_page()) { nocache_headers(); header('X-Robots-Tag: noindex, noarchive'); }
});

/* ---------------------------------------------------------------------------------------------
 * Documents
 * ------------------------------------------------------------------------------------------- */
function aauw_doc_kinds() {
    return array(
        'connections' => array('Connections newsletter', 'Connections'),
        'calendar'    => array('Printable calendar (PDF only)', 'Calendar'),
        'directory'   => array('Program and directory', 'Directory'),
        'minutes'     => array('Board meeting minutes', 'Minutes'),
        'form'        => array('Printable form', 'Form'),
        'other'       => array('Other member document', 'Document'),
    );
}
add_action('init', function () {
    register_post_type('aauw_doc', array(
        'labels' => array('name' => 'Members Library', 'singular_name' => 'Member Document', 'add_new' => 'Add a member document', 'add_new_item' => 'Add a member document', 'edit_item' => 'Edit member document', 'all_items' => 'All Documents', 'menu_name' => 'Members Library', 'search_items' => 'Search documents', 'not_found' => 'No documents yet'),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 21, 'menu_icon' => 'dashicons-book-alt',
        'supports' => array('title'), 'capability_type' => 'page', 'map_meta_cap' => true, 'exclude_from_search' => true, 'show_in_rest' => false,
    ));
});
function aauw_members_files_dir() {
    $up = wp_upload_dir(null, false); $dir = $up['basedir'] . '/aauw-members';
    if (!is_dir($dir)) { wp_mkdir_p($dir); @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n"); @file_put_contents($dir . '/index.html', ''); }
    return $dir;
}
function aauw_doc_file_types() { return array('pdf' => 'application/pdf', 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'xls' => 'application/vnd.ms-excel', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); }
/** Branch years run September through August: a November 2026 issue belongs to "2026–27". */
function aauw_branch_year($ymd) {
    $y = (int) substr($ymd, 0, 4); $m = (int) substr($ymd, 5, 2);
    $start = $m >= 9 ? $y : $y - 1;
    return $start . '–' . substr((string) ($start + 1), 2);
}
/** Stores an uploaded or local file for a document, and makes a cover picture from page one when the server can. */
function aauw_doc_store_file($doc_id, $tmp, $name, $is_upload = true) {
    $check = wp_check_filetype(sanitize_file_name($name), aauw_doc_file_types());
    if (empty($check['ext'])) return new WP_Error('type', 'That kind of file cannot be added. Use a PDF, Word, Excel, JPG, or PNG file.');
    aauw_doc_delete_files($doc_id);
    $dir = aauw_members_files_dir() . '/' . $doc_id . '-' . strtolower(wp_generate_password(10, false));
    wp_mkdir_p($dir);
    $dest = $dir . '/' . sanitize_file_name($name);
    $ok = $is_upload ? move_uploaded_file($tmp, $dest) : copy($tmp, $dest);
    if (!$ok) return new WP_Error('move', 'The file could not be saved. Please try again.');
    @chmod($dest, 0640);
    $rel = str_replace(aauw_members_files_dir() . '/', '', $dest);
    update_post_meta($doc_id, '_aauw_doc_file', array('path' => $rel, 'name' => basename($dest), 'type' => $check['type'], 'size' => filesize($dest), 'pages' => $check['ext'] === 'pdf' ? aauw_doc_count_pages($dest) : 0));
    if ($check['ext'] === 'pdf') aauw_doc_make_cover($doc_id, $dest);
    return true;
}
function aauw_doc_make_cover($doc_id, $pdf) {
    if (!class_exists('Imagick')) return false;
    try {
        $im = new Imagick(); $im->setResolution(110, 110); $im->readImage($pdf . '[0]');
        $im->setImageBackgroundColor('white'); $im = $im->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);
        $im->setImageFormat('jpeg'); $im->setImageCompressionQuality(82); $im->thumbnailImage(680, 0);
        $out = dirname($pdf) . '/cover.jpg';
        if ($im->writeImage($out)) { update_post_meta($doc_id, '_aauw_doc_cover', str_replace(aauw_members_files_dir() . '/', '', $out)); return true; }
    } catch (Exception $e) { /* no cover; the page draws a typeset one instead */ }
    return false;
}
/** Number of pages in a PDF (0 if it cannot be told), read in pieces so large files are fine. */
function aauw_doc_count_pages($pdf) {
    $h = @fopen($pdf, 'rb'); if (!$h) return 0;
    $n = 0; $tail = '';
    while (!feof($h)) {
        $chunk = $tail . fread($h, 1048576); $eof = feof($h); $cut = $eof ? strlen($chunk) : max(0, strlen($chunk) - 32);
        if (preg_match_all('#/Type\s*/Page(?![a-zA-Z])#', $chunk, $m, PREG_OFFSET_CAPTURE)) foreach ($m[0] as $x) if ($x[1] < $cut) $n++;
        $tail = $eof ? '' : substr($chunk, $cut);
    }
    fclose($h);
    return $n;
}
/** The optional feature photo shown beside the newest issue. Kept private like the document itself. */
function aauw_doc_store_photo($doc_id, $tmp, $name, $is_upload = true) {
    $check = wp_check_filetype(sanitize_file_name($name), array('jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'));
    if (empty($check['ext'])) return new WP_Error('type', 'The feature photo must be a JPG, PNG, or WebP picture.');
    aauw_doc_delete_photo($doc_id);
    $dir = aauw_members_files_dir() . '/photo-' . $doc_id . '-' . strtolower(wp_generate_password(10, false));
    wp_mkdir_p($dir);
    $dest = $dir . '/photo.' . ($check['ext'] === 'jpeg' ? 'jpg' : $check['ext']);
    $ok = $is_upload ? move_uploaded_file($tmp, $dest) : copy($tmp, $dest);
    if (!$ok) return new WP_Error('move', 'The photo could not be saved. Please try again.');
    $ed = wp_get_image_editor($dest);   // keep it a sensible size for the page
    if (!is_wp_error($ed)) { $sz = $ed->get_size(); if ($sz['width'] > 1600) { $ed->resize(1600, null); $ed->save($dest); } }
    @chmod($dest, 0640);
    update_post_meta($doc_id, '_aauw_doc_photo', array('path' => str_replace(aauw_members_files_dir() . '/', '', $dest), 'type' => $check['type']));
    return true;
}
function aauw_doc_delete_photo($doc_id) {
    $ph = get_post_meta($doc_id, '_aauw_doc_photo', true);
    if (is_array($ph) && !empty($ph['path'])) {
        $dir = dirname(aauw_members_files_dir() . '/' . $ph['path']);
        if (strpos(realpath($dir) ?: '', realpath(aauw_members_files_dir())) === 0 && $dir !== aauw_members_files_dir()) { foreach ((array) glob($dir . '/*') as $x) @unlink($x); @rmdir($dir); }
    }
    delete_post_meta($doc_id, '_aauw_doc_photo');
}
function aauw_doc_delete_files($doc_id) {
    $f = get_post_meta($doc_id, '_aauw_doc_file', true);
    if (is_array($f) && !empty($f['path'])) {
        $dir = dirname(aauw_members_files_dir() . '/' . $f['path']);
        if (strpos(realpath($dir) ?: '', realpath(aauw_members_files_dir())) === 0 && $dir !== aauw_members_files_dir()) { foreach ((array) glob($dir . '/*') as $x) @unlink($x); @rmdir($dir); }
    }
    delete_post_meta($doc_id, '_aauw_doc_file'); delete_post_meta($doc_id, '_aauw_doc_cover');
}
add_action('before_delete_post', function ($id) { if (get_post_type($id) === 'aauw_doc') { aauw_doc_delete_files($id); aauw_doc_delete_photo($id); } });

function aauw_doc_url($id, $mode = 'read') { return add_query_arg(array('action' => 'aauw_member_file', 'doc' => (int) $id, 'm' => $mode), admin_url('admin-post.php')); }
/** Documents of one kind (or all), newest first, as plain arrays for the theme. */
function aauw_docs($kind = '') {
    $args = array('post_type' => 'aauw_doc', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_aauw_doc_date', 'orderby' => 'meta_value', 'order' => 'DESC');
    if ($kind !== '') $args['meta_query'] = array(array('key' => '_aauw_doc_kind', 'value' => $kind));
    $out = array();
    foreach (get_posts($args) as $p) {
        $f = get_post_meta($p->ID, '_aauw_doc_file', true); $date = (string) get_post_meta($p->ID, '_aauw_doc_date', true);
        $cover = (string) get_post_meta($p->ID, '_aauw_doc_cover', true); $photo = get_post_meta($p->ID, '_aauw_doc_photo', true);
        $out[] = array(
            'blurb' => (string) get_post_meta($p->ID, '_aauw_doc_blurb', true), 'inside' => array_values(array_filter(array_map('trim', explode("\n", (string) get_post_meta($p->ID, '_aauw_doc_inside', true))))),
            'photo' => is_array($photo) && !empty($photo['path']) ? aauw_doc_url($p->ID, 'photo') : '', 'photo_cap' => (string) get_post_meta($p->ID, '_aauw_doc_photo_cap', true),
            'pages' => is_array($f) && !empty($f['pages']) ? (int) $f['pages'] : 0,
            'id' => $p->ID, 'title' => get_the_title($p), 'kind' => (string) get_post_meta($p->ID, '_aauw_doc_kind', true), 'date' => $date, 'ts' => $date ? strtotime($date . ' 12:00:00') : 0,
            'year' => $date ? aauw_branch_year($date) : '', 'note' => (string) get_post_meta($p->ID, '_aauw_doc_note', true),
            'file' => is_array($f) && !empty($f['path']), 'size' => is_array($f) ? size_format($f['size'], 1) : '', 'ext' => is_array($f) ? strtoupper(pathinfo($f['name'], PATHINFO_EXTENSION)) : '',
            'read' => aauw_doc_url($p->ID, 'read'), 'download' => aauw_doc_url($p->ID, 'download'), 'cover' => $cover !== '' ? aauw_doc_url($p->ID, 'cover') : '',
        );
    }
    return $out;
}
add_action('admin_post_nopriv_aauw_member_file', 'aauw_member_file');
add_action('admin_post_aauw_member_file', 'aauw_member_file');
function aauw_member_file() {
    $id = isset($_GET['doc']) ? (int) $_GET['doc'] : 0; $mode = isset($_GET['m']) ? sanitize_key($_GET['m']) : 'read';
    if (!aauw_member_ok()) { wp_safe_redirect(home_url('/members/')); exit; }
    if (!$id || get_post_type($id) !== 'aauw_doc' || get_post_status($id) !== 'publish') wp_die('This document is not available.', 'Not found', array('response' => 404));
    $f = get_post_meta($id, '_aauw_doc_file', true);
    $photo = get_post_meta($id, '_aauw_doc_photo', true);
    $rel = $mode === 'cover' ? (string) get_post_meta($id, '_aauw_doc_cover', true) : ($mode === 'photo' ? (is_array($photo) ? $photo['path'] : '') : (is_array($f) ? $f['path'] : ''));
    $base = realpath(aauw_members_files_dir()); $path = $rel !== '' ? realpath(aauw_members_files_dir() . '/' . $rel) : false;
    if (!$path || !$base || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) wp_die('This document has not been added yet.', 'Not found', array('response' => 404));
    nocache_headers();
    header('Content-Type: ' . ($mode === 'cover' ? 'image/jpeg' : ($mode === 'photo' ? $photo['type'] : $f['type'])));
    header('Content-Length: ' . filesize($path));
    header('X-Robots-Tag: noindex, nofollow');
    if ($mode !== 'cover' && $mode !== 'photo') header('Content-Disposition: ' . ($mode === 'download' ? 'attachment' : 'inline') . '; filename="' . str_replace('"', '', $f['name']) . '"');
    readfile($path); exit;
}

/* ---------------------------------------------------------------------------------------------
 * Dashboard: adding and listing documents
 * ------------------------------------------------------------------------------------------- */
add_action('post_edit_form_tag', function ($post) { if ($post && $post->post_type === 'aauw_doc') echo ' enctype="multipart/form-data"'; });
add_action('add_meta_boxes_aauw_doc', function () {
    add_meta_box('aauw_doc_box', 'Document', function ($post) {
        wp_nonce_field('aauw_doc_save', 'aauw_doc_nonce');
        $kind = (string) get_post_meta($post->ID, '_aauw_doc_kind', true); $date = (string) get_post_meta($post->ID, '_aauw_doc_date', true); $f = get_post_meta($post->ID, '_aauw_doc_file', true);
        echo '<table class="form-table" role="presentation"><tr><th scope="row"><label for="aauw_doc_kind">Kind</label></th><td><select id="aauw_doc_kind" name="aauw_doc_kind">';
        foreach (aauw_doc_kinds() as $k => $v) echo '<option value="' . esc_attr($k) . '"' . selected($kind ?: 'connections', $k, false) . '>' . esc_html($v[0]) . '</option>';
        echo '</select><p class="description">This decides which Members page the document appears on.</p></td></tr>';
        echo '<tr><th scope="row"><label for="aauw_doc_date">Date</label></th><td><input type="date" id="aauw_doc_date" name="aauw_doc_date" value="' . esc_attr($date ?: current_time('Y-m-d')) . '"><p class="description">For a newsletter, any day in its month. For minutes, the day of the meeting. Documents are shown newest first.</p></td></tr>';
        echo '<tr><th scope="row"><label for="aauw_doc_note">One-line summary</label></th><td><input type="text" class="large-text" id="aauw_doc_note" name="aauw_doc_note" value="' . esc_attr(get_post_meta($post->ID, '_aauw_doc_note', true)) . '"><p class="description">Optional. Example: What\'s going on at your library, plus the November calendar.</p></td></tr>';
        echo '<tr><th scope="row"><label for="aauw_doc_upload">File</label></th><td>';
        if (is_array($f) && !empty($f['path'])) echo '<p><strong>' . esc_html($f['name']) . '</strong> (' . esc_html(size_format($f['size'])) . ') &nbsp; <a href="' . esc_url(aauw_doc_url($post->ID, 'read')) . '" target="_blank" rel="noopener">Open</a></p><p><label for="aauw_doc_upload">Replace with a new file:</label></p>';
        echo '<input type="file" id="aauw_doc_upload" name="aauw_doc_upload" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"><p class="description">Usually a PDF. The file is kept private and only signed-in members can open it.</p></td></tr></table>';
        $ph = get_post_meta($post->ID, '_aauw_doc_photo', true);
        echo '<h3 style="margin:1.4em 0 .2em">Newsletter showcase</h3><p class="description" style="margin-bottom:.6em">Optional, for <em>Connections</em> newsletters. The newest issue is featured at the top of the Connections page; whatever you add here appears beside its cover. The one-line summary above is used as the headline. Leave these blank and the issue is still featured, just without the extra words.</p><table class="form-table" role="presentation">';
        echo '<tr><th scope="row"><label for="aauw_doc_blurb">Blurb</label></th><td><textarea class="large-text" rows="3" id="aauw_doc_blurb" name="aauw_doc_blurb">' . esc_textarea(get_post_meta($post->ID, '_aauw_doc_blurb', true)) . '</textarea><p class="description">Two or three sentences about this issue.</p></td></tr>';
        echo '<tr><th scope="row"><label for="aauw_doc_inside">In this issue</label></th><td><textarea class="large-text" rows="5" id="aauw_doc_inside" name="aauw_doc_inside">' . esc_textarea(get_post_meta($post->ID, '_aauw_doc_inside', true)) . '</textarea><p class="description">One item per line, up to six. Example: Interest groups calendar for November.</p></td></tr>';
        echo '<tr><th scope="row"><label for="aauw_doc_photo">Feature photo</label></th><td>';
        if (is_array($ph) && !empty($ph['path'])) echo '<p><img src="' . esc_url(aauw_doc_url($post->ID, 'photo')) . '" alt="" style="max-width:260px;height:auto;border-radius:6px;display:block;margin-bottom:.4em"><label><input type="checkbox" name="aauw_doc_photo_remove" value="1"> Remove this photo</label></p><p><label for="aauw_doc_photo">Replace with a new photo:</label></p>';
        echo '<input type="file" id="aauw_doc_photo" name="aauw_doc_photo" accept=".jpg,.jpeg,.png,.webp"><p class="description">A photo from the issue, wider than it is tall. Kept private, like the newsletter.</p></td></tr>';
        echo '<tr><th scope="row"><label for="aauw_doc_photo_cap">Photo caption</label></th><td><input type="text" class="large-text" id="aauw_doc_photo_cap" name="aauw_doc_photo_cap" value="' . esc_attr(get_post_meta($post->ID, '_aauw_doc_photo_cap', true)) . '"></td></tr></table>';
    }, 'aauw_doc', 'normal', 'high');
});
add_action('save_post_aauw_doc', function ($id) {
    if (!isset($_POST['aauw_doc_nonce']) || !wp_verify_nonce($_POST['aauw_doc_nonce'], 'aauw_doc_save') || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_page', $id)) return;
    $kind = isset($_POST['aauw_doc_kind']) ? sanitize_key($_POST['aauw_doc_kind']) : 'other';
    update_post_meta($id, '_aauw_doc_kind', isset(aauw_doc_kinds()[$kind]) ? $kind : 'other');
    $date = isset($_POST['aauw_doc_date']) ? sanitize_text_field($_POST['aauw_doc_date']) : '';
    update_post_meta($id, '_aauw_doc_date', preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : current_time('Y-m-d'));
    update_post_meta($id, '_aauw_doc_note', isset($_POST['aauw_doc_note']) ? sanitize_text_field(wp_unslash($_POST['aauw_doc_note'])) : '');
    update_post_meta($id, '_aauw_doc_blurb', isset($_POST['aauw_doc_blurb']) ? sanitize_textarea_field(wp_unslash($_POST['aauw_doc_blurb'])) : '');
    update_post_meta($id, '_aauw_doc_inside', isset($_POST['aauw_doc_inside']) ? implode("\n", array_slice(array_values(array_filter(array_map('trim', explode("\n", sanitize_textarea_field(wp_unslash($_POST['aauw_doc_inside'])))))), 0, 6)) : '');
    update_post_meta($id, '_aauw_doc_photo_cap', isset($_POST['aauw_doc_photo_cap']) ? sanitize_text_field(wp_unslash($_POST['aauw_doc_photo_cap'])) : '');
    if (!empty($_POST['aauw_doc_photo_remove'])) aauw_doc_delete_photo($id);
    if (!empty($_FILES['aauw_doc_photo']['name']) && $_FILES['aauw_doc_photo']['error'] === UPLOAD_ERR_OK) {
        $r = aauw_doc_store_photo($id, $_FILES['aauw_doc_photo']['tmp_name'], $_FILES['aauw_doc_photo']['name']);
        if (is_wp_error($r)) set_transient('aauw_doc_err_' . get_current_user_id(), $r->get_error_message(), 60);
    }
    foreach (array('aauw_doc_upload' => 'file', 'aauw_doc_photo' => 'photo') as $field => $what) {
        $e = isset($_FILES[$field]['error']) ? (int) $_FILES[$field]['error'] : UPLOAD_ERR_NO_FILE;
        if ($e === UPLOAD_ERR_OK || $e === UPLOAD_ERR_NO_FILE) continue;
        $limit = size_format(wp_max_upload_size());
        set_transient('aauw_doc_err_' . get_current_user_id(), ($e === UPLOAD_ERR_INI_SIZE || $e === UPLOAD_ERR_FORM_SIZE)
            ? 'The ' . $what . ' was not added: it is larger than the ' . $limit . ' this website can accept. Everything else was saved. Make the ' . $what . ' smaller (for a PDF, choose "Reduce file size" or "Smallest file size" when saving it), then choose it again and click Update.'
            : 'The ' . $what . ' did not finish uploading, so it was not added. Everything else was saved. Please choose the ' . $what . ' again and click Update.', 120);
    }
    if (!empty($_FILES['aauw_doc_upload']['name']) && $_FILES['aauw_doc_upload']['error'] === UPLOAD_ERR_OK) {
        $r = aauw_doc_store_file($id, $_FILES['aauw_doc_upload']['tmp_name'], $_FILES['aauw_doc_upload']['name']);
        if (is_wp_error($r)) set_transient('aauw_doc_err_' . get_current_user_id(), $r->get_error_message(), 60);
    }
});
add_action('admin_notices', function () {
    $m = get_transient('aauw_doc_err_' . get_current_user_id());
    if ($m) { delete_transient('aauw_doc_err_' . get_current_user_id()); echo '<div class="notice notice-error"><p>' . esc_html($m) . '</p></div>'; }
    $s = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($s && $s->id === 'edit-aauw_doc') echo '<div class="notice notice-info"><p><strong>Members Library.</strong> Each document here appears on a Members page for signed-in members: newsletters under Connections, minutes under Board meeting minutes, and so on. To add this month\'s newsletter, click <strong>Add a member document</strong>, type its title, choose the kind and date, choose the PDF, and click <strong>Publish</strong>.' . (aauw_member_pw() === '' ? ' <strong>No members password is set yet</strong>; set one in <a href="' . esc_url(admin_url('admin.php?page=aauw-settings')) . '">Site Settings</a> so members can sign in.' : '') . '</p></div>';
});
add_filter('manage_aauw_doc_posts_columns', function ($cols) { return array('cb' => $cols['cb'], 'title' => 'Document', 'aauw_kind' => 'Kind', 'aauw_date' => 'Date', 'aauw_file' => 'File'); });
add_action('manage_aauw_doc_posts_custom_column', function ($col, $id) {
    if ($col === 'aauw_kind') { $k = get_post_meta($id, '_aauw_doc_kind', true); $kinds = aauw_doc_kinds(); echo esc_html(isset($kinds[$k]) ? $kinds[$k][0] : ''); }
    if ($col === 'aauw_date') { $d = get_post_meta($id, '_aauw_doc_date', true); echo $d ? esc_html(date_i18n('F j, Y', strtotime($d . ' 12:00:00'))) : ''; }
    if ($col === 'aauw_file') { $f = get_post_meta($id, '_aauw_doc_file', true); echo is_array($f) && !empty($f['path']) ? esc_html(strtoupper(pathinfo($f['name'], PATHINFO_EXTENSION)) . ', ' . size_format($f['size'])) : '<span style="color:#b32d2e">No file yet</span>'; }
}, 10, 2);
add_filter('manage_edit-aauw_doc_sortable_columns', function ($c) { $c['aauw_date'] = 'aauw_date'; return $c; });
add_action('pre_get_posts', function ($q) {
    if (!is_admin() || !$q->is_main_query() || $q->get('post_type') !== 'aauw_doc') return;
    if (!$q->get('orderby') || $q->get('orderby') === 'aauw_date') { $q->set('meta_key', '_aauw_doc_date'); $q->set('orderby', 'meta_value'); if (!$q->get('order')) $q->set('order', 'DESC'); }
});

/* Members-only words for a Members page (for example the Who Went Where list). Kept out of the public page content, the site search, and feeds. */
add_action('add_meta_boxes_page', function ($post) {
    $members = get_page_by_path('members');
    if (!$members || !in_array($members->ID, get_post_ancestors($post), true)) return;
    add_meta_box('aauw_members_only', 'Members-only content (shown only after signing in)', function ($post) {
        wp_nonce_field('aauw_members_only', 'aauw_members_only_nonce');
        echo '<p class="description">Anything typed here appears on this page only for signed-in members. For Who Went Where: one college per line, ending with its state in brackets, followed by one member per line.</p>';
        echo '<textarea name="aauw_members_only" rows="14" class="large-text code">' . esc_textarea(get_post_meta($post->ID, '_aauw_members_only', true)) . '</textarea>';
    }, 'page', 'normal', 'default');
});
add_action('save_post_page', function ($id) {
    if (!isset($_POST['aauw_members_only_nonce']) || !wp_verify_nonce($_POST['aauw_members_only_nonce'], 'aauw_members_only') || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_page', $id)) return;
    update_post_meta($id, '_aauw_members_only', sanitize_textarea_field(wp_unslash($_POST['aauw_members_only'])));
});

/* A new document gets a date and kind straight away, so a half-finished draft still shows in the dashboard list (the list is sorted by date). */
add_action('wp_insert_post', function ($id, $post) {
    if ($post->post_type !== 'aauw_doc') return;
    if (!metadata_exists('post', $id, '_aauw_doc_date')) add_post_meta($id, '_aauw_doc_date', current_time('Y-m-d'), true);
    if (!metadata_exists('post', $id, '_aauw_doc_kind')) add_post_meta($id, '_aauw_doc_kind', 'connections', true);
}, 10, 2);
/* Plain-English messages after saving a document (WordPress would say "Post published"). */
add_filter('post_updated_messages', function ($msgs) {
    $link = ' <a href="' . esc_url(home_url('/members/')) . '">See the Members library</a>';
    $msgs['aauw_doc'] = array(0 => '', 1 => 'Document updated.' . $link, 2 => '', 3 => '', 4 => 'Document updated.', 5 => 'Document restored from an earlier version.', 6 => 'Document published. Signed-in members can see it now.' . $link, 7 => 'Document saved.', 8 => 'Document submitted.', 9 => 'Document scheduled.', 10 => 'Draft saved. Members cannot see it until you click Publish.');
    return $msgs;
});
add_filter('bulk_post_updated_messages', function ($msgs, $counts) {
    $n = function ($k) use ($counts) { return isset($counts[$k]) ? (int) $counts[$k] : 0; };
    $msgs['aauw_doc'] = array(
        'updated' => $n('updated') === 1 ? '1 document updated.' : $n('updated') . ' documents updated.',
        'locked' => $n('locked') === 1 ? '1 document not updated; somebody is editing it.' : $n('locked') . ' documents not updated; somebody is editing them.',
        'deleted' => $n('deleted') === 1 ? '1 document permanently deleted, with its file.' : $n('deleted') . ' documents permanently deleted, with their files.',
        'trashed' => $n('trashed') === 1 ? '1 document moved to the Trash. Members can no longer see it.' : $n('trashed') . ' documents moved to the Trash. Members can no longer see them.',
        'untrashed' => $n('untrashed') === 1 ? '1 document restored from the Trash as a draft. Open it and click Publish to show it to members again.' : $n('untrashed') . ' documents restored from the Trash as drafts. Open each one and click Publish to show it to members again.',
    );
    return $msgs;
}, 10, 2);
