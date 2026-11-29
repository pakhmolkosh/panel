<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\FinancialDocument;
use App\Models\SalesOpportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ماژول پرونده مشتریان (CRM):
 * پروندهٔ کامل مشتری + اسناد مالی + فرصت‌های فروش + وظایف مرتبط.
 */
class CustomerController extends Controller
{
    /** فهرست مشتریان با جستجو و گروه */
    public function index(Request $request)
    {
        $user = Auth::user();
        $workspace = $user->workspace;

        $customers = Customer::query()
            ->where('workspace_id', $workspace->id)
            ->with(['group', 'owner:id,name,avatar_color'])
            ->withCount(['documents as unpaid_count' => fn ($q) => $q->where('status', 'unsettled')])
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q2) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q2->where('name', 'like', $term)
                    ->orWhere('company', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            }))
            ->when($request->filled('group'), fn ($q) => $q->where('group_id', $request->integer('group')))
            ->orderBy('name')
            ->get();

        $groups = CustomerGroup::where('workspace_id', $workspace->id)->orderBy('name')->get();

        $members = $workspace->users()->where('is_active', true)->orderBy('name')->get();

        return view('crm.index', [
            'customers' => $customers,
            'groups' => $groups,
            'members' => $members,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Customer::class);

        $data = $this->validated($request);

        $customer = Customer::create([
            'workspace_id' => Auth::user()->workspace_id,
            'group_id' => $data['group_id'] ?? null,
            'name' => $data['name'],
            'company' => $data['company'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
            'owner_user_id' => $data['owner_user_id'] ?? Auth::id(),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('crm.show', $customer)->with('success', 'پرونده مشتری ثبت شد.');
    }

    /** جزئیات پرونده: اطلاعات + اسناد مالی + فرصت‌ها + وظایف مرتبط */
    public function show(Customer $customer)
    {
        $this->authorize('view', $customer);

        $unpaidTotal = $customer->unpaidAmount();
        $opportunities = $customer->opportunities;
        $wonAmount = (int) $opportunities->where('stage', 'won')->sum('amount');

        return view('crm.show', [
            'customer' => $customer->load(['group', 'owner:id,name,avatar_color', 'documents', 'opportunities']),
            'unpaidTotal' => $unpaidTotal,
            'wonAmount' => $wonAmount,
            'relatedTasks' => $customer->tasks()->with('assignees:id,name,avatar_color')->orderByDesc('created_at')->limit(10)->get(),
            'groups' => CustomerGroup::where('workspace_id', $customer->workspace_id)->orderBy('name')->get(),
            'members' => Auth::user()->workspace->users()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorize('update', $customer);

        $data = $this->validated($request);

        $customer->update([
            'group_id' => $data['group_id'] ?? null,
            'name' => $data['name'],
            'company' => $data['company'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
            'owner_user_id' => $data['owner_user_id'] ?? $customer->owner_user_id,
        ]);

        return redirect()->route('crm.show', $customer)->with('success', 'پرونده به‌روز شد.');
    }

    public function destroy(Customer $customer)
    {
        $this->authorize('delete', $customer);
        $customer->delete();

        return redirect()->route('crm.index')->with('success', 'پرونده حذف شد.');
    }

    /** افزودن گروه پرونده‌ها */
    public function storeGroup(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ], ['name.required' => 'نام گروه را وارد کنید.']);

        CustomerGroup::firstOrCreate([
            'workspace_id' => Auth::user()->workspace_id,
            'name' => $data['name'],
        ]);

        return redirect()->route('crm.index')->with('success', 'گروه ثبت شد.');
    }

    /** ثبت سند مالی */
    public function storeDocument(Request $request, Customer $customer)
    {
        $this->authorize('create', [FinancialDocument::class, $customer]);

        $data = $request->validate([
            'type' => ['required', 'in:invoice,payment,receipt,other'],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'status' => ['required', 'in:settled,unsettled'],
            'document_date_j' => ['nullable', 'string', 'max:12'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'amount.required' => 'مبلغ را وارد کنید.',
            'amount.min' => 'مبلغ باید بیشتر از صفر باشد.',
        ]);

        $customer->documents()->create([
            'workspace_id' => $customer->workspace_id,
            'type' => $data['type'],
            'amount' => $data['amount'],
            'status' => $data['status'],
            'document_date' => jalali_input($data['document_date_j'] ?? null),
            'description' => $data['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('crm.show', $customer)->with('success', 'سند مالی ثبت شد.');
    }

    /** تسویه/معوق کردن سند — فقط مدیر/مالک */
    public function toggleDocument(FinancialDocument $document)
    {
        $this->authorize('update', $document);

        $document->update(['status' => $document->status === 'settled' ? 'unsettled' : 'settled']);

        return redirect()->route('crm.show', $document->customer)->with('success', 'وضعیت سند تغییر کرد.');
    }

    /** ثبت فرصت فروش */
    public function storeOpportunity(Request $request, Customer $customer)
    {
        $this->authorize('create', [SalesOpportunity::class, $customer]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'stage' => ['required', 'in:new,contacted,negotiating,won,lost'],
            'expected_close_date_j' => ['nullable', 'string', 'max:12'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'title.required' => 'عنوان فرصت را وارد کنید.',
        ]);

        $customer->opportunities()->create([
            'workspace_id' => $customer->workspace_id,
            'title' => $data['title'],
            'amount' => $data['amount'] ?? null,
            'stage' => $data['stage'],
            'expected_close_date' => jalali_input($data['expected_close_date_j'] ?? null),
            'description' => $data['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('crm.show', $customer)->with('success', 'فرصت فروش ثبت شد.');
    }

    /** تغییر مرحلهٔ فرصت (برد/باخت/مذاکره) */
    public function updateOpportunity(Request $request, SalesOpportunity $opportunity)
    {
        $this->authorize('update', $opportunity);

        $data = $request->validate([
            'stage' => ['required', 'in:new,contacted,negotiating,won,lost'],
        ]);

        $opportunity->update(['stage' => $data['stage']]);

        return redirect()->route('crm.show', $opportunity->customer)->with('success', 'مرحلهٔ فرصت تغییر کرد.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'group_id' => ['nullable', 'integer'],
            'owner_user_id' => ['nullable', 'integer'],
        ], [
            'name.required' => 'نام مشتری را وارد کنید.',
            'email.email' => 'ایمیل معتبر نیست.',
        ]);
    }
}
