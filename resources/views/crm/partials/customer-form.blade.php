{{-- فرم مشترک ساخت/ویرایش مشتری --}}
@php $editCustomer = $editCustomer ?? null; @endphp

<div class="field">
    <label class="label">نام مشتری</label>
    <input type="text" name="name" class="input" value="{{ $editCustomer->name ?? old('name') }}" required maxlength="120">
</div>

<div class="field-row">
    <div class="field">
        <label class="label">شرکت</label>
        <input type="text" name="company" class="input" value="{{ $editCustomer->company ?? old('company') }}" maxlength="120">
    </div>
    <div class="field">
        <label class="label">تلفن</label>
        <input type="tel" name="phone" class="input ltr-input" value="{{ $editCustomer->phone ?? old('phone') }}" maxlength="30" dir="ltr">
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">ایمیل</label>
        <input type="email" name="email" class="input ltr-input" value="{{ $editCustomer->email ?? old('email') }}" maxlength="190" dir="ltr">
    </div>
    <div class="field">
        <label class="label">گروه</label>
        <select name="group_id" class="select">
            <option value="">—</option>
            @foreach ($groups as $group)
                <option value="{{ $group->id }}" @selected(($editCustomer->group_id ?? null) === $group->id)>{{ $group->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="field">
    <label class="label">مسئول پرونده</label>
    <select name="owner_user_id" class="select">
        @foreach ($members as $member)
            <option value="{{ $member->id }}" @selected(($editCustomer->owner_user_id ?? auth()->id()) === $member->id)>{{ $member->name }}</option>
        @endforeach
    </select>
</div>

<div class="field">
    <label class="label">آدرس</label>
    <input type="text" name="address" class="input" value="{{ $editCustomer->address ?? old('address') }}" maxlength="1000">
</div>

<div class="field">
    <label class="label">یادداشت‌ها</label>
    <textarea name="notes" class="textarea" rows="3" maxlength="3000">{{ $editCustomer->notes ?? old('notes') }}</textarea>
</div>
