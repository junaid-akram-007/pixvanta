ChromaShift Studio — page navigation fix package

Upload the entire extracted package into your hosting public_html folder.

IMPORTANT:
- Keep the root index.html in public_html.
- Upload all route folders included in this ZIP. Each folder contains a small index.html redirect so the page URL works on hosting even when Apache rewrite rules are unavailable or hidden files are skipped.
- Upload .htaccess too when your hosting supports Apache. It is an additional fallback, not the only routing mechanism.
- Do not upload only the root index.html; the route folders are part of the fix.

Page URLs supported:
- /avif-to-png/
- /background-remover/
- /blog/
- /bmp-to-png/
- /gif-to-png/
- /image-compressor/
- /image-resizer/
- /jpg-to-bmp/
- /jpg-to-gif/
- /jpg-to-ico/
- /jpg-to-png/
- /jpg-to-webp/
- /png-to-bmp/
- /png-to-gif/
- /png-to-ico/
- /png-to-jpg/
- /png-to-webp/
- /svg-to-jpg/
- /svg-to-png/
- /svg-to-webp/
- /webp-to-bmp/
- /webp-to-gif/
- /webp-to-ico/
- /webp-to-jpg/
- /webp-to-png/
- / (home)

The application keeps in-app navigation, browser back/forward support, page-specific content, SEO metadata, converter tools and FAQs. Blog publishing is managed by the included headless WordPress integration; see README-WORDPRESS-SETUP.txt.


WORDPRESS HEADLESS BLOG
- Read README-WORDPRESS-SETUP.txt before deployment.
- WordPress should be installed in /cms/.
- Public blog listing: /blog/
- Server-rendered article pages: /blog/article-slug/
- WordPress dashboard: /cms/wp-admin/
- The previous localStorage admin publishing system has been removed from the active frontend.
