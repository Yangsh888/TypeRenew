<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function themeConfig($form)
{
    $brandType = new \Typecho\Widget\Helper\Form\Element\Select(
        'brandType',
        [
            'icon'  => _t('图标 + 站点标题'),
            'logo'  => _t('长条形 Logo (替换标题)'),
            'title' => _t('仅站点标题')
        ],
        'icon',
        _t('站点标识样式'),
        _t('图标模式下未填写图片地址时使用主题内置的 TypeRenew 图标')
    );
    $form->addInput($brandType);

    $logoUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'logoUrl',
        null,
        null,
        _t('站点 LOGO 地址'),
        _t('在这里填入一个图片 URL 地址, 图标模式下显示在站点标题前, 长条形 Logo 模式下替换站点标题')
    );
    $form->addInput($logoUrl->addRule(static function ($value): bool {
        if (!is_string($value)) {
            return false;
        }

        $value = trim($value);

        if ($value === '') {
            return true;
        }

        if (str_starts_with($value, '/')) {
            return !str_starts_with($value, '//');
        }

        return \Typecho\Validate::url($value);
    }, _t('请填写一个合法的URL地址')));

    $colorSchema = new \Typecho\Widget\Helper\Form\Element\Select(
        'colorSchema',
        [
            'auto'  => _t('自动 (跟随系统)'),
            'light' => _t('浅色'),
            'dark'  => _t('深色')
        ],
        'auto',
        _t('外观风格'),
        _t('选择主题的颜色风格')
    );
    $form->addInput($colorSchema);

    $sidebarBlock = new \Typecho\Widget\Helper\Form\Element\Checkbox(
        'sidebarBlock',
        [
            'ShowCategory'       => _t('分类'),
            'ShowTag'            => _t('标签'),
            'ShowRecentPosts'    => _t('最新文章'),
            'ShowRecentComments' => _t('最近回复'),
            'ShowArchive'        => _t('归档')
        ],
        ['ShowCategory', 'ShowTag', 'ShowRecentPosts', 'ShowRecentComments', 'ShowArchive'],
        _t('侧边栏模块'),
        _t('取消勾选全部模块即可隐藏侧边栏')
    );
    $form->addInput($sidebarBlock->multiMode());

    $footerText = new \Typecho\Widget\Helper\Form\Element\Text(
        'footerText',
        null,
        null,
        _t('页脚附加内容'),
        _t('显示在页脚版权信息下方, 仅支持纯文本; 使用 &lt;icp&gt;备案号&lt;/icp&gt; 可输出链接到工信部备案查询页的备案号')
    );
    $form->addInput($footerText);
}

function themeOption(\Widget\Options $options, string $name, $default = null)
{
    $value = $options->{$name};
    return $value === null ? $default : $value;
}

function themeBrand(\Widget\Options $options): array
{
    $image = themeOption($options, 'logoUrl', '');
    $image = is_string($image) ? trim($image) : '';
    $type = themeOption($options, 'brandType', null);

    if ($type === null) {
        $type = $image === '' ? 'icon' : 'logo';
    }

    if (!is_string($type) || !in_array($type, ['icon', 'logo', 'title'], true)) {
        $type = 'icon';
    }

    if ($type === 'logo' && $image === '') {
        $type = 'title';
    }

    if ($type === 'icon' && $image === '') {
        $image = \Typecho\Common::url('icon.svg', $options->themeUrl);
    }

    return ['type' => $type, 'image' => $image];
}

