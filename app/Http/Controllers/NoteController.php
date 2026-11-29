<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * یادداشت‌های شخصی — فقط نویسنده به یادداشت خودش دسترسی دارد.
 */
class NoteController extends Controller
{
    public function index(Request $request)
    {
        $showArchived = $request->boolean('archived');

        $notes = Auth::user()->notes()
            ->where('is_archived', $showArchived)
            ->orderByDesc('updated_at')
            ->get();

        return view('notes.index', [
            'notes' => $notes,
            'showArchived' => $showArchived,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:10000'],
        ], [
            'body.required' => 'متن یادداشت را وارد کنید.',
        ]);

        Auth::user()->notes()->create([
            'workspace_id' => Auth::user()->workspace_id,
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
        ]);

        return redirect()->route('notes.index')->with('success', 'یادداشت ثبت شد.');
    }

    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        $note->update([
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
        ]);

        return redirect()->route('notes.index')->with('success', 'یادداشت ذخیره شد.');
    }

    public function archiveToggle(Note $note)
    {
        $this->authorize('update', $note);
        $note->update(['is_archived' => ! $note->is_archived]);

        return redirect()->route('notes.index', ['archived' => $note->is_archived ? '1' : '0'])
            ->with('success', $note->is_archived ? 'یادداشت آرشیو شد.' : 'یادداشت از آرشیو خارج شد.');
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'یادداشت حذف شد.');
    }
}
