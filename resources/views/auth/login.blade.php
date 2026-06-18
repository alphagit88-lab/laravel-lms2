@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Audiowide">

<style>
.navbar {
    display: none;
}

body {
    background-image: url('{{ url('/img/log-body-bg.jpg') }}');
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-position: center;
    background-size: cover;
}

.above-btn * {
    font-size: 12px !important;
}

.above-btn .form-check {
    margin-bottom: -12px;
    margin-top: 2px;
}

.btn-danger {
    background: #003c3f;
    border-color: #003c3f;
}
.btn-danger:hover, .btn-danger:focus, .btn-danger:first-child:active {
    background: #003032;
    border-color: #003032;
}
</style>

<div class="container my-auto">
    <div class="row justify-content-center" style="min-height: calc(100vh - 50px);">
        <div class="col-sm-8 my-auto">
            <div class="row" style="box-shadow: 0 0 10px #1b1b1b47; margin: 20px; border-radius:2px;">
                <div class="col" style="backdrop-filter: blur(10px); background-color: hsla(0, 0%, 10%, 0.1); padding:20px 0; border-radius:2px 0 0 2px; display: inline-grid; align-content: center;">
                    <form method="POST" action="{{ route('login') }}" id="lg-form">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-8 offset-md-2">
                                <h4 style="color: white; font-weight:600; text-align:center;">WELCOME</h4>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-8 offset-md-2">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" required autocomplete="email" autofocus placeholder="Email" style="border-radius:20px; text-align:center;" value="admin@email.com">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-8 offset-md-2">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password" style="border-radius:20px; text-align:center;" value="test@123">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 above-btn">
                            <div class="col-md-4 pe-1 offset-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label text-white" for="remember" style="font-size: 14px;">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 text-end ps-1">
                                @if (Route::has('password.request'))
                                    <a class="btn form-check-label text-white" href="{{ route('password.request') }}" style="padding:0; font-size: 14px;">
                                        {{ __('Forgot Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-2">
                                <button type="submit" class="btn btn-success" style="border-radius:20px; width:100%; background: #538840">
                                    {{ __('Login') }}
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <div class="row mb-0">
                        <div class="col-md-8 offset-md-2">
                            <a href="{{ route('google.login') }}" class="btn btn-danger w-100 mt-3">
                                <span style="top: -2px; position: relative; margin-right: 5px;"><svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 48 48" class="abcRioButtonSvg"><g><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path><path fill="none" d="M0 0h48v48H0z"></path></g></svg></span>
                                <span>Sign in with Google</span>
                            </a>
                        </div>
                    </div>

                    <small class="text-center mt-4"><a class="text-white" href="/">
                        <i class="fa-solid fa-arrow-left me-1"></i> Go to {{ config('app.name', 'Laravel') }}
                    </a></small>
                </div>
                <div class="col" style="min-height: 450px; padding:60px 0 20px 0; display: inline-grid; align-content: center; background-color: #000000a3;">
                    <h1 class="text-center text-white" style="font-family: 'Audiowide', sans-serif;">{{ config('app.name', 'Laravel') }}</h1>
                    <a href="/" class="text-center">    
                        <img src="{{ asset('img') }}/{{ config('app.logo', 'Laravel') }}" class="p-2" style="width:60%; height:auto; margin: 40px auto 70px auto; margin-bottom: 50px; border-radius: 15px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection