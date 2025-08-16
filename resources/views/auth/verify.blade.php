@extends('layouts.layout.master')

@section('title', 'Verify Your Email')
@section('page-title', 'Verify Email')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Verify Email</li>
@endsection

@section('styles')
<style>
    .verify-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 40px;
        text-align: center;
    }
    .btn-auth {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-auth:hover {
        background: linear-gradient(135deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="verify-card">
                <h3 class="mb-3">Verify Your Email Address</h3>
                <p>Before proceeding, please check your email for a verification link.</p>
                <p>If you did not receive the email, click the button below:</p>

                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        A new verification link has been sent to your email.
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn-auth">Resend Verification Email</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
