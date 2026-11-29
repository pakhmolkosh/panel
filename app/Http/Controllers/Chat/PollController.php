<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Poll;
use App\Models\PollVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * نظرسنجی داخل گفتگوها — سؤال + چند گزینه + رأی واحد برای هر نفر.
 */
class PollController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {
        $this->authorize('send', $conversation);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:200'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['required', 'string', 'max:100'],
        ], [
            'question.required' => 'سؤال نظرسنجی را وارد کنید.',
            'options.required' => 'حداقل دو گزینه لازم است.',
            'options.min' => 'حداقل دو گزینه لازم است.',
        ]);

        $options = collect($data['options'])->map(fn ($o) => trim($o))->filter()->values();

        if ($options->count() < 2) {
            return back()->withErrors(['options' => 'حداقل دو گزینه لازم است.']);
        }

        $poll = Poll::create([
            'workspace_id' => $conversation->workspace_id,
            'user_id' => Auth::id(),
            'question' => $data['question'],
            'options' => $options->toArray(),
        ]);

        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'type' => 'poll',
            'poll_id' => $poll->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('chat.partials.message', ['message' => $message->load(['user', 'poll.votes'])])->render(),
                'last_id' => $message->id,
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    /** رأی دادن یا تغییر رأی (هر نفر یک رأی) */
    public function vote(Request $request, Poll $poll)
    {
        $this->authorize('vote', $poll);

        $data = $request->validate([
            'option' => ['required', 'integer', 'min:0', 'max:5'],
        ]);

        $maxIndex = count($poll->options ?? []) - 1;
        abort_if($data['option'] > $maxIndex, 403, 'گزینه نامعتبر است');

        $vote = PollVote::updateOrCreate(
            ['poll_id' => $poll->id, 'user_id' => Auth::id()],
            ['option_index' => $data['option']]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'results' => $poll->results(),
                'total' => $poll->votes()->count(),
                'my_index' => (int) $vote->option_index,
            ]);
        }

        return back();
    }
}
