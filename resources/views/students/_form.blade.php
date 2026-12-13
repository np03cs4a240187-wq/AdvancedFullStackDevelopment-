@csrf
<div>
    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Full name</label>
    <input type="text" id="name" name="name"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('name') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
        value="{{ old('name', $student->name ?? '') }}">
    @error('name') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
    <input type="email" id="email" name="email"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('email') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
        value="{{ old('email', $student->email ?? '') }}">
    @error('email') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700">Phone</label>
    <input type="text" id="phone" name="phone"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('phone') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
        value="{{ old('phone', $student->phone ?? '') }}">
    @error('phone') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700">Address</label>
    <textarea id="address" name="address" rows="2"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('address') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror">{{ old('address', $student->address ?? '') }}</textarea>
    @error('address') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="date_of_birth" class="mb-1.5 block text-sm font-medium text-gray-700">Date of birth</label>
    <input type="date" id="date_of_birth" name="date_of_birth"
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none transition focus:ring-2 @error('date_of_birth') border-red-500 focus:border-red-500 focus:ring-red-100 @else border-gray-300 focus:border-blue-500 focus:ring-blue-100 @enderror"
        value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}">
    @error('date_of_birth') 
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-col gap-3 sm:flex-row">
    <button type="submit"
        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
        Save
    </button>
    <a href="{{ route('students.index') }}"
        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
        Cancel
    </a>
</div>
