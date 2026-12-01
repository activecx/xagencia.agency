# Put the Xagencia theme live on www.xagencia.pro

This is a step-by-step guide for an assistant working in the **xagencia.pro** cPanel and the WordPress admin through Chrome.

## What you are installing

- **The theme:** a WordPress theme called **Xagencia** (folder `xagencia/` in this repo).
  - The home page is the full Xagencia design: animated hero, service tabs, approach, sectors, work gallery with viewer, client logos, offices and an enquiry form.
  - Every text and picture is editable in the WordPress admin.
- **What it needs:** WordPress 6.0 or later and PHP 7.4 or later. No plugins are required.
- **Download:** the ready zip is `xagencia-theme-1.0.0.zip`, attached to the GitHub release **v1.0.0**: https://github.com/activecx/xagencia.agency/releases/tag/v1.0.0
- **Only target:** this is for **xagencia.pro** (cPanel user `xagenciapro`). Do nothing on the xagencia.agency account.

## Ground rules

1. **Nothing is deleted.** Move files and rename folders; never delete them.
2. **Back up before you change anything** (step 1).
3. **Stop and report back** if anything differs from what this guide expects. That includes a different folder name, a missing `wp-config.php`, or WordPress showing an error. Do not improvise a fix.
4. Note the exact time and the result of each step, and send that log back at the end.

## Where things stand (from the check on 1 Dec 2026)

- **Static copy is live now:** `public_html` on xagencia.pro holds a static copy of the new design. It consists of `index.html`, `css/`, `js/`, `assets/` and `.htaccess`.
- **The old WordPress was moved, not deleted.** It now sits in `/home/xagenciapro/wp-site-backup-2026-12-01`. Its database was not touched.

## Steps

### 1. Back up

1. In cPanel, open **JetBackup** (or **Backup**) and make a full account backup now.
2. Wait until the backup shows as finished, then note its date and time.
3. If JetBackup cannot make an on-demand backup, use cPanel **Backup**, then **Download a Full Account Backup**.
4. Also download the WordPress database. Use **phpMyAdmin**, select the database named in `wp-config.php` (`DB_NAME`), then **Export** with **Quick** and **SQL**.

### 2. Check the WordPress you are about to bring back

1. In **File Manager**, open `/home/xagenciapro/wp-site-backup-2026-12-01` and turn on **Settings > Show Hidden Files**.
2. Confirm it contains `wp-config.php`, `wp-admin/`, `wp-content/`, `wp-includes/` and `.htaccess`.
3. Open `wp-config.php` and note `DB_NAME` and `$table_prefix`. **Do not edit the file.**
4. In **phpMyAdmin**, open that database and the `<prefix>options` table, and note the values of `siteurl` and `home`.
5. If either value is not `https://www.xagencia.pro` or `https://xagencia.pro`, stop and report it.

### 3. Set the static copy aside

1. In **File Manager**, create the folder `/home/xagenciapro/static-site-2026-12-01`.
2. Move these items from `public_html` into it: `index.html`, `css`, `js`, `assets` and `.htaccess`. Hidden files must be visible for `.htaccess`.
3. Leave `cgi-bin` and `.well-known` where they are.

### 4. Bring WordPress back

1. Select **everything** inside `/home/xagenciapro/wp-site-backup-2026-12-01`, hidden files included.
2. **Move** it into `/home/xagenciapro/public_html/`.
3. Leave the empty `wp-site-backup-2026-12-01` folder in place.
4. Open https://www.xagencia.pro in a private window. The old site should load.
5. Open https://www.xagencia.pro/wp-admin and sign in with the existing admin account. The logins have not changed.
6. If the site shows "Error establishing a database connection" or a blank page, stop and report it. Do not change `wp-config.php`.

### 5. Install the theme

**Option A (recommended, no file upload needed): cPanel Git Version Control.**

1. In cPanel, open **Git Version Control** and click **Create**.
2. Fill in the form:
   - **Clone a Repository:** on
   - **Clone URL:** `https://github.com/activecx/xagencia.agency.git`
   - **Repository Path:** `/home/xagenciapro/repositories/xagencia-theme`
   - **Repository Name:** `xagencia-theme`
3. Click **Create** and wait for the clone to finish.
4. Click **Manage** on `xagencia-theme`, open the **Pull or Deploy** tab and click **Deploy HEAD Commit**.
5. Check with **File Manager** that `public_html/wp-content/themes/xagencia/style.css` now exists.
6. If the folder is not there, report the deploy log shown on that tab, then use option B.
7. Go on with step 5's **Live Preview** below.

**Option B: upload the zip.**

1. Download `xagencia-theme-1.0.0.zip` from the release link at the top.
2. In WordPress, go to **Appearance > Themes > Add New Theme > Upload Theme**, choose the zip, and click **Install Now**.
3. If the upload is refused for size, use cPanel **File Manager** instead:
   - Upload the zip to `public_html/wp-content/themes/`.
   - **Extract** it there. The result must be the folder `public_html/wp-content/themes/xagencia/`, with `style.css` directly inside it.

