@csrf

@if(isset($teacher) && $teacher->exists)
    @method('PUT')
@endif

<div class="bg-white shadow-sm rounded-lg p-6">
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $teacher->name ?? '') }}" required 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500 @enderror">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $teacher->email ?? '') }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('email') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500 @enderror">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone', $teacher->phone ?? '') }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('phone') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500 @enderror">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="is_active" name="is_active" class="mt-1 block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                    <option value="1" {{ (old('is_active', $teacher->is_active ?? true) ? 'selected' : '') }}>Active</option>
                    <option value="0" {{ (!old('is_active', $teacher->is_active ?? true) ? 'selected' : '') }}>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Subjects -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Assigned Subjects</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach($subjects as $subject)
                    <div class="relative flex items-start">
                        <div class="flex h-5 items-center">
                            <input id="subject-{{ $subject->id }}" name="subjects[]" type="checkbox" value="{{ $subject->id }}"
                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                   @if(isset($teacher->teachingSubjects))
                                       {{ in_array($subject->id, old('subjects', $teacher->teachingSubjects->pluck('id')->toArray())) ? 'checked' : '' }}
                                   @else
                                       {{ in_array($subject->id, old('subjects', [])) ? 'checked' : '' }}
                                   @endif>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="subject-{{ $subject->id }}" class="font-medium text-gray-700">{{ $subject->name }}</label>
                            <p class="text-gray-500 text-xs">{{ $subject->code }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('subjects')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Fields (always show for create, show for edit only when changing password) -->
        <div class="border-t border-gray-200 pt-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        {{ !isset($teacher) || request()->has('change_password') ? 'New ' : '' }}Password {{ !isset($teacher) ? '*' : '' }}
                        @if(isset($teacher) && !request()->has('change_password'))
                            <span class="text-xs text-gray-500">(leave blank to keep current password)</span>
                        @endif
                    </label>
                    <input type="password" name="password" id="password" {{ !isset($teacher) ? 'required' : '' }}
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('password') border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500 @enderror">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                        Confirm {{ !isset($teacher) || request()->has('change_password') ? 'New ' : '' }}Password {{ !isset($teacher) ? '*' : '' }}
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" {{ !isset($teacher) ? 'required' : '' }}
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>
        </div>
        
        @if(isset($teacher) && $teacher->exists && !request()->has('change_password'))
            <div class="text-right">
                <a href="{{ route('admin.teachers.edit', ['teacher' => $teacher->id, 'change_password' => true]) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                    Change Password
                </a>
            </div>
        @endif

        <!-- Form Actions -->
        <div class="flex justify-end pt-6 border-t border-gray-200">
            <a href="{{ route('admin.teachers.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Cancel
            </a>
            <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ isset($teacher) ? 'Update' : 'Create' }} Teacher
            </button>
        </div>
    </div>
</div>
