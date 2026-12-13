@csrf
<div>
    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Course name</label>
    <input type="text" id="name" name="name"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('name') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
        value="{{ old('name', $course->name ?? '') }}">
    @error('name') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700">Description</label>
    <textarea id="description" name="description" rows="3"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('description') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
    <div>
        <label for="duration" class="mb-1.5 block text-sm font-medium text-gray-700">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1"
            class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('duration') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
            value="{{ old('duration', $course->duration ?? '') }}">
        @error('duration') 
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="fee" class="mb-1.5 block text-sm font-medium text-gray-700">Fee</label>
        <input type="number" step="0.01" min="0" id="fee" name="fee"
            class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('fee') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
            value="{{ old('fee', $course->fee ?? '') }}">
        @error('fee') 
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty" class="mb-1.5 block text-sm font-medium text-gray-700">Difficulty</label>
        <select id="difficulty" name="difficulty"
            class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('difficulty') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror">
            <option value="">-- Select --</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty') 
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="flex items-center gap-2">
    <input class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500" type="checkbox" id="is_active" name="is_active" value="1"
        @checked(old('is_active', $course->is_active ?? true))>
    <label class="text-sm font-medium text-gray-700" for="is_active">Currently offered (active)</label>
</div>

<div class="flex flex-col gap-3 sm:flex-row">
    <button type="submit"
        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
        Save
    </button>
    <a href="{{ route('courses.index') }}"
        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
        Cancel
    </a>
</div>
