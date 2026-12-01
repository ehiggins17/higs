<?php
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    register_post_type('aauw_message', array(
        'labels' => array('name' => 'Messages', 'singular_name' => 'Message', 'all_items' => 'All Messages', 'menu_name' => 'Messages', 'edit_item' => 'Message', 'search_items' => 'Search Messages', 'not_found' => 'No messages yet'),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 26, 'menu_icon' => 'dashicons-email-alt',
        'supports' => array('title', 'editor'), 'capability_type' => 'post', 'map_meta_cap' => true,
        'capabilities' => array('create_posts' => 'do_not_allow'),
    ));
});

function aauw_form_shortcode($atts) {
    $atts = shortcode_atts(array('type' => 'contact'), $atts);
    $type = $atts['type'] === 'membership' ? 'membership' : 'contact';
    $action = esc_url(admin_url('admin-post.php'));
    ob_start();
    if ($type === 'contact') { ?>
<div class="notice" id="form-success" hidden tabindex="-1">Thank you. Your message was sent to the branch and we will reply soon.</div>
<form name="contact" method="POST" action="<?php echo $action; ?>">
  <input type="hidden" name="action" value="aauw_form"><input type="hidden" name="form_type" value="contact">
  <p class="honeypot"><label>Leave this field empty <input name="company" tabindex="-1" autocomplete="off"></label></p>
  <div class="field field--row">
    <div><label for="c-first">First name</label><input id="c-first" name="first_name" type="text" required autocomplete="given-name"></div>
    <div><label for="c-last">Last name</label><input id="c-last" name="last_name" type="text" required autocomplete="family-name"></div>
  </div>
  <div class="field field--row">
    <div><label for="c-email">Email</label><input id="c-email" name="email" type="email" required autocomplete="email"></div>
    <div><label for="c-phone">Phone (optional)</label><input id="c-phone" name="phone" type="tel" autocomplete="tel"></div>
  </div>
  <div class="field">
    <label for="c-to">I would like to contact</label>
    <select id="c-to" name="recipient" required>
      <option value="">Choose one</option>
      <?php
        /* /contact/?to=website preselects the first choice whose title contains that word, so one link can point people at the right person. */
        $pre = isset($_GET['to']) ? strtolower(sanitize_text_field(wp_unslash($_GET['to']))) : '';
        $done = false;
        foreach (array_keys(aauw_recipient_map()) as $r) {
            $hit = $pre !== '' && !$done && strpos(strtolower($r), $pre) !== false;
            if ($hit) $done = true;
            echo '<option' . ($hit ? ' selected' : '') . '>' . esc_html($r) . '</option>';
        }
      ?>
    </select>
  </div>
  <div class="field"><label for="c-msg">Message</label><textarea id="c-msg" name="message" required></textarea></div>
  <button class="btn btn--red btn--lg" type="submit">Send message</button>
</form>
<?php } else { ?>
<div class="notice" id="form-success" hidden tabindex="-1">Thank you. We received your note and will be in touch soon.</div>
<form name="membership-interest" method="POST" action="<?php echo $action; ?>">
  <input type="hidden" name="action" value="aauw_form"><input type="hidden" name="form_type" value="membership">
  <p class="honeypot"><label>Leave this field empty <input name="company" tabindex="-1" autocomplete="off"></label></p>
  <div class="field"><label for="mi-name">Your name</label><input id="mi-name" name="name" type="text" required autocomplete="name"></div>
  <div class="field"><label for="mi-email">Email</label><input id="mi-email" name="email" type="email" required autocomplete="email"></div>
  <div class="field"><label for="mi-phone">Phone <span class="hint" style="display:inline">(if you'd like a call)</span></label><input id="mi-phone" name="phone" type="tel" autocomplete="tel"></div>
  <div class="field"><label for="mi-interest">What interests you most?</label>
    <select id="mi-interest" name="interest">
      <option>Monthly programs</option><option>Interest groups</option><option>The Used Book Sale</option><option>Scholarships and STEM</option><option>Not sure yet</option>
    </select></div>
  <div class="field"><label class="check"><input type="checkbox" name="guest" value="yes"> Invite me as a guest to the next branch program</label></div>
  <button class="btn btn--red" type="submit">Send</button>
</form>
<?php }
    return ob_get_clean();
}
add_shortcode('aauw_form', 'aauw_form_shortcode');

add_action('admin_post_nopriv_aauw_form', 'aauw_handle_form');
add_action('admin_post_aauw_form', 'aauw_handle_form');
function aauw_handle_form() {
    $type = (isset($_POST['form_type']) && $_POST['form_type'] === 'membership') ? 'membership' : 'contact';
    $back = $type === 'membership' ? home_url('/join/?sent=1#interest') : home_url('/contact/?sent=1');
    $f = function ($k) { return isset($_POST[$k]) ? trim(wp_unslash($_POST[$k])) : ''; };
    // Spam checks: hidden field must be empty, and no more than a few messages per hour from one address.
    if ($f('company') !== '') { wp_safe_redirect($back); exit; }
    $ip_key = 'aauw_form_' . md5(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'x');
    $count = (int) get_transient($ip_key);
    if ($count >= 6) { wp_safe_redirect($back); exit; }
    set_transient($ip_key, $count + 1, HOUR_IN_SECONDS);

    $email = sanitize_email($f('email'));
    $name = $type !== 'contact' ? sanitize_text_field($f('name')) : trim(sanitize_text_field($f('first_name')) . ' ' . sanitize_text_field($f('last_name')));
    if (!$email || !is_email($email) || $name === '') { wp_safe_redirect(remove_query_arg('sent', $back)); exit; }
    $phone = sanitize_text_field($f('phone'));
    $map = aauw_recipient_map(); $send_to = array();
    if ($type === 'membership') {
        $send_to = isset($map['Membership Vice Presidents']) ? $map['Membership Vice Presidents'] : aauw_email_list(aauw_opt('to_membership'));
        $subject = 'Membership interest: ' . $name;
        $lines = array('Name: ' . $name, 'Email: ' . $email, 'Phone: ' . $phone, 'Most interested in: ' . sanitize_text_field($f('interest')), 'Wants a guest invitation: ' . ($f('guest') === 'yes' ? 'Yes' : 'No'));
    } else {
        $to_whom = sanitize_text_field($f('recipient'));
        if (!isset($map[$to_whom])) $to_whom = '';   // only titles from Site Settings are accepted
        else $send_to = $map[$to_whom];
        $subject = 'Website message for ' . ($to_whom ?: 'the branch') . ': ' . $name;
        $lines = array('For: ' . $to_whom, 'Name: ' . $name, 'Email: ' . $email, 'Phone: ' . $phone, '', sanitize_textarea_field($f('message')));
    }
    $body = implode("\n", $lines);
    $kses_on = has_filter('content_save_pre', 'wp_filter_post_kses');
    wp_insert_post(array('post_type' => 'aauw_message', 'post_status' => 'private', 'post_title' => $subject, 'post_content' => nl2br(esc_html($body))));
    $entry_id = isset($saved_id) ? (int) $saved_id : 0; $to_list = aauw_form_to($send_to); $col = aauw_email_colors();
    $first = trim(strtok($name, ' ')); $stamp = aauw_email_stamp();
    $rows = array(array('Name', esc_html($name)), array('Email', '<a href="mailto:' . esc_attr($email) . '" style="color:' . $col['red'] . '">' . esc_html($email) . '</a>'), array('Phone', $phone !== '' ? '<a href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $phone)) . '" style="color:' . $col['red'] . '">' . esc_html($phone) . '</a>' : aauw_email_blank()));
    if ($type === 'membership') { $rows[] = array('Most interested in', esc_html(sanitize_text_field($f('interest')))); $rows[] = array('Wants a guest invitation', $f('guest') === 'yes' ? 'Yes, to the next branch program' : 'No'); }
    $mail_body = '<p style="margin:0 0 16px;font-size:16px"><strong style="color:' . $col['ink'] . '">' . esc_html($name) . '</strong> ' . ($type === 'membership' ? 'is interested in joining and sent the short form on the Join page.' : 'sent a message through the website' . ($to_whom ? ' for the <strong>' . esc_html($to_whom) . '</strong>.' : '.')) . '</p>'
        . aauw_email_button('Reply to ' . $first, 'mailto:' . $email . '?subject=' . rawurlencode($type === 'membership' ? 'Your interest in AAUW Ann Arbor' : 'Re: your message to AAUW Ann Arbor')) . ($phone !== '' ? aauw_email_button('Call ' . $phone, 'tel:' . preg_replace('/[^0-9+]/', '', $phone), false) : '');
    if ($type !== 'membership') $mail_body .= aauw_email_heading('Message') . '<div style="font-family:' . aauw_email_font(true) . ';font-size:18px;line-height:1.55;color:' . $col['ink'] . ';padding:14px 0 4px 18px;border-left:4px solid ' . $col['red'] . ';margin-top:14px">' . nl2br(esc_html(sanitize_textarea_field($f('message')))) . '</div>';
    $mail_body .= aauw_email_heading('From') . aauw_email_rows($rows)
        . aauw_email_heading('Good to know') . aauw_email_note('Branch practice is to answer within 24 to 48 hours.' . (count($to_list) > 1 ? ' This went to ' . count($to_list) . ' officers; use <strong>Reply All</strong> so everyone sees the answer.' : ''));
    $html = aauw_email_shell(array(
        'preheader' => ($type === 'membership' ? 'Membership interest from ' : 'Message from ') . $name . '. Received ' . $stamp . '.',
        'eyebrow' => $type === 'membership' ? 'Membership interest' : 'New website message', 'title' => $name, 'subtitle' => $type === 'membership' ? 'Interested in: ' . sanitize_text_field($f('interest')) : ($to_whom ? 'For the ' . $to_whom : ''),
        'meta' => array(array('Received', esc_html($stamp)), array('Sent to', esc_html($type === 'membership' ? 'Membership Vice Presidents' : ($to_whom ?: 'Branch contact')))),
        'body' => $mail_body, 'footnote' => 'Sent from the ' . ($type === 'membership' ? 'Join' : 'Contact') . ' page' . (aauw_email_device() ? ' on ' . aauw_email_device() : '') . ' &nbsp;·&nbsp; also saved under Messages in the website dashboard.',
    ));
    aauw_send_html($to_list, '[AAUW Ann Arbor website] ' . $subject, $html, array('Reply-To: ' . $name . ' <' . $email . '>'));
    wp_safe_redirect($back); exit;
}