**Then, for either option:** do not activate it yet. In **Appearance > Themes**, first click **Live Preview** on the Xagencia theme and check that the home page shows the new design.
Then click **Activate**.

### 6. Set the home page

1. Go to **Settings > Reading**.
2. The theme shows its home page at the site root whatever is chosen there. To keep things tidy, choose **A static page**. For **Homepage**, pick an existing page called Home, or create an empty page named "Home" and pick it.
3. Click **Save Changes**.
4. Go to **Settings > Permalinks** and click **Save Changes** without changing anything. This refreshes the addresses.
5. In **Settings > General**, check that Site Title is `Xagencia` and Tagline is `More than a marketing agency`. Fix these two only if they are empty or say "My Blog".

### 7. Bring in the work pictures and client logos

1. Go to **Tools > Xagencia content** and click **Import the bundled pictures**.
2. The page imports small batches and reloads by itself until it reads **Work pictures imported: 98 / 98** and **Client logos imported: 63 / 63**. Keep the tab open, which can take several minutes.
3. If it stops part-way, click the button again. It carries on where it stopped.
4. Afterwards, check that **Work** and **Clients** in the admin menu list the items with their pictures.

### 8. Clear caches

If LiteSpeed Cache (or another cache plugin) is active, use its **Purge All**. Also purge any Cloudflare cache.

### 9. Check the live site

1. Open https://www.xagencia.pro in a private window at three widths: desktop, tablet (about 820 px) and phone (about 390 px). Confirm each of these:
   - The hero animates: points of light form the X, then a shape for each service.
   - All six service tabs open with their pictures.
   - The work gallery tabs (Design, Branding, Photography) switch, **Show more work** adds pictures, and a picture opens in the viewer.
   - The client logo rows move.
   - Nothing runs off the side of the screen on the phone.
2. Send a test enquiry from the form, using your own name and the word TEST in the message. Then check two things:
   - The message is listed under **Enquiries** in the admin.
   - The email arrives at info@xagencia.pro.
3. If the email does not arrive within 10 minutes, report it. Do not install anything yet. The usual fix is an SMTP plugin with the info@xagencia.pro mailbox, and that is a decision for the owner.
4. Open https://www.xagencia.pro/wp-admin/customize.php and confirm the **Xagencia home page** panel is there.

### 10. Report back

Send back:
- The time and result of each step.
- The backup name and time.
- Screenshots of the home page at the three widths.
- The import counts.
- The test-enquiry result.
- Anything that looked wrong.

## If something goes wrong: how to undo

- **The theme looks broken:** go to **Appearance > Themes** and activate the previous theme again. Nothing else changes.
- **WordPress will not come back:**
  1. Move the WordPress files from `public_html` back into `wp-site-backup-2026-12-01`.
  2. Move the static copy from `static-site-2026-12-01` back into `public_html`.
  3. You are back where you started.
- **Last resort:** restore the step 1 backup in JetBackup, but only with the owner's OK.

## Editing the site afterwards (for the Xagencia team)

- **Texts and pictures:**
  - Edit them in **Appearance > Customize > Xagencia home page**, which has one section per part of the page.
  - In headings, `*words*` turn crimson, `_words_` are highlighted, and `[X]` is the brand X.
  - Lists such as service details or ticker words take one item per line.
  - A picture field left empty keeps the picture that came with the theme.
- **Logo:** set it in **Customize > Site Identity > Logo**. With no logo set, the theme uses its own Xagencia lockup.
- **Work gallery:** manage it under **Work**.
  - Each item has a picture, a title (the picture's description), a gallery tab and a sector.
  - The **Order** box sets its place; lower comes first.
- **Client logos:** manage them under **Clients**. Each has a logo and a name, and Order sets its place.
- **Enquiries:** form messages arrive by email at the address in **Customize > Xagencia home page > Contact and form > Send enquiries to**. A copy is kept under **Enquiries**.
- **Menu:**
  - By default the menu links to the home page sections.
  - To change it, build a menu in **Appearance > Menus** and assign it to **Main menu**.
  - Use custom links such as `#about`, `#services` or `#contact`. These also work from other pages.
- **Pages and posts:** ordinary pages and blog posts use the same look.

## Updating the theme later (optional, cPanel Git)

This repo has a `.cpanel.yml` file. In cPanel **Git Version Control**:

1. Clone `https://github.com/activecx/xagencia.agency.git` into `/home/xagenciapro/repositories/xagencia-theme`.
2. Under **Manage > Pull or Deploy**, click **Update from Remote**, then **Deploy HEAD Commit**.

Deploying copies only the `xagencia` theme folder into `public_html/wp-content/themes/xagencia/`. It does nothing if WordPress is not in `public_html`, and it never touches any other file.
