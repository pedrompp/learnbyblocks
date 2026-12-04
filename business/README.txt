===========================================================================
 YOUR WEBSITE — SETUP & UPLOAD GUIDE
===========================================================================

WHAT'S IN THIS FOLDER
---------------------
  index.html      Home / landing page
  about.html      Company (about) page
  projects.html   Projects gallery page
  contact.html    Contact + Request-a-Quote page (with a working form)
  send.php        Handles the form and emails you the message
  css/styles.css  All the styling (colors, layout, fonts)
  js/main.js      Mobile menu + small helpers
  README.txt      This file (do NOT upload it — it's just for you)

USING REAL PHOTOS
-----------------
The project tiles and the large image blocks are colored placeholders.
To use a real photo: create an "images" folder, upload your .jpg files to
it, then in css/styles.css replace the gradient on ".project" (and
".split .media") with:
      background-image: url('../images/your-photo.jpg');
      background-size: cover; background-position: center;


---------------------------------------------------------------------------
STEP 1 — PERSONALISE THE CONTENT (do this on your computer first)
---------------------------------------------------------------------------
Open the .html files in any text editor (Notepad, TextEdit, VS Code).
Search for and replace these placeholders everywhere they appear:

  • "Your Company"            -> your real business name
  • hello@yourcompany.com     -> your real email address
  • +1 234 567 890            -> your real phone number
  • 123 Example Street, City  -> your real address
  • The headings/paragraphs marked with grey placeholder text

Anywhere you see an HTML comment like <!-- EDIT: ... --> there's a hint
about what to change.

CHANGE THE COLORS (optional):
  Open css/styles.css and edit the values at the very top under ":root"
  (--brand is the main color). Save and you're done.

SET YOUR CONTACT EMAIL (important for the form):
  Open send.php and change the line near the top:
      $TO = "hello@yourcompany.com";
  to the address where you want form messages delivered.


---------------------------------------------------------------------------
STEP 2 — UPLOAD TO cPANEL
---------------------------------------------------------------------------
1. Log in to cPanel (usually yourdomain.com/cpanel).
2. Open "File Manager".
3. Go into the "public_html" folder. This is your website's root.
      (If there's a default "index.html" or a "cgi-bin" folder already
       there, you can leave cgi-bin; delete the default index.html.)
4. Click "Upload" and upload EVERY file/folder from this website folder
   EXCEPT this README.txt:
      index.html, about.html, contact.html, send.php
      and the css/ and js/ folders (with their files inside).
   Tip: the easiest way is to zip this folder's contents, upload the .zip,
   then use File Manager's "Extract" to unzip it inside public_html.
5. Make sure the files sit DIRECTLY inside public_html, not inside an extra
   sub-folder. Visiting yourdomain.com should load index.html.


---------------------------------------------------------------------------
STEP 3 — TEST
---------------------------------------------------------------------------
  • Visit your domain — the landing page should appear.
  • Click through Home / About / Contact.
  • Submit the contact form with your own email and check that the
    message arrives at the $TO address you set.


---------------------------------------------------------------------------
ABOUT THE CONTACT FORM / EMAIL
---------------------------------------------------------------------------
The form uses PHP's built-in mail() function, which works on most cPanel
hosts out of the box. If messages don't arrive:
  • Check your spam folder first.
  • Some hosts require mail to be sent via SMTP authentication. If so, the
    simplest fix is to use a free form service (e.g. FormSubmit, Formspree,
    or your host's own form tools) — change the <form action="..."> in
    contact.html to point at it. Ask and I can wire that up for you.


---------------------------------------------------------------------------
PREVIEW LOCALLY BEFORE UPLOADING (optional)
---------------------------------------------------------------------------
Just double-click index.html to open it in your browser. Everything will
look correct except the contact form, which needs PHP (i.e. the live
server) to actually send email.
===========================================================================
