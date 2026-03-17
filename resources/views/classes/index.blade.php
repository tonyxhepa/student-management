<x-layouts::app :title="__('Classes')">
    <div class="flex items-center justify-between mb-6">
            <flux:heading size="xl">Classes</flux:heading>
            <flux:button href="{{ route('classes.create') }}" variant="primary" icon="plus" wire:navigate>
                Add Class
            </flux:button>
        </div>

        @if (session('success'))
            <flux:callout variant="success" icon="check-circle" class="mb-4">
                {{ session('success') }}
            </flux:callout>
        @endif

        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <table class="w-full text-sm">
                <thead class="bg-neutral-50 dark:bg-neutral-800 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Name</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Section</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Academic Year</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Capacity</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Students</th>
                        <th class="px-4 py-3 font-medium text-neutral-600 dark:text-neutral-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse ($classes as $class)
                        <tr class="bg-white dark:bg-neutral-900 hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                            <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">{{ $class->name }}</td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">{{ $class->section ?? '—' }}</td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">{{ $class->academic_year }}</td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">{{ $class->capacity }}</td>
                            <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">{{ $class->students_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <flux:button href="{{ route('classes.show', $class) }}" size="sm" wire:navigate>View</flux:button>
                                    <flux:button href="{{ route('classes.edit', $class) }}" size="sm" variant="filled" wire:navigate>Edit</flux:button>
                                    <form method="POST" action="{{ route('classes.destroy', $class) }}">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button type="submit" size="sm" variant="danger" onclick="return confirm('Delete this class?')">Delete</flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-neutral-500 dark:text-neutral-400">
                                No classes found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $classes->links() }}
        </div>
</x-layouts::app>
