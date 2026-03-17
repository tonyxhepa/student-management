<x-layouts::app :title="$class->full_name">
    <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('classes.index') }}" variant="ghost" icon="arrow-left" wire:navigate />
                <flux:heading size="xl">{{ $class->full_name }}</flux:heading>
            </div>
            <div class="flex gap-2">
                <flux:button href="{{ route('classes.edit', $class) }}" variant="filled" wire:navigate>Edit</flux:button>
                <form method="POST" action="{{ route('classes.destroy', $class) }}">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger" onclick="return confirm('Delete this class?')">Delete</flux:button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <flux:callout variant="success" icon="check-circle" class="mb-4">
                {{ session('success') }}
            </flux:callout>
        @endif

        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <flux:text class="text-neutral-500 dark:text-neutral-400 text-sm">Academic Year</flux:text>
                <flux:heading>{{ $class->academic_year }}</flux:heading>
            </div>
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <flux:text class="text-neutral-500 dark:text-neutral-400 text-sm">Capacity</flux:text>
                <flux:heading>{{ $class->capacity }}</flux:heading>
            </div>
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <flux:text class="text-neutral-500 dark:text-neutral-400 text-sm">Enrolled Students</flux:text>
                <flux:heading>{{ $class->students->count() }}</flux:heading>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="flex items-center justify-between p-4 border-b border-neutral-200 dark:border-neutral-700">
                <flux:heading>Students</flux:heading>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-neutral-50 dark:bg-neutral-800 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Name</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Email</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Status</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse ($class->students as $student)
                        <tr class="bg-white dark:bg-neutral-900">
                            <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">{{ $student->full_name }}</td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">{{ $student->email }}</td>
                            <td class="px-4 py-3">
                                <flux:badge
                                    variant="{{ match($student->status) { 'active' => 'success', 'graduated' => 'primary', default => 'secondary' } }}"
                                    size="sm"
                                >
                                    {{ ucfirst($student->status) }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <flux:button href="{{ route('students.show', $student) }}" size="sm" wire:navigate>View</flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-neutral-500 dark:text-neutral-400">
                                No students in this class.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
</x-layouts::app>
