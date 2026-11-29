<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ماژول گفتگو — چت شخصی، گروه و گروه گفتگوی پروژه‌ها.
 */
class ChatController extends Controller
{
    /** فهرست گفتگوها با آخرین پیام و شمار پیام نخوانده */
    public function index()
    {
        $user = Auth::user();

        $conversations = $user->conversations()
            ->with(['latestMessage.user:id,name', 'participants:id,name,avatar_color'])
            ->get()
            ->map(function ($conversation) use ($user) {
                $conversation->unread = $conversation->unreadCountFor($user);
                if ($conversation->type === 'private') {
                    $conversation->display_name = $conversation->participants
                        ->firstWhere('id', '!=', $user->id)?->name ?? 'گفتگوی شخصی';
                    $conversation->display_color = $conversation->participants
                        ->firstWhere('id', '!=', $user->id)?->avatar_color ?? '#2563eb';
                } else {
                    $conversation->display_name = $conversation->name ?? 'گروه';
                    $conversation->display_color = '#6b7280';
                }

                return $conversation;
            })
            ->sortByDesc(fn ($c) => $c->latestMessage?->id ?? 0)
            ->values();

        $members = $user->workspace->users()
            ->where('users.id', '!=', $user->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('chat.index', [
            'conversations' => $conversations,
            'members' => $members,
        ]);
    }

    /** بازکردن/ساخت چت شخصی با یک همکار */
    public function createPrivate(User $user)
    {
        $me = Auth::user();
        abort_unless($user->workspace_id === $me->workspace_id && $user->id !== $me->id, 403, 'گفتگوی نامعتبر');

        $conversation = Conversation::privateBetween($me, $user);

        return redirect()->route('chat.show', $conversation);
    }

    /** ساخت گروه گفتگو */
    public function storeGroup(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'participants' => ['required', 'array', 'min:1'],
            'participants.*' => ['integer'],
        ], [
            'name.required' => 'نام گروه را وارد کنید.',
            'participants.required' => 'حداقل یک عضو انتخاب کنید.',
        ]);

        $validIds = User::where('workspace_id', Auth::user()->workspace_id)
            ->whereIn('id', $data['participants'])
            ->pluck('id')
            ->push(Auth::id())
            ->unique();

        $conversation = Conversation::create([
            'workspace_id' => Auth::user()->workspace_id,
            'type' => 'group',
            'name' => $data['name'],
            'created_by' => Auth::id(),
        ]);

        $conversation->participants()->sync($validIds);

        return redirect()->route('chat.show', $conversation)->with('success', 'گروه ساخته شد.');
    }
}
