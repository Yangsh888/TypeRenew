<?php
/**
 * TypeRenew 官方默认模板，风格简约清爽，为站点提供开箱即用的优雅体验
 *
 * @package Default
 * @author TypeRenew Team
 * @version 1.0.0
 * @link https://github.com/Yangsh888/TypeRenew
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$archiveTitle = $this->getArchiveTitle();
?>

<?php if (!$this->is('index') && $archiveTitle !== null && $archiveTitle !== ''): ?>
    <header class="archive-header">
        <h1 class="archive-title"><?php $this->archiveTitle([
            'category' => _t('分类 %s 下的文章'),
            'search'   => _t('包含关键字 %s 的文章'),
            'tag'      => _t('标签 %s 下的文章'),
            'author'   => _t('%s 发布的文章')
        ], '', ''); ?></h1>
        <?php if (($this->is('category') || $this->is('tag')) && $this->getDescription()): ?>
            <p class="archive-description"><?php echo htmlspecialchars((string) $this->getDescription(), ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <p class="archive-count"><?php echo _t('共 %d 篇文章', $this->getTotal()); ?></p>
    </header>
<?php endif; ?>

<?php if ($this->have()): ?>
    <?php while ($this->next()): ?>
        <article class="post post-card" itemscope itemtype="http://schema.org/BlogPosting">
            <?php postMeta($this, 'archive'); ?>
            <div class="post-content" itemprop="articleBody">
                <?php $this->content(_t('阅读全文')); ?>
            </div>
        </article>
    <?php endwhile; ?>
<?php else: ?>
    <div class="empty-state">
        <p class="empty-title"><?php _e('没有找到内容'); ?></p>
        <?php if ($this->is('search')): ?>
            <p class="empty-hint"><?php _e('请尝试更换关键字重新搜索'); ?></p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($this->getTotalPage() > 1): ?>
    <nav class="pagination-area" aria-label="<?php _e('分页导航'); ?>">
        <?php $this->pageNav(themeIcon('chevron-left', 16), themeIcon('chevron-right', 16), 3, '...'); ?>
    </nav>
<?php endif; ?>

<?php $this->need('footer.php'); ?>
