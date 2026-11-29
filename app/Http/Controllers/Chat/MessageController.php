<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * پیام‌های گفتگو — ارسال متن/فایل/ویس + polling برای دریافت زنده.
 */
class MessageController extends Controller
{
    /** نمایش صفحهٔ گفتگو + علامت‌گذاری پیام‌ها به‌عنوان خوانده‌شده */
    public function show(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $user = Auth::user();

        $messages = $conversation->messages()
            ->with(['user:id,name,avatar_color', 'poll.votes'])
            ->orderByDesc('id')
            ->limit(60)
            ->get()
            ->reverse()
            ->values();

        // خوانده‌شده
        $conversation->participants()->updateExistingPivot($user->id, ['last_read_at' => now()]);

        $participants = $conversation->participants()->orderBy('name')->get();
        $allMembers = $conversation->type === 'group'
            ? $user->workspace->users()->where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('chat.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'participants' => $participants,
            'allMembers' => $allMembers,
            'lastMessageId' => $messages->last()?->id ?? 0,
        ]);
    }

    /**
     * دریافت پیام‌های جدید (polling هر ۳ ثانیه) — throttle:chat
     * خروجی: HTML رندرشدهٔ سمت سرور (مقاوم به XSS، بدون قالب‌سازی در JS).
     */
    public function poll(Request $request, Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $afterId = (int) $request->query('after_id', 0);

        $messages = $conversation->messages()
            ->with(['user:id,name,avatar_color', 'poll.votes'])
            ->afterId(max(0, $afterId))
            ->orderBy('id')
            ->get();

        if ($messages->isNotEmpty()) {
            $conversation->participants()->updateExistingPivot(Auth::id(), ['last_read_at' => now()]);
        }

        $html = $messages->map(fn ($m) => view('chat.partials.message', ['message' => $m])->render())->join('');

        return response()->json([
            'html' => $html,
            'last_id' => $messages->last()?->id ?? $afterId,
        ]);
    }

    /** ارسال پیام: متن یا فایل/ویس */
    public function store(Request $request, Conversation $conversation)
    {
        $this->authorize('send', $conversation);

        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'file', 'max:10240',
                    'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xlsx,xls,zip,txt,mp3,m4a,ogg,webm'],
            ], [
                'file.max' => 'حجم فایل حداکثر ۱۰ مگابایت است.',
                'file.mimes' => 'این نوع فایل مجاز نیست.',
            ]);

            $file = $request->file('file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
            $path = 'uploads/chat/'.now()->format('Y/m').'/'.Str::uuid().'.'.$ext;

            $file->storeAs('', $path, ['disk' => 'local']);

            $message = $conversation->messages()->create([
                'user_id' => Auth::id(),
                'type' => 'file',
                'body' => mb_substr((string) $request->input('caption', ''), 0, 500),
                'file_path' => $path,
                'file_name' => mb_substr($file->getClientOriginalName(), 0, 200),
                'file_size' => $file->getSize() ?? 0,
                'file_mime' => $file->getMimeType() ?? 'application/octet-stream',
            ]);
        } else {
            $data = $request->validate([
                'body' => ['required', 'string', 'max:3000'],
            ], ['body.required' => 'متن پیام خالی است.']);

            $message = $conversation->messages()->create([
                'user_id' => Auth::id(),
                'type' => 'text',
                'body' => $data['body'],
            ]);
        }

        $conversation->participants()->updateExistingPivot(Auth::id(), ['last_read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('chat.partials.message', ['message' => $message->load('user')])->render(),
                'last_id' => $message->id,
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    /** دانلود امن فایل پیام (خارج از public) */
    public function download(Message $message)
    {
        abort_unless($message->type === 'file' && $message->file_path, 404);

        $conversation = $message->conversation;
        $this->authorize('view', $conversation);

        if (! Storage::disk('local')->exists($message->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($message->file_path, $message->file_name);
    }
}
