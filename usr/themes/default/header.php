<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(str_replace('_', '-', (string) ($this->options->lang ?? 'zh_CN')), ENT_QUOTES, 'UTF-8'); ?>">
<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php $this->archiveTitle([
            'category' => _t('分类 %s 下的文章'),
            'search'   => _t('包含关键字 %s 的文章'),
            'tag'      => _t('标签 %s 下的文章'),
            'author'   => _t('%s 发布的文章')
        ], '', ' - '); ?><?php $this->options->title(); ?></title>

    <?php
        $defaultSchema = $this->options->colorSchema ?? 'auto';
        $defaultSchemaJson = \Typecho\Common::jsonEncode(
            (string) $defaultSchema,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
            '"auto"'
        );
        echo "<script>
            (function() {
                var stored = null;
                try {
                    stored = localStorage.getItem('theme');
                } catch (e) {
                    stored = null;
                }
                var def = {$defaultSchemaJson};
                var isDark = false;
                if (stored === 'dark' || stored === 'light') {
                    isDark = (stored === 'dark');
                } else if (def === 'dark') {
                    isDark = true;
                } else if (def === 'auto' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    isDark = true;
                }
                if (isDark) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
                document.documentElement.classList.add('js');
            })();
        </script>";
    ?>

    <link rel="stylesheet" href="<?php $this->options->themeUrl('style.css'); ?>">
    <?php $this->header(); ?>
</head>
<body>
<a class="skip-link" href="#main"><?php _e('跳到正文'); ?></a>

<header class="site-header">
    <div class="container header-inner">
        <?php $brand = themeBrand($this->options); ?>
        <div class="site-branding">
            <?php if ($brand['type'] === 'logo'): ?>
                <a class="site-logo" href="<?php $this->options->siteUrl(); ?>">
                    <img src="<?php echo htmlspecialchars($brand['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) $this->options->title, ENT_QUOTES, 'UTF-8'); ?>"/>
                </a>
            <?php else: ?>
                <a class="site-brand" href="<?php $this->options->siteUrl(); ?>">
                    <?php if ($brand['type'] === 'icon'): ?>
                        <img class="site-icon" src="<?php echo htmlspecialchars($brand['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" width="28" height="32"/>
                    <?php endif; ?>
                    <span class="site-title"><?php echo htmlspecialchars((string) $this->options->title, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php endif; ?>
            <?php if ($this->options->description): ?>
                <p class="site-description"><?php echo htmlspecialchars((string) $this->options->description, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
        </div>

        <button type="button" id="nav-toggle" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="<?php _e('展开导航'); ?>">
            <?php echo themeIcon('menu', 20); ?>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="<?php _e('全局导航'); ?>">
            <ul class="nav-menu">
                <li>
                    <a<?php if ($this->is('index')): ?> class="active" aria-current="page"<?php endif; ?> href="<?php $this->options->siteUrl(); ?>"><?php _e('首页'); ?></a>
                </li>
                <?php \Widget\Contents\Page\Rows::alloc()->to($pages); ?>
                <?php while ($pages->next()): ?>
                    <li>
                        <a<?php if ($this->is('page', $pages->slug)): ?> class="active" aria-current="page"<?php endif; ?> href="<?php $pages->permalink(); ?>"><?php $pages->title(); ?></a>
                    </li>
                <?php endwhile; ?>

                <li>
                    <form id="search" method="post" action="<?php $this->options->siteUrl(); ?>" role="search" class="search-form">
                        <?php echo themeIcon('search', 14); ?>
                        <?php $searchQuery = htmlspecialchars((string) ($this->request->keywords ?? $this->request->s ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                        <input type="search" id="s" name="s" class="search-input" placeholder="<?php _e('搜索...'); ?>" aria-label="<?php _e('搜索'); ?>" value="<?php echo $searchQuery; ?>" required />
                    </form>
                </li>

                <li>
                    <button type="button" id="theme-switch" class="theme-switch" aria-label="<?php _e('切换主题'); ?>" title="<?php _e('切换主题'); ?>">
                        <span class="theme-icon theme-icon-moon"><?php echo themeIcon('moon', 18); ?></span>
                        <span class="theme-icon theme-icon-sun"><?php echo themeIcon('sun', 18); ?></span>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</header>

<div class="container layout<?php echo themeSidebarModules($this->options) ? ' has-sidebar' : ''; ?>">
<main id="main" class="site-main">
