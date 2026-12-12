<?php

namespace Widget\Base;

use Typecho\Common;
use Typecho\Date;
use Typecho\Db\Query;
use Typecho\Router;
use Typecho\Router\ParamsDelegateInterface;
use Utils\AutoP;
use Utils\Markdown;
use Widget\Base;
use Widget\Contents\From;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

class Comments extends Base implements QueryInterface, RowFilterInterface, PrimaryKeyInterface, ParamsDelegateInterface
{
    public function getPrimaryKey(): string
    {
        return 'coid';
    }

    public function getRouterParam(string $key): string
    {
        return match ($key) {
            'permalink' => $this->parentContent->path,
            'commentPage' => (string) $this->commentPage,
            default => '{' . $key . '}',
        };
    }

    public function insert(array $rows): int
    {
        $insertStruct = [
            'cid'      => $rows['cid'],
            'created'  => empty($rows['created']) ? $this->options->time : $rows['created'],
            'author'   => Common::strBy($rows['author'] ?? null),
            'authorId' => empty($rows['authorId']) ? 0 : $rows['authorId'],
            'ownerId'  => empty($rows['ownerId']) ? 0 : $rows['ownerId'],
            'mail'     => Common::strBy($rows['mail'] ?? null),
            'url'      => Common::strBy($rows['url'] ?? null),
            'ip'       => Common::strBy($rows['ip'] ?? null, $this->request->getIp()),
            'agent'    => Common::strBy($rows['agent'] ?? null, $this->request->getAgent()),
            'text'     => Common::stripNul(Common::strBy($rows['text'] ?? null)),
            'type'     => Common::strBy($rows['type'] ?? null, 'comment'),
            'status'   => Common::strBy($rows['status'] ?? null, 'approved'),
            'parent'   => empty($rows['parent']) ? 0 : $rows['parent'],
        ];

        if (!empty($rows['coid'])) {
            $insertStruct['coid'] = $rows['coid'];
        }

        $agent = (string) ($insertStruct['agent'] ?? '');
        if (Common::strLen($agent) > 511) {
            $insertStruct['agent'] = Common::subStr($agent, 0, 511, '');
        }

        $insertId = $this->db->query($this->db->insert('table.comments')->rows($insertStruct));

        $this->refreshCommentsNum((int) $rows['cid']);

        return $insertId;
    }

    public function update(array $rows, Query $condition): int
    {
        $updateCondition = clone $condition;
        $updateComment = $this->db->fetchObject($condition->select('cid')->from('table.comments')->limit(1));

        if (!$updateComment) {
            return 0;
        }

        $cid = $updateComment->cid;

        $preUpdateStruct = [
            'author' => Common::strBy($rows['author'] ?? null),
            'mail'   => Common::strBy($rows['mail'] ?? null),
            'url'    => Common::strBy($rows['url'] ?? null),
            'text'   => Common::stripNul(Common::strBy($rows['text'] ?? null)),
        ];

        if (array_key_exists('status', $rows)) {
            $status = Common::strBy($rows['status'] ?? null);
            if ($status !== '') {
                $preUpdateStruct['status'] = $status;
            }
        }

        $updateStruct = [];
        foreach ($rows as $key => $val) {
            if ((array_key_exists($key, $preUpdateStruct))) {
                $updateStruct[$key] = $preUpdateStruct[$key];
            }
        }

        if (!empty($rows['created'])) {
            $updateStruct['created'] = $rows['created'];
        }

        if ($updateStruct === []) {
            return 0;
        }

        $updateRows = $this->db->query($updateCondition->update('table.comments')->rows($updateStruct));

        $this->refreshCommentsNum((int) $cid);

        return $updateRows;
    }

    public function delete(Query $condition): int
    {
        $deleteCondition = clone $condition;
        $deleteComment = $this->db->fetchObject($condition->select('cid')->from('table.comments')->limit(1));

        if (!$deleteComment) {
            return 0;
        }

        $cid = $deleteComment->cid;

        $deleteRows = $this->db->query($deleteCondition->delete('table.comments'));

        $this->refreshCommentsNum((int) $cid);

        return $deleteRows;
    }

    protected function refreshCommentsNum(int $cid): void
    {
        $num = $this->db->fetchObject($this->db->select(['COUNT(coid)' => 'num'])->from('table.comments')
            ->where('status = ? AND cid = ?', 'approved', $cid))->num;

        $this->db->query($this->db->update('table.contents')->rows(['commentsNum' => $num])
            ->where('cid = ?', $cid));
    }

    public function size(Query $condition): int
    {
        return $this->db->fetchObject($condition->select(['COUNT(coid)' => 'num'])->from('table.comments'))->num;
    }

    public function push(array $value): array
    {
        $value = $this->filter($value);
        return parent::push($value);
    }

    public function filter(array $row): array
    {
        $row['author'] = $row['author'] ?? '';
        $row['mail'] = $row['mail'] ?? '';
        $row['url'] = $row['url'] ?? '';
        $row['ip'] = $row['ip'] ?? '';
        $row['agent'] = $row['agent'] ?? '';
        $row['text'] = $row['text'] ?? '';

        $row['date'] = new Date($row['created']);
        return Comments::pluginHandle()->filter('filter', $row, $this);
    }

    public function date(?string $format = null)
    {
        echo $this->date->format(empty($format) ? $this->options->commentDateFormat : $format);
    }

