@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm"><div class="card-body p-4 p-lg-5">
            <h1 class="h3 mb-2">Create your account</h1>
            <p class="text-secondary mb-4">New accounts start as customers. An administrator can assign staff roles.</p>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>@error('name')<div class="invalid-feedback" id="name-error">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>@error('email')<div class="invalid-feedback" id="email-error">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label" for="phone">Phone <span class="text-secondary">(optional)</span></label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" @if ($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>@error('phone')<div class="invalid-feedback" id="phone-error">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" required @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif>@error('password')<div class="invalid-feedback" id="password-error">{{ $message }}</div>@enderror</div>
                <div class="mb-4"><label class="form-label" for="password_confirmation">Confirm password</label><input class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required @if ($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif>@error('password_confirmation')<div class="invalid-feedback" id="password-confirmation-error">{{ $message }}</div>@enderror</div>
                <button class="btn btn-primary w-100" type="submit">Create account</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
