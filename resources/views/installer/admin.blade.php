@extends('installer.layout')

@section('content')
    <div>
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Admin Account Setup</h2>
        <p class="text-gray-600 mb-6">Create the master super-admin account for the system.</p>

        <form action="{{ route('installer.admin.save') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Admin Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', 'Super Admin') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address (Login ID)</label>
                    <input type="email" name="email" id="email" value="{{ old('email', 'admin@example.com') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Minimum 8 characters">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm
                        Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="submit"
                    class="bg-blue-600 text-white font-semibold py-2 px-6 rounded hover:bg-blue-700">Create Admin & Finish
                    &rarr;</button>
            </div>
        </form>
    </div>
@endsection