<?php

namespace App\Observers;

use App\Models\Comment;

class CommentObserver
{

    public function creating(Comment $comment): void
    {
        // Always moderate new comments
        $comment->applyModerationRules();
    }

    public function updating(Comment $comment): void
    {
        // If content changes, re-check
        if ($comment->isDirty('content')) {
            $comment->applyModerationRules();
        }
    }
}
