<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Modules\Core\Http\Requests\StoreCommentRequest;
use Modules\Core\Models\Comment;

/**
 * Polymorphic comments: the same controller serves events and communities.
 * {type} must be an alias registered in the morph map ("event", "community"),
 * so a user cannot attach a comment to an arbitrary class.
 */
class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, string $type, int $id): RedirectResponse
    {
        $class = Relation::getMorphedModel($type);
        abort_if($class === null || ! in_array($type, ['event', 'community'], true), 404);

        $commentable = $class::query()->findOrFail($id);

        $comment = new Comment($request->validated());
        $comment->user()->associate($request->user());
        $commentable->comments()->save($comment);

        return back()->with('success', 'تم نشر تعليقك.');
    }
}
