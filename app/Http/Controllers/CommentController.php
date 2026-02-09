<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'commentable_type' => 'required|string|in:App\Models\Route,App\Models\Event,App\Models\Location',
            'commentable_id' => 'required|integer',
            'parent_id' => 'nullable|exists:comments,id',
            'content' => 'required|string|max:2000',
        ]);

        $validated['user_id'] = auth()->id();
        Comment::create($validated);

        return back()->with('success', 'Комментарий добавлен');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== auth()->id()) abort(403);
        if (!$comment->canEdit()) {
            return back()->with('error', 'Редактирование возможно только в течение 15 минут');
        }
        $request->validate(['content' => 'required|string|max:2000']);
        $comment->update(['content' => $request->content]);
        return back()->with('success', 'Комментарий обновлён');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== auth()->id() && !auth()->user()?->isModerator()) abort(403);
        $comment->delete();
        return back()->with('success', 'Комментарий удалён');
    }
}
