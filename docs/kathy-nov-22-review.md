# Kathy's November 22 change list: what was built, for review before go-live

Status: built, tested on a private local copy of the site, committed on the branch, **not pushed and not deployed**. The staging site at silver-caribou-284529.hostingersite.com is unchanged. Pushing the commit deploys the code; the first page load after that applies the content edits once (see "How it goes live").

## Her 13 items

| # | Asked for | Done | Where to look |
|---|---|---|---|
| 1, 2 | Remove "Reserve Lunch"; link to the Social Chair by title | Reservation form, meta-box fields and all three buttons removed. Every program page, the homepage card and the "this month" box now show **Email the Social Chair**, which opens an email to 311hall@gmail.com with the program name and date in the subject and a short template in the body. Title, address and wording live in Site Settings › Programs. | Program page, homepage |
| 3 | "$77 … joining at a Branch Program" | Join page (step 1, dues table, photo facts), homepage dues block. Also corrected the national dues from $72 to **$76** (confirmed on Kim's 2026–27 application and AAUW's dues notice), so the breakdown adds up to $115, and added the tax-deductible amounts from the form ($100 of $115; $62 for Shape the Future). | Join page, homepage |
| 4 | Branch Application: fillable, with a database | Online at /join/apply/. Every field from the 2026–27 paper form, plus membership category, how they will pay, and a typed signature. | Join Us › Apply online |
| 5 | Community Form: fillable, with a database | Online at /join/community-member/, every field from the paper form. | Join page dues table, Membership Forms page |
| 6 | Delete "…via the email they were sent at the end of March" | Membership Forms page now ends the sentence at "online." The Join page's parallel sentence was trimmed the same way. The photo fact "Spring · Online renewal" on the Members page was left; say if it should go too. | Membership Forms, Join |
| 7 | Directory Advertising → Directory/Website Advertising | Contact form choice renamed. (The Give page card still says "Advertise in our directory"; it is a different sentence, so I left it.) | Contact page dropdown |
| 8 | "This content is password protected. Please click below to enter password." | Used on all five members subpages (Connections, Forms, Directory, Minutes, Who Went Where) and on WordPress's own password box for any password-protected page. | Members subpages, Reimbursement page |
| 9 | Separate Newsletter from Interest Groups/Calendar | Members hub now has two cards, **Connections newsletter** and **Interest group calendar**; the Connections page is titled "Connections Newsletters"; a new Interest Group Calendar page and menu entry were added (it opens the same AAUW-hosted page as before until the calendar moves to the Shared Drive). | Members page and menu |
| 10 | Lock photographs | Right-click "Save image" and drag-to-desktop no longer work on photos, image search engines are told not to index them, and a notice in the footer says the photos belong to the branch. A hotlink-protection rule is prepared in `aauw-aami/redirects/htaccess-photos-snippet.txt` but not applied. Honest limit: nothing on the web stops a screenshot. | Any photo |
| 11 | Book Sale volunteer sign-up: fillable, with a database | Online at /book-sale/volunteer-sign-up/; the book sale page's Volunteer button now goes there. Fields are my design (jobs, availability, lifting, subjects), because the original is behind the old site's bot wall. Easy to adjust once the co-chairs look at it. | Book sale page |
| 12 | Reimbursement Request: fillable, with a database | Online at /members/forms/reimbursement/, behind the members password. Up to six expense lines with a running total, receipts attached (PDF or photos, 8 MB each), approval line, certification. Fields are my design, pending the original. | Members › Forms |
| 13 | Travel Request: fillable, with a database | Online at /members/forms/travel/, behind the members password. Event, dates, role, purpose, cost estimate with total, amount requested. Fields are my design, pending the original. | Members › Forms |
| — | Contact form routing | Each "I would like to contact" choice now goes to the people on Kathy's list (Marcella spelled correctly). "Dues Treasurer" kept as the label; it goes to Diane Benson. The Join-page "I'm interested" note goes to the two Membership VPs. All of it is editable in Site Settings. | Site Settings › Contact form |

## How the "database" works

Every form submission:

1. is saved under **Form Entries** in the dashboard (editors and super editors), where each entry can be opened, its receipts viewed, re-emailed, or deleted;
2. is emailed to the officers named in Site Settings as a completed form, **with an Excel spreadsheet of every entry for that form to date attached** (the "list" Kathy asked for), plus any uploaded files. Reply-To is the sender;
3. is confirmed back to the sender with a copy and the next steps (where to mail the dues check, and so on).

The spreadsheet can also be downloaded any time from Form Entries, as Excel or CSV. Uploaded receipts sit in a folder the web server refuses to serve; they are reached only through the dashboard.

Protections: a hidden trap field, a minimum time on the page, a per-address hourly limit, server-side validation that sends the person back to the form with their answers still filled in and the problems listed.

## Tested

On a local copy of WordPress loaded with the staging site's content:

- Each form was filled in and sent in a real browser, including a receipt upload behind the members password. Emails went to the right addresses with the right attachments; the Excel files open (checked with a spreadsheet library) with a bold frozen header row and filters.
- Server-side validation, the time trap and the hidden field were tested by posting directly.
- The contact form routed a "Book Sale Co-Chairs" message to Ann Ringia and Susan Gregory.
- The lunch button assembled the right mailto link.
- The content update ran once and logged every edit as found (nothing skipped).
- Screenshots of every changed page, desktop and phone, are in the session's scratchpad (`shots/before` from the live staging site, `shots/after` from the local copy).

## Decisions for Eric before go-live

- **Members password on the two request forms.** I protected the Reimbursement and Travel pages with the same password members already use. Remove it if you would rather have them open.
- **Fields on the three forms I designed** (book sale volunteer, reimbursement, travel): confirm with Kathy, or get the originals from the old site, and I will match them.
- **"Spring · Online renewal" fact on the Members page** and the Give page's "Advertise in our directory" card: left as is; two one-line changes if wanted.
- **Hotlink protection** (.htaccess snippet): apply through Site Control after go-live if wanted; it blocks other sites from embedding photos but can affect some previews.
- **Privacy page:** the forms now collect addresses and phone numbers; a sentence about how form entries are kept would be good to add.

## How it goes live

1. `git push` the branch. The deploy workflow unpacks the theme and plugin onto the site.
2. The first page load afterwards applies the content edits once (pages, menu, settings) and records what it did; the list shows at the top of Site Settings for administrators.
3. Check /join/apply/ and send a test entry; then let Kathy know.

Nothing else needs doing by hand. The old reservation data (Messages) is untouched.