    public function author(?bool $autoLink = null, ?bool $noFollow = null)
    {
        $autoLink = (null === $autoLink) ? $this->options->commentsShowUrl : $autoLink;
        $noFollow = (null === $noFollow) ? $this->options->commentsUrlNofollow : $noFollow;

        if (!$this->url || !$autoLink) {
            echo htmlspecialchars($this->author, ENT_QUOTES, 'UTF-8');
            return;
        }

        echo '<a href="' . Common::safeUrl($this->url) . '"'
            . ($noFollow ? ' rel="external nofollow"' : null) . '>'
            . htmlspecialchars($this->author, ENT_QUOTES, 'UTF-8') . '</a>';
    }

    public function gravatar(int $size = 32, ?string $default = null, bool $highRes = false)
    {
        if ($this->options->commentsAvatar && 'comment' == $this->type) {
            $rating = $this->options->commentsAvatarRating;

            Comments::pluginHandle()->trigger($plugged)->call('gravatar', $size, $rating, $default, $this);
            if (!$plugged) {
                $url = Common::gravatarUrl($this->mail, $size, $rating, $default, $this->request->isSecure());
                $srcset = '';

                if ($highRes) {
                    $url2x = Common::gravatarUrl($this->mail, $size * 2, $rating, $default, $this->request->isSecure());
                    $url3x = Common::gravatarUrl($this->mail, $size * 3, $rating, $default, $this->request->isSecure());
                    $srcset = ' srcset="' . $url2x . ' 2x, ' . $url3x . ' 3x"';
                }

                echo '<img class="avatar" loading="lazy" src="' . $url . '"' . $srcset . ' alt="' .
                    htmlspecialchars($this->author, ENT_QUOTES, 'UTF-8') . '" width="' . $size . '" height="' . $size . '" />';
            }
        }
    }

    public function excerpt(int $length = 100, string $trim = '...')
    {
        echo Common::subStr(strip_tags($this->content), 0, $length, $trim);
    }

    public function mail(bool $link = false)
    {
        $mail = htmlspecialchars((string) ($this->mail ?? ''), ENT_QUOTES, 'UTF-8');
        echo $link ? 'mailto:' . $mail : $mail;
    }

    public function select(...$fields): Query
    {
        return $this->db->select(...$fields)->from('table.comments');
    }

    public function markdown(?string $text): ?string
    {
        $html = Comments::pluginHandle()->trigger($parsed)->filter('markdown', $text);

        if (!$parsed && $text) {
            $html = Markdown::convert($text);
        }

        return $html;
    }

    public function autoP(?string $text): ?string
    {
        $html = Comments::pluginHandle()->trigger($parsed)->filter('autoP', $text);

        if (!$parsed && $text) {
            static $parser;

            if (empty($parser)) {
                $parser = new AutoP();
            }

            $html = $parser->parse($text);
        }

        return $html;
    }

    protected function ___parentContent(): Contents
    {
        return From::allocWithAlias($this->cid, ['cid' => $this->cid]);
    }

    protected function ___title(): ?string
    {
        return $this->parentContent->title;
    }

    protected function ___commentPage(): int
    {
        if ($this->options->commentsPageBreak) {
            $coid = $this->coid;
            $parent = $this->parent;

            while ($parent > 0 && $this->options->commentsThreaded) {
                $parentRows = $this->db->fetchRow($this->db->select('parent')->from('table.comments')
                    ->where('coid = ? AND status = ?', $parent, 'approved')->limit(1));

                if (empty($parentRows)) {
                    break;
                }

                $coid = $parent;
                $parent = $parentRows['parent'];
            }

            $select = $this->db->select('coid', 'parent')
                ->from('table.comments')
                ->where(
                    'cid = ? AND (status = ? OR coid = ?)',
                    $this->cid,
                    'approved',
                    $this->status !== 'approved' ? $this->coid : 0
                )
                ->where('coid ' . ('DESC' == $this->options->commentsOrder ? '>=' : '<=') . ' ?', $coid)
                ->order('coid');

            if ($this->options->commentsShowCommentOnly) {
                $select->where('type = ?', 'comment');
            }

            $comments = $this->db->fetchAll($select);

            $commentsMap = [];
            $total = 0;

            foreach ($comments as $comment) {
                $commentsMap[$comment['coid']] = $comment['parent'];

                if (0 == $comment['parent'] || !isset($commentsMap[$comment['parent']])) {
                    $total++;
                }
            }

            $pageSize = max(1, (int) $this->options->commentsPageSize);
            return (int) ceil($total / $pageSize);
        }

        return 0;
    }

    protected function ___permalink(): string
    {
        if ($this->options->commentsPageBreak) {
            return Router::url(
                'comment_page',
                $this,
                $this->options->index
            ) . '#' . $this->theId;
        }

        return $this->parentContent->permalink . '#' . $this->theId;
    }

    protected function ___content(): ?string
    {
        $text = $this->parentContent->hidden ? _t('内容被隐藏') : $this->text;

        $text = Comments::pluginHandle()->trigger($plugged)->filter('content', $text, $this);
        if (!$plugged) {
            $text = $this->options->commentsMarkdown ? $this->markdown($text)
                : $this->autoP($text);
        }

        $text = Comments::pluginHandle()->filter('contentEx', $text, $this);
        return Common::stripTags($text, '<p><br>' . $this->options->commentsHTMLTagAllowed);
    }

    protected function ___dateWord(): string
    {
        return $this->date->word();
    }

    protected function ___theId(): string
    {
        return $this->type . '-' . $this->coid;
    }
}
