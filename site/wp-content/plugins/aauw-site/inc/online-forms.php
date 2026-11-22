<?php
if (!defined('ABSPATH')) exit;

/**
 * Online forms: the paper forms the branch used to download, filled in on the website instead.
 *
 *  - Branch Membership Application      -> Membership Vice Presidents + Dues Treasurer
 *  - Community Member Form              -> Membership Vice Presidents + Dues Treasurer
 *  - Book Sale Volunteer Sign-up        -> Book Sale Co-Chairs
 *  - Reimbursement Request              -> Finance Treasurer
 *  - Travel Request                     -> Finance Treasurer
 *
 * Each submission is saved as an entry (Form Entries in the dashboard), emailed to the people named in
 * Site Settings as a completed form with a spreadsheet of every entry to date attached, and confirmed
 * back to the person who sent it. The spreadsheet is the "list" the officers asked for: it opens in Excel
 * or Google Sheets and is always up to date. Receipts and other files travel with the email and are kept
 * in a private folder that the web server does not serve.
 *
 * A form is placed on a page with the shortcode [aauw_online_form form="membership"] (see aauw_online_forms()
 * for the keys). The pages themselves are created by updates.php.
 */

function aauw_online_forms() {
    static $forms = null;
    if ($forms !== null) return $forms;
    $pay_note = '<p>Dues are paid by check, payable to <strong>AAUW-Ann Arbor Branch</strong>. Mail it to AAUW-Ann Arbor Dues Treasurer, P.O. Box 2806, Ann Arbor, MI 48106-2806, or bring it to a branch program. Your membership starts when the Dues Treasurer receives it.</p>';
    $forms = array(
        'membership' => array(
            'title' => 'Branch Membership Application', 'short' => 'Membership application', 'to' => 'form_membership_to',
            'intro' => '<p>For new members and for renewing members. It takes about five minutes. Dues for July 1, 2026 – June 30, 2027 are <strong>$115</strong>; new members joining at a Branch Program after September 1 pay the <strong>$77</strong> Shape the Future rate. <a href="/join/#dues">All membership categories and dues</a>.</p>',
            'paper' => 'https://drive.google.com/file/d/1i-iLoqGVqGLP07IbJmOH3k7Ca8hMn2j3/view', 'paper_label' => 'Prefer paper? Print the 2026–27 application',
            'submit' => 'Send my application',
            'done_title' => 'Thank you. Your application is on its way.',
            'done' => '<p>It went to the Membership Vice Presidents and the Dues Treasurer, and a copy is on its way to your email. Your membership begins when your dues check reaches the Dues Treasurer.</p>' . $pay_note,
            'confirm_subject' => 'Your AAUW Ann Arbor membership application',
            'confirm_note' => '<p>Thank you for applying. A Membership Vice President will be in touch, and your membership begins when your dues check reaches the Dues Treasurer.</p>' . $pay_note,
            'fields' => array(
                array('key' => 'kind', 'label' => 'I am applying as a', 'type' => 'radio', 'req' => true, 'opts' => array('New member', 'Renewing member')),
                array('key' => 's_you', 'type' => 'section', 'label' => 'About you', 'text' => 'Your name as you wish it to be listed in the branch Directory.'),
                array('key' => 'first_name', 'label' => 'First name', 'type' => 'text', 'req' => true, 'ac' => 'given-name', 'row' => 'name'),
                array('key' => 'last_name', 'label' => 'Last name', 'type' => 'text', 'req' => true, 'ac' => 'family-name', 'row' => 'name'),
                array('key' => 'street', 'label' => 'Street address', 'type' => 'text', 'req' => true, 'ac' => 'address-line1', 'row' => 'addr', 'rowcols' => '2fr 1fr'),
                array('key' => 'apt', 'label' => 'Apt. or unit', 'type' => 'text', 'ac' => 'address-line2', 'row' => 'addr'),
                array('key' => 'city', 'label' => 'City', 'type' => 'text', 'req' => true, 'ac' => 'address-level2', 'row' => 'csz', 'rowcols' => '2fr 1fr 1fr'),
                array('key' => 'state', 'label' => 'State', 'type' => 'text', 'req' => true, 'ac' => 'address-level1', 'value' => 'MI', 'row' => 'csz'),
                array('key' => 'zip', 'label' => 'Zip+4', 'type' => 'text', 'req' => true, 'ac' => 'postal-code', 'row' => 'csz'),
                array('key' => 'phone', 'label' => 'Preferred phone', 'type' => 'tel', 'req' => true, 'ac' => 'tel', 'row' => 'pe'),
                array('key' => 'email', 'label' => 'Email', 'type' => 'email', 'req' => true, 'ac' => 'email', 'row' => 'pe', 'help' => 'May be used to send you text messages about branch events.'),
                array('key' => 's_edu', 'type' => 'section', 'label' => 'Post-secondary education', 'text' => 'At least 48 credit hours from an accredited institution. Add a second school if you like.'),
                array('key' => 'school1', 'label' => 'College or university', 'type' => 'text', 'req' => true, 'row' => 'e1', 'rowcols' => '3fr 1fr'),
                array('key' => 'school1_state', 'label' => 'State', 'type' => 'text', 'row' => 'e1'),
                array('key' => 'school2', 'label' => 'Second college or university (optional)', 'type' => 'text', 'row' => 'e2', 'rowcols' => '3fr 1fr'),
                array('key' => 'school2_state', 'label' => 'State', 'type' => 'text', 'row' => 'e2'),
                array('key' => 's_hist', 'type' => 'section', 'label' => 'Your AAUW history'),
                array('key' => 'prior', 'label' => 'Prior AAUW member?', 'type' => 'radio', 'req' => true, 'opts' => array('No', 'Yes')),
                array('key' => 'prior_year', 'label' => 'If yes, year joined', 'type' => 'text', 'row' => 'pr'),
                array('key' => 'prior_where', 'label' => 'If not in Ann Arbor, where?', 'type' => 'text', 'row' => 'pr'),
                array('key' => 'how_heard', 'label' => 'How did you learn about AAUW Ann Arbor?', 'type' => 'text'),
                array('key' => 's_vol', 'type' => 'section', 'label' => 'Volunteer opportunities', 'text' => 'Please check all that apply. Members make the branch run, and there is a place for every talent.'),
                array('key' => 'volunteer', 'label' => 'I might help with', 'type' => 'checks', 'opts' => array(
                    'Raising funds for scholarships excites me: I might help with the Book Sale and/or the Mah-Jongg Tournament. I may have other ideas, too.',
                    'I want to support girls interested in STEM fields (Girls Group, Digital Divas). How can I help?',
                    'The More the Merrier is my thing: maybe I could help promote diversity in the branch.',
                    'I do social media: maybe I could help get the word out about AAUW (national, state, and branch).',
                    'Branch meetings sound like fun: I might be able to help with planning and organizing.',
                    'Rules and regs make sense to me: maybe I could help the branch with business aspects.',
                    'Numbers are my thing: I might be willing to help with financial matters.',
                    'I have some experience with publishing: could I help with the directory and/or newsletter?',
                )),
                array('key' => 's_dues', 'type' => 'section', 'label' => 'Dues', 'text' => 'July 1, 2026 – June 30, 2027. Regular dues include national, state, and branch membership.'),
                array('key' => 'dues', 'label' => 'Membership category', 'type' => 'radio', 'req' => true, 'opts' => array(
                    'Regular membership, $115',
                    'Shape the Future, $77: new members joining at a Branch Program after September 1',
                    'Life Member, $39: lifetime national dues already paid; state and branch dues only',
                    'In-State Dual Member, $24: national and state dues paid through another Michigan branch',
                    'Out-of-State Dual Member, $39: national and state dues paid through a branch outside Michigan',
                )),
                array('key' => 'payment', 'label' => 'How will you pay?', 'type' => 'radio', 'req' => true, 'opts' => array('I will mail a check to the Dues Treasurer', 'I will bring a check to a branch program')),
                array('key' => 'n_tax', 'type' => 'note', 'text' => '<p class="hint">Both AAUW (founded 1881) and AAUW Ann Arbor Branch, Inc. (founded 1902) are 501(c)(3) nonprofit organizations. Of your $115 in dues, $100 is tax deductible as a charitable contribution; for Shape the Future members, $62.</p>'),
                array('key' => 's_sign', 'type' => 'section', 'label' => 'Confirm and sign'),
                array('key' => 'eligible', 'type' => 'check', 'req' => true, 'label' => 'I am a graduate with an associate or equivalent (for example, RN), baccalaureate, or higher degree from a qualified educational institution, and the information above is correct.'),
                array('key' => 'signature', 'label' => 'Type your full name as your signature', 'type' => 'text', 'req' => true, 'ac' => 'name'),
            ),
        ),
        'community' => array(
            'title' => 'Community Member Form', 'short' => 'Community member form', 'to' => 'form_community_to',
            'intro' => '<p>Community membership in the AAUW Ann Arbor branch is open to anyone who supports the mission of AAUW (to advance gender equity through research, education, and advocacy) but does not hold the associate, baccalaureate, or higher degree that regular membership requires. Community members pay annual branch dues of <strong>$24</strong> and may take part in all branch activities open to regular members, including interest groups, but may not vote, hold office, or serve on committees.</p>',
            'paper' => '/wp-content/uploads/2026/11/Community-Membership-in-Branch-PDF.pdf', 'paper_label' => 'Prefer paper? Print the form',
            'submit' => 'Send my form',
            'done_title' => 'Thank you. Your form is on its way.',
            'done' => '<p>It went to the Membership Vice Presidents and the Dues Treasurer, and a copy is on its way to your email. Your membership begins when your $24 dues check reaches the Dues Treasurer.</p><p>Make your check payable to <strong>AAUW-Ann Arbor</strong> and mail it to Dues Treasurer, AAUW-Ann Arbor branch, P.O. Box 2806, Ann Arbor, MI 48106-2806. Branch dues are tax deductible to the extent provided by law.</p>',
            'confirm_subject' => 'Your AAUW Ann Arbor community member form',
            'confirm_note' => '<p>Thank you. A Membership Vice President will be in touch, and your membership begins when your $24 dues check reaches the Dues Treasurer.</p><p>Make your check payable to <strong>AAUW-Ann Arbor</strong> and mail it to Dues Treasurer, AAUW-Ann Arbor branch, P.O. Box 2806, Ann Arbor, MI 48106-2806.</p>',
            'fields' => array(
                array('key' => 's_you', 'type' => 'section', 'label' => 'About you', 'text' => 'Your first name as you wish it to be listed.'),
                array('key' => 'first_name', 'label' => 'First name', 'type' => 'text', 'req' => true, 'ac' => 'given-name', 'row' => 'name'),
                array('key' => 'last_name', 'label' => 'Last name', 'type' => 'text', 'req' => true, 'ac' => 'family-name', 'row' => 'name'),
                array('key' => 'street', 'label' => 'Street address', 'type' => 'text', 'req' => true, 'ac' => 'address-line1', 'row' => 'addr', 'rowcols' => '2fr 1fr'),
                array('key' => 'apt', 'label' => 'Apt. or unit', 'type' => 'text', 'ac' => 'address-line2', 'row' => 'addr'),
                array('key' => 'city', 'label' => 'City', 'type' => 'text', 'req' => true, 'ac' => 'address-level2', 'row' => 'csz', 'rowcols' => '2fr 1fr 1fr'),
                array('key' => 'state', 'label' => 'State', 'type' => 'text', 'req' => true, 'ac' => 'address-level1', 'value' => 'MI', 'row' => 'csz'),
                array('key' => 'zip', 'label' => '9-digit zip code', 'type' => 'text', 'req' => true, 'ac' => 'postal-code', 'row' => 'csz'),
                array('key' => 'phone', 'label' => 'Preferred phone', 'type' => 'tel', 'req' => true, 'ac' => 'tel', 'row' => 'ph'),
                array('key' => 'phone2', 'label' => 'Alternate phone', 'type' => 'tel', 'row' => 'ph'),
                array('key' => 'email', 'label' => 'Email', 'type' => 'email', 'req' => true, 'ac' => 'email'),
                array('key' => 's_elig', 'type' => 'section', 'label' => 'Eligibility'),
                array('key' => 'degree', 'label' => 'Do you have an associate, bachelor\'s, or higher degree?', 'type' => 'radio', 'req' => true, 'opts' => array('No', 'Yes'), 'help' => 'If yes, you qualify for regular membership instead; see the Branch Membership Application.'),
                array('key' => 'prior', 'label' => 'Prior community member of AAUW Ann Arbor?', 'type' => 'radio', 'req' => true, 'opts' => array('No', 'Yes')),
                array('key' => 'prior_when', 'label' => 'If yes, when?', 'type' => 'text'),
                array('key' => 's_dues', 'type' => 'section', 'label' => 'Dues', 'text' => 'Annual dues: $24, payable by check to AAUW-Ann Arbor. Community membership does not include national AAUW or AAUW Michigan membership.'),
                array('key' => 'payment', 'label' => 'How will you pay?', 'type' => 'radio', 'req' => true, 'opts' => array('I will mail a check to the Dues Treasurer', 'I will bring a check to a branch program')),
                array('key' => 's_sign', 'type' => 'section', 'label' => 'Confirm and sign'),
                array('key' => 'agree', 'type' => 'check', 'req' => true, 'label' => 'I support the AAUW mission, and the information above is correct.'),
                array('key' => 'signature', 'label' => 'Type your full name as your signature', 'type' => 'text', 'req' => true, 'ac' => 'name'),
            ),
        ),
        'booksale' => array(
            'title' => 'Book Sale Volunteer Sign-up', 'short' => 'Book sale volunteer', 'to' => 'form_booksale_to',
            'intro' => '<p>More than 100 members make the Used Book Sale happen every year, from collecting and sorting books all summer to the three sale days in September at Washtenaw Community College. Tell the Book Sale Co-Chairs where and when you can help, and they will be in touch.</p>',
            'submit' => 'Sign me up',
            'done_title' => 'Thank you for volunteering.',
            'done' => '<p>Your sign-up went to the Book Sale Co-Chairs, and a copy is on its way to your email. They will contact you as the sale approaches with dates and details.</p>',
            'confirm_subject' => 'Your AAUW Ann Arbor Book Sale volunteer sign-up',
            'confirm_note' => '<p>Thank you for volunteering. The Book Sale Co-Chairs will contact you as the sale approaches with dates and details.</p>',
            'fields' => array(
                array('key' => 'first_name', 'label' => 'First name', 'type' => 'text', 'req' => true, 'ac' => 'given-name', 'row' => 'name'),
                array('key' => 'last_name', 'label' => 'Last name', 'type' => 'text', 'req' => true, 'ac' => 'family-name', 'row' => 'name'),
                array('key' => 'email', 'label' => 'Email', 'type' => 'email', 'req' => true, 'ac' => 'email', 'row' => 'pe'),
                array('key' => 'phone', 'label' => 'Phone', 'type' => 'tel', 'req' => true, 'ac' => 'tel', 'row' => 'pe'),
                array('key' => 'member', 'label' => 'Are you an AAUW Ann Arbor member?', 'type' => 'radio', 'req' => true, 'opts' => array('Yes', 'Not yet, but I would like to help')),
                array('key' => 's_where', 'type' => 'section', 'label' => 'Where would you like to help?', 'text' => 'Check all that interest you.'),
                array('key' => 'jobs', 'label' => 'Jobs', 'type' => 'checks', 'req' => true, 'opts' => array(
                    'Book collection: receiving donations at the collection site (June and July)',
                    'Sorting and pricing: weekday mornings through the summer',
                    'Set-up at Washtenaw Community College: the days before the sale',
                    'Sale days: cashier and checkout',
                    'Sale days: floor help, restocking, and helping shoppers',
                    'Clean-up and pack-out: Sunday afternoon after the sale',
                    'Moving boxes and loading trucks',
                    'Wherever I am needed',
                )),
                array('key' => 'when', 'label' => 'When are you usually available?', 'type' => 'checks', 'opts' => array('Weekday mornings', 'Weekday afternoons', 'Evenings', 'Weekends')),
                array('key' => 'lifting', 'label' => 'Can you lift and carry boxes of books (about 25 pounds)?', 'type' => 'radio', 'opts' => array('Yes', 'Some', 'No, please give me a seated job')),
                array('key' => 'subjects', 'label' => 'Subject areas you know well (optional)', 'type' => 'text', 'help' => 'Books are sorted into 75 categories, from art to zoology. Sorting goes faster with people who know a subject.'),
                array('key' => 'notes', 'label' => 'Anything else we should know? (optional)', 'type' => 'textarea', 'rows' => 3),
            ),
        ),
        'reimbursement' => array(
            'title' => 'Reimbursement Request', 'short' => 'Reimbursement request', 'to' => 'form_reimbursement_to',
            'intro' => '<p>For expenses you have paid on behalf of the branch. Attach your receipts, and the Finance Treasurer will mail a check to the address you give.</p>',
            'submit' => 'Send my request',
            'done_title' => 'Thank you. Your request is on its way.',
            'done' => '<p>It went to the Finance Treasurer with your receipts, and a copy is on its way to your email.</p>',
            'confirm_subject' => 'Your AAUW Ann Arbor reimbursement request',
            'confirm_note' => '<p>Your request and receipts went to the Finance Treasurer. A check will be mailed to the address you gave.</p>',
            'fields' => array(
                array('key' => 'first_name', 'label' => 'First name', 'type' => 'text', 'req' => true, 'ac' => 'given-name', 'row' => 'name'),
                array('key' => 'last_name', 'label' => 'Last name', 'type' => 'text', 'req' => true, 'ac' => 'family-name', 'row' => 'name'),
                array('key' => 'email', 'label' => 'Email', 'type' => 'email', 'req' => true, 'ac' => 'email', 'row' => 'pe'),
                array('key' => 'phone', 'label' => 'Phone', 'type' => 'tel', 'req' => true, 'ac' => 'tel', 'row' => 'pe'),
                array('key' => 'address', 'label' => 'Mailing address for the check', 'type' => 'textarea', 'req' => true, 'rows' => 2, 'ac' => 'street-address'),
                array('key' => 's_what', 'type' => 'section', 'label' => 'What the expenses were for'),
                array('key' => 'activity', 'label' => 'Committee or activity', 'type' => 'select', 'req' => true, 'opts' => array('Used Book Sale', 'Monthly programs', 'Membership', 'Newsletter or directory', 'STEM and Digital Divas', 'Interest group', 'Board or administration', 'Other')),
                array('key' => 'purpose', 'label' => 'Purpose (what was bought, and for which event or purpose)', 'type' => 'text', 'req' => true),
                array('key' => 'expenses', 'label' => 'Expenses', 'type' => 'table', 'rows' => 6, 'cols' => array(array('date', 'Date', 'date'), array('item', 'Description', 'text'), array('amount', 'Amount', 'money')), 'total' => 'amount'),
                array('key' => 'receipts', 'label' => 'Receipts', 'type' => 'file', 'req' => true, 'help' => 'Photos or PDFs of each receipt, up to six files, 8 MB each.'),
                array('key' => 'approved_by', 'label' => 'Approved by (committee chair or officer)', 'type' => 'text', 'req' => true),
                array('key' => 'notes', 'label' => 'Notes (optional)', 'type' => 'textarea', 'rows' => 3),
                array('key' => 'certify', 'type' => 'check', 'req' => true, 'label' => 'These expenses were for branch business, I paid them myself, and they are not being reimbursed from any other source.'),
                array('key' => 'signature', 'label' => 'Type your full name as your signature', 'type' => 'text', 'req' => true, 'ac' => 'name'),
            ),
        ),
        'travel' => array(
            'title' => 'Travel Request', 'short' => 'Travel request', 'to' => 'form_travel_to',
            'intro' => '<p>To ask the branch to fund travel to an AAUW event, such as the state convention, the national convention, or NCCWSL. Send it before you travel; the Finance Treasurer will reply with what the branch can cover.</p>',
            'submit' => 'Send my request',
            'done_title' => 'Thank you. Your request is on its way.',
            'done' => '<p>It went to the Finance Treasurer, and a copy is on its way to your email. You will hear back about what the branch can cover.</p>',
            'confirm_subject' => 'Your AAUW Ann Arbor travel request',
            'confirm_note' => '<p>Your request went to the Finance Treasurer, who will reply about what the branch can cover. Keep your receipts; reimbursement follows the trip.</p>',
            'fields' => array(
                array('key' => 'first_name', 'label' => 'First name', 'type' => 'text', 'req' => true, 'ac' => 'given-name', 'row' => 'name'),
                array('key' => 'last_name', 'label' => 'Last name', 'type' => 'text', 'req' => true, 'ac' => 'family-name', 'row' => 'name'),
                array('key' => 'email', 'label' => 'Email', 'type' => 'email', 'req' => true, 'ac' => 'email', 'row' => 'pe'),
                array('key' => 'phone', 'label' => 'Phone', 'type' => 'tel', 'req' => true, 'ac' => 'tel', 'row' => 'pe'),
                array('key' => 's_trip', 'type' => 'section', 'label' => 'The trip'),
                array('key' => 'event', 'label' => 'Event', 'type' => 'select', 'req' => true, 'opts' => array('AAUW Michigan state convention', 'AAUW National Convention', 'NCCWSL (National Conference for College Women Student Leaders)', 'Other AAUW event')),
                array('key' => 'event_name', 'label' => 'Event name or details', 'type' => 'text', 'req' => true, 'row' => 'ev', 'rowcols' => '2fr 1fr'),
                array('key' => 'location', 'label' => 'Location', 'type' => 'text', 'req' => true, 'row' => 'ev'),
                array('key' => 'date_from', 'label' => 'First day', 'type' => 'date', 'req' => true, 'row' => 'dt'),
                array('key' => 'date_to', 'label' => 'Last day', 'type' => 'date', 'req' => true, 'row' => 'dt'),
                array('key' => 'role', 'label' => 'Your role', 'type' => 'select', 'req' => true, 'opts' => array('Branch delegate', 'Attendee', 'Presenter or panelist', 'Student (NCCWSL)', 'Other')),
                array('key' => 'purpose', 'label' => 'Purpose, and what the branch gains', 'type' => 'textarea', 'req' => true, 'rows' => 4),
                array('key' => 's_cost', 'type' => 'section', 'label' => 'Estimated costs', 'text' => 'Your best estimates are fine.'),
                array('key' => 'costs', 'label' => 'Costs', 'type' => 'table', 'rowlabels' => array('Registration', 'Transportation', 'Lodging', 'Meals', 'Other'), 'cols' => array(array('note', 'Details', 'text'), array('amount', 'Amount', 'money')), 'total' => 'amount'),
                array('key' => 'requested', 'label' => 'Amount requested from the branch', 'type' => 'money', 'req' => true, 'row' => 'rq'),
                array('key' => 'other_funding', 'label' => 'Other funding (optional)', 'type' => 'text', 'row' => 'rq', 'help' => 'For example, a state or national scholarship, or your own share.'),
                array('key' => 'approved_by', 'label' => 'Discussed with (officer or committee chair)', 'type' => 'text'),
                array('key' => 'notes', 'label' => 'Notes (optional)', 'type' => 'textarea', 'rows' => 3),
                array('key' => 'certify', 'type' => 'check', 'req' => true, 'label' => 'The information above is accurate, and I will provide receipts after the trip.'),
                array('key' => 'signature', 'label' => 'Type your full name as your signature', 'type' => 'text', 'req' => true, 'ac' => 'name'),
            ),
        ),
    );
    return $forms;
}
/** Site-relative links ("/join/") become full addresses. */
function aauw_oform_url($u) { return (strlen($u) && $u[0] === '/') ? home_url($u) : $u; }
function aauw_online_form($key) { $f = aauw_online_forms(); return isset($f[$key]) ? array_merge(array('key' => $key), $f[$key]) : null; }

