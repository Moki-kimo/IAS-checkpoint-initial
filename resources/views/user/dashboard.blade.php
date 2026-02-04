<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600 mb-6">You're logged in as a user.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="border rounded-lg p-6 hover:shadow-lg transition">
                            <h4 class="text-lg font-semibold mb-2">Your Profile</h4>
                            <p class="text-gray-600 mb-4">Manage your account settings</p>
                            <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:text-blue-800">
                                Edit Profile →
                            </a>
                        </div>
                        
                        <div class="border rounded-lg p-6 hover:shadow-lg transition">
                            <h4 class="text-lg font-semibold mb-2">Account Info</h4>
                            <p class="text-gray-600">Email: {{ Auth::user()->email }}</p>
                            <p class="text-gray-600">Member since: {{ Auth::user()->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>