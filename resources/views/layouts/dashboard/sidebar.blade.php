<style>
body {
    background: #f3f5f9;
}
</style>

    <div class="position-sticky" id="desk-head">
        <div class="px-3 mt-2 mb-4 text-center">
            <a href="{{ url('/') }}">
                <img src="{{ asset('img') }}/{{ config('app.logo', 'Laravel') }}" class="rounded shadow m-auto" style="max-width:70%; height:auto;">
            </a>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-home"></i> Dashboard
                </a>
            </li>
            
            @if(Auth::user()->isSupAdmin)
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard/users') && request()->query('edit') != Auth::user()->id ? 'active' : '' }}" href="{{ route('users', ['list']) }}">
                    <i class="fa-solid fa-users"></i> User Management
                    <b class="float-end">&raquo;</b>
                </a>
                <ul class="submenu dropdown-menu">
        			<li><a class="nav-link" href="{{ route('users', ['list']) }}">View Users</a></li>
                    <li><a class="nav-link" href="{{ route('users', ['add']) }}">Add New</a></li>
        		</ul>
            </li>
            @endif
            <li class="nav-item">
                <a class="nav-link {{ Route::is('classes') ? 'active' : '' }}" href="{{ route('classes', ['status' => 'approved']) }}">
                    <i class="fa-solid fa-school"></i> Subjects
                    {{--<b class="float-end">&raquo;</b>--}}
                </a>
                {{--@if(Auth::user()->isSupAdmin || Auth::user()->isTMaster)
                    <ul class="submenu dropdown-menu">
            			<li><a class="nav-link" href="{{ route('classes', ['list']) }}">View Classes</a></li>
                        <li><a class="nav-link" href="{{ route('classes', ['admissions']) }}">Admissions</a></li>
            		</ul>
        		@elseif(Auth::user()->isStudent)
            		<ul class="submenu dropdown-menu">
            		    <li><a class="nav-link" href="{{ route('classes', ['status' => 'approved']) }}">Enrolled Classes</a></li>
            			<li><a class="nav-link" href="{{ route('classes', ['status' => 'pending']) }}">Pending Classes</a></li>
                        <li><a class="nav-link" href="{{ route('classes', ['list']) }}">Join Classes</a></li>
            		</ul>
        		@endif--}}
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-clock"></i> Past Papers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-pencil-square"></i> Quizzes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-comments"></i> Messages
                </a>
            </li>
            
            @if(!Auth::user()->isSupAdmin)
            <li class="nav-item">
                <a class="nav-link {{ Route::is('my-profile') ? 'active' : '' }}" href="{{ route('my-profile') }}">
                    <i class="fa-solid fa-user"></i> Profile
                </a>
            </li>
            @endif
            <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa-solid fa-sign-out-alt"></i> {{ __('Logout ') }}
                </a>
            </li>
        </ul>
    </div>