function themeRenderFooterText(string $text): void
{
    $parts = preg_split('#(<icp>.*?</icp>)#is', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

    if (!is_array($parts)) {
        echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        return;
    }

    foreach ($parts as $part) {
        if (preg_match('#^<icp>(.*)</icp>$#is', $part, $matches)) {
            $number = trim($matches[1]);

            if ($number === '') {
                continue;
            }

            echo '<a class="footer-icp" href="https://beian.miit.gov.cn/" target="_blank" rel="noopener noreferrer">'
                . htmlspecialchars($number, ENT_QUOTES, 'UTF-8') . '</a>';
            continue;
        }

        echo htmlspecialchars($part, ENT_QUOTES, 'UTF-8');
    }
}

function themeSidebarModules(\Widget\Options $options): array
{
    $modules = ['ShowCategory', 'ShowTag', 'ShowRecentPosts', 'ShowRecentComments', 'ShowArchive'];
    $value = themeOption($options, 'sidebarBlock', $modules);

    if (!is_array($value)) {
        return $modules;
    }

    return array_values(array_intersect($modules, $value));
}

function themeIcon(string $name, int $size = 14): string
{
    $shape = match ($name) {
        'user'          => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>',
        'calendar'      => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>',
        'folder'        => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>',
        'message'       => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>',
        'clock'         => '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>',
        'tag'           => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line>',
        'search'        => '<circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>',
        'menu'          => '<line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>',
        'moon'          => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>',
        'sun'           => '<circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>',
        'chevron-left'  => '<polyline points="15 18 9 12 15 6"></polyline>',
        'chevron-right' => '<polyline points="9 18 15 12 9 6"></polyline>',
        'arrow-up'      => '<line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline>',
        'rss'           => '<path d="M4 11a9 9 0 0 1 9 9"></path><path d="M4 4a16 16 0 0 1 16 16"></path><circle cx="5" cy="19" r="1"></circle>',
        default         => ''
    };

    if ($shape === '') {
        return '';
    }

    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none"'
        . ' stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"'
        . ' aria-hidden="true">' . $shape . '</svg>';
}

function themeReadingTime(\Widget\Archive $archive): int
{
    $length = \Typecho\Common::strLen(strip_tags((string) $archive->content));
    return max(1, (int) ceil($length / 400));
}

function themeOutline(string $content): array
{
    $outline = [];
    $used = [];

    $content = (string) preg_replace_callback(
        '#<h([2-4])([^>]*)>(.*?)</h\1>#is',
        static function (array $matches) use (&$outline, &$used): string {
            $text = trim((string) preg_replace('#\s+#u', ' ', strip_tags($matches[3])));

            if ($text === '') {
                return $matches[0];
            }

            $attributes = $matches[2];

            if (preg_match('#\sid\s*=\s*(["\'])(.*?)\1#i', $attributes, $found)) {
                $id = $found[2];
            } else {
                $number = count($outline) + 1;

                while (isset($used['section-' . $number])) {
                    $number++;
                }

                $id = 'section-' . $number;
                $attributes .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
            }

            $used[$id] = true;
            $outline[] = ['level' => (int) $matches[1], 'id' => $id, 'text' => $text];

            return '<h' . $matches[1] . $attributes . '>' . $matches[3] . '</h' . $matches[1] . '>';
        },
        $content
    );

    return [$outline, $content];
}

function themeRenderOutline(array $outline): void
{
    if (count($outline) < 2) {
        return;
    }

    echo '<details class="toc"><summary class="toc-title">' . _t('目录') . '</summary>'
        . '<nav class="toc-nav" aria-label="' . _t('文章目录') . '"><ol class="toc-list">';

    foreach ($outline as $item) {
        echo '<li class="toc-item toc-level-' . $item['level'] . '"><a href="#'
            . htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') . '">'
            . htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8') . '</a></li>';
    }

    echo '</ol></nav></details>';
}

function postMeta(\Widget\Archive $archive, string $metaType = 'archive')
{
    $titleTag = $metaType === 'archive' ? 'h2' : 'h1';
?>
    <<?php echo $titleTag ?> class="post-title" itemprop="name headline">
        <a itemprop="url" href="<?php $archive->permalink() ?>"><?php $archive->title() ?></a>
    </<?php echo $titleTag ?>>

    <?php if ($metaType !== 'page'): ?>
        <ul class="post-meta">
            <li itemprop="author" itemscope itemtype="http://schema.org/Person">
                <?php echo themeIcon('user'); ?>
                <a itemprop="name" href="<?php $archive->author->permalink(); ?>" rel="author"><?php $archive->author(); ?></a>
            </li>
            <li>
                <?php echo themeIcon('calendar'); ?>
                <time datetime="<?php $archive->date('c'); ?>" itemprop="datePublished"><?php $archive->date(); ?></time>
            </li>
            <li>
                <?php echo themeIcon('folder'); ?>
                <?php $archive->category(',', true, _t('未分类')); ?>
            </li>
            <?php if ($metaType === 'archive'): ?>
                <li>
                    <?php echo themeIcon('message'); ?>
                    <a href="<?php $archive->permalink() ?>#comments"><?php $archive->commentsNum(_t('暂无评论'), _t('1 条评论'), _t('%d 条评论')); ?></a>
                </li>
            <?php endif; ?>
            <?php if ($metaType === 'post' && !$archive->hidden): ?>
                <li>
                    <?php echo themeIcon('clock'); ?>
                    <span><?php echo _t('约 %d 分钟阅读', themeReadingTime($archive)); ?></span>
                </li>
            <?php endif; ?>
        </ul>
    <?php endif; ?>
<?php
}

function renderSingle(\Widget\Archive $archive, string $metaType = 'post'): void
{
    $content = (string) $archive->content;
    $outline = [];

    if ($metaType === 'post' && !$archive->hidden) {
        [$outline, $content] = themeOutline($content);
    }

    $options = \Widget\Options::alloc();
    $modified = (int) $archive->modified;
    $hasTags = count($archive->tags) > 0;
    $hasUpdated = $modified > (int) $archive->created;
?>
    <article class="post post-single" itemscope itemtype="http://schema.org/BlogPosting">
        <?php postMeta($archive, $metaType); ?>
        <?php themeRenderOutline($outline); ?>
        <div class="post-content" itemprop="articleBody"><?php echo $content; ?></div>
        <?php if ($metaType === 'post' && ($hasTags || $hasUpdated)): ?>
            <footer class="post-footer">
                <?php if ($hasTags): ?>
                    <p class="post-tags" itemprop="keywords">
                        <?php echo themeIcon('tag'); ?>
                        <?php $archive->tags('', true, ''); ?>
                    </p>
                <?php endif; ?>
                <?php if ($hasUpdated): ?>
                    <p class="post-updated">
                        <?php _e('最后更新'); ?>:
                        <time datetime="<?php echo htmlspecialchars($options->formatDateTime($modified, 'c'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($options->formatDateTime($modified, $options->postDateFormat ?: 'Y-m-d'), ENT_QUOTES, 'UTF-8'); ?></time>
                    </p>
                <?php endif; ?>
            </footer>
        <?php endif; ?>
    </article>
<?php
}

function threadedComments($comments, $options)
{
    $commentClass = '';
    if ($comments->authorId) {
        if ($comments->authorId == $comments->ownerId) {
            $commentClass .= ' comment-by-author';
        } else {
            $commentClass .= ' comment-by-user';
        }
    }
?>
    <li id="<?php $comments->theId(); ?>" class="comment-body<?php
    if ($comments->levels > 0) {
        echo ' comment-child';
        $comments->levelsAlt(' comment-level-odd', ' comment-level-even');
    } else {
        echo ' comment-parent';
    }
    $comments->alt(' comment-odd', ' comment-even');
    echo $commentClass;
    ?>">
        <div class="comment-inner">
            <div class="comment-author-avatar">
                <?php $comments->gravatar(40, '', true); ?>
            </div>
            <div class="comment-main">
                <div class="comment-meta">
                    <cite class="comment-author" itemprop="creator" itemscope itemtype="http://schema.org/Person">
                        <?php $comments->author(); ?>
                    </cite>
                    <?php if ($comments->authorId && $comments->authorId == $comments->ownerId): ?>
                        <span class="comment-badge"><?php _e('作者'); ?></span>
                    <?php endif; ?>
                    <span class="comment-time">
                        <a href="<?php $comments->permalink(); ?>" itemprop="url">
                            <time datetime="<?php $comments->date('c'); ?>" itemprop="commentTime"><?php $comments->date('Y-m-d H:i'); ?></time>
                        </a>
                    </span>
                    <?php if ('approved' !== $comments->status): ?>
                        <em class="comment-awaiting-moderation"><?php $options->commentStatus(); ?></em>
                    <?php endif; ?>
                    <span class="comment-reply">
                        <?php $comments->reply($options->replyWord); ?>
                    </span>
                </div>
                <div class="comment-content" itemprop="commentText">
                    <?php $comments->content(); ?>
                </div>
            </div>
        </div>
        <?php if ($comments->children) { ?>
            <div class="comment-children">
                <?php $comments->threadedComments($options); ?>
            </div>
        <?php } ?>
    </li>
<?php
}