/* ---------- Entries are a private post type: never public, listed on the Form Entries screen ---------- */
add_action('init', function () {
    register_post_type('aauw_entry', array(
        'labels' => array('name' => 'Form entries', 'singular_name' => 'Form entry'),
        'public' => false, 'show_ui' => false, 'supports' => array('title'), 'capability_type' => 'post', 'map_meta_cap' => true,
    ));
});

/* ---------- Rendering ---------- */
add_shortcode('aauw_online_form', function ($atts) {
    $atts = shortcode_atts(array('form' => ''), $atts);
    $form = aauw_online_form(sanitize_key($atts['form']));
    if (!$form) return '<p class="callout callout--red">This form is not set up yet.</p>';
    $prefill = array(); $errors = array();
    if (!empty($_GET['retry'])) {
        $saved = get_transient('aauw_oform_' . sanitize_key($_GET['retry']));
        if (is_array($saved) && $saved['form'] === $form['key']) { $prefill = $saved['data']; $errors = $saved['errors']; }
    }
    return aauw_oform_render($form, $prefill, $errors);
});

function aauw_oform_render($form, $prefill = array(), $errors = array()) {
    $id = 'oform-' . $form['key'];
    ob_start();
    echo '<div class="oform" id="' . esc_attr($id) . '">';
    if (!empty($_GET['sent'])) {
        echo '<div class="notice--ok" id="form-done" tabindex="-1"><h2>' . esc_html($form['done_title']) . '</h2>' . wp_kses_post($form['done']) . '</div>';
        echo '<p><a href="' . esc_url(remove_query_arg(array('sent', 'retry'))) . '">Fill in another</a></p></div>';
        return ob_get_clean();
    }
    echo wp_kses_post($form['intro']);
    if (!empty($form['paper'])) echo '<p class="oform__paper"><a href="' . esc_url(aauw_oform_url($form['paper'])) . '" rel="noopener">' . esc_html($form['paper_label']) . '</a>.</p>';
    if ($errors) {
        echo '<div class="errors" role="alert" id="form-errors" tabindex="-1"><strong>Please check these fields:</strong><ul>';
        foreach ($errors as $k => $msg) echo '<li><a href="#f-' . esc_attr($k) . '">' . esc_html($msg) . '</a></li>';
        echo '</ul></div>';
    }
    $has_file = false; foreach ($form['fields'] as $f) if ($f['type'] === 'file') $has_file = true;
    echo '<form name="' . esc_attr($form['key']) . '" method="POST" action="' . esc_url(admin_url('admin-post.php')) . '"' . ($has_file ? ' enctype="multipart/form-data"' : '') . ' novalidate>';
    echo '<input type="hidden" name="action" value="aauw_online_form"><input type="hidden" name="form_key" value="' . esc_attr($form['key']) . '">';
    echo '<input type="hidden" name="page_url" value="' . esc_url(remove_query_arg(array('sent', 'retry'), set_url_scheme('http' . (is_ssl() ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']))) . '">';
    $t = time(); echo '<input type="hidden" name="t" value="' . $t . '"><input type="hidden" name="h" value="' . esc_attr(wp_hash($t . $form['key'])) . '">';
    echo '<p class="honeypot"><label>Leave this field empty <input name="company" tabindex="-1" autocomplete="off"></label></p>';
    $fields = $form['fields']; $n = count($fields); $open_row = null;
    for ($i = 0; $i < $n; $i++) {
        $f = $fields[$i]; $row = isset($f['row']) ? $f['row'] : null;
        if ($open_row !== null && $row !== $open_row) { echo '</div>'; $open_row = null; }
        if ($row !== null && $open_row === null) {
            $count = 0; for ($j = $i; $j < $n && isset($fields[$j]['row']) && $fields[$j]['row'] === $row; $j++) $count++;
            $cols = !empty($f['rowcols']) ? $f['rowcols'] : ($count === 3 ? '1fr 1fr 1fr' : '1fr 1fr');
            echo '<div class="field field--row" style="grid-template-columns:' . esc_attr($cols) . '">'; $open_row = $row;
        }
        aauw_oform_field($f, $prefill, $errors, $open_row !== null);
    }
    if ($open_row !== null) echo '</div>';
    echo '<p class="hint"><span class="req">*</span> Required</p>';
    echo '<button class="btn btn--red btn--lg" type="submit">' . esc_html($form['submit']) . '</button>';
    echo '</form></div>';
    return ob_get_clean();
}

function aauw_oform_field($f, $prefill, $errors, $in_row) {
    $k = $f['key']; $type = $f['type']; $id = 'f-' . $k; $req = !empty($f['req']);
    $val = isset($prefill[$k]) ? $prefill[$k] : (isset($f['value']) ? $f['value'] : '');
    $invalid = isset($errors[$k]);
    $label = esc_html($f['label'] ?? '') . ($req && $type !== 'check' ? ' <span class="req" aria-hidden="true">*</span>' : '');
    $aria = $invalid ? ' aria-invalid="true"' : '';
    $help = !empty($f['help']) ? '<p class="hint" id="' . $id . '-help">' . esc_html($f['help']) . '</p>' : '';
    $describe = !empty($f['help']) ? ' aria-describedby="' . $id . '-help"' : '';
    switch ($type) {
        case 'section':
            echo '<div class="oform__section"><h2>' . esc_html($f['label']) . '</h2>' . (!empty($f['text']) ? '<p>' . esc_html($f['text']) . '</p>' : '') . '</div>'; return;
        case 'note':
            echo wp_kses_post($f['text']); return;
        case 'textarea':
            echo '<div class="field' . ($invalid ? ' is-invalid' : '') . '"><label for="' . $id . '">' . $label . '</label>' . $help . '<textarea id="' . $id . '" name="' . esc_attr($k) . '" rows="' . (int) ($f['rows'] ?? 4) . '"' . ($req ? ' required' : '') . $aria . $describe . (!empty($f['ac']) ? ' autocomplete="' . esc_attr($f['ac']) . '"' : '') . ' style="min-height:0">' . esc_textarea(is_string($val) ? $val : '') . '</textarea></div>'; return;
        case 'select':
            echo '<div class="field' . ($invalid ? ' is-invalid' : '') . '"><label for="' . $id . '">' . $label . '</label>' . $help . '<select id="' . $id . '" name="' . esc_attr($k) . '"' . ($req ? ' required' : '') . $aria . $describe . '><option value="">Choose one</option>';
            foreach ($f['opts'] as $o) echo '<option' . selected($val, $o, false) . '>' . esc_html($o) . '</option>';
            echo '</select></div>'; return;
        case 'radio':
        case 'checks':
            $vals = (array) $val; $multi = $type === 'checks';
            echo '<fieldset class="field' . ($invalid ? ' is-invalid' : '') . '" id="' . $id . '"' . $describe . '><legend>' . $label . '</legend>' . $help . '<div class="choices">';
            foreach ($f['opts'] as $n => $o) {
                $on = in_array($o, $vals, true);
                echo '<label><input type="' . ($multi ? 'checkbox' : 'radio') . '" name="' . esc_attr($k) . ($multi ? '[]' : '') . '" value="' . esc_attr($o) . '"' . ($on ? ' checked' : '') . ($req && !$multi ? ' required' : '') . '> <span>' . esc_html($o) . '</span></label>';
            }
            echo '</div></fieldset>'; return;
        case 'check':
            echo '<div class="consent field' . ($invalid ? ' is-invalid' : '') . '"><label class="check" for="' . $id . '"><input type="checkbox" id="' . $id . '" name="' . esc_attr($k) . '" value="Yes"' . ($val === 'Yes' ? ' checked' : '') . ($req ? ' required' : '') . $aria . '> ' . esc_html($f['label']) . ($req ? ' <span class="req" aria-hidden="true">*</span>' : '') . '</label></div>'; return;
        case 'file':
            echo '<div class="field' . ($invalid ? ' is-invalid' : '') . '"><label for="' . $id . '">' . $label . '</label>' . $help . '<input type="file" id="' . $id . '" name="' . esc_attr($k) . '[]" multiple accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.heic,image/*,application/pdf"' . ($req ? ' required' : '') . $aria . $describe . '>';
            if (!empty($prefill[$k])) echo '<p class="hint">Please attach your files again.</p>';
            echo '</div>'; return;
        case 'table':
            $rows = isset($f['rowlabels']) ? count($f['rowlabels']) : (int) $f['rows'];
            echo '<div class="field' . ($invalid ? ' is-invalid' : '') . '" id="' . $id . '"><span class="label-like" style="display:block;font-weight:600;color:var(--navy);margin-bottom:.35rem">' . $label . '</span>' . $help . '<div class="table-wrap"><table class="otable" data-total="' . esc_attr($f['total'] ?? '') . '"><thead><tr>';
            if (isset($f['rowlabels'])) echo '<th scope="col">Item</th>';
            foreach ($f['cols'] as $c) echo '<th scope="col">' . esc_html($c[1]) . '</th>';
            echo '</tr></thead><tbody>';
            for ($r = 0; $r < $rows; $r++) {
                echo '<tr>';
                if (isset($f['rowlabels'])) echo '<td>' . esc_html($f['rowlabels'][$r]) . '</td>';
                foreach ($f['cols'] as $c) {
                    $v = isset($val[$r][$c[0]]) ? $val[$r][$c[0]] : '';
                    $name = esc_attr($k) . '[' . $r . '][' . esc_attr($c[0]) . ']';
                    $lab = (isset($f['rowlabels']) ? $f['rowlabels'][$r] : 'Row ' . ($r + 1)) . ': ' . $c[1];
                    if ($c[2] === 'money') echo '<td><span class="money"><input type="number" step="0.01" min="0" inputmode="decimal" name="' . $name . '" value="' . esc_attr($v) . '" aria-label="' . esc_attr($lab) . '" data-sum="' . esc_attr($c[0]) . '"></span></td>';
                    elseif ($c[2] === 'date') echo '<td><input type="date" name="' . $name . '" value="' . esc_attr($v) . '" aria-label="' . esc_attr($lab) . '"></td>';
                    else echo '<td><input type="text" name="' . $name . '" value="' . esc_attr($v) . '" aria-label="' . esc_attr($lab) . '"></td>';
                }
                echo '</tr>';
            }
            echo '</tbody>';
            if (!empty($f['total'])) echo '<tfoot><tr><td colspan="' . (count($f['cols']) + (isset($f['rowlabels']) ? 1 : 0) - 1) . '" class="total">Total</td><td class="total" data-total-out>$0.00</td></tr></tfoot>';
            echo '</table></div></div>'; return;
        case 'money':
            echo '<div class="field' . ($invalid ? ' is-invalid' : '') . '"><label for="' . $id . '">' . $label . '</label>' . $help . '<span class="money"><input type="number" step="0.01" min="0" inputmode="decimal" id="' . $id . '" name="' . esc_attr($k) . '" value="' . esc_attr($val) . '"' . ($req ? ' required' : '') . $aria . $describe . '></span></div>'; return;
        default: // text, email, tel, date, number
            $t = in_array($type, array('email', 'tel', 'date', 'number'), true) ? $type : 'text';
            echo '<div class="field' . ($invalid ? ' is-invalid' : '') . '"><label for="' . $id . '">' . $label . '</label>' . $help . '<input type="' . $t . '" id="' . $id . '" name="' . esc_attr($k) . '" value="' . esc_attr(is_string($val) ? $val : '') . '"' . ($req ? ' required' : '') . $aria . $describe . (!empty($f['ac']) ? ' autocomplete="' . esc_attr($f['ac']) . '"' : '') . '></div>';
    }
}

/* ---------- Receiving a submission ---------- */
add_action('admin_post_nopriv_aauw_online_form', 'aauw_oform_handle');
add_action('admin_post_aauw_online_form', 'aauw_oform_handle');
function aauw_oform_handle() {
    $form = aauw_online_form(isset($_POST['form_key']) ? sanitize_key($_POST['form_key']) : '');
    if (!$form) { wp_safe_redirect(home_url('/')); exit; }
    $back = isset($_POST['page_url']) ? esc_url_raw(wp_unslash($_POST['page_url'])) : home_url('/');
    if (strpos($back, home_url('/')) !== 0) $back = home_url('/');
    $bounce = function () use ($back) { wp_safe_redirect($back); exit; };
    // Spam checks: the hidden field must be empty, the form must have been open a few seconds, and no more than a few sends an hour from one address.
    if (!empty($_POST['company'])) $bounce();
    $t = isset($_POST['t']) ? (int) $_POST['t'] : 0; $h = isset($_POST['h']) ? (string) $_POST['h'] : '';
    if (!$t || !hash_equals(wp_hash($t . $form['key']), $h) || time() - $t < 4 || time() - $t > 12 * HOUR_IN_SECONDS) $bounce();
    if (!aauw_form_rate_ok('oform_' . $form['key'], 5)) $bounce();

    list($data, $errors, $files) = aauw_oform_collect($form);
    if ($errors) {
        foreach ($files as $tmp) if (!empty($tmp['path']) && file_exists($tmp['path'])) @unlink($tmp['path']);
        $token = wp_generate_password(12, false, false);
        set_transient('aauw_oform_' . $token, array('form' => $form['key'], 'data' => $data, 'errors' => $errors), 15 * MINUTE_IN_SECONDS);
        wp_safe_redirect(add_query_arg('retry', $token, $back) . '#form-errors'); exit;
    }
    $entry_id = aauw_oform_store($form, $data, $files);
    aauw_oform_notify($form, $entry_id, $data, $files);
    wp_safe_redirect(add_query_arg('sent', '1', $back) . '#form-done'); exit;
}

/** Reads and checks every field. Returns array(data, errors, files). */
function aauw_oform_collect($form) {
    $data = array(); $errors = array(); $files = array();
    $get = function ($k) { return isset($_POST[$k]) ? wp_unslash($_POST[$k]) : null; };
    foreach ($form['fields'] as $f) {
        $k = $f['key']; $type = $f['type']; $req = !empty($f['req']); $raw = $get($k);
        if (in_array($type, array('section', 'note'), true)) continue;
        if ($type === 'checks') {
            $vals = array(); foreach ((array) $raw as $v) { $v = sanitize_text_field($v); if (in_array($v, $f['opts'], true)) $vals[] = $v; }
            $data[$k] = $vals; if ($req && !$vals) $errors[$k] = $f['label'] . ': please choose at least one.'; continue;
        }
        if ($type === 'radio' || $type === 'select') {
            $v = sanitize_text_field((string) $raw); if ($v !== '' && !in_array($v, $f['opts'], true)) $v = '';
            $data[$k] = $v; if ($req && $v === '') $errors[$k] = $f['label'] . ': please choose one.'; continue;
        }
        if ($type === 'check') { $data[$k] = $raw === 'Yes' ? 'Yes' : ''; if ($req && $data[$k] !== 'Yes') $errors[$k] = 'Please tick the box to confirm.'; continue; }
        if ($type === 'table') {
            $rows = array(); $any = false; $total = 0;
            $count = isset($f['rowlabels']) ? count($f['rowlabels']) : (int) $f['rows'];
            for ($r = 0; $r < $count; $r++) {
                $row = array(); foreach ($f['cols'] as $c) {
                    $v = isset($raw[$r][$c[0]]) ? sanitize_text_field((string) $raw[$r][$c[0]]) : '';
                    if ($c[2] === 'money') { $v = $v === '' ? '' : number_format((float) str_replace(',', '', $v), 2, '.', ''); if ($v !== '' && !empty($f['total']) && $f['total'] === $c[0]) $total += (float) $v; }
                    if ($c[2] === 'date' && $v !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) $v = '';
                    if ($v !== '') $any = true; $row[$c[0]] = $v;
                }
                $rows[] = $row;
            }
            $data[$k] = $rows; if (!empty($f['total'])) $data[$k . '_total'] = number_format($total, 2, '.', '');
            if ($req && !$any) $errors[$k] = $f['label'] . ': please fill in at least one line.'; continue;
        }
        if ($type === 'file') {
            $list = array(); $up = isset($_FILES[$k]) ? $_FILES[$k] : null;
            if ($up && is_array($up['name'])) {
                foreach ($up['name'] as $i => $name) {
                    if ($up['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    if ($up['error'][$i] !== UPLOAD_ERR_OK) { $errors[$k] = 'A file could not be uploaded. Please try again (8 MB each at most).'; continue; }
                    if ($up['size'][$i] > 8 * 1024 * 1024) { $errors[$k] = 'Each file must be 8 MB or smaller.'; continue; }
                    $check = wp_check_filetype_and_ext($up['tmp_name'][$i], $name, array('pdf' => 'application/pdf', 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'heic' => 'image/heic'));
                    if (empty($check['ext'])) { $errors[$k] = 'Receipts must be PDF or image files (JPG, PNG, GIF, WebP, HEIC).'; continue; }
                    if (count($list) >= 6) break;
                    $dest = aauw_oform_private_path($check['ext']);
                    if (!$dest || !@move_uploaded_file($up['tmp_name'][$i], $dest['path'])) { $errors[$k] = 'A file could not be saved. Please try again.'; continue; }
                    $list[] = array('name' => sanitize_file_name($name), 'path' => $dest['path'], 'rel' => $dest['rel'], 'type' => $check['type']);
                }
            }
            $files = array_merge($files, $list); $data[$k] = array_map(function ($x) { return $x['name']; }, $list);
            if ($req && !$list && !isset($errors[$k])) $errors[$k] = $f['label'] . ': please attach at least one file.'; continue;
        }
        // single values
        $v = is_string($raw) ? trim($raw) : '';
        if ($type === 'textarea') $v = sanitize_textarea_field($v); else $v = sanitize_text_field($v);
        if ($type === 'email') { $v = sanitize_email($v); if ($v !== '' && !is_email($v)) { $errors[$k] = 'Please enter a valid email address.'; } }
        if ($type === 'date' && $v !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) { $errors[$k] = $f['label'] . ': please pick a date.'; $v = ''; }
        if ($type === 'money' && $v !== '') { $n = (float) str_replace(array(',', '$'), '', $v); if ($n < 0) $n = 0; $v = number_format($n, 2, '.', ''); }
        if (mb_strlen($v) > 4000) $v = mb_substr($v, 0, 4000);
        $data[$k] = $v;
        if ($req && $v === '' && !isset($errors[$k])) $errors[$k] = $f['label'] . ' is required.';
    }
    return array($data, $errors, $files);
}

/** A private folder under uploads that the web server refuses to serve; files are reached only through the dashboard. */
function aauw_oform_private_dir() {
    $u = wp_upload_dir();
    $dir = trailingslashit($u['basedir']) . 'aauw-forms';
    if (!is_dir($dir)) wp_mkdir_p($dir);
    if (!file_exists($dir . '/.htaccess')) file_put_contents($dir . '/.htaccess', "# Private: form attachments are opened from the dashboard only.\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n");
    if (!file_exists($dir . '/index.html')) file_put_contents($dir . '/index.html', '');
    return $dir;
}
function aauw_oform_private_path($ext) {
    $dir = aauw_oform_private_dir(); $sub = gmdate('Y/m');
    if (!is_dir($dir . '/' . $sub)) wp_mkdir_p($dir . '/' . $sub);
    $name = gmdate('Ymd-His') . '-' . wp_generate_password(10, false, false) . '.' . $ext;
    return array('path' => $dir . '/' . $sub . '/' . $name, 'rel' => $sub . '/' . $name);
}
function aauw_oform_file_path($rel) { return aauw_oform_private_dir() . '/' . ltrim(str_replace('..', '', $rel), '/'); }

/** The person's name and email, whichever fields the form uses. */
function aauw_oform_who($form, $data) {
    $name = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
    if ($name === '' && !empty($data['name'])) $name = $data['name'];
    return array($name !== '' ? $name : 'Unknown', $data['email'] ?? '');
}

function aauw_oform_store($form, $data, $files) {
    list($name, $email) = aauw_oform_who($form, $data);
    $id = wp_insert_post(wp_slash(array(
        'post_type' => 'aauw_entry', 'post_status' => 'private', 'post_title' => $form['title'] . ': ' . $name,
        'post_content' => aauw_oform_text($form, $data, $files),
    )));
    if (!$id || is_wp_error($id)) return 0;
    update_post_meta($id, '_aauw_form', $form['key']);
    update_post_meta($id, '_aauw_data', wp_slash(wp_json_encode($data, JSON_UNESCAPED_UNICODE)));
    update_post_meta($id, '_aauw_files', array_map(function ($x) { return array('name' => $x['name'], 'rel' => $x['rel'], 'type' => $x['type']); }, $files));
    update_post_meta($id, '_aauw_name', $name); update_post_meta($id, '_aauw_email', $email);
    update_post_meta($id, '_aauw_ip', isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : '');
    return $id;
}
function aauw_entry_data($id) { $j = get_post_meta($id, '_aauw_data', true); $d = json_decode((string) $j, true); return is_array($d) ? $d : array(); }
function aauw_entry_files($id) { $f = get_post_meta($id, '_aauw_files', true); return is_array($f) ? $f : array(); }

/** Every answer as label => text, in form order. Tables become one line per filled row. */
function aauw_oform_pairs($form, $data, $files = array()) {
    $out = array();
    foreach ($form['fields'] as $f) {
        $k = $f['key']; $type = $f['type'];
        if (in_array($type, array('section', 'note'), true)) continue;
        if ($type === 'checks') { $out[$f['label']] = !empty($data[$k]) ? implode("\n", (array) $data[$k]) : ''; continue; }
        if ($type === 'check') { $out[$f['label']] = ($data[$k] ?? '') === 'Yes' ? 'Yes' : 'No'; continue; }
        if ($type === 'file') { $out[$f['label']] = $files ? implode(', ', array_map(function ($x) { return $x['name']; }, $files)) : (!empty($data[$k]) ? implode(', ', (array) $data[$k]) : ''); continue; }
        if ($type === 'table') {
            $lines = array();
            foreach ((array) ($data[$k] ?? array()) as $r => $row) {
                $cells = array(); $any = false;
                foreach ($f['cols'] as $c) { $v = $row[$c[0]] ?? ''; if ($v !== '') $any = true; $cells[] = $c[2] === 'money' && $v !== '' ? '$' . $v : $v; }
                if ($any) $lines[] = (isset($f['rowlabels']) ? $f['rowlabels'][$r] . ': ' : '') . implode(' · ', array_filter($cells, 'strlen'));
            }
            $out[$f['label']] = implode("\n", $lines);
            if (!empty($f['total'])) $out[$f['label'] . ' total'] = '$' . ($data[$k . '_total'] ?? '0.00');
            continue;
        }
        $v = (string) ($data[$k] ?? '');
        if ($type === 'money' && $v !== '') $v = '$' . $v;
        if ($type === 'date' && $v !== '') $v = date_i18n('F j, Y', strtotime($v . ' 12:00:00'));
        $out[$f['label']] = $v;
    }
    return $out;
}
/** Spreadsheet columns: every answer in its own column; tables get one column per cell. */
function aauw_oform_columns($form) {
    $cols = array(array('Submitted', '_submitted'), array('Entry', '_id'));
    foreach ($form['fields'] as $f) {
        $k = $f['key']; $type = $f['type'];
        if (in_array($type, array('section', 'note'), true)) continue;
        if ($type === 'table') {
            $count = isset($f['rowlabels']) ? count($f['rowlabels']) : (int) $f['rows'];
            for ($r = 0; $r < $count; $r++) foreach ($f['cols'] as $c) $cols[] = array((isset($f['rowlabels']) ? $f['rowlabels'][$r] : $f['label'] . ' ' . ($r + 1)) . ': ' . $c[1], $k . '|' . $r . '|' . $c[0]);
            if (!empty($f['total'])) $cols[] = array($f['label'] . ' total', $k . '_total');
            continue;
        }
        $cols[] = array($f['label'], $k);
    }
    return $cols;
}
function aauw_oform_cell($data, $ref) {
    if (strpos($ref, '|') !== false) { list($k, $r, $c) = explode('|', $ref, 3); return isset($data[$k][$r][$c]) ? (string) $data[$k][$r][$c] : ''; }
    $v = $data[$ref] ?? '';
    return is_array($v) ? implode('; ', $v) : (string) $v;
}

function aauw_oform_text($form, $data, $files = array()) {
    $lines = array();
    foreach (aauw_oform_pairs($form, $data, $files) as $label => $v) $lines[] = $label . ': ' . str_replace("\n", "\n    ", $v);
    return implode("\n", $lines);
}
function aauw_oform_html($form, $data, $files, $heading, $lead = '') {
    $h = '<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;color:#1f2933;max-width:720px">';
    $h .= '<h2 style="color:#0B2346;margin:0 0 6px;font-size:20px">' . esc_html($heading) . '</h2>';
    if ($lead) $h .= '<div style="margin:0 0 14px">' . wp_kses_post($lead) . '</div>';
    $h .= '<table cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;font-size:14px">';
    $i = 0;
    foreach (aauw_oform_pairs($form, $data, $files) as $label => $v) {
        $bg = ($i++ % 2) ? '#ffffff' : '#F4F6F9';
        $h .= '<tr><td style="padding:7px 10px;border-bottom:1px solid #E1E5EB;background:' . $bg . ';color:#0B2346;font-weight:bold;width:38%;vertical-align:top">' . esc_html($label) . '</td><td style="padding:7px 10px;border-bottom:1px solid #E1E5EB;background:' . $bg . ';vertical-align:top">' . ($v === '' ? '<span style="color:#8c8f94">—</span>' : nl2br(esc_html($v))) . '</td></tr>';
    }
    $h .= '</table></div>';
    return $h;
}

/** Email the officers (completed form + spreadsheet of all entries + any files) and confirm to the sender. */
function aauw_oform_notify($form, $entry_id, $data, $files) {
    list($name, $email) = aauw_oform_who($form, $data);
    $to = aauw_form_recipients($form['to']);
    $when = date_i18n('F j, Y \a\t g:i a');
    $view = admin_url('admin.php?page=aauw-entries&form=' . $form['key'] . '&entry=' . $entry_id);
    $lead = '<p>Sent from the website on ' . esc_html($when) . '. Reply to this email to answer ' . esc_html($name) . ' directly. '
          . 'Attached: the completed form below as a spreadsheet of every ' . esc_html(strtolower($form['short'])) . ' received so far' . ($files ? ', plus ' . count($files) . ' file' . (count($files) === 1 ? '' : 's') . ' from the sender' : '') . '. '
          . 'All entries: <a href="' . esc_url($view) . '">Form Entries</a> in the website dashboard (login required).</p>';
    $html = aauw_oform_html($form, $data, $files, $form['title'] . ': ' . $name, $lead);
    $attachments = array();
    foreach ($files as $x) if (!empty($x['path']) && file_exists($x['path'])) $attachments[] = $x['path'];
    $sheet = aauw_entries_spreadsheet_file($form['key']);
    if ($sheet) $attachments[] = $sheet;
    $headers = array('Content-Type: text/html; charset=UTF-8');
    if ($email) $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    wp_mail($to, '[AAUW Ann Arbor website] ' . $form['title'] . ': ' . $name, $html, $headers, $attachments);
    if ($sheet && file_exists($sheet)) @unlink($sheet);
    if ($email && is_email($email)) {
        $lead2 = '<p>Hello ' . esc_html(trim($data['first_name'] ?? $name)) . ',</p><p>This is a copy of what you sent through the AAUW Ann Arbor website on ' . esc_html($when) . '.</p>' . wp_kses_post($form['confirm_note']);
        wp_mail($email, $form['confirm_subject'], aauw_oform_html($form, $data, $files, $form['title'], $lead2) . '<p style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#52606d">AAUW Ann Arbor Inc. (MI) Branch · ' . esc_html(aauw_opt('phone')) . ' · ' . esc_url(home_url('/')) . '</p>', array('Content-Type: text/html; charset=UTF-8'));
    }
}

/* ---------- The spreadsheet: every entry for one form, as an Excel file (or CSV where ZipArchive is missing) ---------- */
function aauw_entries_list($form_key) {
    return get_posts(array('post_type' => 'aauw_entry', 'post_status' => 'private', 'numberposts' => 5000, 'orderby' => 'date', 'order' => 'ASC', 'meta_key' => '_aauw_form', 'meta_value' => $form_key, 'fields' => 'ids'));
}
function aauw_entries_rows($form) {
    $cols = aauw_oform_columns($form);
    $rows = array(array_map(function ($c) { return $c[0]; }, $cols));
    foreach (aauw_entries_list($form['key']) as $id) {
        $d = aauw_entry_data($id); $d['_submitted'] = get_the_date('Y-m-d H:i', $id); $d['_id'] = (string) $id;
        $row = array(); foreach ($cols as $c) $row[] = aauw_oform_cell($d, $c[1]);
        $rows[] = $row;
    }
    return $rows;
}
/** Writes the spreadsheet to a temporary file and returns its path (xlsx when possible, else csv). */
function aauw_entries_spreadsheet_file($form_key) {
    $form = aauw_online_form($form_key); if (!$form) return '';
    $rows = aauw_entries_rows($form);
    $base = sanitize_file_name(strtolower(str_replace(' ', '-', $form['title'])));
    $dir = aauw_oform_private_dir() . '/tmp'; if (!is_dir($dir)) wp_mkdir_p($dir);
    if (class_exists('ZipArchive')) {
        $path = $dir . '/' . $base . '-' . gmdate('Ymd') . '.xlsx';
        if (aauw_xlsx_write($path, $form['title'], $rows)) return $path;
    }
    $path = $dir . '/' . $base . '-' . gmdate('Ymd') . '.csv';
    $fh = fopen($path, 'w'); fwrite($fh, "\xEF\xBB\xBF"); foreach ($rows as $r) fputcsv($fh, $r); fclose($fh);
    return $path;
}
/** A small, dependable .xlsx writer: one sheet, bold frozen header row, filter buttons, sensible column widths. */
function aauw_xlsx_write($path, $sheet_title, $rows) {
    $z = new ZipArchive();
    if ($z->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) return false;
    $x = function ($s) { return htmlspecialchars((string) $s, ENT_XML1 | ENT_COMPAT, 'UTF-8'); };
    $col = function ($n) { $s = ''; $n++; while ($n > 0) { $m = ($n - 1) % 26; $s = chr(65 + $m) . $s; $n = (int) (($n - $m - 1) / 26); } return $s; };
    $ncols = $rows ? count($rows[0]) : 1; $widths = array_fill(0, $ncols, 10);
    foreach ($rows as $r) foreach ($r as $i => $v) { $l = min(60, max(10, mb_strlen((string) $v) + 2)); if ($l > $widths[$i]) $widths[$i] = $l; }
    $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';
    $sheet .= '<sheetViews><sheetView workbookViewId="0" tabSelected="1"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>';
    $sheet .= '<cols>'; foreach ($widths as $i => $w) $sheet .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>'; $sheet .= '</cols><sheetData>';
    foreach ($rows as $ri => $r) {
        $sheet .= '<row r="' . ($ri + 1) . '">';
        foreach ($r as $ci => $v) {
            $ref = $col($ci) . ($ri + 1);
            if ($ri > 0 && $v !== '' && is_numeric($v) && !preg_match('/^0\d/', (string) $v)) $sheet .= '<c r="' . $ref . '"><v>' . $x($v) . '</v></c>';
            else $sheet .= '<c r="' . $ref . '" t="inlineStr"' . ($ri === 0 ? ' s="1"' : '') . '><is><t xml:space="preserve">' . $x($v) . '</t></is></c>';
        }
        $sheet .= '</row>';
    }
    $sheet .= '</sheetData><autoFilter ref="A1:' . $col($ncols - 1) . max(1, count($rows)) . '"/></worksheet>';
    $z->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
    $z->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
    $z->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="' . $x(mb_substr(str_replace(array('/', '\\', '?', '*', '[', ']', ':'), ' ', $sheet_title), 0, 31)) . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $z->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
    $z->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF0B2346"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs></styleSheet>');
    $z->addFromString('xl/worksheets/sheet1.xml', $sheet);
    return $z->close();
}

/* ---------- Totals add up as the person types ---------- */
add_action('wp_footer', function () {
    if (!is_singular() || !has_shortcode(get_post_field('post_content', get_queried_object_id()), 'aauw_online_form')) return;
    ?><script>(function(){document.querySelectorAll('.oform .otable[data-total]').forEach(function(t){var out=t.querySelector('[data-total-out]');if(!out)return;function sum(){var s=0;t.querySelectorAll('input[data-sum="'+t.getAttribute('data-total')+'"]').forEach(function(i){var v=parseFloat(i.value);if(!isNaN(v))s+=v;});out.textContent='$'+s.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g,',');}t.addEventListener('input',sum);sum();});
    var err=document.getElementById('form-errors');if(err)err.focus();var ok=document.getElementById('form-done');if(ok)ok.focus();
    document.querySelectorAll('.oform form').forEach(function(f){f.addEventListener('submit',function(e){var bad=f.querySelector(':invalid');if(bad){e.preventDefault();var box=bad.closest('.field')||bad;box.classList.add('is-invalid');bad.focus();if(bad.reportValidity)bad.reportValidity();}});});})();</script><?php
});
