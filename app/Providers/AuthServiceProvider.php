<?php

namespace App\Providers;

use App\Models\Attachment;
use App\Models\Conversation;
use App\Models\Customer;
use App\Models\FinancialDocument;
use App\Models\Meeting;
use App\Models\Note;
use App\Models\Poll;
use App\Models\Project;
use App\Models\SalesOpportunity;
use App\Models\Task;
use App\Policies\AttachmentPolicy;
use App\Policies\ConversationPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\FinancialDocumentPolicy;
use App\Policies\MeetingPolicy;
use App\Policies\NotePolicy;
use App\Policies\PollPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\SalesOpportunityPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Project::class => ProjectPolicy::class,
        Task::class => TaskPolicy::class,
        Conversation::class => ConversationPolicy::class,
        Poll::class => PollPolicy::class,
        Customer::class => CustomerPolicy::class,
        FinancialDocument::class => FinancialDocumentPolicy::class,
        SalesOpportunity::class => SalesOpportunityPolicy::class,
        Meeting::class => MeetingPolicy::class,
        Note::class => NotePolicy::class,
        Attachment::class => AttachmentPolicy::class,
    ];
}
