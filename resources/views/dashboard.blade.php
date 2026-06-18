@extends('layouts.app')


@section('sidebar')

<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar sb">
    @include('layouts.dashboard.sidebar')
</nav>

@endsection


@section('content')

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    @if(Route::is('users') && Auth::user()->role < 3)
        @if(request()->has('list'))
            @include('layouts.dashboard.users.list')
        @elseif(request()->has('edit'))
            @include('layouts.dashboard.users.edit')
        @elseif(request()->has('add'))
            @include('layouts.dashboard.users.add')
        @else
            @include('layouts.dashboard.users.list')
        @endif
    @endif

    @if(Route::is('my-profile'))
        @include('layouts.dashboard.users.my-profile')
    @endif

    @if(Route::is('classes'))
        @if(request()->has('admissions'))
            @include('layouts.dashboard.classes.admissions')
        @elseif(request()->has('view'))
            @include('layouts.dashboard.classes.view')
        @else
            @include('layouts.dashboard.classes.list')
        @endif
    @endif
    
    @if(Route::is('exam-results'))
        @include('layouts.dashboard.exam-results.list')
    @endif

    @if(Route::is('settings') && Auth::user()->role == 1)
        @include('layouts.dashboard.settings')
    @endif
    
    @if(Route::is('dashboard'))
        @if(Auth::user()->isSupAdmin)
            @include('sa-overview')
        @elseif(Auth::user()->isTMaster)
            @include('tm-overview')
        @elseif(Auth::user()->isStudent)
            @include('stu-overview')
        @endif
    @endif
    
</main>

@endsection
