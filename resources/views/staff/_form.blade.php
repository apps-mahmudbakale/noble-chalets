@php
    $departmentOptions = array_combine(\App\Models\Staff::DEPARTMENTS, \App\Models\Staff::DEPARTMENTS);
    $statusOptions = [
        'active' => 'Active',
        'on_task' => 'On Task',
        'off_shift' => 'Off Shift',
    ];
    $ratingOptions = array_combine(range(1, 5), array_map(fn (int $rating) => str_repeat('★', $rating).' ('.$rating.')', range(1, 5)));
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <x-field name="name" label="Full Name" :value="$member->name ?? null" required />

    <x-field name="role" label="Job Title" :value="$member->role ?? null" required />

    <x-select-field name="department" label="Department" :options="$departmentOptions" :value="$member->department ?? 'Housekeeping'" required />

    <x-select-field name="status" label="Duty Status" :options="$statusOptions" :value="$member->status ?? 'active'" required />

    <x-field name="email" label="Email" type="email" :value="$member->email ?? null" />

    <x-field name="phone" label="Phone" :value="$member->phone ?? null" />

    <x-field name="shift" label="Shift" :value="$member->shift ?? null" help="e.g. 08:00 – 18:00" />

    <x-field name="location" label="Assigned Location" :value="$member->location ?? null" />

    <x-select-field name="rating" label="Performance Rating" :options="$ratingOptions" :value="$member->rating ?? 5" required />
</div>
