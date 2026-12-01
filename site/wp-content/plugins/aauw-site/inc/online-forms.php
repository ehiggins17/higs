<?php
if (!defined('ABSPATH')) exit;

/**
 * Online forms: Branch Membership Application, Community Member Form, Book Sale Volunteer Sign-up,
 * Reimbursement Request, Travel Expense Report (requested by the branch, November 2026).
 *
 * Each form is placed on a page with the shortcode [aauw_online_form key="membership"].
 * Every submission is (1) saved under Form Entries in the dashboard, (2) emailed to the officers named in
 * Site Settings as a completed form, with the running spreadsheet of all entries attached, and
 * (3) optionally copied to the person who filled it in.
 */

/* ---------------------------------------------------------------------------------------------
 * Form definitions
 * ------------------------------------------------------------------------------------------- */
function aauw_oform_defs() {
    $name_row  = array('row', '1fr 1fr', array(
        array('type' => 'text', 'name' => 'first_name', 'label' => 'First name', 'req' => 1, 'auto' => 'given-name'),
        array('type' => 'text', 'name' => 'last_name', 'label' => 'Last name', 'req' => 1, 'auto' => 'family-name'),
    ));
    $reach_row = array('row', '1fr 1fr', array(
        array('type' => 'email', 'name' => 'email', 'label' => 'Email', 'req' => 1, 'auto' => 'email'),
        array('type' => 'tel', 'name' => 'phone', 'label' => 'Phone', 'req' => 1, 'auto' => 'tel'),
    ));
    $street_row = array('row', '2fr 1fr', array(
        array('type' => 'text', 'name' => 'street', 'label' => 'Street address', 'req' => 1, 'auto' => 'address-line1'),
        array('type' => 'text', 'name' => 'apt', 'label' => 'Apt. or unit', 'auto' => 'address-line2'),
    ));
    $city_row = function ($zip_label) {
        return array('row', '2fr 1fr 1fr', array(
            array('type' => 'text', 'name' => 'city', 'label' => 'City', 'req' => 1, 'auto' => 'address-level2'),
            array('type' => 'text', 'name' => 'state', 'label' => 'State', 'req' => 1, 'auto' => 'address-level1', 'value' => 'MI'),
            array('type' => 'text', 'name' => 'zip', 'label' => $zip_label, 'req' => 1, 'auto' => 'postal-code'),
        ));
    };
    $pay = array('type' => 'radio', 'name' => 'payment', 'label' => 'How will you pay?', 'req' => 1, 'options' => array('I will mail a check to the Dues Treasurer', 'I will bring a check to a branch program'));
    $sign = array('type' => 'text', 'name' => 'signature', 'label' => 'Type your full name as your signature', 'req' => 1, 'auto' => 'name', 'csv' => 'Signature');
    $mail = esc_html(aauw_opt('mail'));

    return array(
        'membership' => array(
            'title' => 'Branch Membership Application', 'noun' => 'Membership application', 'to' => 'to_membership', 'button' => 'Send my application',
            'to_label' => 'Membership Vice Presidents and Dues Treasurer', 'first_group' => 'Application',
            'summary' => function ($d) { return trim($d['kind'] . ' · ' . strtok((string) $d['dues'], ':'), ' ·'); },
            'glance' => function ($d) { return array(array('Applying as', $d['kind']), array('Category', strtok((string) $d['dues'], ':')), array('Payment', aauw_oform_pay_short($d['payment']))); },
            'intro' => '<p>For new members and for renewing members. It takes about five minutes. Dues for July 1, 2026 – June 30, 2027 are <strong>$115</strong>; new members joining at a Branch Program after September 1 pay the <strong>$77</strong> Shape the Future rate. <a href="' . esc_url(home_url('/join/#dues')) . '">All membership categories and dues</a>.</p>',
            'thanks' => '<p>Your application is on its way to the Membership Vice Presidents and the Dues Treasurer. To finish joining, make your dues check payable to <strong>AAUW-Ann Arbor</strong> and mail it to ' . $mail . ', or bring it to a branch program.</p>',
            'fields' => array(
                array('type' => 'radio', 'name' => 'kind', 'label' => 'I am applying as a', 'req' => 1, 'options' => array('New member', 'Renewing member')),
                array('section', 'About you', 'Your name as you wish it to be listed in the branch Directory.'),
                $name_row, $street_row, $city_row('Zip+4'),
                array('row', '1fr 1fr', array(
                    array('type' => 'tel', 'name' => 'phone', 'label' => 'Preferred phone', 'req' => 1, 'auto' => 'tel'),
                    array('type' => 'email', 'name' => 'email', 'label' => 'Email', 'req' => 1, 'auto' => 'email', 'hint' => 'May be used to send you text messages about branch events.'),
                )),
                array('section', 'Post-secondary education', 'At least 48 credit hours from an accredited institution. Add a second school if you like.'),
                array('row', '3fr 1fr', array(
                    array('type' => 'text', 'name' => 'school1', 'label' => 'College or university', 'req' => 1),
                    array('type' => 'text', 'name' => 'school1_state', 'label' => 'State', 'csv' => 'College 1 state'),
                )),
                array('row', '3fr 1fr', array(
                    array('type' => 'text', 'name' => 'school2', 'label' => 'Second college or university (optional)'),
                    array('type' => 'text', 'name' => 'school2_state', 'label' => 'State', 'csv' => 'College 2 state'),
                )),
                array('section', 'Your AAUW history', ''),
                array('type' => 'radio', 'name' => 'prior', 'label' => 'Prior AAUW member?', 'req' => 1, 'options' => array('No', 'Yes')),
                array('row', '1fr 1fr', array(
                    array('type' => 'text', 'name' => 'prior_year', 'label' => 'If yes, year joined'),
                    array('type' => 'text', 'name' => 'prior_where', 'label' => 'If not in Ann Arbor, where?'),
                )),
                array('type' => 'text', 'name' => 'how_heard', 'label' => 'How did you learn about AAUW Ann Arbor?'),
                array('section', 'Volunteer opportunities', 'Please check all that apply. Members make the branch run, and there is a place for every talent.'),
                array('type' => 'checkbox', 'name' => 'volunteer', 'label' => 'I might help with', 'options' => array(
                    'Raising funds for scholarships excites me: I might help with the Book Sale and/or the Mah-Jongg Tournament. I may have other ideas, too.',
                    'I want to support girls interested in STEM fields (Girls Group, Digital Divas). How can I help?',
                    'The More the Merrier is my thing: maybe I could help promote diversity in the branch.',
                    'I do social media: maybe I could help get the word out about AAUW (national, state, and branch).',
                    'Branch meetings sound like fun: I might be able to help with planning and organizing.',
                    'Rules and regs make sense to me: maybe I could help the branch with business aspects.',
                    'Numbers are my thing: I might be willing to help with financial matters.',
                    'I have some experience with publishing: could I help with the directory and/or newsletter?',
                )),
                array('section', 'Dues', 'July 1, 2026 – June 30, 2027. Regular dues include national, state, and branch membership.'),
                array('type' => 'radio', 'name' => 'dues', 'label' => 'Membership category', 'req' => 1, 'options' => array(
                    'Regular membership, $115',
                    'Shape the Future, $77: new members joining at a Branch Program after September 1',
                    'Life Member, $39: lifetime national dues already paid; state and branch dues only',
                    'In-State Dual Member, $24: national and state dues paid through another Michigan branch',
                    'Out-of-State Dual Member, $39: national and state dues paid through a branch outside Michigan',
                )),
                $pay,
                array('note', 'Both AAUW (founded 1881) and AAUW Ann Arbor Branch, Inc. (founded 1902) are 501(c)(3) nonprofit organizations. Of your $115 in dues, $100 is tax deductible as a charitable contribution; for Shape the Future members, $62.'),
                array('section', 'Confirm and sign', ''),
                array('type' => 'consent', 'name' => 'eligible', 'label' => 'I am a graduate with an associate or equivalent (for example, RN), baccalaureate, or higher degree from a qualified educational institution, and the information above is correct.', 'csv' => 'Confirmed eligible'),
                $sign,
            ),
        ),
        'community' => array(
            'title' => 'Community Member Form', 'noun' => 'Community member form', 'to' => 'to_membership', 'button' => 'Send my form',
            'to_label' => 'Membership Vice Presidents and Dues Treasurer', 'first_group' => 'About you',
            'summary' => function ($d) { return 'Community Member · $24 annual branch dues'; },
            'glance' => function ($d) { return array(array('Dues', '$24 a year'), array('Payment', aauw_oform_pay_short($d['payment'])), array('Holds a degree', $d['degree'])); },
            'intro' => '<p>Community membership in the AAUW Ann Arbor branch is open to anyone who supports the mission of AAUW (to advance gender equity through research, education, and advocacy) but does not hold the associate, baccalaureate, or higher degree that regular membership requires. Community members pay annual branch dues of <strong>$24</strong> and may take part in all branch activities open to regular members, including interest groups, but may not vote, hold office, or serve on committees.</p>',
            'thanks' => '<p>Your form is on its way to the Membership Vice Presidents and the Dues Treasurer. To finish, make your $24 dues check payable to <strong>AAUW-Ann Arbor</strong> and mail it to ' . $mail . ', or bring it to a branch program.</p>',
            'fields' => array(
                array('section', 'About you', 'Your first name as you wish it to be listed.'),
                $name_row, $street_row, $city_row('9-digit zip code'),
                array('row', '1fr 1fr', array(
                    array('type' => 'tel', 'name' => 'phone', 'label' => 'Preferred phone', 'req' => 1, 'auto' => 'tel'),
                    array('type' => 'tel', 'name' => 'phone2', 'label' => 'Alternate phone'),
                )),
                array('type' => 'email', 'name' => 'email', 'label' => 'Email', 'req' => 1, 'auto' => 'email'),
                array('section', 'Eligibility', ''),
                array('type' => 'radio', 'name' => 'degree', 'label' => 'Do you have an associate, bachelor\'s, or higher degree?', 'req' => 1, 'options' => array('No', 'Yes'), 'hint' => 'If yes, you qualify for regular membership instead; see the <a href="' . esc_url(home_url('/join/apply/')) . '">Branch Membership Application</a>.'),
                array('type' => 'radio', 'name' => 'prior', 'label' => 'Prior community member of AAUW Ann Arbor?', 'req' => 1, 'options' => array('No', 'Yes')),
                array('type' => 'text', 'name' => 'prior_when', 'label' => 'If yes, when?'),
                array('section', 'Dues', 'Annual dues: $24, payable by check to AAUW-Ann Arbor. Community membership does not include national AAUW or AAUW Michigan membership.'),
                $pay,
                array('section', 'Confirm and sign', ''),
                array('type' => 'consent', 'name' => 'agree', 'label' => 'I support the AAUW mission, and the information above is correct.', 'csv' => 'Supports the mission'),
                $sign,
            ),
        ),
        /* The three forms below follow the branch's paper forms (Members > Forms on the old site):
           "Book Sorting and Sale Volunteer Sign-up Form", "Reimbursement Request Form" (rev. July 2018) with its
           "Category listings", and "Travel Expense Report" (rev. Dec. 2013). */
        'booksale' => array(
            'title' => 'Book Sale Volunteer Sign-up', 'noun' => 'Book sale volunteer', 'to' => 'to_booksale', 'button' => 'Sign me up',
            'to_label' => 'Book Sale Co-Chairs', 'first_group' => 'Volunteer',
            'summary' => function ($d) { $n = count((array) $d['sorting']) + count((array) $d['sale']); return $n . ($n === 1 ? ' job' : ' jobs') . ' selected' . ((string) $d['give'] !== '' ? ' · donation' : ''); },
            'glance' => function ($d) { return array(array('Sorting jobs', (string) count((array) $d['sorting'])), array('Sale jobs', (string) count((array) $d['sale'])), array('Sale shifts', (string) count((array) $d['shifts']))); },
            'intro' => '<p>Our annual Used Book Sale funds scholarships for women at the U of M, EMU, and WCC, and supports AAUW Funds. Your involvement is very important! Check every job you would like to do, and the Book Sale Co-Chairs will be in touch with dates and details.</p>',
            'thanks' => '<p>Thank you for offering to help. Your sign-up is on its way to the Book Sale Co-Chairs, and one of them will be in touch.</p>',
            'fields' => array(
                $name_row, $reach_row,
                array('section', 'Sorting, June and July', 'Books are donated and sorted on Mondays, Thursdays, and Saturdays, 10:00 am to 2:00 pm. Please check all the jobs you would like to do.'),
                array('type' => 'checkbox', 'name' => 'sorting', 'label' => 'Sorting volunteer jobs', 'options' => array(
                    'Rough sorting',
                    'Triage',
                    'Greeting donors: I can help lift boxes from cars',
                    'Greeting donors, but no lifting',
                    'Breaking down and making up boxes',
                    'Cleaning the site at the end of sorting',
                    'Moving sorting and sale supplies to or from storage (moderate lifting required)',
                )),
                array('type' => 'checkbox', 'name' => 'pickup', 'label' => 'I can collect bags of books offsite in the', 'options' => array('Northeast', 'Northwest', 'Southeast', 'Southwest')),
                array('type' => 'checkbox', 'name' => 'interests', 'label' => 'Preferred areas of interest', 'options' => array('Fiction/Literature', 'Music', 'Languages', 'History', 'Children', 'Cookbooks', 'CDs/DVDs', 'Art/Architecture', 'Journals/gift books', 'Wherever needed')),
                array('type' => 'text', 'name' => 'favorite', 'label' => 'Favorite category, if any (optional)'),
                array('section', 'The sale, in September', 'Three sale days, Friday through Sunday, at Washtenaw Community College, with set-up the Thursday before.'),
                array('type' => 'checkbox', 'name' => 'sale', 'label' => 'Sale jobs I would like to do', 'options' => array(
                    'Set-up on the Thursday before the sale: unpack boxes and organize the site',
                    'Cashier: collect money from customers and dealers',
                    'Credit card Square reader: a 30-minute training session is held before the sale',
                    'Floor walker: help customers find books, answer questions, shelve and straighten books',
                    'Greeter and exit checker: greet people coming in, thank customers and check receipts as they leave',
                    'Membership table: help members and invite prospective ones to join',
                    'Clean-up on Sunday after the sale closes',
                )),
                array('type' => 'checkbox', 'name' => 'shifts', 'label' => 'When I can work at the sale', 'options' => array(
                    'Friday, 8:00 to 10:00 am', 'Friday, 10:00 am to 12:30 pm', 'Friday, 12:30 to 3:00 pm', 'Friday, 3:00 to 5:30 pm', 'Friday, 5:30 to 8:00 pm',
                    'Saturday, 10:00 am to 12:30 pm', 'Saturday, 12:30 to 3:00 pm', 'Saturday, 3:00 to 5:30 pm', 'Saturday, 5:30 to 8:00 pm',
                    'Sunday, 10:00 am to 12:30 pm', 'Sunday, 12:30 to 3:00 pm',
                )),
                array('type' => 'text', 'name' => 'shifts_other', 'label' => 'Other times I could work (optional)'),
                array('section', 'Supporting the sale with a gift', 'Optional. Make your check payable to AAUW-Ann Arbor Branch, write "donation to the Book Sale" on the memo line, and mail it to ' . aauw_opt('mail') . '.'),
                array('type' => 'radio', 'name' => 'give', 'label' => 'A donation (optional)', 'options' => array(
                    'I cannot work at sorting or the sale this year, but I am supporting the Book Sale by mailing a check',
                    'I am volunteering to work on the sale and would also like to donate by sending a check',
                )),
                array('type' => 'money', 'name' => 'donation', 'label' => 'Amount of the check (optional)'),
                array('note', 'AAUW-Ann Arbor Branch is a 501(c)(3) public charity. Your donation is tax deductible to the extent provided by law.'),
                array('type' => 'textarea', 'name' => 'notes', 'label' => 'Anything else we should know? (optional)'),
            ),
        ),
        'reimbursement' => array(
            'title' => 'Reimbursement Request', 'noun' => 'Reimbursement request', 'to' => 'to_finance', 'button' => 'Send my request', 'private' => 1, 'print' => 1,
            'to_label' => 'Finance Treasurer', 'first_group' => 'Requested by',
            'summary' => function ($d) { return $d['category'] . ' · ' . aauw_oform_total($d['expenses']); },
            'glance' => function ($d) { $n = count((array) $d['receipts']); return array(array('Total', aauw_oform_total($d['expenses'])), array('Category', $d['category']), array('Receipts', $n . ($n === 1 ? ' file' : ' files'))); },
            'intro' => '<p>For branch and Book Sale expenses you have paid yourself. List each purchase, attach all the receipts, and the Finance Treasurer will mail a check to the address you give.</p>',
            'thanks' => '<p>Your request and receipts are on their way to the Finance Treasurer, who will mail a check to the address you gave.</p>',
            'fields' => array(
                $name_row, $reach_row, $street_row, $city_row('Zip'),
                array('section', 'Your committee position', ''),
                array('row', '1fr 1fr', array(
                    array('type' => 'select', 'name' => 'committee', 'label' => 'Associated committee', 'req' => 1, 'options' => array('Executive Committee', 'Appointed Directors', 'Appointed Chairs/Committees', 'Book Sale')),
                    array('type' => 'text', 'name' => 'position', 'label' => 'Your position', 'req' => 1),
                )),
                array('section', 'What you bought', 'More than one purchase may be listed.'),
                array('type' => 'select', 'name' => 'category', 'label' => 'Expense category', 'req' => 1, 'hint' => 'From the branch\'s category listings for reimbursement requests. If your purchases fall under more than one category, name the category in each description below.', 'options' => array(
                    'Branch: Interest Groups & Open House', 'Branch: Officer/Director/Chair', 'Branch: Luncheons (winter/spring)', 'Branch: President\'s Discretionary Fund', 'Branch: Evening Programs', 'Branch: Social/Name Tags',
                    'Branch: National Convention Expenses', 'Branch: State Convention/Conference Incentive', 'Branch: NCCWSL', 'Branch: Digital Divas', 'Branch: Other Initiatives', 'Branch: Miscellaneous',
                    'Book Sale publicity: Postage/Spring Mailing', 'Book Sale publicity: Printing (flyers/bookmarks)', 'Book Sale publicity: Miscellaneous',
                    'Book Sale sorting: Labels/Housekeeping/Supplies', 'Book Sale sorting: Copying', 'Book Sale sorting: Recycle permit', 'Book Sale sorting: Truck rental (July-Aug)', 'Book Sale sorting: Rental (Saline moves)', 'Book Sale sorting: Labor (Saline moves)', 'Book Sale sorting: Equipment', 'Book Sale sorting: Miscellaneous',
                    'Book Sale, the sale: Printing (flyers/price list)', 'Book Sale, the sale: Printing (sales receipts)', 'Book Sale, the sale: Truck rental (move to Saline)', 'Book Sale, the sale: Dolly/Hand Truck rental', 'Book Sale, the sale: Hardware/Software', 'Book Sale, the sale: Miscellaneous',
                )),
                array('type' => 'text', 'name' => 'purpose', 'label' => 'Reason for purchase', 'req' => 1),
                array('type' => 'table', 'name' => 'expenses', 'label' => 'Each item', 'req' => 1, 'rows' => 6, 'cols' => array('date' => array('Date', 'date'), 'item' => array('Description', 'text'), 'amount' => array('Amount', 'money'))),
                array('type' => 'file', 'name' => 'receipts', 'label' => 'Receipts', 'req' => 1, 'hint' => 'Attach all applicable receipts: photos or PDFs, up to six files, 8 MB each.'),
                array('type' => 'textarea', 'name' => 'notes', 'label' => 'Additional information (optional)'),
                array('type' => 'consent', 'name' => 'certify', 'label' => 'These expenses were for branch business, I paid them myself, and they are not being reimbursed from any other source.', 'csv' => 'Certified'),
                $sign,
            ),
        ),
        'travel' => array(
            'title' => 'Travel Expense Report', 'noun' => 'Travel expense report', 'to' => 'to_finance', 'button' => 'Send my report', 'private' => 1, 'print' => 1,
            'to_label' => 'Finance Treasurer', 'first_group' => 'Submitted by',
            'summary' => function ($d) { return trim($d['purpose'] . ' · ' . aauw_oform_total($d['costs']), ' ·'); },
            'glance' => function ($d) { $t = (float) str_replace(array('$', ','), '', aauw_oform_total($d['costs'])); return array(array('Total expenses', '$' . number_format($t, 2)), array('Dates', aauw_oform_dates($d['date_from'], $d['date_to'])), array('Balance due', '$' . number_format($t - (float) $d['advance'], 2))); },
            'intro' => '<p>To be reimbursed for travel on branch business, such as a convention or conference. Send this report, with your receipts, to the Finance Treasurer <strong>within 30 days</strong> after the conference ends. Receipts are required for flights, hotel, and registration.</p>',
            'thanks' => '<p>Your travel expense report and receipts are on their way to the Finance Treasurer, who will mail a check to the address you gave.</p>',
            'fields' => array(
                $name_row, $reach_row, $street_row, $city_row('Zip'),
                array('section', 'The trip', ''),
                array('type' => 'text', 'name' => 'purpose', 'label' => 'Purpose of the trip', 'req' => 1, 'hint' => 'For example, the AAUW Michigan state convention.'),
                array('row', '1fr 1fr', array(
                    array('type' => 'text', 'name' => 'travel_from', 'label' => 'Travel from', 'req' => 1),
                    array('type' => 'text', 'name' => 'travel_to', 'label' => 'Travel to', 'req' => 1),
                )),
                array('row', '1fr 1fr', array(
                    array('type' => 'date', 'name' => 'date_from', 'label' => 'First day of travel', 'req' => 1),
                    array('type' => 'date', 'name' => 'date_to', 'label' => 'Last day of travel', 'req' => 1),
                )),
                array('section', 'Expenses', 'Enter the total for each kind of expense, with the dates and details beside it.'),
                array('type' => 'table', 'name' => 'costs', 'label' => 'Expenses', 'req' => 1, 'fixed' => array('Airfare', 'Hotel', 'Meals', 'Transportation (30 cents a mile, taxi, parking, tolls)', 'Phone/Internet', 'Tips', 'Other (please specify)'), 'first' => 'Expense', 'cols' => array('note' => array('Dates and details', 'text'), 'amount' => array('Amount', 'money'))),
                array('type' => 'text', 'name' => 'mileage', 'label' => 'Mileage in your own car (optional)', 'hint' => 'How many miles, and from where to where; for example, 62 miles, home to the airport and back.'),
                array('type' => 'text', 'name' => 'meals_covered', 'label' => 'Meals covered by the conference (optional)', 'hint' => 'A per diem may be used as you wish, for food, tips, and other incidental expenses. Travel days are reimbursed at half the per diem rate. The rate depends on the city; look it up at <a href="https://www.gsa.gov/perdiem">gsa.gov/perdiem</a>. If the conference covered a meal, subtract $10 for breakfast, $20 for lunch, or $30 for dinner.'),
                array('type' => 'textarea', 'name' => 'shared', 'label' => 'Shared expenses (optional)', 'hint' => 'If a room or meal was shared, or a receipt covers more than one person, list everyone included and how it was split.'),
                array('type' => 'money', 'name' => 'advance', 'label' => 'Travel advance already received (optional)'),
                array('type' => 'file', 'name' => 'receipts', 'label' => 'Receipts', 'req' => 1, 'hint' => 'Photos or PDFs of each receipt, up to six files, 8 MB each. Reimbursement cannot be made without receipts.'),
                array('type' => 'textarea', 'name' => 'notes', 'label' => 'Notes (optional)'),
                array('type' => 'consent', 'name' => 'certify', 'label' => 'These expenses were for branch travel, I paid them myself, and they are not being reimbursed from any other source.', 'csv' => 'Certified'),
                $sign,
            ),
        ),
        'website' => array(
            'title' => 'Website Update Request', 'noun' => 'Website update request', 'to' => 'to_website', 'button' => 'Send my request', 'private' => 1,
            'to_label' => 'Website and Social Media Coordinator', 'first_group' => 'Requested by',
            'summary' => function ($d) { return trim($d['kind'] . ' · ' . $d['page'], ' ·'); },
            'glance' => function ($d) { $n = count((array) $d['files']); return array(array('Page', $d['page']), array('Change', $d['kind']), array('Needed', $d['when']), array('Attachments', $n ? $n . ($n === 1 ? ' file' : ' files') : 'none')); },
            'intro' => '<p>Spotted something on the website that is out of date, wrong, or missing? Tell us here. Your request goes straight to the Website and Social Media Coordinator, who will make the change or get back to you with a question. Paste the exact wording you want, and attach a photo or screenshot if it helps.</p>',
            'thanks' => '<p>Your request is on its way to the Website and Social Media Coordinator. You will hear back once the change is made or if there is a question.</p>',
            'fields' => array(
                $name_row,
                array('row', '1fr 1fr', array(
                    array('type' => 'email', 'name' => 'email', 'label' => 'Email', 'req' => 1, 'auto' => 'email'),
                    array('type' => 'tel', 'name' => 'phone', 'label' => 'Phone (optional)', 'auto' => 'tel'),
                )),
                array('section', 'What needs to change', ''),
                array('type' => 'text', 'name' => 'page', 'label' => 'Which page or section?', 'req' => 1, 'hint' => 'The page name, or paste its web address; for example, Interest groups, or the Officers and board page.'),
                array('type' => 'select', 'name' => 'kind', 'label' => 'Kind of change', 'req' => 1, 'options' => array('Correct a fact, date, name, or wording', 'Add something new', 'Remove something', 'Replace or add a photo or file', 'Something is broken or not working', 'Other')),
                array('type' => 'textarea', 'name' => 'change', 'label' => 'What should it say or show instead?', 'req' => 1, 'hint' => 'Paste the exact wording you want on the page, or describe the change. The more exact, the faster it goes up.'),
                array('type' => 'select', 'name' => 'when', 'label' => 'When is it needed?', 'req' => 1, 'options' => array('Whenever possible', 'Before the next Connections goes out', 'Before a specific date (say which, in the notes)', 'Urgent: today or tomorrow')),
                array('type' => 'file', 'name' => 'files', 'label' => 'Screenshot, photo, or file (optional)', 'hint' => 'Up to six photos or PDFs, 8 MB each. A screenshot of the page with the problem circled is ideal.'),
                array('type' => 'textarea', 'name' => 'notes', 'label' => 'Anything else (optional)', 'hint' => 'A date it must be up by, who else to check with, or where the correct information comes from.'),
            ),
        ),
    );
}
/** The printable version offered beside a form, if any ("Prefer paper?"). Editors can change these two links in Site Settings later if needed. */
function aauw_oform_paper($key) {
    if ($key === 'membership') return array('https://drive.google.com/file/d/1i-iLoqGVqGLP07IbJmOH3k7Ca8hMn2j3/view', 'Prefer paper? Print the 2026–27 application');
    if ($key === 'community') { $u = aauw_oform_media_url('Community-Membership-in-Branch-PDF.pdf'); return $u ? array($u, 'Prefer paper? Print the form') : null; }
    return null;
}
function aauw_oform_media_url($filename) {
    global $wpdb;
    $id = $wpdb->get_var($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1", '%' . $wpdb->esc_like($filename)));
    return $id ? wp_get_attachment_url($id) : '';
}
/** Every answerable field of a form, in order (rows flattened; headings and notes left out). */
function aauw_oform_inputs($def) {
    $out = array();
    foreach ($def['fields'] as $f) {
        if (isset($f[0]) && $f[0] === 'row') { foreach ($f[2] as $g) $out[] = $g; }
        elseif (isset($f['type'])) $out[] = $f;
    }
    return $out;
}
function aauw_oform_token($key, $t) { return substr(hash_hmac('sha256', $key . '|' . $t, wp_salt('nonce')), 0, 32); }
function aauw_oform_file_types() { return array('pdf' => 'application/pdf', 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'heic' => 'image/heic'); }

/* ---------------------------------------------------------------------------------------------
 * The form on the page
 * ------------------------------------------------------------------------------------------- */
function aauw_oform_field_html($f, $old) {
    $n = $f['name']; $id = 'f-' . $n; $req = !empty($f['req']);
    $star = $req ? ' <span class="req" aria-hidden="true">*</span>' : '';
    $val = isset($old[$n]) ? $old[$n] : (isset($f['value']) ? $f['value'] : '');
    $hint = !empty($f['hint']) ? '<p class="hint" id="' . esc_attr($id) . '-help">' . wp_kses($f['hint'], array('a' => array('href' => array()))) . '</p>' : '';
    $describe = $hint ? ' aria-describedby="' . esc_attr($id) . '-help"' : '';
    $auto = !empty($f['auto']) ? ' autocomplete="' . esc_attr($f['auto']) . '"' : '';
    $r = $req ? ' required' : '';
    switch ($f['type']) {
        case 'radio': case 'checkbox':
            $h = '<fieldset class="field" id="' . esc_attr($id) . '"><legend>' . esc_html($f['label']) . $star . '</legend>' . $hint . '<div class="choices">';
            foreach ($f['options'] as $o) {
                $on = $f['type'] === 'radio' ? ((string) $val === $o) : (is_array($val) && in_array($o, $val, true));
                $h .= '<label><input type="' . $f['type'] . '" name="' . esc_attr($n) . ($f['type'] === 'checkbox' ? '[]' : '') . '" value="' . esc_attr($o) . '"' . ($f['type'] === 'radio' ? $r : '') . ($on ? ' checked' : '') . '> <span>' . esc_html($o) . '</span></label>';
            }
            return $h . '</div></fieldset>';
        case 'consent':
            return '<div class="consent field"><label class="check" for="' . esc_attr($id) . '"><input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($n) . '" value="Yes" required' . ($val === 'Yes' ? ' checked' : '') . '> ' . esc_html($f['label']) . ' <span class="req" aria-hidden="true">*</span></label></div>';
        case 'select':
            $h = '<div class="field"><label for="' . esc_attr($id) . '">' . esc_html($f['label']) . $star . '</label>' . $hint . '<select id="' . esc_attr($id) . '" name="' . esc_attr($n) . '"' . $r . $describe . '><option value="">Choose one</option>';
            foreach ($f['options'] as $o) $h .= '<option' . ((string) $val === $o ? ' selected' : '') . '>' . esc_html($o) . '</option>';
            return $h . '</select></div>';
        case 'textarea':
            return '<div class="field"><label for="' . esc_attr($id) . '">' . esc_html($f['label']) . $star . '</label>' . $hint . '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($n) . '" rows="' . (int) (isset($f['rows']) ? $f['rows'] : 3) . '" style="min-height:0"' . $r . $auto . $describe . '>' . esc_textarea(is_string($val) ? $val : '') . '</textarea></div>';
        case 'file':
            return '<div class="field"><label for="' . esc_attr($id) . '">' . esc_html($f['label']) . $star . '</label>' . $hint . '<input type="file" id="' . esc_attr($id) . '" name="' . esc_attr($n) . '[]" multiple accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.heic,image/*,application/pdf"' . $r . $describe . '></div>';
        case 'money':
            return '<div class="field"><label for="' . esc_attr($id) . '">' . esc_html($f['label']) . $star . '</label>' . $hint . '<span class="money"><input type="number" step="0.01" min="0" inputmode="decimal" id="' . esc_attr($id) . '" name="' . esc_attr($n) . '" value="' . esc_attr(is_string($val) ? $val : '') . '"' . $r . $describe . '></span></div>';
        case 'table':
            $fixed = isset($f['fixed']) ? $f['fixed'] : null; $rows = $fixed ? count($fixed) : (int) $f['rows'];
            $h = '<div class="field" id="' . esc_attr($id) . '"><span class="label-like" style="display:block;font-weight:600;color:var(--navy);margin-bottom:.35rem">' . esc_html($f['label']) . $star . '</span><div class="table-wrap"><table class="otable" data-total="amount"><thead><tr>';
            if ($fixed) $h .= '<th scope="col">' . esc_html($f['first']) . '</th>';
            foreach ($f['cols'] as $c) $h .= '<th scope="col">' . esc_html($c[0]) . '</th>';
            $h .= '</tr></thead><tbody>';
            for ($i = 0; $i < $rows; $i++) {
                $h .= '<tr>'; $who = $fixed ? $fixed[$i] : 'Row ' . ($i + 1);
                if ($fixed) $h .= '<td>' . esc_html($fixed[$i]) . '</td>';
                foreach ($f['cols'] as $ck => $c) {
                    $v = (is_array($val) && isset($val[$i][$ck])) ? $val[$i][$ck] : '';
                    $nm = esc_attr($n . '[' . $i . '][' . $ck . ']'); $al = esc_attr($who . ': ' . $c[0]);
                    if ($c[1] === 'money') $h .= '<td><span class="money"><input type="number" step="0.01" min="0" inputmode="decimal" name="' . $nm . '" value="' . esc_attr($v) . '" aria-label="' . $al . '" data-sum="amount"></span></td>';
                    else $h .= '<td><input type="' . ($c[1] === 'date' ? 'date' : 'text') . '" name="' . $nm . '" value="' . esc_attr($v) . '" aria-label="' . $al . '"></td>';
                }
                $h .= '</tr>';
            }
            $span = count($f['cols']) - 1 + ($fixed ? 1 : 0);
            return $h . '</tbody><tfoot><tr><td colspan="' . $span . '" class="total">Total</td><td class="total" data-total-out>$0.00</td></tr></tfoot></table></div></div>';
        default:
            $type = in_array($f['type'], array('email', 'tel', 'date'), true) ? $f['type'] : 'text';
            return '<div class="field"><label for="' . esc_attr($id) . '">' . esc_html($f['label']) . $star . '</label>' . $hint . '<input type="' . $type . '" id="' . esc_attr($id) . '" name="' . esc_attr($n) . '" value="' . esc_attr(is_string($val) ? $val : '') . '"' . $r . $auto . $describe . '></div>';
    }
}

function aauw_oform_shortcode($atts) {
    $atts = shortcode_atts(array('key' => ''), $atts);
    $defs = aauw_oform_defs(); $key = $atts['key'];
    if (!isset($defs[$key])) return '';
    $def = $defs[$key];
    $h = '<div class="oform" id="oform-' . esc_attr($key) . '">';
    if (isset($_GET['sent']) && $_GET['sent'] === $key) {
        return $h . '<div class="notice--ok" role="status" tabindex="-1" id="form-success"><h2>Thank you. We have your ' . esc_html(lcfirst($def['noun'])) . '.</h2>' . $def['thanks'] . (aauw_opt('forms_copy') !== 'no' ? '<p>A copy of your answers has been emailed to you. If it does not arrive, check your spam folder.</p>' : '') . '</div></div>';
    }
    $state = array('errors' => array(), 'old' => array());
    if (isset($_GET['fe'])) { $s = get_transient('aauw_of_' . preg_replace('/[^a-z0-9]/', '', (string) $_GET['fe'])); if (is_array($s) && isset($s['key']) && $s['key'] === $key) $state = $s; }
    $h .= $def['intro'];
    $paper = aauw_oform_paper($key);
    if ($paper) $h .= '<p class="oform__paper"><a href="' . esc_url($paper[0]) . '" rel="noopener">' . esc_html($paper[1]) . '</a>.</p>';
    $can_print = !empty($def['print']);
    if ($can_print) $h .= '<p class="oform__paper">Handing it in on paper? Fill in the form, then choose <strong>Print this form</strong> at the bottom of the page.</p>';
    if ($state['errors']) {
        $h .= '<div class="errors" role="alert" tabindex="-1" id="form-errors"><strong>Please check the following and send the form again.</strong><ul>';
        foreach ($state['errors'] as $e) $h .= '<li>' . esc_html($e) . '</li>';
        $h .= '</ul></div>';
    }
    $t = time(); $has_file = false;
    foreach (aauw_oform_inputs($def) as $f) if ($f['type'] === 'file') $has_file = true;
    $h .= '<form name="' . esc_attr($key) . '" method="POST" action="' . esc_url(admin_url('admin-post.php')) . '"' . ($has_file ? ' enctype="multipart/form-data"' : '') . '>';
    $h .= '<input type="hidden" name="action" value="aauw_online_form"><input type="hidden" name="form_key" value="' . esc_attr($key) . '"><input type="hidden" name="page_id" value="' . (int) get_the_ID() . '"><input type="hidden" name="t" value="' . $t . '"><input type="hidden" name="h" value="' . esc_attr(aauw_oform_token($key, $t)) . '">';
    $h .= '<p class="honeypot"><label>Leave this field empty <input name="company" tabindex="-1" autocomplete="off"></label></p>';
    foreach ($def['fields'] as $f) {
        if (isset($f[0]) && $f[0] === 'section') $h .= '<div class="oform__section"><h2>' . esc_html($f[1]) . '</h2>' . ($f[2] !== '' ? '<p>' . esc_html($f[2]) . '</p>' : '') . '</div>';
        elseif (isset($f[0]) && $f[0] === 'note') $h .= '<p class="hint">' . esc_html($f[1]) . '</p>';
        elseif (isset($f[0]) && $f[0] === 'row') { $h .= '<div class="field field--row" style="--cols:' . esc_attr($f[1]) . '">'; foreach ($f[2] as $g) $h .= aauw_oform_field_html($g, $state['old']); $h .= '</div>'; }
        else $h .= aauw_oform_field_html($f, $state['old']);
    }
    $h .= '<p class="hint"><span class="req">*</span> Required</p>';
    if ($can_print) {
        $to = isset($def['to_label']) ? $def['to_label'] : '';
        $h .= '<div class="oform__actions"><button class="btn btn--red btn--lg" type="submit">' . esc_html($def['button']) . '</button>'
            . '<button class="btn btn--outline btn--lg" type="button" data-oform-print data-title="' . esc_attr($def['title']) . '" data-to="' . esc_attr($to) . '" data-first="' . esc_attr(isset($def['first_group']) ? $def['first_group'] : '') . '">Print this form</button></div>'
            . '<p class="hint oform__printhint"><strong>Print this form</strong> prints what you have typed as a plain paper form, with a line for your signature. Staple your receipts to it and give it to the ' . esc_html($to ? $to : 'officer who handles it') . '. A printed form does not also need to be sent online.</p></form></div>';
        $h .= aauw_oform_print_script($key);
    } else {
        $h .= '<button class="btn btn--red btn--lg" type="submit">' . esc_html($def['button']) . '</button></form></div>';
    }
    // Running total for the cost tables; and bring a returned error message into view.
    $h .= "<script>(function(){document.querySelectorAll('.oform .otable[data-total]').forEach(function(t){var out=t.querySelector('[data-total-out]');if(!out)return;function sum(){var s=0;t.querySelectorAll('input[data-sum=\"'+t.getAttribute('data-total')+'\"]').forEach(function(i){var v=parseFloat(i.value);if(!isNaN(v))s+=v;});out.textContent='$'+s.toFixed(2).replace(/\\B(?=(\\d{3})+(?!\\d))/g,',');}t.addEventListener('input',sum);sum();});var e=document.getElementById('form-errors');if(e){e.focus();e.scrollIntoView({block:'center'});}})();</script>";
    return $h;
}
add_shortcode('aauw_online_form', 'aauw_oform_shortcode');

/** "Print this form": builds a plain sheet from what has been typed (blank lines where nothing was typed, so it can also be
 *  finished by hand) and prints only that sheet. Nothing is sent or saved by printing. */
function aauw_oform_print_script($key) {
    $js = <<<'JS'
(function(){
  var box=document.getElementById('oform-KEY'); if(!box) return;
  var form=box.querySelector('form'), btn=box.querySelector('[data-oform-print]'); if(!form||!btn) return;
  var MONTHS=['January','February','March','April','May','June','July','August','September','October','November','December'];
  function esc(s){return String(s==null?'':s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}
  function day(v){var m=/^(\d{4})-(\d\d)-(\d\d)$/.exec(v||'');return m?MONTHS[+m[2]-1]+' '+(+m[3])+', '+m[1]:(v||'');}
  function money(v){var n=parseFloat(v);return isNaN(n)?'':'$'+n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g,',');}
  function label(el){if(!el)return '';var c=el.cloneNode(true);c.querySelectorAll('.req,input').forEach(function(x){x.remove();});return c.textContent.replace(/\s+/g,' ').replace(/\s*\(optional\)\s*$/i,'').replace(/:\s*$/,'').trim();}
  function val(i){if(i.tagName==='SELECT')return i.value?i.options[i.selectedIndex].text:'';if(i.type==='date')return day(i.value);if(i.type==='number'&&i.closest('.money'))return money(i.value);return i.value.trim();}
  function pair(k,v,wide){return '<div class="oprint__pair'+(wide?' oprint__pair--wide':'')+'"><span class="oprint__k">'+esc(k)+'</span><span class="oprint__v">'+(v?esc(v):'&nbsp;')+'</span></div>';}
  function table(el,t){
    var h='<div class="oprint__pair oprint__pair--wide"><span class="oprint__k">'+esc(label(el.querySelector('.label-like')))+'</span><table class="oprint__table"><thead><tr>';
    t.querySelectorAll('thead th').forEach(function(th){h+='<th>'+esc(th.textContent)+'</th>';});
    h+='</tr></thead><tbody>';
    t.querySelectorAll('tbody tr').forEach(function(tr){h+='<tr>';tr.querySelectorAll('td').forEach(function(td){var i=td.querySelector('input');h+='<td'+(i&&i.type==='number'?' class="num"':'')+'>'+(i?esc(val(i)):esc(td.textContent))+'&nbsp;</td>';});h+='</tr>';});
    var out=t.querySelector('[data-total-out]'),cols=t.querySelectorAll('thead th').length;
    h+='</tbody><tfoot><tr><td colspan="'+(cols-1)+'" class="tot">Total</td><td class="num tot">'+esc(out?out.textContent:'')+'</td></tr></tfoot></table></div>';
    return h;
  }
  function field(el){
    if(el.classList.contains('consent')){var c=el.querySelector('input');return '<p class="oprint__check"><span class="oprint__box">'+(c&&c.checked?'&#10003;':'')+'</span><span>'+esc(label(el.querySelector('label')))+'</span></p>';}
    var t=el.querySelector('table.otable');if(t)return table(el,t);
    if(el.tagName==='FIELDSET'){var h='<div class="oprint__pair oprint__pair--wide"><span class="oprint__k">'+esc(label(el.querySelector('legend')))+'</span>';el.querySelectorAll('.choices label').forEach(function(l){var i=l.querySelector('input');h+='<p class="oprint__check"><span class="oprint__box">'+(i&&i.checked?'&#10003;':'')+'</span><span>'+esc(label(l))+'</span></p>';});return h+'</div>';}
    if(el.querySelector('input[type=file]'))return '<p class="oprint__note"><strong>Receipts:</strong> staple every receipt to this form. Number of receipts attached: ______</p>';
    var i=el.querySelector('input,select,textarea');if(!i)return '';
    if(i.name==='signature')return '<div class="oprint__sign"><div><span class="oprint__v">&nbsp;</span><span class="oprint__k">Signature</span></div><div><span class="oprint__v">'+(i.value.trim()?esc(i.value.trim()):'&nbsp;')+'</span><span class="oprint__k">Printed name</span></div><div><span class="oprint__v">&nbsp;</span><span class="oprint__k">Date</span></div></div>';
    return pair(label(el.querySelector('label')),val(i),i.tagName==='TEXTAREA');
  }
  function build(){
    var old=document.querySelector('body > .oprint');if(old)old.remove();
    var now=new Date(),h='<div class="oprint__head"><p class="oprint__org">AAUW Ann Arbor (MI) Branch</p><h1>'+esc(btn.getAttribute('data-title'))+'</h1><p class="oprint__to">'+(btn.getAttribute('data-to')?'To the '+esc(btn.getAttribute('data-to'))+' &middot; ':'')+'Printed '+MONTHS[now.getMonth()]+' '+now.getDate()+', '+now.getFullYear()+'</p></div>';
    if(btn.getAttribute('data-first'))h+='<h2>'+esc(btn.getAttribute('data-first'))+'</h2>';
    Array.prototype.forEach.call(form.children,function(el){
      if(el.classList.contains('oform__section')){var t=el.querySelector('h2');h+='<h2>'+esc(t?t.textContent:'')+'</h2>';}
      else if(el.classList.contains('field--row')){h+='<div class="oprint__row">';Array.prototype.forEach.call(el.children,function(c){h+=field(c);});h+='</div>';}
      else if(el.classList.contains('field')||el.classList.contains('consent'))h+=field(el);
    });
    var d=document.createElement('div');d.className='oprint';d.innerHTML=h;document.body.appendChild(d);document.body.classList.add('oform-printing');
  }
  btn.addEventListener('click',function(){build();window.print();});
  window.addEventListener('beforeprint',build);
})();
JS;
    return '<script>' . str_replace('oform-KEY', 'oform-' . preg_replace('/[^a-z0-9_-]/', '', $key), $js) . '</script>';
}

/* Search engines are asked to skip the two members' forms, and every thank-you page. */
add_filter('wp_robots', function ($robots) {
    if (isset($_GET['sent']) || isset($_GET['fe'])) { $robots['noindex'] = true; return $robots; }
    if (is_singular('page')) {
        $c = (string) get_post_field('post_content', get_queried_object_id());
        if (preg_match('/\[aauw_online_form key="(reimbursement|travel)"/', $c)) $robots['noindex'] = true;
    }
    return $robots;
});

/* ---------------------------------------------------------------------------------------------
 * Receiving a form
 * ------------------------------------------------------------------------------------------- */
add_action('admin_post_nopriv_aauw_online_form', 'aauw_oform_handle');
add_action('admin_post_aauw_online_form', 'aauw_oform_handle');
function aauw_oform_handle() {
    $defs = aauw_oform_defs();
    $key = isset($_POST['form_key']) ? sanitize_key(wp_unslash($_POST['form_key'])) : '';
    $pid = isset($_POST['page_id']) ? (int) $_POST['page_id'] : 0;
    $page = ($pid && get_post_type($pid) === 'page' && get_post_status($pid) === 'publish' && has_shortcode((string) get_post_field('post_content', $pid), 'aauw_online_form')) ? get_permalink($pid) : '';
    if (!isset($defs[$key]) || !$page) { wp_safe_redirect(wp_get_referer() ? add_query_arg('toolarge', '1', remove_query_arg(array('sent', 'fe'), wp_get_referer())) : home_url('/')); exit; }
    $def = $defs[$key];
    $raw = function ($k) { return isset($_POST[$k]) ? wp_unslash($_POST[$k]) : ''; };
    $done = add_query_arg('sent', $key, $page) . '#oform-' . $key;

    // Robots: the hidden field must be empty, the form must have been open for a few seconds, and only a few forms an hour from one address.
    $t = (int) $raw('t'); $age = time() - $t;
    if ($raw('company') !== '') { wp_safe_redirect($done); exit; }
    if (!hash_equals(aauw_oform_token($key, $t), (string) $raw('h')) || $age < 4 || $age > 2 * DAY_IN_SECONDS) { aauw_oform_back($page, $key, array('The form was open too long, or was sent too quickly. Please send it again.'), array()); }
    $ip_key = 'aauw_oform_' . md5(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'x');
    $count = (int) get_transient($ip_key);
    if ($count >= (int) apply_filters('aauw_oform_hourly_limit', 8)) { aauw_oform_back($page, $key, array('Several forms have just been sent from this connection. Please wait an hour and try again, or call ' . aauw_opt('phone') . '.'), array()); }

    $data = array(); $errors = array(); $files_field = null;
    foreach (aauw_oform_inputs($def) as $f) {
        $n = $f['name']; $v = $raw($n); $label = rtrim(preg_replace('/\s*\(optional\)$/', '', $f['label']), '?:');
        switch ($f['type']) {
            case 'email': $v = is_string($v) ? sanitize_email(trim($v)) : ''; if ($v !== '' && !is_email($v)) { $errors[] = 'Please check the email address.'; } break;
            case 'radio': case 'select': $v = (is_string($v) && in_array($v, $f['options'], true)) ? $v : ''; break;
            case 'checkbox': $v = is_array($v) ? array_values(array_intersect($f['options'], array_map('strval', $v))) : array(); break;
            case 'consent': $v = $v === 'Yes' ? 'Yes' : ''; break;
            case 'textarea': $v = is_string($v) ? sanitize_textarea_field($v) : ''; break;
            case 'money': $v = (is_string($v) && is_numeric($v) && (float) $v >= 0) ? number_format((float) $v, 2, '.', '') : ''; break;
            case 'date': $v = (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) ? $v : ''; break;
            case 'table':
                $rows = array(); $n_rows = isset($f['fixed']) ? count($f['fixed']) : (int) $f['rows'];
                for ($i = 0; $i < $n_rows; $i++) {
                    $row = array(); $any = false;
                    foreach ($f['cols'] as $ck => $c) {
                        $x = (is_array($v) && isset($v[$i][$ck]) && is_string($v[$i][$ck])) ? trim($v[$i][$ck]) : '';
                        if ($c[1] === 'money') $x = (is_numeric($x) && (float) $x >= 0) ? number_format((float) $x, 2, '.', '') : '';
                        elseif ($c[1] === 'date') $x = preg_match('/^\d{4}-\d{2}-\d{2}$/', $x) ? $x : '';
                        else $x = sanitize_text_field($x);
                        if ($x !== '') $any = true;
                        $row[$ck] = $x;
                    }
                    if (isset($f['fixed'])) $row['_label'] = $f['fixed'][$i];
                    $rows[$i] = $any ? $row : (isset($f['fixed']) ? $row : null);
                }
                $v = $rows;
                $filled = 0; foreach ($rows as $row) if ($row && isset($row['amount']) && $row['amount'] !== '') $filled++;
                if (!empty($f['req']) && !$filled) $errors[] = 'Please enter at least one line under ' . $label . ', with its amount.';
                break;
            case 'file': $files_field = $f; $v = array(); break;
            default: $v = is_string($v) ? sanitize_text_field($v) : '';
        }
        if (!empty($f['req']) && !in_array($f['type'], array('table', 'file'), true) && ($v === '' || $v === array())) $errors[] = $f['type'] === 'consent' ? 'Please tick the confirmation box above your signature.' : 'Please fill in: ' . $label . '.';
        $data[$n] = $v;
    }

    // Receipts
    $uploads = array();
    if ($files_field) {
        $n = $files_field['name']; $max = 6; $limit = 8 * MB_IN_BYTES;
        if (isset($_FILES[$n]) && is_array($_FILES[$n]['name'])) {
            foreach ($_FILES[$n]['name'] as $i => $fname) {
                if ($_FILES[$n]['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                if ($_FILES[$n]['error'][$i] !== UPLOAD_ERR_OK) { $errors[] = 'One of the files did not upload. Please attach it again.'; continue; }
                if ($_FILES[$n]['size'][$i] > $limit) { $errors[] = sanitize_file_name($fname) . ' is larger than 8 MB. Please attach a smaller photo or PDF.'; continue; }
                $check = wp_check_filetype_and_ext($_FILES[$n]['tmp_name'][$i], $fname, aauw_oform_file_types());
                if (empty($check['ext']) || empty($check['type'])) { $errors[] = sanitize_file_name($fname) . ' is not a photo or a PDF.'; continue; }
                $uploads[] = array('tmp' => $_FILES[$n]['tmp_name'][$i], 'name' => sanitize_file_name($fname), 'type' => $check['type']);
            }
        }
        if (count($uploads) > $max) $errors[] = 'Please attach no more than six files.';
        if (!empty($files_field['req']) && !$uploads) $errors[] = 'Please attach your receipts.';
    }
    if ($errors) { $old = $data; aauw_oform_back($page, $key, array_values(array_unique($errors)), $old); }
    set_transient($ip_key, $count + 1, HOUR_IN_SECONDS);

    $name = trim((isset($data['first_name']) ? $data['first_name'] : '') . ' ' . (isset($data['last_name']) ? $data['last_name'] : ''));
    $title = $def['noun'] . ': ' . ($name !== '' ? $name : 'no name');
    $entry = wp_insert_post(array('post_type' => 'aauw_entry', 'post_status' => 'private', 'post_title' => $title));
    if (!$entry || is_wp_error($entry)) { aauw_oform_back($page, $key, array('Something went wrong saving the form. Please try again, or call ' . aauw_opt('phone') . '.'), $data); }

    $saved = array();
    if ($uploads) {
        $dir = aauw_oform_files_dir() . '/' . $entry . '-' . wp_generate_password(10, false);
        wp_mkdir_p($dir);
        foreach ($uploads as $i => $u) {
            $dest = $dir . '/' . wp_unique_filename($dir, $u['name']);
            if (move_uploaded_file($u['tmp'], $dest)) { @chmod($dest, 0640); $saved[] = array('path' => str_replace(aauw_oform_files_dir() . '/', '', $dest), 'name' => basename($dest), 'type' => $u['type'], 'size' => filesize($dest)); }
        }
        if ($files_field) $data[$files_field['name']] = wp_list_pluck($saved, 'name');
    }
    update_post_meta($entry, '_aauw_form', $key);
    update_post_meta($entry, '_aauw_data', $data);
    update_post_meta($entry, '_aauw_files', $saved);
    update_post_meta($entry, '_aauw_page', $page);
    update_post_meta($entry, '_aauw_device', aauw_email_device());

    aauw_oform_send($entry, $key, $def, $data, $saved, $name);
    wp_safe_redirect($done); exit;
}
function aauw_oform_back($page, $key, $errors, $old) {
    $id = strtolower(wp_generate_password(16, false));
    set_transient('aauw_of_' . $id, array('key' => $key, 'errors' => $errors, 'old' => $old), 15 * MINUTE_IN_SECONDS);
    wp_safe_redirect(add_query_arg('fe', $id, $page) . '#oform-' . $key); exit;
}

/* ---------------------------------------------------------------------------------------------
 * Showing an entry: on screen, in email, and as a spreadsheet row
 * ------------------------------------------------------------------------------------------- */
function aauw_oform_value_text($f, $v) {
    if ($f['type'] === 'table') {
        $lines = array(); $total = 0;
        foreach ((array) $v as $row) {
            if (!$row) continue;
            $amount = isset($row['amount']) ? $row['amount'] : '';
            $bits = array();
            if (!empty($row['_label'])) $bits[] = $row['_label'];
            foreach ($row as $ck => $x) if ($ck !== 'amount' && $ck !== '_label' && $x !== '') $bits[] = $x;
            if ($amount === '' && count($bits) <= (empty($row['_label']) ? 0 : 1)) continue;
            if ($amount !== '') { $total += (float) $amount; $bits[] = '$' . number_format((float) $amount, 2); }
            $lines[] = implode(' · ', $bits);
        }
        if ($lines) $lines[] = 'Total: $' . number_format($total, 2);
        return implode("\n", $lines);
    }
    if (is_array($v)) return implode("\n", $v);
    if ($f['type'] === 'money' && $v !== '') return '$' . number_format((float) $v, 2);
    if ($f['type'] === 'date' && $v !== '') return date_i18n('F j, Y', strtotime($v . ' 12:00:00'));
    return (string) $v;
}
function aauw_oform_label($f) { return rtrim(preg_replace('/\s*\(optional\)$/', '', $f['label']), ':'); }
/** Label/value pairs for one entry, skipping blanks. */
function aauw_oform_pairs($def, $data) {
    $out = array();
    foreach (aauw_oform_inputs($def) as $f) {
        $v = isset($data[$f['name']]) ? $data[$f['name']] : '';
        $text = aauw_oform_value_text($f, $v);
        if ($text === '') continue;
        $out[] = array($f['type'] === 'consent' ? 'Confirmed' : (isset($f['csv']) ? $f['csv'] : aauw_oform_label($f)), $f['type'] === 'consent' ? 'Yes: ' . $f['label'] : $text);
    }
    return $out;
}
function aauw_oform_table_html($pairs) {
    $h = '<table cellpadding="0" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:680px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;color:#1f2933">';
    foreach ($pairs as $p) $h .= '<tr><th align="left" valign="top" style="padding:8px 14px 8px 0;border-bottom:1px solid #dde2ea;width:38%;color:#0B2346;font-weight:600">' . esc_html($p[0]) . '</th><td valign="top" style="padding:8px 0;border-bottom:1px solid #dde2ea">' . nl2br(esc_html($p[1])) . '</td></tr>';
    return $h . '</table>';
}

/** One spreadsheet for a form: a header row, then one row per entry, oldest first. */
function aauw_oform_csv($key) {
    $defs = aauw_oform_defs(); if (!isset($defs[$key])) return '';
    $inputs = aauw_oform_inputs($defs[$key]);
    $head = array('Entry', 'Received');
    foreach ($inputs as $f) $head[] = isset($f['csv']) ? $f['csv'] : aauw_oform_label($f);
    $rows = array($head);
    $ids = get_posts(array('post_type' => 'aauw_entry', 'post_status' => 'private', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'ASC', 'fields' => 'ids', 'meta_key' => '_aauw_form', 'meta_value' => $key));
    foreach ($ids as $id) {
        $data = (array) get_post_meta($id, '_aauw_data', true);
        $row = array($id, get_the_date('Y-m-d g:i a', $id));
        foreach ($inputs as $f) {
            $text = aauw_oform_value_text($f, isset($data[$f['name']]) ? $data[$f['name']] : '');
            // A cell that starts with = + - or @ would be run as a formula by Excel; a leading apostrophe keeps it as text.
            if ($text !== '' && strpbrk($text[0], '=+-@') !== false) $text = "'" . $text;
            $row[] = str_replace("\n", '; ', $text);
        }
        $rows[] = $row;
    }
    $fh = fopen('php://temp', 'r+');
    fwrite($fh, "\xEF\xBB\xBF");
    foreach ($rows as $r) fputcsv($fh, $r, ',', '"', '\\');
    rewind($fh); $csv = stream_get_contents($fh); fclose($fh);
    return $csv;
}
function aauw_oform_csv_name($key) { $defs = aauw_oform_defs(); return 'AAUW-Ann-Arbor-' . sanitize_title($defs[$key]['title']) . '-entries.csv'; }

/* ---------------------------------------------------------------------------------------------
 * Email
 * ------------------------------------------------------------------------------------------- */
function aauw_oform_pay_short($v) { return strpos((string) $v, 'mail') !== false ? 'Check by mail' : (strpos((string) $v, 'bring') !== false ? 'Check at a program' : (string) $v); }
function aauw_oform_total($rows) { $t = 0; foreach ((array) $rows as $r) if ($r && isset($r['amount']) && $r['amount'] !== '') $t += (float) $r['amount']; return '$' . number_format($t, 2); }
function aauw_oform_dates($a, $b) {
    if (!$a) return '';
    $ta = strtotime($a . ' 12:00:00'); $tb = $b ? strtotime($b . ' 12:00:00') : $ta;
    if ($a === $b || !$b) return date_i18n('M j, Y', $ta);
    return date_i18n('Y-m', $ta) === date_i18n('Y-m', $tb) ? date_i18n('M j', $ta) . '–' . date_i18n('j, Y', $tb) : date_i18n('M j', $ta) . ' – ' . date_i18n('M j, Y', $tb);
}
/** One answer, as HTML for the email. Blank answers are shown as "Not provided" so the form reads complete. */
function aauw_oform_value_html($f, $v) {
    $c = aauw_email_colors();
    if ($f['type'] === 'table') {
        $rows = array(); $total = 0; $fixed = isset($f['fixed']);
        foreach ((array) $v as $row) { if (!$row) continue; $amt = isset($row['amount']) ? $row['amount'] : ''; $rest = array_diff_key($row, array('amount' => 1, '_label' => 1)); if ($amt === '' && implode('', $rest) === '') continue; if ($amt !== '') $total += (float) $amt; $rows[] = $row; }
        if (!$rows) return aauw_email_blank();
        $td = 'padding:7px 10px;border-bottom:1px solid ' . $c['line'] . ';font-family:' . aauw_email_font() . ';font-size:14px;color:' . $c['ink'];
        $th = 'padding:7px 10px;background:' . $c['mist'] . ';font-family:' . aauw_email_font() . ';font-size:11px;letter-spacing:1px;text-transform:uppercase;color:' . $c['muted'] . ';text-align:left';
        $h = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid ' . $c['line'] . ';border-radius:6px"><tr>';
        if ($fixed) $h .= '<th style="' . $th . '">' . esc_html($f['first']) . '</th>';
        foreach ($f['cols'] as $col) $h .= '<th style="' . $th . ($col[1] === 'money' ? ';text-align:right' : '') . '">' . esc_html($col[0]) . '</th>';
        $h .= '</tr>';
        foreach ($rows as $row) {
            $h .= '<tr>'; if ($fixed) $h .= '<td style="' . $td . '">' . esc_html($row['_label']) . '</td>';
            foreach ($f['cols'] as $ck => $col) {
                $x = isset($row[$ck]) ? $row[$ck] : '';
                if ($col[1] === 'money') $h .= '<td align="right" style="' . $td . ';text-align:right;white-space:nowrap">' . ($x !== '' ? '$' . number_format((float) $x, 2) : '') . '</td>';
                elseif ($col[1] === 'date') $h .= '<td style="' . $td . ';white-space:nowrap">' . ($x !== '' ? esc_html(date_i18n('M j, Y', strtotime($x . ' 12:00:00'))) : '') . '</td>';
                else $h .= '<td style="' . $td . '">' . esc_html($x) . '</td>';
            }
            $h .= '</tr>';
        }
        $span = count($f['cols']) - 1 + ($fixed ? 1 : 0);
        return $h . '<tr><td colspan="' . $span . '" align="right" style="padding:9px 10px;font-family:' . aauw_email_font() . ';font-size:14px;font-weight:bold;color:' . $c['navy'] . ';text-align:right">Total</td><td align="right" style="padding:9px 10px;font-family:' . aauw_email_font() . ';font-size:15px;font-weight:bold;color:' . $c['navy'] . ';text-align:right;white-space:nowrap">$' . number_format($total, 2) . '</td></tr></table>';
    }
    if ($f['type'] === 'checkbox') {
        if (!$v) return '<span style="color:#9AA3B0">None selected</span>';
        $h = ''; foreach ((array) $v as $x) $h .= '<div style="padding:0 0 5px"><span style="color:' . $c['green'] . ';font-weight:bold">&#10003;</span>&nbsp; ' . esc_html($x) . '</div>';
        return $h;
    }
    if ($v === '' || $v === null || $v === array()) return aauw_email_blank();
    if ($f['type'] === 'email') return '<a href="mailto:' . esc_attr($v) . '" style="color:' . $c['red'] . '">' . esc_html($v) . '</a>';
    if ($f['type'] === 'tel') return '<a href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $v)) . '" style="color:' . $c['red'] . '">' . esc_html($v) . '</a>';
    return nl2br(esc_html(aauw_oform_value_text($f, $v)));
}
/** The answers grouped the way the form is laid out: array of array(heading, rows). Consent and signature are returned separately. */
function aauw_oform_groups($def, $data) {
    $groups = array(); $cur = isset($def['first_group']) ? $def['first_group'] : 'Details'; $consent = null; $has_sig = false;
    $take = function ($f) use (&$groups, &$cur, &$consent, &$has_sig, $data) {
        if ($f['type'] === 'consent') { $consent = $f; return; }
        if ($f['type'] === 'file') return;
        if ($f['name'] === 'signature') { $has_sig = true; return; }
        $label = isset($f['csv']) ? $f['csv'] : aauw_oform_label($f);
        $groups[$cur][] = array($label, aauw_oform_value_html($f, isset($data[$f['name']]) ? $data[$f['name']] : ''));
    };
    foreach ($def['fields'] as $f) {
        if (isset($f[0]) && $f[0] === 'section') { $cur = $f[1] === 'Confirm and sign' ? $cur : $f[1]; continue; }
        if (isset($f[0]) && $f[0] === 'note') continue;
        if (isset($f[0]) && $f[0] === 'row') { foreach ($f[2] as $g) $take($g); continue; }
        $take($f);
    }
    return array($groups, $consent, $has_sig);
}
function aauw_oform_answers_html($def, $data, $entry, $files, $with_links) {
    $c = aauw_email_colors(); list($groups, $consent, $has_sig) = aauw_oform_groups($def, $data);
    $h = '';
    foreach ($groups as $title => $rows) $h .= aauw_email_heading($title) . aauw_email_rows($rows);
    if ($files) {
        $fw = aauw_oform_file_word($def); // "receipt" for the expense forms, "attachment" for the rest
        $h .= aauw_email_heading(count($files) === 1 ? ucfirst($fw) : ucfirst($fw) . 's (' . count($files) . ')');
        $rows = array();
        foreach ($files as $i => $f) $rows[] = array(size_format($f['size']), $with_links ? '<a href="' . esc_url(aauw_oform_file_link($entry, $i)) . '" style="color:' . $c['red'] . ';font-weight:bold">' . esc_html($f['name']) . '</a>' : esc_html($f['name']));
        $h .= aauw_email_rows($rows);
    }
    if ($consent || $has_sig) {
        $sig = isset($data['signature']) ? $data['signature'] : '';
        $inner = '';
        if ($consent && isset($data[$consent['name']]) && $data[$consent['name']] === 'Yes') $inner .= '<div style="padding-bottom:8px"><span style="color:' . $c['green'] . ';font-weight:bold">&#10003;</span>&nbsp; ' . esc_html($consent['label']) . '</div>';
        if ($sig !== '') $inner .= '<div style="font-family:' . aauw_email_font(true) . ';font-size:22px;font-style:italic;color:' . $c['navy'] . '">' . esc_html($sig) . '</div><div style="font-size:12.5px;color:' . $c['muted'] . '">Signed electronically on ' . esc_html(aauw_email_stamp(get_post_timestamp($entry))) . '</div>';
        if ($inner !== '') $h .= aauw_email_heading('Confirmation and signature') . aauw_email_note($inner, 'ok');
    }
    return $h;
}

function aauw_oform_send($entry, $key, $def, $data, $files, $name) {
    $fw = aauw_oform_file_word($def);
    $c = aauw_email_colors();
    $to = aauw_form_to(aauw_email_list(aauw_opt($def['to'])));
    $email = isset($data['email']) ? $data['email'] : ''; $phone = isset($data['phone']) ? $data['phone'] : '';
    $first = isset($data['first_name']) && $data['first_name'] !== '' ? $data['first_name'] : $name;
    $ts = get_post_timestamp($entry); $stamp = aauw_email_stamp($ts);
    $ref = 'Entry #' . $entry;
    $count = count(get_posts(array('post_type' => 'aauw_entry', 'post_status' => 'private', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_aauw_form', 'meta_value' => $key)));
    $page = (string) get_post_meta($entry, '_aauw_page', true); $device = (string) get_post_meta($entry, '_aauw_device', true);
    $summary = isset($def['summary']) ? (string) call_user_func($def['summary'], $data) : '';
    $glance = isset($def['glance']) ? aauw_email_glance(call_user_func($def['glance'], $data)) : '';

    // ---------- To the officers: the completed form, the receipts, and the running spreadsheet ----------
    $body = '<p style="margin:0 0 16px;font-size:16px"><strong style="color:' . $c['ink'] . '">' . esc_html($name) . '</strong> sent the ' . esc_html($def['title']) . ' through the website.</p>';
    if ($email) $body .= aauw_email_button('Reply to ' . $first, 'mailto:' . $email . '?subject=' . rawurlencode('Re: your ' . $def['title'] . ' to AAUW Ann Arbor'));
    if ($phone) $body .= aauw_email_button('Call ' . $phone, 'tel:' . preg_replace('/[^0-9+]/', '', $phone), false);
    $body .= $glance . aauw_oform_answers_html($def, $data, $entry, $files, true);

    $attach = array(); $total = 0; foreach ($files as $f) $total += (int) $f['size'];
    $notes = array();
    if ($files) {
        if ($total <= 15 * MB_IN_BYTES) { foreach ($files as $f) $attach[] = aauw_oform_files_dir() . '/' . $f['path']; $notes[] = count($files) === 1 ? 'The ' . $fw . ' is attached to this email, and can also be opened from the link above. The link works without logging in, so please do not forward it.' : 'The ' . $fw . 's are attached to this email, and can also be opened from the links above. The links work without logging in, so please do not forward them.'; }
        else $notes[] = 'The ' . $fw . 's are too large to attach. Open them from the links above; the links work without logging in, so please do not forward them.';
    }
    $csv = aauw_oform_csv($key); $tmpdir = trailingslashit(get_temp_dir()) . 'aauw-' . wp_generate_password(12, false); $csv_file = '';
    if ($csv !== '' && wp_mkdir_p($tmpdir)) {
        $csv_file = $tmpdir . '/' . aauw_oform_csv_name($key);
        if (file_put_contents($csv_file, $csv) !== false) { $attach[] = $csv_file; $notes[] = '<strong>Attached spreadsheet:</strong> every ' . esc_html(lcfirst($def['noun'])) . ' received through the website so far (' . $count . ($count === 1 ? ' entry' : ' entries') . ', this one included). It opens in Excel or Google Sheets.'; }
        else $csv_file = '';
    }
    $notes[] = 'Branch practice is to answer within 24 to 48 hours.' . (count($to) > 1 ? ' This went to ' . count($to) . ' officers; use <strong>Reply All</strong> so everyone sees the answer.' : '');
    $body .= aauw_email_heading('Good to know') . aauw_email_note(implode('<br><br>', $notes));
    $foot = esc_html($ref) . ' &nbsp;·&nbsp; sent from ' . esc_html(preg_replace('#^https?://#', '', $page)) . ($device ? ' on ' . esc_html($device) : '') . ' &nbsp;·&nbsp; also saved under Form Entries in the website dashboard.';
    $html = aauw_email_shell(array(
        'preheader' => $def['noun'] . ' from ' . $name . ($summary ? ': ' . $summary : '') . '. Received ' . $stamp . '.',
        'eyebrow' => 'New ' . lcfirst($def['noun']), 'title' => $name, 'subtitle' => $summary,
        'meta' => array(array('Received', esc_html($stamp)), array('Reference', esc_html($ref)), array('Sent to', esc_html($def['to_label']))),
        'body' => $body, 'footnote' => $foot,
    ));
    $headers = array(); if ($email) $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    aauw_send_html($to, '[AAUW Ann Arbor website] ' . $def['noun'] . ': ' . $name, $html, $headers, $attach);
    if ($csv_file) { @unlink($csv_file); @rmdir($tmpdir); }

    // ---------- To the person who filled it in: a copy of their answers ----------
    if ($email && aauw_opt('forms_copy') !== 'no') {
        $copy = '<p style="margin:0 0 4px;font-size:16px">Dear ' . esc_html($first) . ',</p><p style="margin:0 0 6px">Thank you. This is your copy of the ' . esc_html($def['title']) . ' you sent to AAUW Ann Arbor.</p>'
              . aauw_email_heading('What happens next') . aauw_email_note(preg_replace('#^<p>|</p>$#', '', trim($def['thanks'])))
              . aauw_oform_answers_html($def, $data, $entry, $files, false)
              . '<p style="margin:26px 0 0">Questions? Reply to this email, or call ' . esc_html(aauw_opt('phone')) . '.</p>';
        $html2 = aauw_email_shell(array(
            'preheader' => 'We received your ' . lcfirst($def['title']) . ' on ' . $stamp . '. Here is a copy of your answers.',
            'eyebrow' => 'We received your ' . lcfirst($def['noun']), 'title' => 'Thank you, ' . $first . '.', 'subtitle' => $summary,
            'meta' => array(array('Received', esc_html($stamp)), array('Reference', esc_html($ref))),
            'body' => $copy, 'footnote' => 'You are receiving this because this address was entered on a form at ' . esc_html(preg_replace('#^https?://#', '', untrailingslashit(home_url('/')))) . '.',
        ));
        aauw_send_html($email, 'Your ' . $def['title'] . ' to AAUW Ann Arbor', $html2, array('Reply-To: ' . $to[0]));
    }
}

/* ---------------------------------------------------------------------------------------------
 * Uploaded receipts: kept outside public view, reachable by signed link or from the dashboard
 * ------------------------------------------------------------------------------------------- */
/** What an uploaded file is called in emails: "receipt" when the form's file field is named receipts, otherwise "attachment". */
function aauw_oform_file_word($def) { foreach (aauw_oform_inputs($def) as $f) if ($f['type'] === 'file') return $f['name'] === 'receipts' ? 'receipt' : 'attachment'; return 'attachment'; }
function aauw_oform_files_dir() {
    $up = wp_upload_dir(null, false); $dir = $up['basedir'] . '/aauw-form-files';
    if (!is_dir($dir)) { wp_mkdir_p($dir); @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n"); @file_put_contents($dir . '/index.html', ''); }
    return $dir;
}
function aauw_oform_file_sig($entry, $i) { return substr(hash_hmac('sha256', 'file|' . $entry . '|' . $i, wp_salt('auth')), 0, 40); }
function aauw_oform_file_link($entry, $i) { return add_query_arg(array('action' => 'aauw_entry_file', 'entry' => (int) $entry, 'i' => (int) $i, 'k' => aauw_oform_file_sig($entry, $i)), admin_url('admin-post.php')); }
add_action('admin_post_nopriv_aauw_entry_file', 'aauw_oform_serve_file');
add_action('admin_post_aauw_entry_file', 'aauw_oform_serve_file');
function aauw_oform_serve_file() {
    $entry = isset($_GET['entry']) ? (int) $_GET['entry'] : 0; $i = isset($_GET['i']) ? (int) $_GET['i'] : -1; $k = isset($_GET['k']) ? (string) $_GET['k'] : '';
    $files = ($entry && get_post_type($entry) === 'aauw_entry') ? (array) get_post_meta($entry, '_aauw_files', true) : array();
    if (!isset($files[$i]) || !hash_equals(aauw_oform_file_sig($entry, $i), $k)) wp_die('This file link is not valid.', 'Not found', array('response' => 404));
    $path = realpath(aauw_oform_files_dir() . '/' . $files[$i]['path']); $base = realpath(aauw_oform_files_dir());
    if (!$path || !$base || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) wp_die('This file is no longer available.', 'Not found', array('response' => 404));
    nocache_headers();
    header('Content-Type: ' . $files[$i]['type']);
    header('Content-Disposition: inline; filename="' . str_replace('"', '', $files[$i]['name']) . '"');
    header('Content-Length: ' . filesize($path));
    header('X-Robots-Tag: noindex, nofollow');
    readfile($path); exit;
}
/* Deleting an entry for good also deletes its receipts. */
add_action('before_delete_post', function ($id) {
    if (get_post_type($id) !== 'aauw_entry') return;
    foreach ((array) get_post_meta($id, '_aauw_files', true) as $f) {
        if (empty($f['path'])) continue;
        $p = aauw_oform_files_dir() . '/' . $f['path'];
        if (is_file($p)) { @unlink($p); @rmdir(dirname($p)); }
    }
});

/* ---------------------------------------------------------------------------------------------
 * Dashboard: Form Entries
 * ------------------------------------------------------------------------------------------- */
add_action('init', function () {
    register_post_type('aauw_entry', array(
        'labels' => array('name' => 'Form Entries', 'singular_name' => 'Form Entry', 'all_items' => 'All Entries', 'menu_name' => 'Form Entries', 'edit_item' => 'Form Entry', 'search_items' => 'Search Entries', 'not_found' => 'No forms have been sent in yet', 'not_found_in_trash' => 'No entries in the Trash'),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 27, 'menu_icon' => 'dashicons-clipboard',
        'supports' => array('title'), 'capability_type' => 'page', 'map_meta_cap' => true,
        'capabilities' => array('create_posts' => 'do_not_allow'),
    ));
});
add_filter('manage_aauw_entry_posts_columns', function ($cols) { return array('cb' => $cols['cb'], 'title' => 'Entry', 'aauw_form' => 'Form', 'aauw_contact' => 'Email and phone', 'date' => 'Received'); });
add_action('manage_aauw_entry_posts_custom_column', function ($col, $id) {
    $defs = aauw_oform_defs(); $key = get_post_meta($id, '_aauw_form', true); $data = (array) get_post_meta($id, '_aauw_data', true);
    if ($col === 'aauw_form') echo esc_html(isset($defs[$key]) ? $defs[$key]['title'] : $key);
    if ($col === 'aauw_contact') echo esc_html(trim((isset($data['email']) ? $data['email'] : '') . '  ' . (isset($data['phone']) ? $data['phone'] : '')));
}, 10, 2);
add_filter('post_row_actions', function ($actions, $post) {
    if ($post->post_type !== 'aauw_entry') return $actions;
    unset($actions['inline hide-if-no-js']);
    if (isset($actions['edit'])) $actions['edit'] = str_replace('>Edit<', '>View<', $actions['edit']);
    return $actions;
}, 10, 2);
/* Filter by form, and the spreadsheet buttons, above the list. */
add_action('restrict_manage_posts', function ($type) {
    if ($type !== 'aauw_entry') return;
    $cur = isset($_GET['aauw_form']) ? sanitize_key($_GET['aauw_form']) : '';
    echo '<select name="aauw_form"><option value="">All forms</option>';
    foreach (aauw_oform_defs() as $k => $d) echo '<option value="' . esc_attr($k) . '"' . selected($cur, $k, false) . '>' . esc_html($d['title']) . '</option>';
    echo '</select>';
});
add_action('pre_get_posts', function ($q) {
    if (!is_admin() || !$q->is_main_query() || $q->get('post_type') !== 'aauw_entry' || empty($_GET['aauw_form'])) return;
    $q->set('meta_key', '_aauw_form'); $q->set('meta_value', sanitize_key($_GET['aauw_form']));
});
add_action('admin_notices', function () {
    $s = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$s || $s->id !== 'edit-aauw_entry') return;
    global $wpdb;
    $counts = array();
    foreach ($wpdb->get_results("SELECT m.meta_value k, COUNT(*) n FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id WHERE m.meta_key='_aauw_form' AND p.post_type='aauw_entry' AND p.post_status='private' GROUP BY m.meta_value") as $r) $counts[$r->k] = (int) $r->n;
    echo '<div class="notice notice-info" style="padding:12px 14px"><p style="margin:0 0 8px;font-size:14px"><strong>Spreadsheets.</strong> Every form sent through the website is saved here and emailed to the officers named in <a href="' . esc_url(admin_url('admin.php?page=aauw-settings')) . '">Site Settings</a>. Download the full list for a form as a spreadsheet (it opens in Excel or Google Sheets):</p><p style="margin:0;display:flex;flex-wrap:wrap;gap:8px">';
    foreach (aauw_oform_defs() as $k => $d) {
        $n = isset($counts[$k]) ? $counts[$k] : 0;
        echo '<a class="button' . ($n ? ' button-primary' : '') . '" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=aauw_oform_export&form=' . $k), 'aauw_oform_export')) . '">' . esc_html($d['title']) . ' (' . $n . ')</a>';
    }
    echo '</p></div>';
});
add_action('admin_post_aauw_oform_export', function () {
    if (!current_user_can('edit_pages') || !check_admin_referer('aauw_oform_export')) wp_die('Not allowed.');
    $key = isset($_GET['form']) ? sanitize_key($_GET['form']) : ''; $defs = aauw_oform_defs();
    if (!isset($defs[$key])) wp_die('Unknown form.');
    nocache_headers();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . aauw_oform_csv_name($key) . '"');
    echo aauw_oform_csv($key); exit;
});
/* One entry: the answers and the receipts, read-only. */
add_action('add_meta_boxes_aauw_entry', function () {
    remove_meta_box('submitdiv', 'aauw_entry', 'side');
    add_meta_box('aauw_entry_view', 'Answers', function ($post) {
        $defs = aauw_oform_defs(); $key = get_post_meta($post->ID, '_aauw_form', true);
        if (!isset($defs[$key])) { echo '<p>This entry belongs to a form that no longer exists.</p>'; return; }
        echo '<p style="color:#50575e">' . esc_html($defs[$key]['title']) . ', received ' . esc_html(get_the_date('l, F j, Y \a\t g:i a', $post)) . '.</p>';
        echo aauw_oform_table_html(aauw_oform_pairs($defs[$key], (array) get_post_meta($post->ID, '_aauw_data', true)));
        $files = (array) get_post_meta($post->ID, '_aauw_files', true);
        if ($files) { echo '<h3>Receipts</h3><ul style="list-style:disc;padding-left:1.4em">'; foreach ($files as $i => $f) echo '<li><a href="' . esc_url(aauw_oform_file_link($post->ID, $i)) . '" target="_blank" rel="noopener">' . esc_html($f['name']) . '</a> (' . esc_html(size_format($f['size'])) . ')</li>'; echo '</ul>'; }
        echo '<p style="margin-top:18px"><a class="button" href="' . esc_url(admin_url('edit.php?post_type=aauw_entry')) . '">Back to all entries</a> <a class="button-link-delete" style="margin-left:12px" href="' . esc_url(get_delete_post_link($post->ID)) . '">Move to Trash</a></p>';
    }, 'aauw_entry', 'normal', 'high');
});
/* The title of an entry is not for editing. */
add_action('admin_head', function () {
    $s = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($s && $s->id === 'aauw_entry') echo '<style>#titlediv input{pointer-events:none;background:#f6f7f7}#edit-slug-box,.page-title-action{display:none}</style>';
});
