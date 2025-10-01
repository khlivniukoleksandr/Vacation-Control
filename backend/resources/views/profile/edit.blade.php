@extends('app')

@section('content')
<div class="flex">
    <div class=sidebar>
        @include('includes.sidebar')
    </div>

    <div class="flex-1 flex justify-center items-center">
        <div class="py-12 w-full max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Приховання зміни username та зміни email--}}
            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div> --}}
            {{--  --}}

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Приховання можливості видалення аккаунту --}}
            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> --}}
        </div>
    </div>
</div>
@endsection