<x-layouts::app :title="__('Edit Class')">
    <div class="flex items-center gap-3 mb-6">
            <flux:button href="{{ route('classes.show', $class) }}" variant="ghost" icon="arrow-left" wire:navigate />
            <flux:heading size="xl">Edit {{ $class->full_name }}</flux:heading>
        </div>

        <div class="max-w-lg">
            <form method="POST" action="{{ route('classes.update', $class) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <flux:field>
                    <flux:label badge="Required">Name</flux:label>
                    <flux:input name="name" value="{{ old('name', $class->name) }}" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>Section</flux:label>
                    <flux:input name="section" value="{{ old('section', $class->section) }}" />
                    <flux:error name="section" />
                </flux:field>

                <flux:field>
                    <flux:label badge="Required">Academic Year</flux:label>
                    <flux:input type="number" name="academic_year" value="{{ old('academic_year', $class->academic_year) }}" min="2000" max="2100" />
                    <flux:error name="academic_year" />
                </flux:field>

                <flux:field>
                    <flux:label badge="Required">Capacity</flux:label>
                    <flux:input type="number" name="capacity" value="{{ old('capacity', $class->capacity) }}" min="1" max="200" />
                    <flux:error name="capacity" />
                </flux:field>

                <div class="flex gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Update Class</flux:button>
                    <flux:button href="{{ route('classes.show', $class) }}" wire:navigate>Cancel</flux:button>
                </div>
            </form>
        </div>
</x-layouts::app>
