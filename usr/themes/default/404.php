<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="error-page">
    <p class="error-code">404</p>
    <h1 class="error-title"><?php _e('非常抱歉，您访问的页面不存在。'); ?></h1>

    <form class="error-search" method="post" action="<?php $this->options->siteUrl(); ?>" role="search">
        <input type="search" name="s" class="search-input" placeholder="<?php _e('搜索一下试试？'); ?>" aria-label="<?php _e('搜索'); ?>" autofocus>
        <button type="submit" class="btn-submit"><?php _e('搜索'); ?></button>
    </form>

    <p class="error-actions">
        <a href="<?php $this->options->siteUrl(); ?>"><?php _e('返回首页'); ?></a>
    </p>

    <?php \Widget\Contents\Post\Recent::allocWithAlias('latest', ['pageSize' => 5])->to($latestPosts); ?>
    <?php if ($latestPosts->have()): ?>
        <section class="error-latest">
            <h2 class="section-title"><?php _e('最新文章'); ?></h2>
            <ul class="related-list">
                <?php while ($latestPosts->next()): ?>
                    <li><a href="<?php $latestPosts->permalink(); ?>"><?php $latestPosts->title(); ?></a></li>
                <?php endwhile; ?>
            </ul>
        </section>
    <?php endif; ?>
</div>

<?php $this->need('footer.php'); ?>
