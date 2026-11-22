<?php
if (!defined('ABSPATH')) exit;

/**
 * The two short public forms: Contact (routed to the officer the visitor chooses) and the
 * "I'm interested in joining" note on the Join page. The longer online forms (membership
 * application, community member form, book sale volunteers, reimbursement, travel) live in
 * online-forms.php. Every message is also kept under Messages in the dashboard.
 */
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
      <?php foreach (array_keys(aauw_contact_choices()) as $r) echo '<option>' . esc_html($r) . '</option>'; ?>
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
    if (!aauw_form_rate_ok('short')) { wp_safe_redirect($back); exit; }

    $email = sanitize_email($f('email'));
    $name = $type !== 'contact' ? sanitize_text_field($f('name')) : trim(sanitize_text_field($f('first_name')) . ' ' . sanitize_text_field($f('last_name')));
    if (!$email || !is_email($email) || $name === '') { wp_safe_redirect(remove_query_arg('sent', $back)); exit; }
    $phone = sanitize_text_field($f('phone'));
    if ($type === 'membership') {
        $subject = 'Membership interest: ' . $name;
        $lines = array('Name: ' . $name, 'Email: ' . $email, 'Phone: ' . $phone, 'Most interested in: ' . sanitize_text_field($f('interest')), 'Wants a guest invitation: ' . ($f('guest') === 'yes' ? 'Yes' : 'No'));
        $to = aauw_form_recipients('membership_email');
    } else {
        $choices = aauw_contact_choices();
        $to_whom = sanitize_text_field($f('recipient'));
        if (!isset($choices[$to_whom])) $to_whom = 'Something else';
        $subject = 'Website message for ' . ($to_whom ?: 'the branch') . ': ' . $name;
        $lines = array('For: ' . $to_whom, 'Name: ' . $name, 'Email: ' . $email, 'Phone: ' . $phone, '', sanitize_textarea_field($f('message')));
        $to = !empty($choices[$to_whom]) ? $choices[$to_whom] : aauw_form_recipients('notify_email');
    }
    $body = implode("\n", $lines);
    wp_insert_post(array('post_type' => 'aauw_message', 'post_status' => 'private', 'post_title' => $subject, 'post_content' => nl2br(esc_html($body)) . '<p><em>Sent to: ' . esc_html(implode(', ', $to)) . '</em></p>'));
    wp_mail($to, '[AAUW Ann Arbor website] ' . $subject, $body . "\n\n-- \nSent from the form on " . home_url('/') . "\nReply to this email to answer " . $name . ' directly.', array('Reply-To: ' . $name . ' <' . $email . '>'));
    wp_safe_redirect($back); exit;
}

/** Shared by every form: at most a handful of submissions per hour from one address. */
function aauw_form_rate_ok($bucket, $limit = 6) {
    $ip_key = 'aauw_form_' . $bucket . '_' . md5(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'x');
    $count = (int) get_transient($ip_key);
    if ($count >= $limit) return false;
    set_transient($ip_key, $count + 1, HOUR_IN_SECONDS);
    return true;
}

/* ---------- Lunch: a pre-addressed email to the Social Chair, instead of a reservation form ---------- */

/** The pieces of the lunch link for a program: who, subject, and a short message to complete. */
function aauw_lunch_link($p) {
    $email = sanitize_email(aauw_opt('social_email'));
    if (!$email) return null;
    $when = $p['ts'] ? date_i18n('l, F j', $p['ts']) : '';
    $title = wp_strip_all_tags($p['title']);
    return array(
        'email'   => $email,
        'label'   => aauw_opt('lunch_link'),
        'title'   => aauw_opt('social_title'),
        'subject' => 'Lunch reservation: ' . $title . ($when ? ', ' . $when : ''),
        'body'    => "Hello,\n\nI would like to reserve lunch for the branch program on " . ($when ?: 'the next meeting') . " (" . $title . ").\n\nName:\nNumber of lunches:\nPhone:\nGuests' names, if any:\n\nThank you.",
    );
}
/**
 * A lunch button. The address is assembled in the browser (site.js), so address-harvesting robots that
 * read the page source do not pick it up; without JavaScript the button goes to the Contact page.
 */
function aauw_lunch_button($p, $class = 'btn btn--red') {
    $l = aauw_lunch_link($p);
    if (!$l) return '<a class="' . esc_attr($class) . '" href="' . esc_url(home_url('/contact/')) . '">Ask about lunch</a>';
    list($u, $d) = explode('@', $l['email'], 2);
    return '<a class="' . esc_attr($class) . ' js-mail" href="' . esc_url(home_url('/contact/')) . '" data-u="' . esc_attr($u) . '" data-d="' . esc_attr($d) . '" data-s="' . esc_attr($l['subject']) . '" data-b="' . esc_attr($l['body']) . '" title="' . esc_attr('Opens an email to the ' . $l['title']) . '">' . esc_html($l['label']) . '</a>';
}
