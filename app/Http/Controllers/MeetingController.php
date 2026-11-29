<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\User;
use App\Notifications\MeetingInvited;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * صورتجلسه‌ها — ثبت جلسات، مصوبات و امضای دیجیتال اعضای حاضر.
 */
class MeetingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $workspace = $user->workspace;

        $meetings = Meeting::query()
            ->where('workspace_id', $workspace->id)
            ->with(['project:id,name', 'creator:id,name', 'attendees:id,name,avatar_color'])
            ->orderByDesc('meeting_date')
            ->get();

        $members = $workspace->users()->where('is_active', true)->orderBy('name')->get();
        $projects = $workspace->projects()->active()->orderBy('name')->get(['id', 'name']);

        return view('meetings.index', [
            'meetings' => $meetings,
            'members' => $members,
            'projects' => $projects,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Meeting::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'meeting_date_j' => ['required', 'string', 'max:12'],
            'project_id' => ['nullable', 'integer'],
            'agenda' => ['nullable', 'string', 'max:5000'],
            'decisions' => ['nullable', 'string', 'max:5000'],
            'attendees' => ['required', 'array', 'min:1'],
            'attendees.*' => ['integer'],
        ], [
            'title.required' => 'عنوان صورتجلسه را وارد کنید.',
            'meeting_date_j.required' => 'تاریخ جلسه را وارد کنید.',
            'attendees.required' => 'حداقل یک حاضر انتخاب کنید.',
        ]);

        $date = jalali_input($data['meeting_date_j']);
        abort_if(! $date, 422, 'تاریخ نامعتبر است');

        $projectId = $data['project_id'] ?? null;
        if ($projectId) {
            $project = Auth::user()->workspace->projects()->whereKey($projectId)->first();
            $projectId = $project?->id;
        }

        $meeting = Meeting::create([
            'workspace_id' => Auth::user()->workspace_id,
            'project_id' => $projectId,
            'title' => $data['title'],
            'meeting_date' => $date,
            'agenda' => $data['agenda'] ?? null,
            'decisions' => $data['decisions'] ?? null,
            'status' => 'planned',
            'created_by' => Auth::id(),
        ]);

        $validIds = User::where('workspace_id', Auth::user()->workspace_id)
            ->whereIn('id', $data['attendees'])
            ->pluck('id');

        $meeting->attendees()->sync($validIds);

        foreach (User::whereIn('id', $validIds)->get() as $attendee) {
            if ($attendee->id !== Auth::id()) {
                $attendee->notify(new MeetingInvited($meeting));
            }
        }

        return redirect()->route('meetings.show', $meeting)->with('success', 'صورتجلسه ثبت شد.');
    }

    public function show(Meeting $meeting)
    {
        $this->authorize('view', $meeting);

        return view('meetings.show', [
            'meeting' => $meeting->load(['project:id,name', 'creator:id,name', 'attendees:id,name,avatar_color']),
        ]);
    }

    /** ثبت مصوبات و تغییر وضعیت به برگزارشده */
    public function update(Request $request, Meeting $meeting)
    {
        $this->authorize('manage', $meeting);

        $data = $request->validate([
            'agenda' => ['nullable', 'string', 'max:5000'],
            'decisions' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:planned,held'],
        ]);

        $meeting->update($data);

        return redirect()->route('meetings.show', $meeting)->with('success', 'صورتجلسه ذخیره شد.');
    }

    /** امضای دیجیتال توسط حاضر */
    public function sign(Request $request, Meeting $meeting)
    {
        $this->authorize('sign', $meeting);

        $meeting->attendees()->updateExistingPivot(Auth::id(), ['signed_at' => now()]);

        return redirect()->route('meetings.show', $meeting)->with('success', 'امضای شما ثبت شد.');
    }
}
