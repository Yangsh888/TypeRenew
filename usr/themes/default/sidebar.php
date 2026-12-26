<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $sidebarModules = themeSidebarModules($this->options); ?>
<?php if ($sidebarModules): ?>
    <aside class="site-sidebar" aria-label="<?php _e('侧边栏'); ?>">
        <?php foreach ($sidebarModules as $sidebarModule): ?>
            <?php if ('ShowCategory' === $sidebarModule): ?>
                <?php \Widget\Metas\Category\Rows::alloc()->to($categories); ?>
                <?php if ($categories->have()): ?>
                    <section class="widget widget-category">
                        <h2 class="widget-title"><?php _e('分类'); ?></h2>
                        <?php $categories->listCategories([
                            'wrapClass'     => 'widget-list widget-category-list',
                            'showCount'      => true,
                            'countTemplate'  => '<span class="widget-count">%d</span>'
                        ]); ?>
                    </section>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ('ShowTag' === $sidebarModule): ?>
                <?php \Widget\Metas\Tag\Cloud::alloc('limit=30&ignoreZeroCount=1&sort=count&desc=1')->to($tags); ?>
                <?php if ($tags->have()): ?>
                    <section class="widget widget-tag">
                        <h2 class="widget-title"><?php _e('标签'); ?></h2>
                        <div class="widget-tags">
                            <?php while ($tags->next()): ?>
                                <a class="tag" href="<?php echo htmlspecialchars((string) $tags->permalink, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars((string) $tags->name, ENT_QUOTES, 'UTF-8'); ?></a>
                            <?php endwhile; ?>
                        </div>
                    </section>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ('ShowRecentPosts' === $sidebarModule): ?>
                <?php \Widget\Contents\Post\Recent::allocWithAlias('sidebar', ['pageSize' => 6])->to($recentPosts); ?>
                <?php if ($recentPosts->have()): ?>
                    <section class="widget widget-recent">
                        <h2 class="widget-title"><?php _e('最新文章'); ?></h2>
                        <ul class="widget-list">
                            <?php while ($recentPosts->next()): ?>
                                <li>
                                    <a href="<?php $recentPosts->permalink(); ?>"><?php $recentPosts->title(); ?></a>
                                    <time class="widget-date" datetime="<?php $recentPosts->date('c'); ?>"><?php $recentPosts->date(); ?></time>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ('ShowRecentComments' === $sidebarModule): ?>
                <?php \Widget\Comments\Recent::allocWithAlias('sidebar', ['pageSize' => 5])->to($recentComments); ?>
                <?php if ($recentComments->have()): ?>
                    <section class="widget widget-comment">
                        <h2 class="widget-title"><?php _e('最近回复'); ?></h2>
                        <ul class="widget-list widget-comment-list">
                            <?php while ($recentComments->next()): ?>
                                <li>
                                    <a href="<?php $recentComments->permalink(); ?>">
                                        <span class="widget-comment-author"><?php $recentComments->author(false); ?></span>
                                        <span class="widget-comment-text"><?php $recentComments->excerpt(40, '...'); ?></span>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ('ShowArchive' === $sidebarModule): ?>
                <?php \Widget\Contents\Post\Date::allocWithAlias('sidebar', 'type=month&format=Y-m&limit=12')->to($archives); ?>
                <?php if ($archives->have()): ?>
                    <section class="widget widget-archive">
                        <h2 class="widget-title"><?php _e('归档'); ?></h2>
                        <ul class="widget-list">
                            <?php while ($archives->next()): ?>
                                <li>
                                    <a href="<?php $archives->permalink(); ?>"><?php echo htmlspecialchars((string) $archives->date, ENT_QUOTES, 'UTF-8'); ?></a>
                                    <span class="widget-count"><?php echo (int) $archives->count; ?></span>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </aside>
<?php endif; ?>
