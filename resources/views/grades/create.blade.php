<x-layouts::app :title="__('Add Grade')">
    <div class="flex items-center gap-3 mb-6">
            <flux:button href="{{ route('students.show', $student) }}" variant="ghost" icon="arrow-left" wire:navigate />
            <flux:heading size="xl">Add Grade for {{ $student->full_name }}</flux:heading>
        </div>

        <div class="max-w-lg">
            <form method="POST" action="{{ route('students.grades.store', $student) }}" class="space-y-4">
                @csrf

                <flux:field>
                    <flux:label badge="Required">Subject</flux:label>
                    <flux:input name="subject" value="{{ old('subject') }}" />
                    <flux:error name="subject" />
                </flux:field>

                <flux:field>
                    <flux:label badge="Required">Score</flux:label>
                    <flux:input type="number" name="score" value="{{ old('score') }}" min="0" max="100" step="0.01" />
                    <flux:error name="score" />
                </flux:field>

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label badge="Required">Semester</flux:label>
                        <flux:select name="semester">
                            <flux:select.option value="">Select Semester</flux:select.option>
                            <flux:select.option value="1st" :selected="old('semester') === '1st'">1st</flux:select.option>
                            <flux:select.option value="2nd" :selected="old('semester') === '2nd'">2nd</flux:select.option>
                        </flux:select>
                        <flux:error name="semester" />
                    </flux:field>

                    <flux:field>
                        <flux:label badge="Required">Year</flux:label>
                        <flux:input type="number" name="year" value="{{ old('year', date('Y')) }}" min="2000" max="2100" />
                        <flux:error name="year" />
                    </flux:field>
                </div>

                <div class="flex gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Save Grade</flux:button>
                    <flux:button href="{{ route('students.show', $student) }}" wire:navigate>Cancel</flux:button>
                </div>
            </form>
        </div>
</x-layouts::app>
