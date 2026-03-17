<x-layouts::app :title="__('Add Student')">
    <div class="flex items-center gap-3 mb-6">
            <flux:button href="{{ route('students.index') }}" variant="ghost" icon="arrow-left" wire:navigate />
            <flux:heading size="xl">Add Student</flux:heading>
        </div>

        <div class="max-w-2xl">
            <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label badge="Required">First Name</flux:label>
                        <flux:input name="first_name" value="{{ old('first_name') }}" />
                        <flux:error name="first_name" />
                    </flux:field>

                    <flux:field>
                        <flux:label badge="Required">Last Name</flux:label>
                        <flux:input name="last_name" value="{{ old('last_name') }}" />
                        <flux:error name="last_name" />
                    </flux:field>
                </div>

                <flux:field>
                    <flux:label badge="Required">Email</flux:label>
                    <flux:input type="email" name="email" value="{{ old('email') }}" />
                    <flux:error name="email" />
                </flux:field>

                <flux:field>
                    <flux:label>Phone</flux:label>
                    <flux:input name="phone" value="{{ old('phone') }}" />
                    <flux:error name="phone" />
                </flux:field>

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label badge="Required">Date of Birth</flux:label>
                        <flux:input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" />
                        <flux:error name="date_of_birth" />
                    </flux:field>

                    <flux:field>
                        <flux:label badge="Required">Gender</flux:label>
                        <flux:select name="gender">
                            <flux:select.option value="">Select Gender</flux:select.option>
                            <flux:select.option value="male" :selected="old('gender') === 'male'">Male</flux:select.option>
                            <flux:select.option value="female" :selected="old('gender') === 'female'">Female</flux:select.option>
                            <flux:select.option value="other" :selected="old('gender') === 'other'">Other</flux:select.option>
                        </flux:select>
                        <flux:error name="gender" />
                    </flux:field>
                </div>

                <flux:field>
                    <flux:label badge="Required">Class</flux:label>
                    <flux:select name="class_id">
                        <flux:select.option value="">Select Class</flux:select.option>
                        @foreach ($classes as $class)
                            <flux:select.option value="{{ $class->id }}" :selected="old('class_id') == $class->id">
                                {{ $class->full_name }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:error name="class_id" />
                </flux:field>

                <flux:field>
                    <flux:label>Address</flux:label>
                    <flux:textarea name="address" rows="2">{{ old('address') }}</flux:textarea>
                    <flux:error name="address" />
                </flux:field>

                <flux:field>
                    <flux:label>Profile Photo</flux:label>
                    <flux:input type="file" name="photo" accept="image/jpg,image/jpeg,image/png" />
                    <flux:error name="photo" />
                </flux:field>

                <flux:field>
                    <flux:label badge="Required">Status</flux:label>
                    <flux:select name="status">
                        <flux:select.option value="active" :selected="old('status', 'active') === 'active'">Active</flux:select.option>
                        <flux:select.option value="inactive" :selected="old('status') === 'inactive'">Inactive</flux:select.option>
                        <flux:select.option value="graduated" :selected="old('status') === 'graduated'">Graduated</flux:select.option>
                    </flux:select>
                    <flux:error name="status" />
                </flux:field>

                <div class="flex gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Save Student</flux:button>
                    <flux:button href="{{ route('students.index') }}" wire:navigate>Cancel</flux:button>
                </div>
            </form>
        </div>
</x-layouts::app>
