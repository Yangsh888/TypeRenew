<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$requireMail = (bool) $this->options->commentsRequireMail;
$requireUrl = (bool) $this->options->commentsRequireUrl;
$maxLength = (int) $this->options->commentsMaxLength;
?>

<div id="comments" class="comments-area">
    <?php $this->comments()->to($comments); ?>

    <?php if ($comments->have()): ?>
        <h2 class="comments-title"><?php $this->commentsNum(_t('暂无评论'), _t('1 条评论'), _t('%d 条评论')); ?></h2>

        <div class="comments-body">
            <?php $comments->listComments([
                'commentStatus' => _t('您的评论正等待审核'),
                'replyWord'     => _t('回复')
            ]); ?>

            <?php $comments->pageNav('&laquo;', '&raquo;'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->allow('comment')): ?>
        <div id="<?php $this->respondId(); ?>" class="respond">
            <div class="cancel-comment-reply">
                <?php $comments->cancelReply(); ?>
            </div>

            <h2 id="response" class="respond-title"><?php _e('撰写评论'); ?></h2>

            <form method="post" action="<?php $this->commentUrl() ?>" id="comment-form" class="comment-form">
                <?php if ($this->user->hasLogin()): ?>
                    <p class="comment-identity">
                        <?php _e('登录身份'); ?>:
                        <a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>
                        <a href="<?php $this->options->logoutUrl(); ?>"><?php _e('退出'); ?></a>
                    </p>
                <?php else: ?>
                    <div class="form-row">
                        <p class="form-group">
                            <input type="text" name="author" id="author" class="form-input" placeholder="<?php _e('称呼 *'); ?>" aria-label="<?php _e('称呼'); ?>" value="<?php $this->remember('author'); ?>" autocomplete="name" required />
                        </p>
                        <p class="form-group">
                            <input type="email" name="mail" id="mail" class="form-input" placeholder="<?php echo _t('Email') . ($requireMail ? ' *' : ''); ?>" aria-label="<?php _e('Email'); ?>" value="<?php $this->remember('mail'); ?>" autocomplete="email"<?php if ($requireMail): ?> required<?php endif; ?> />
                        </p>
                        <p class="form-group">
                            <input type="url" name="url" id="url" class="form-input" placeholder="<?php echo _t('网站') . ($requireUrl ? ' *' : ''); ?>" aria-label="<?php _e('网站'); ?>" value="<?php $this->remember('url'); ?>" autocomplete="url"<?php if ($requireUrl): ?> required<?php endif; ?> />
                        </p>
                    </div>
                <?php endif; ?>

                <p class="form-group">
                    <textarea name="text" id="textarea" class="form-input" rows="5" placeholder="<?php _e('写点什么吧...'); ?>" aria-label="<?php _e('评论内容'); ?>"<?php if ($maxLength > 0): ?> maxlength="<?php echo $maxLength; ?>"<?php endif; ?> required><?php $this->remember('text'); ?></textarea>
                </p>

                <p class="form-actions">
                    <button type="submit" class="btn-submit"><?php _e('提交评论'); ?></button>
                </p>
            </form>
        </div>
    <?php else: ?>
        <p class="comments-closed"><?php _e('评论已关闭'); ?></p>
    <?php endif; ?>
</div>
