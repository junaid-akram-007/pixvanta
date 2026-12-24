<?php
/** ChromaShift Studio server-rendered WordPress article route. */
$configFile = __DIR__ . '/chromashift-wp-config.php';
if (is_file($configFile)) { require_once $configFile; }
$slug = isset($_GET['slug']) ? strtolower(trim((string) $_GET['slug'])) : '';
$slug = preg_replace('/[^a-z0-9._~-]/', '', $slug);
if ($slug === '') { http_response_code(404); }
$cmsBootstrap = __DIR__ . '/cms/wp-load.php';
$wordpressReady = is_file($cmsBootstrap);
$post = null; $title = 'ChromaShift Studio Blog'; $description = 'Image conversion and image workflow guides from ChromaShift Studio.';
$contentHtml = ''; $categoryNames = []; $featuredImage = ''; $published = ''; $modified = ''; $readTime = ''; $ctaTool = 'home'; $authorName = 'ChromaShift Studio';
if ($wordpressReady) {
    try {
        require_once $cmsBootstrap;
        if (function_exists('get_page_by_path')) {
            $post = get_page_by_path($slug, OBJECT, 'post');
            if ($post && $post->post_status !== 'publish') { $post = null; }
        }
        if ($post) {
            $GLOBALS['post'] = $post;
            if (function_exists('setup_postdata')) { setup_postdata($post); }
            $title = get_the_title($post);
            $rawExcerpt = has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(wp_strip_all_tags($post->post_content), 34);
            $description = wp_strip_all_tags($rawExcerpt);
            $rendered = apply_filters('the_content', $post->post_content);
            $contentHtml = function_exists('wp_kses_post') ? wp_kses_post($rendered) : strip_tags($rendered, '<p><br><h1><h2><h3><h4><strong><b><em><i><ul><ol><li><blockquote><a><img><figure><figcaption><table><thead><tbody><tr><th><td><hr><pre><code>');
            $cats = get_the_category($post->ID);
            if (is_array($cats)) { foreach ($cats as $cat) { $categoryNames[] = $cat->name; } }
            $featuredImage = get_the_post_thumbnail_url($post, 'full') ?: '';
            $published = get_the_date('c', $post);
            $modified = get_the_modified_date('c', $post);
            $words = str_word_count(wp_strip_all_tags($post->post_content));
            $readTime = get_post_meta($post->ID, 'chromashift_read_time', true);
            if (!$readTime) { $readTime = max(1, (int) ceil($words / 220)) . ' min read'; }
            $ctaTool = get_post_meta($post->ID, 'chromashift_cta_tool', true) ?: 'home';
            $allowedTools = ['home','compress','resize','bg-remover','jpg-to-png','jpg-to-webp','png-to-jpg','png-to-webp','svg-to-png','svg-to-jpg','webp-to-png','webp-to-jpg','png-to-ico'];
            if (!in_array($ctaTool, $allowedTools, true)) { $ctaTool = 'home'; }
            $author = get_userdata((int) $post->post_author);
            if ($author && !empty($author->display_name)) { $authorName = $author->display_name; }
        }
    } catch (Throwable $e) {
        $wordpressReady = false;
    }
}
if (!$post) { http_response_code($wordpressReady ? 404 : 503); }
function cs_h($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$publicUrl = defined('CHROMASHIFT_PUBLIC_SITE_URL') ? rtrim(CHROMASHIFT_PUBLIC_SITE_URL, '/') : '';
if (!$publicUrl || strpos($publicUrl, 'YOUR-DOMAIN.com') !== false) {
    $host = preg_replace('/[^A-Za-z0-9.:-]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $publicUrl = 'https://' . ($host ?: 'localhost');
}
$canonical = $publicUrl . '/blog/' . rawurlencode($slug) . '/';
$ctaLabels = ['home'=>'Image Converter','compress'=>'Image Compressor','resize'=>'Image Resizer','bg-remover'=>'Background Remover','jpg-to-png'=>'JPG to PNG Converter','jpg-to-webp'=>'JPG to WebP Converter','png-to-jpg'=>'PNG to JPG Converter','png-to-webp'=>'PNG to WebP Converter','svg-to-png'=>'SVG to PNG Converter','svg-to-jpg'=>'SVG to JPG Converter','webp-to-png'=>'WebP to PNG Converter','webp-to-jpg'=>'WebP to JPG Converter','png-to-ico'=>'PNG to ICO Converter'];
$ctaLabel = $ctaLabels[$ctaTool] ?? 'Image Converter';
$ctaRoutes = ['home'=>'/','compress'=>'/image-compressor/','resize'=>'/image-resizer/','bg-remover'=>'/background-remover/','jpg-to-png'=>'/jpg-to-png/','jpg-to-webp'=>'/jpg-to-webp/','png-to-jpg'=>'/png-to-jpg/','png-to-webp'=>'/png-to-webp/','svg-to-png'=>'/svg-to-png/','svg-to-jpg'=>'/svg-to-jpg/','webp-to-png'=>'/webp-to-png/','webp-to-jpg'=>'/webp-to-jpg/','png-to-ico'=>'/png-to-ico/'];
$ctaRoute = $ctaRoutes[$ctaTool] ?? '/';
$schema = $post ? ['@context'=>'https://schema.org','@type'=>'Article','headline'=>$title,'description'=>$description,'datePublished'=>$published,'dateModified'=>$modified,'author'=>['@type'=>'Person','name'=>$authorName],'mainEntityOfPage'=>$canonical] : null;
if ($schema && $featuredImage) { $schema['image'] = [$featuredImage]; }
?>
<!doctype html>
<html lang="en" class="dark">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= cs_h($post ? $title . ' | ChromaShift Studio' : ($wordpressReady ? 'Article Not Found | ChromaShift Studio' : 'WordPress Setup Required | ChromaShift Studio')) ?></title>
<meta name="description" content="<?= cs_h($description) ?>">
<meta name="robots" content="<?= $post ? 'index,follow,max-image-preview:large' : 'noindex,follow' ?>">
<link rel="canonical" href="<?= cs_h($canonical) ?>">
<meta property="og:type" content="article"><meta property="og:site_name" content="ChromaShift Studio">
<meta property="og:title" content="<?= cs_h($title) ?>"><meta property="og:description" content="<?= cs_h($description) ?>">
<meta property="og:url" content="<?= cs_h($canonical) ?>">
<?php if ($featuredImage): ?><meta property="og:image" content="<?= cs_h($featuredImage) ?>"><?php endif; ?>
<meta name="twitter:card" content="<?= $featuredImage ? 'summary_large_image' : 'summary' ?>">
<?php if ($schema): ?><script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script><?php endif; ?>
<style>
:root{--bg:#080d1a;--panel:#11182c;--sub:#172038;--text:#f1f5f9;--mut:#cbd5e1;--soft:#94a3b8;--border:rgba(148,163,184,.16);--accent:#818cf8;--cyan:#22d3ee;--font:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif}
*{box-sizing:border-box}body{margin:0;background:radial-gradient(circle at 80% -10%,rgba(99,102,241,.16),transparent 33%),var(--bg);color:var(--text);font-family:var(--font);line-height:1.6}.shell{max-width:1040px;margin:auto;padding:0 22px}.top{border-bottom:1px solid var(--border);background:rgba(13,19,36,.84);backdrop-filter:blur(14px)}.topin{display:flex;justify-content:space-between;align-items:center;min-height:74px;gap:20px}.brand{display:flex;align-items:center;gap:11px;color:var(--text);font-weight:850;text-decoration:none;letter-spacing:-.03em}.mark{width:37px;height:37px;border-radius:12px;display:grid;place-items:center;color:white;background:linear-gradient(135deg,#665cf2,#18b5d4);font-weight:900}.nav{display:flex;gap:10px;align-items:center}.nav a,.back{color:var(--mut);text-decoration:none;font-weight:650;font-size:.9rem}.nav a:hover,.back:hover{color:var(--text)}.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 15px;border-radius:11px;background:linear-gradient(120deg,#665cf2,#4b8eea 65%,#19b8d5);color:white;text-decoration:none;font-weight:750;box-shadow:0 9px 22px rgba(91,91,235,.22)}main{padding:42px 0 70px}.article{max-width:820px;margin:auto}.crumb{font-size:.86rem;color:var(--soft);margin-bottom:22px}.crumb a{color:var(--soft);text-decoration:none}.tags{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:15px}.tag{background:rgba(99,102,241,.16);border:1px solid rgba(129,140,248,.18);color:#c7d2fe;padding:5px 11px;border-radius:999px;font-size:.76rem;font-weight:750}.title{font-size:clamp(2rem,5vw,3.25rem);line-height:1.12;letter-spacing:-.045em;margin:0 0 14px}.excerpt{font-size:1.1rem;color:var(--mut);line-height:1.7;margin:0 0 18px}.meta{display:flex;flex-wrap:wrap;gap:12px;color:var(--soft);font-size:.85rem;margin-bottom:26px}.hero{width:100%;max-height:490px;object-fit:cover;border-radius:21px;border:1px solid var(--border);margin-bottom:30px;background:var(--sub)}.content{background:var(--panel);border:1px solid var(--border);border-radius:20px;padding:clamp(22px,5vw,48px);font-size:1.04rem;color:var(--mut);overflow-wrap:anywhere}.content h2,.content h3,.content h4{color:var(--text);line-height:1.25;letter-spacing:-.02em;margin:1.7em 0 .55em}.content h2{font-size:1.65rem}.content h3{font-size:1.32rem}.content p{margin:0 0 1.2em}.content a{color:#a5b4fc;text-decoration:underline;text-underline-offset:3px}.content img{max-width:100%;height:auto;border-radius:13px}.content figure{margin:1.6em 0}.content blockquote{border-left:3px solid var(--accent);margin:1.5em 0;padding:.3em 0 .3em 1.1em;color:var(--soft)}.content ul,.content ol{padding-left:1.5em;margin:0 0 1.3em}.content li{margin:.35em 0}.content table{width:100%;border-collapse:collapse;display:block;overflow-x:auto}.content td,.content th{border:1px solid var(--border);padding:9px;text-align:left}.cta{display:flex;justify-content:space-between;align-items:center;gap:18px;margin-top:24px;padding:20px 22px;border-radius:17px;border:1px solid rgba(99,102,241,.26);background:linear-gradient(110deg,rgba(99,102,241,.13),rgba(8,145,178,.09))}.cta strong{display:block;color:var(--text)}.cta p{margin:3px 0 0;color:var(--soft);font-size:.9rem}.footer{border-top:1px solid var(--border);padding:25px 0;color:var(--soft);font-size:.83rem}.notice{max-width:720px;margin:45px auto;background:var(--panel);border:1px solid var(--border);border-radius:18px;padding:28px}.notice h1{margin-top:0;color:var(--text)}.notice p{color:var(--mut)}@media(max-width:620px){.topin{min-height:66px}.nav a:not(.button){display:none}main{padding-top:28px}.meta{gap:8px}.cta{align-items:flex-start;flex-direction:column}.content{padding:21px}}
</style>
</head>
<body>
<header class="top"><div class="shell topin"><a class="brand" href="/"><span class="mark">CS</span><span>ChromaShift Studio</span></a><nav class="nav"><a href="/">Image Tools</a><a href="/blog/">All Articles</a><a class="button" href="/cms/wp-admin/">WordPress Admin</a></nav></div></header>
<main class="shell">
<?php if (!$post): ?>
  <section class="notice">
    <h1><?= $wordpressReady ? 'Article not found' : 'Connect WordPress to publish your blog' ?></h1>
    <?php if ($wordpressReady): ?>
      <p>This article does not exist or is not currently published. Check the article URL or return to the blog.</p>
    <?php else: ?>
      <p>The ChromaShift frontend is ready, but WordPress has not been installed in <code>/cms/</code> yet, or its database setup is not complete.</p>
      <p>Install WordPress in the <code>public_html/cms/</code> directory, activate the included ChromaShift Headless Bridge plugin, and publish an article. This page will then render that article with its SEO metadata.</p>
    <?php endif; ?>
    <p><a class="button" href="/blog/">Back to ChromaShift Blog</a></p>
  </section>
<?php else: ?>
  <article class="article">
    <div class="crumb"><a href="/">Home</a> / <a href="/blog/">Blog</a> / <?= cs_h($title) ?></div>
    <div class="tags"><?php foreach ($categoryNames as $category): ?><span class="tag"><?= cs_h($category) ?></span><?php endforeach; ?></div>
    <h1 class="title"><?= cs_h($title) ?></h1>
    <p class="excerpt"><?= cs_h($description) ?></p>
    <div class="meta"><span>By <?= cs_h($authorName) ?></span><span>Published <?= cs_h($published ? date('M j, Y', strtotime($published)) : '') ?></span><span><?= cs_h($readTime) ?></span></div>
    <?php if ($featuredImage): ?><img class="hero" src="<?= cs_h($featuredImage) ?>" alt="<?= cs_h($title) ?>" fetchpriority="high"><?php endif; ?>
    <div class="content"><?= $contentHtml ?></div>
    <section class="cta"><div><strong>Try it in ChromaShift Studio</strong><p>Launch <?= cs_h($ctaLabel) ?> right in your browser.</p></div><a class="button" href="/?__cs_route=<?= rawurlencode($ctaRoute) ?>">Open <?= cs_h($ctaLabel) ?> →</a></section>
    <p style="margin-top:28px"><a class="back" href="/blog/">← Back to all articles</a></p>
  </article>
<?php endif; ?>
</main>
<footer class="footer"><div class="shell">© <?= date('Y') ?> ChromaShift Studio · Privacy-first image tools and practical image workflow guides.</div></footer>
</body></html>
