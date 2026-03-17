<x-layouts::app :title="$student->full_name">
    <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('students.index') }}" variant="ghost" icon="arrow-left" wire:navigate />
                <flux:heading size="xl">{{ $student->full_name }}</flux:heading>
                <flux:badge
                    variant="{{ match($student->status) { 'active' => 'success', 'graduated' => 'primary', default => 'secondary' } }}"
                >
                    {{ ucfirst($student->status) }}
                </flux:badge>
            </div>
            <div class="flex gap-2">
                <flux:button href="{{ route('students.edit', $student) }}" variant="filled" wire:navigate>Edit</flux:button>
                <form method="POST" action="{{ route('students.destroy', $student) }}">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger" onclick="return confirm('Delete this student?')">Delete</flux:button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <flux:callout variant="success" icon="check-circle" class="mb-4">
                {{ session('success') }}
            </flux:callout>
        @endif

        <div class="grid grid-cols-3 gap-6">
            {{-- Student Info --}}
            <div class="col-span-2 space-y-6">
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                    <flux:heading size="lg" class="mb-4">Personal Information</flux:heading>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <flux:text class="text-neutral-500 dark:text-neutral-400">Email</flux:text>
                            <flux:text class="font-medium">{{ $student->email }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-neutral-500 dark:text-neutral-400">Phone</flux:text>
                            <flux:text class="font-medium">{{ $student->phone ?? '—' }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-neutral-500 dark:text-neutral-400">Date of Birth</flux:text>
                            <flux:text class="font-medium">{{ $student->date_of_birth->format('M j, Y') }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-neutral-500 dark:text-neutral-400">Gender</flux:text>
                            <flux:text class="font-medium">{{ ucfirst($student->gender) }}</flux:text>
                        </div>
                        <div class="col-span-2">
                            <flux:text class="text-neutral-500 dark:text-neutral-400">Address</flux:text>
                            <flux:text class="font-medium">{{ $student->address ?? '—' }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-neutral-500 dark:text-neutral-400">Class</flux:text>
                            <flux:text class="font-medium">{{ $student->studentClass->full_name ?? '—' }}</flux:text>
                        </div>
                    </dl>
                </div>

                {{-- Grades --}}
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <flux:heading size="lg">Grades</flux:heading>
                        <flux:button href="{{ route('students.grades.create', $student) }}" size="sm" variant="primary" icon="plus" wire:navigate>
                            Add Grade
                        </flux:button>
                    </div>

                    @if ($student->grades->isEmpty())
                        <flux:text class="text-neutral-500 dark:text-neutral-400">No grades recorded yet.</flux:text>
                    @else
                        <table class="w-full text-sm">
                            <thead class="text-left">
                                <tr class="border-b border-neutral-200 dark:border-neutral-700">
                                    <th class="pb-2 font-medium text-neutral-600 dark:text-neutral-300">Subject</th>
                                    <th class="pb-2 font-medium text-neutral-600 dark:text-neutral-300">Score</th>
                                    <th class="pb-2 font-medium text-neutral-600 dark:text-neutral-300">Grade</th>
                                    <th class="pb-2 font-medium text-neutral-600 dark:text-neutral-300">Semester</th>
                                    <th class="pb-2 font-medium text-neutral-600 dark:text-neutral-300">Year</th>
                                    <th class="pb-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                @foreach ($student->grades as $grade)
                                    <tr>
                                        <td class="py-2">{{ $grade->subject }}</td>
                                        <td class="py-2">{{ $grade->score }}</td>
                                        <td class="py-2">
                                            <flux:badge size="sm">{{ $grade->letter_grade }}</flux:badge>
                                        </td>
                                        <td class="py-2">{{ $grade->semester }}</td>
                                        <td class="py-2">{{ $grade->year }}</td>
                                        <td class="py-2">
                                            <div class="flex gap-2">
                                                <flux:button href="{{ route('grades.edit', $grade) }}" size="sm" wire:navigate>Edit</flux:button>
                                                <form method="POST" action="{{ route('grades.destroy', $grade) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <flux:button type="submit" size="sm" variant="danger" onclick="return confirm('Delete this grade?')">Delete</flux:button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            {{-- Photo sidebar --}}
            <div>
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 text-center">
                    @if ($student->photo)
                        <img
                            src="{{ Storage::url($student->photo) }}"
                            alt="{{ $student->full_name }}"
                            class="w-32 h-32 rounded-full object-cover mx-auto mb-3"
                        >
                    @else
                        <flux:avatar name="{{ $student->full_name }}" size="xl" class="mx-auto mb-3" />
                    @endif
                    <flux:heading>{{ $student->full_name }}</flux:heading>
                    <flux:text class="text-neutral-500 dark:text-neutral-400 text-sm mt-1">
                        {{ $student->studentClass->full_name ?? 'No class assigned' }}
                    </flux:text>
                </div>
            </div>
        </div>
</x-layouts::app>
