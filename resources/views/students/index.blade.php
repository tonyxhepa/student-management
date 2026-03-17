<x-layouts::app :title="__('Students')">
    <div class="flex items-center justify-between mb-6">
            <flux:heading size="xl">Students</flux:heading>
            <flux:button href="{{ route('students.create') }}" variant="primary" icon="plus" wire:navigate>
                Add Student
            </flux:button>
        </div>

        @if (session('success'))
            <flux:callout variant="success" icon="check-circle" class="mb-4">
                {{ session('success') }}
            </flux:callout>
        @endif

        {{-- Filters --}}
        <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap gap-3 mb-6">
            <flux:input
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by name or email..."
                icon="magnifying-glass"
                class="w-64"
            />

            <flux:select name="status" placeholder="All Statuses" class="w-40">
                <flux:select.option value="">All Statuses</flux:select.option>
                <flux:select.option value="active" :selected="request('status') === 'active'">Active</flux:select.option>
                <flux:select.option value="inactive" :selected="request('status') === 'inactive'">Inactive</flux:select.option>
                <flux:select.option value="graduated" :selected="request('status') === 'graduated'">Graduated</flux:select.option>
            </flux:select>

            <flux:select name="class_id" placeholder="All Classes" class="w-48">
                <flux:select.option value="">All Classes</flux:select.option>
                @foreach ($classes as $class)
                    <flux:select.option value="{{ $class->id }}" :selected="request('class_id') == $class->id">
                        {{ $class->full_name }}
                    </flux:select.option>
                @endforeach
            </flux:select>

            <flux:button type="submit" variant="filled">Filter</flux:button>

            @if (request()->hasAny(['search', 'status', 'class_id']))
                <flux:button href="{{ route('students.index') }}" wire:navigate>Reset</flux:button>
            @endif
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <table class="w-full text-sm">
                <thead class="bg-neutral-50 dark:bg-neutral-800 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Photo</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Name</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Email</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Class</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Status</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse ($students as $student)
                        <tr class="bg-white dark:bg-neutral-900 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                            <td class="px-4 py-3">
                                @if ($student->photo)
                                    <img
                                        src="{{ Storage::url($student->photo) }}"
                                        alt="{{ $student->full_name }}"
                                        class="w-9 h-9 rounded-full object-cover"
                                    >
                                @else
                                    <flux:avatar name="{{ $student->full_name }}" size="sm" />
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">
                                {{ $student->full_name }}
                            </td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">
                                {{ $student->email }}
                            </td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">
                                {{ $student->studentClass->full_name ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge
                                    variant="{{ match($student->status) { 'active' => 'success', 'graduated' => 'primary', default => 'secondary' } }}"
                                    size="sm"
                                >
                                    {{ ucfirst($student->status) }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button href="{{ route('students.show', $student) }}" size="sm" wire:navigate>View</flux:button>
                                    <flux:button href="{{ route('students.edit', $student) }}" size="sm" variant="filled" wire:navigate>Edit</flux:button>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button
                                            type="submit"
                                            size="sm"
                                            variant="danger"
                                            onclick="return confirm('Delete {{ $student->full_name }}?')"
                                        >
                                            Delete
                                        </flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-neutral-500 dark:text-neutral-400">
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>
</x-layouts::app>
