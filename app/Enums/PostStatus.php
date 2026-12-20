<?php

namespace App\Enums;

enum PostStatus: string
{
    use Labelled;

    public const LANG = 'post_status';

    case Draft = 'draft';
    case InReview = 'in_review';
    case Published = 'published';
    case Archived = 'archived';

    public function tone(): string
    {
        return ['in_review' => 'info', 'published' => 'success'][$this->value] ?? 'neutral';
    }
}
