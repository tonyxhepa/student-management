<x-layouts::app :title="__('Edit Grade')">
    <div class="flex items-center gap-3 mb-6">
            <flux:button href="{{ route('students.show', $grade->student_id) }}" variant="ghost" icon="arrow-left" wire:navigate />
            <flux:heading size="xl">Edit Grade</flux:heading>
        </div>

        <div class="max-w-lg">
            <form method="POST" action="{{ route('grades.update', $grade) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <flux:field>
                    <flux:label badge="Required">Subject</flux:label>
                    <flux:input name="subject" value="{{ old('subject', $grade->subject) }}" />
                    <flux:error name="subject" />
                </flux:field>

                <flux:field>
                    <flux:label badge="Required">Score</flux:label>
                    <flux:input type="number" name="score" value="{{ old('score', $grade->score) }}" min="0" max="100" step="0.01" />
                    <flux:error name="score" />
                </flux:field>

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label badge="Required">Semester</flux:label>
                        <flux:select name="semester">
                            <flux:select.option value="">Select Semester</flux:select.option>
                            <flux:select.option value="1st" :selected="old('semester', $grade->semester) === '1st'">1st</flux:select.option>
                            <flux:select.option value="2nd" :selected="old('semester', $grade->semester) === '2nd'">2nd</flux:select.option>
                        </flux:select>
                        <flux:error name="semester" />
                    </flux:field>

                    <flux:field>
                        <flux:label badge="Required">Year</flux:label>
                        <flux:input type="number" name="year" value="{{ old('year', $grade->year) }}" min="2000" max="2100" />
                        <flux:error name="year" />
                    </flux:field>
                </div>

                <div class="flex gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Update Grade</flux:button>
                    <flux:button href="{{ route('students.show', $grade->student_id) }}" wire:navigate>Cancel</flux:button>
                </div>
            </form>
        </div>
</x-layouts::app>
