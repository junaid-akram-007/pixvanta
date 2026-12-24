CHROMASHIFT STUDIO — HEADLESS WORDPRESS PACKAGE
================================================

WHAT THIS PACKAGE DOES
----------------------
- Preserves the existing ChromaShift Studio main application and its converter route folders.
- Connects the existing /blog/ frontend to published WordPress posts using the public REST API.
- Uses WordPress in /cms/ as the private content management dashboard.
- Adds server-rendered article pages at /blog/article-slug/ for per-article title, description, canonical URL, Open Graph tags and Article JSON-LD.
- Removes the previous browser-local blog owner/password system and optional Firebase blog sync from the frontend.
- Includes the optional ChromaShift Headless Bridge WordPress plugin for per-post converter CTA and reading-time fields.

BEFORE UPLOADING
----------------
1. Buy a domain and shared hosting with PHP, MySQL or MariaDB, HTTPS, and Apache mod_rewrite support (or ask the provider to confirm compatible rewrite support).
2. For a new WordPress installation, WordPress.org currently recommends PHP 8.3+, MariaDB 10.11+ or MySQL 8.4+, and HTTPS. Check the host's current specifications before purchase.
3. Extract the full main ZIP. Upload ALL files and folders to public_html. Do not upload only index.html.
4. Keep .htaccess enabled. The main rewrite sends /blog/{slug}/ to blog-post.php while preserving /cms/ for WordPress.

INSTALL WORDPRESS
-----------------
1. Create a new MySQL/MariaDB database and database user in cPanel.
2. Install WordPress into public_html/cms/ using the host's installer, or upload WordPress there and complete its installer.
3. Use HTTPS for the public site and WordPress admin.
4. In WordPress Settings > Permalinks, select Post name and save.
5. Confirm the public API works by opening: https://YOUR-DOMAIN.com/cms/wp-json/wp/v2/posts
   It should return JSON (an empty list is possible before you publish a post).
6. Upload and activate chromashift-headless-bridge.zip from Plugins > Add New Plugin > Upload Plugin.
7. Create categories, publish a test post, set a Featured Image, and confirm it appears at https://YOUR-DOMAIN.com/blog/.

CONFIGURE THE DOMAIN
--------------------
1. Edit chromashift-wp-config.php and replace https://YOUR-DOMAIN.com with your real canonical domain (include https:// and your preferred www/non-www form).
2. If WordPress is not installed in /cms/, edit chromashift-wp-config.js and update apiBase and dashboardUrl. Update the WordPress bootstrap path in blog-post.php too if its folder changes.
3. If you use a different public blog path, update blogBasePath in chromashift-wp-config.js and the article rewrite in .htaccess.

HOW TO PUBLISH
--------------
1. Visit https://YOUR-DOMAIN.com/cms/wp-admin/ and sign into WordPress.
2. Choose Posts > Add New.
3. Enter the title, content, excerpt, category, and Featured Image.
4. In ChromaShift Article Settings, optionally choose the converter CTA and reading-time label.
5. Publish. The article appears on /blog/ and its public article URL is /blog/{post-slug}/.
6. To edit or delete, use WordPress Posts. The frontend does not provide a separate admin login.

IMPORTANT NOTES
----------------
- The WordPress REST API public read endpoints are used only for published content. No WordPress username, password, Application Password, or secret key is placed in browser JavaScript.
- Article detail pages load the local WordPress installation through /cms/wp-load.php and render the published post on the server. This is why this package requires PHP hosting; GitHub Pages/static-only hosting is not sufficient.
- The /blog/ listing is fetched by JavaScript from /cms/wp-json/wp/v2. Individual /blog/{slug}/ pages are rendered by PHP for reliable page-specific SEO metadata.
- Existing example articles were originally hard-coded demo data. They are not automatically imported into WordPress. Recreate them as WordPress posts or import a saved export from your prior browser if you have one.
- If no WordPress is installed yet, the frontend reports a connection message and article URLs show a setup notice. This is expected before hosting is configured.
- Do not enable public REST API write access. The frontend only needs anonymous read access to published posts and categories.

SECURITY CHECKLIST
------------------
- Use a unique administrator username (not "admin") and a long, unique password.
- Enable two-factor authentication for administrator accounts.
- Keep WordPress, the bridge plugin, PHP, and all other plugins updated.
- Use HTTPS everywhere and force HTTPS in hosting settings.
- Enable automated off-site backups and test a restore.
- Avoid unnecessary plugins and delete unused themes/plugins.
- In wp-config.php, consider defining DISALLOW_FILE_EDIT as true after installation.
- Do not store administrator credentials or WordPress Application Passwords in public files.
- Ask the host whether PHP processes run under your hosting account user rather than a shared server user.

TEST AFTER DEPLOYMENT
---------------------
- Open the homepage and all existing converter URLs.
- Open /blog/ and confirm published posts appear.
- Open /blog/your-post-slug/ directly in a new browser tab and refresh.
- View page source and confirm the article title, description, canonical, and Article JSON-LD are in the initial HTML.
- Change a post in WordPress and confirm the public page updates.
- Unpublish a post and confirm its public article route becomes a 404.
- Confirm no admin password or Application Password appears in page source or JavaScript files.

TROUBLESHOOTING
---------------
- If /blog/ shows a WordPress connection error, check /cms/wp-json/wp/v2/posts and confirm .htaccess and PHP are working.
- If /blog/slug/ gives 404, confirm Post name permalinks are selected and that the root .htaccess file is active.
- If images do not load, set a Featured Image in the WordPress post and check that its Media URL is publicly accessible over HTTPS.
- If the bridge metadata is absent, confirm the plugin is activated and save the post again.
- Some hosts use Nginx without Apache .htaccess support. Ask the host to add an equivalent rewrite from ^blog/([^/]+)/?$ to /blog-post.php?slug=$1.

PACKAGE CONTENTS
----------------
- index.html and the original converter route folders
- .htaccess with the blog article route
- chromashift-wp-config.js (frontend REST API path settings)
- chromashift-wp-config.php (canonical domain setting)
- blog-post.php (server-rendered article template)
- chromashift-headless-bridge.zip (optional WordPress plugin)
- README-WORDPRESS-SETUP.txt (this guide)
