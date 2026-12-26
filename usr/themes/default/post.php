<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<?php renderSingle($this, 'post'); ?>

<nav class="post-near" aria-label="<?php _e('文章导航'); ?>">
    <div class="post-near-item post-near-prev">
        <span class="post-near-label"><?php _e('上一篇'); ?></span>
        <?php $this->thePrev('%s', _t('没有了')); ?>
    </div>
    <div class="post-near-item post-near-next">
        <span class="post-near-label"><?php _e('下一篇'); ?></span>
        <?php $this->theNext('%s', _t('没有了')); ?>
    </div>
</nav>

<?php $this->related(5)->to($relatedPosts); ?>
<?php if ($relatedPosts->have()): ?>
    <section class="related-posts">
        <h2 class="section-title"><?php _e('相关文章'); ?></h2>
        <ul class="related-list">
            <?php while ($relatedPosts->next()): ?>
                <li>
                    <a href="<?php $relatedPosts->permalink(); ?>"><?php $relatedPosts->title(); ?></a>
                    <time datetime="<?php $relatedPosts->date('c'); ?>"><?php $relatedPosts->date(); ?></time>
                </li>
            <?php endwhile; ?>
        </ul>
    </section>
<?php endif; ?>

<?php $this->need('comments.php'); ?>

<?php $this->need('footer.php'); ?>
