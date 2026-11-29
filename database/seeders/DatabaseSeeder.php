<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\ChecklistItem;
use App\Models\Conversation;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\FinancialDocument;
use App\Models\GanttPhase;
use App\Models\Label;
use App\Models\Meeting;
use App\Models\Message;
use App\Models\Note;
use App\Models\Poll;
use App\Models\Project;
use App\Models\SalesOpportunity;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use App\Support\Jalali;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * دیتای دموی کامل — بعد از php artisan migrate --seed پنل پر از داده است.
 *
 * حساب‌های دمو (رمز همه: password):
 *   مالک:   09120000001 — آرش مدیرعامل
 *   مدیر:   09120000002 — سارا مدیر پروژه
 *   اعضا:   09120000003..00005
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ----------------------------- میزکار و کاربرها ----------------------------- */

        $workspace = Workspace::create([
            'name' => 'شرکت نمونه پارس',
            'join_code' => Workspace::generateJoinCode(),
            'color' => '#2563eb',
        ]);

        $users = [];
        $seedUsers = [
            ['name' => 'آرش مدیرعامل', 'mobile' => '09120000001', 'role' => 'owner', 'job' => 'مدیرعامل', 'color' => '#dc2626'],
            ['name' => 'سارا نوری', 'mobile' => '09120000002', 'role' => 'admin', 'job' => 'مدیر پروژه', 'color' => '#2563eb'],
            ['name' => 'امیر کریمی', 'mobile' => '09120000003', 'role' => 'member', 'job' => 'برنامه‌نویس', 'color' => '#16a34a'],
            ['name' => 'نگار رستمی', 'mobile' => '09120000004', 'role' => 'member', 'job' => 'طراح UI', 'color' => '#7c3aed'],
            ['name' => 'حسین احمدی', 'mobile' => '09120000005', 'role' => 'member', 'job' => 'فروش', 'color' => '#d97706'],
        ];

        foreach ($seedUsers as $i => $u) {
            $users[$i] = User::create([
                'workspace_id' => $workspace->id,
                'name' => $u['name'],
                'mobile' => $u['mobile'],
                'password' => 'password',
                'role' => $u['role'],
                'job_title' => $u['job'],
                'avatar_color' => $u['color'],
                // تولد یکی از اعضا برای نمایش جشن داشبورد
                'birth_date' => $i === 2 ? Carbon::now()->addDays(2)->subYear(30) : null,
            ]);
        }

        [$owner, $admin, $dev, $designer, $sales] = $users;
        $workspace->update(['owner_id' => $owner->id]);

        /* ----------------------------- برچسب‌ها ----------------------------- */

        $labels = collect([
            ['شامل فاز', '#2563eb'], ['فوری', '#dc2626'], ['بازبینی', '#d97706'],
            ['طراحی', '#7c3aed'], ['مشتری', '#0891b2'],
        ])->mapWithKeys(function ($l) use ($workspace) {
            $label = Label::create(['workspace_id' => $workspace->id, 'name' => $l[0], 'color' => $l[1]]);

            return [$l[0] => $label];
        });

        /* ----------------------------- پروژه‌ها ----------------------------- */

        $today = Carbon::today(config('app.timezone'));

        $projectData = [
            [
                'name' => 'اپلیکیشن موبایل فروشگاه',
                'description' => 'ساخت اپ اندروید و iOS فروشگاه با اتصال به انبار',
                'color' => '#2563eb',
                'members' => [$owner, $admin, $dev, $designer],
                'manager' => $admin,
                'deadline' => $today->copy()->addDays(45),
            ],
            [
                'name' => 'ری‌دیزاین سایت شرکتی',
                'description' => 'طراحی و پیاده‌سازی نسخهٔ جدید سایت',
                'color' => '#7c3aed',
                'members' => [$owner, $admin, $designer],
                'manager' => $designer,
                'deadline' => $today->copy()->addDays(20),
            ],
            [
                'name' => 'کمپین فروش پاییز',
                'description' => 'برنامه‌ریزی و اجرای کمپین تبلیغاتی',
                'color' => '#d97706',
                'members' => [$owner, $sales, $admin],
                'manager' => $sales,
                'deadline' => $today->copy()->addDays(10),
            ],
        ];

        $tasksSeed = [
            0 => [ // اپلیکیشن
                ['طراحی UI صفحهٔ اصلی', 'todo', 'high', -2, 5, 'طراحی'],
                ['پیاده‌سازی سبد خرید', 'doing', 'high', 0, 7, 'شامل فاز'],
                ['اتصال به API انبار', 'todo', 'medium', 3, 12, null],
                ['تست روی دستگاه واقعی', 'todo', 'low', 8, 14, 'بازبینی'],
                ['مستندسازی API', 'done', 'medium', -6, -1, null],
                ['رفع باگ لاگین', 'doing', 'medium', -1, 2, 'فوری'],
            ],
            1 => [ // ری‌دیزاین
                ['ورکشاپ با تیم محتوا', 'done', 'low', -8, -6, null],
                ['طراحی هوم‌پیج', 'doing', 'high', -3, 3, 'طراحی'],
                ['پیاده‌سازی فرانت‌اند', 'todo', 'high', 2, 10, 'شامل فاز'],
                ['انتقال محتوا', 'todo', 'medium', 9, 13, null],
            ],
            2 => [ // کمپین
                ['بودجه‌بندی کمپین', 'done', 'high', -5, -3, null],
                ['عقد قرارداد با اینفلوئنسر', 'doing', 'medium', -1, 4, 'مشتری'],
                ['ساخت محتوای تبلیغاتی', 'todo', 'medium', 1, 6, 'طراحی'],
            ],
        ];

        $projects = [];

        foreach ($projectData as $i => $p) {
            $project = Project::create([
                'workspace_id' => $workspace->id,
                'name' => $p['name'],
                'description' => $p['description'],
                'color' => $p['color'],
                'deadline' => $p['deadline'],
                'created_by' => $owner->id,
            ]);

            foreach ($p['members'] as $m) {
                $project->members()->attach($m->id, ['role' => $m->id === $p['manager']->id ? 'manager' : 'member']);
            }

            // گروه گفتگوی خودکار پروژه
            $conversation = Conversation::create([
                'workspace_id' => $workspace->id,
                'type' => 'group',
                'name' => 'گروه '.$project->name,
                'project_id' => $project->id,
                'created_by' => $owner->id,
            ]);
            $conversation->participants()->sync(collect($p['members'])->pluck('id'));

            $projects[] = $project;
        }

        /* ----------------------------- وظایف ----------------------------- */

        foreach ($projects as $pi => $project) {
            foreach ($tasksSeed[$pi] as $ti => $t) {
                $task = $project->tasks()->create([
                    'workspace_id' => $workspace->id,
                    'title' => $t[0],
                    'status' => $t[1],
                    'priority' => $t[2],
                    'start_date' => $today->copy()->addDays($t[3]),
                    'due_date' => $today->copy()->addDays($t[4]),
                    'sort' => $ti,
                    'created_by' => $owner->id,
                    'completed_at' => $t[1] === 'done' ? $today->copy()->addDays($t[4])->addDays(0)->setHour(12) : null,
                                    ]);

                $task->assignees()->sync([collect($projectData[$pi]['members'])->random()->id]);

                if ($t[5]) {
                    $task->labels()->sync([$labels[$t[5]]->id]);
                }
            }
        }

        /* چک‌لیست و گزارش برای یک وظیفهٔ نمونه */
        $sampleTask = $projects[0]->tasks()->where('title', 'پیاده‌سازی سبد خرید')->first();
        $sampleTask->checklistItems()->createMany([
            ['text' => 'افزودن محصول به سبد', 'is_done' => true, 'sort' => 1],
            ['text' => 'محاسبهٔ تخفیف', 'is_done' => false, 'sort' => 2],
            ['text' => 'درگاه پرداخت', 'is_done' => false, 'sort' => 3],
        ]);
        $sampleTask->comments()->createMany([
            ['user_id' => $dev->id, 'body' => 'اسکلت سبد آماده شد؛ فردا تخفیف‌ها را اضافه می‌کنم.'],
            ['user_id' => $admin->id, 'body' => 'عالی. حتماً کیس خرید مهمان هم تست شود.'],
        ]);

        ActivityLog::record($owner, $sampleTask, 'created', 'وظیفه ساخته شد');
        ActivityLog::record($dev, $sampleTask, 'status_changed', 'وضعیت به «در حال انجام» تغییر کرد');

        /* ----------------------------- فازها و وابستگی گانت ----------------------------- */

        $phaseDesign = GanttPhase::create(['project_id' => $projects[0]->id, 'name' => 'فاز طراحی', 'sort' => 1]);
        $phaseBuild = GanttPhase::create(['project_id' => $projects[0]->id, 'name' => 'فاز پیاده‌سازی', 'sort' => 2]);

        $projects[0]->tasks()->where('title', 'طراحی UI صفحهٔ اصلی')->update(['phase_id' => $phaseDesign->id]);
        $cartTask = $projects[0]->tasks()->where('title', 'پیاده‌سازی سبد خرید')->first();
        $cartTask->update(['phase_id' => $phaseBuild->id]);
        $apiTask = $projects[0]->tasks()->where('title', 'اتصال به API انبار')->first();
        $apiTask->update(['phase_id' => $phaseBuild->id]);
        $apiTask->dependsOn()->sync([$cartTask->id]); // API به سبد وابسته است

        /* ----------------------------- چت ----------------------------- */

        $private = Conversation::privateBetween($owner, $admin);
        Message::create(['conversation_id' => $private->id, 'user_id' => $owner->id, 'body' => 'سارا، گزارش پیشرفت اپ رو فردا بفرست لطفاً']);
        Message::create(['conversation_id' => $private->id, 'user_id' => $admin->id, 'body' => 'چشم، تا ظهر می‌فرستم 👌']);

        $group = $projects[0]->groupChat()->firstOrFail();
        Message::create(['conversation_id' => $group->id, 'user_id' => $admin->id, 'body' => 'جلسهٔ مرور اسپرینت فردا ساعت ۱۰ در اتاق جلسات.']);
        Message::create(['conversation_id' => $group->id, 'user_id' => $dev->id, 'body' => 'حاضرم 👍']);

        $poll = Poll::create([
            'workspace_id' => $workspace->id,
            'user_id' => $admin->id,
            'question' => 'جلسهٔ هفتگی کدام روز بهتر است؟',
            'options' => ['دوشنبه ۱۰ صبح', 'سه‌شنبه ۱۰ صبح', 'چهارشنبه ۱۴ عصر'],
        ]);
        $pollMessage = Message::create(['conversation_id' => $group->id, 'user_id' => $admin->id, 'type' => 'poll', 'poll_id' => $poll->id]);
        $poll->votes()->create(['user_id' => $dev->id, 'option_index' => 0]);
        $poll->votes()->create(['user_id' => $designer->id, 'option_index' => 1]);

        /* ----------------------------- CRM ----------------------------- */

        $gShops = CustomerGroup::create(['workspace_id' => $workspace->id, 'name' => 'فروشگاه‌ها', 'color' => '#0891b2']);
        $gFactories = CustomerGroup::create(['workspace_id' => $workspace->id, 'name' => 'کارخانه‌ها', 'color' => '#d97706']);

        $c1 = Customer::create([
            'workspace_id' => $workspace->id, 'group_id' => $gShops->id,
            'name' => 'فروشگاه امیر', 'company' => 'زنجیرهٔ امیر', 'phone' => '02188990011',
            'email' => 'info@amirshop.ir', 'owner_user_id' => $sales->id, 'created_by' => $sales->id,
            'notes' => 'مشتری قدیمی؛ پرداخت‌ها معمولاً با تأخیر یک هفته.',
        ]);
        $c2 = Customer::create([
            'workspace_id' => $workspace->id, 'group_id' => $gFactories->id,
            'name' => 'کارخانهٔ پارس‌فن', 'company' => 'پارس‌فن', 'phone' => '03133445566',
            'email' => 'contact@parsfan.ir', 'owner_user_id' => $sales->id, 'created_by' => $owner->id,
        ]);

        FinancialDocument::create([
            'workspace_id' => $workspace->id, 'customer_id' => $c1->id,
            'type' => 'invoice', 'amount' => 85000000, 'status' => 'unsettled',
            'document_date' => $today->copy()->subDays(12), 'description' => 'فاکتور نرم‌افزار انبار — دورهٔ مهر',
            'created_by' => $sales->id,
        ]);
        FinancialDocument::create([
            'workspace_id' => $workspace->id, 'customer_id' => $c1->id,
            'type' => 'payment', 'amount' => 40000000, 'status' => 'settled',
            'document_date' => $today->copy()->subDays(5), 'description' => 'قسط اول',
            'created_by' => $sales->id,
        ]);
        FinancialDocument::create([
            'workspace_id' => $workspace->id, 'customer_id' => $c2->id,
            'type' => 'invoice', 'amount' => 120000000, 'status' => 'unsettled',
            'document_date' => $today->copy()->subDays(3), 'description' => 'پیش‌فاکتور سامانهٔ مانیتورینگ',
            'created_by' => $owner->id,
        ]);

        SalesOpportunity::create([
            'workspace_id' => $workspace->id, 'customer_id' => $c2->id,
            'title' => 'قرارداد سالانهٔ پشتیبانی', 'amount' => 260000000, 'stage' => 'negotiating',
            'expected_close_date' => $today->copy()->addDays(18), 'created_by' => $sales->id,
        ]);
        SalesOpportunity::create([
            'workspace_id' => $workspace->id, 'customer_id' => $c1->id,
            'title' => 'توسعهٔ شعبهٔ دوم', 'amount' => 95000000, 'stage' => 'new',
            'expected_close_date' => $today->copy()->addDays(30), 'created_by' => $sales->id,
        ]);
        SalesOpportunity::create([
            'workspace_id' => $workspace->id, 'customer_id' => $c1->id,
            'title' => 'سفارش تبلیغاتی فصل پاییز', 'amount' => 30000000, 'stage' => 'won',
            'created_by' => $sales->id,
        ]);

        /* ----------------------------- صورتجلسه‌ها ----------------------------- */

        $m1 = Meeting::create([
            'workspace_id' => $workspace->id, 'project_id' => $projects[0]->id,
            'title' => 'جلسهٔ مرور اسپرینت ۳',
            'meeting_date' => $today->copy()->subDays(4),
            'agenda' => 'مرور کارهای اسپرینت و مشکلات فنی',
            'decisions' => "۱. اولویت با رفع باگ لاگین است.\n۲. تست دستگاه‌های واقعی بعد از تکمیل سبد انجام شود.",
            'status' => 'held', 'created_by' => $admin->id,
        ]);
        $m1->attendees()->sync([$admin->id, $dev->id, $designer->id]);
        $m1->attendees()->updateExistingPivot($admin->id, ['signed_at' => $today->copy()->subDays(4)->addDay()]);

        $m2 = Meeting::create([
            'workspace_id' => $workspace->id, 'project_id' => $projects[2]->id,
            'title' => 'جلسهٔ بودجه‌بندی کمپین پاییز',
            'meeting_date' => $today->copy()->addDays(2),
            'agenda' => 'تصویب نهایی بودجهٔ تبلیغات',
            'status' => 'planned', 'created_by' => $sales->id,
        ]);
        $m2->attendees()->sync([$sales->id, $owner->id]);

        /* ----------------------------- یادداشت‌ها ----------------------------- */

        Note::create([
            'workspace_id' => $workspace->id, 'user_id' => $owner->id,
            'title' => 'چک‌لیست هفتگی من',
            'body' => "— گزارش هیئت‌مدیره (جمعه‌ها)\n— مرور هزینه‌ها (شنبه‌ها)\n— تماس با پارس‌فن (سه‌شنبه‌ها)",
        ]);
        Note::create([
            'workspace_id' => $workspace->id, 'user_id' => $dev->id,
            'title' => null,
            'body' => 'یادم باشد کلید API انبار را بگیرم؛ در تلگرام پیام دادم و پاسخ نگرفتم.',
        ]);
    }
}
