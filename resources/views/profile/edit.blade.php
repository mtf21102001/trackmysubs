@extends('layouts.app')

@section('title', 'Profile Settings - TrackMySubs')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <h1 class="text-3xl font-bold mb-6">Profile Settings</h1>

        <div class="p-4 sm:p-8 bg-dark-secondary border border-gray-800 rounded-xl shadow-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-dark-secondary border border-gray-800 rounded-xl shadow-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-dark-secondary border border-gray-800 rounded-xl shadow-lg">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection