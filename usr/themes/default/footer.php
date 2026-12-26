<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
</main>
<?php $this->need('sidebar.php'); ?>
</div>

<footer class="site-footer">
    <div class="container footer-inner">
        <p class="footer-copy">
            &copy; <?php echo date('Y'); ?> <a href="<?php $this->options->siteUrl(); ?>"><?php $this->options->title(); ?></a>
        </p>
        <?php $footerText = themeOption($this->options, 'footerText', ''); ?>
        <?php if (is_string($footerText) && $footerText !== ''): ?>
            <p class="footer-text"><?php echo htmlspecialchars($footerText, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <p class="footer-links">
            <a href="<?php $this->options->feedUrl(); ?>"><?php echo themeIcon('rss', 12); ?><?php _e('文章 RSS'); ?></a>
            <a href="<?php $this->options->commentsFeedUrl(); ?>"><?php echo themeIcon('rss', 12); ?><?php _e('评论 RSS'); ?></a>
            <?php if ($this->user->hasLogin()): ?>
                <a href="<?php $this->options->adminUrl(); ?>"><?php _e('管理后台'); ?></a>
                <a href="<?php $this->options->logoutUrl(); ?>"><?php _e('退出'); ?></a>
            <?php endif; ?>
        </p>
        <p class="footer-powered"><?php _e('Powered by'); ?> <a href="https://www.typerenew.com">TypeRenew</a></p>
    </div>
</footer>

<button type="button" id="back-top" class="back-top" aria-label="<?php _e('返回顶部'); ?>" title="<?php _e('返回顶部'); ?>">
    <?php echo themeIcon('arrow-up', 18); ?>
</button>

<?php $this->footer(); ?>

<script src="<?php $this->options->themeUrl('main.js'); ?>" defer></script>
</body>
</html>
