@extends('layouts.layout.master')

@section('title', 'Add New Student')
@section('page-title', 'Add New Student')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
<li class="breadcrumb-item active">Add New Student</li>
@endsection

@section('styles')
<style>
    .form-wizard {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        border: none;
        padding-bottom: 10px;
    }
    
    .form-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 30px;
        text-align: center;
    }

    .form-container {
        padding: 40px 25px;
        background: #f8f9ff;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }
    
    .form-label i {
        margin-right: 8px;
        color: #667eea;
    }
    
    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 18px 20px;
        font-size: 17px;
        transition: all 0.3s ease;
        background: white;
        width: 100%;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .btn-submit {
        background: linear-gradient(135deg, #00b894, #00cec9);
        border: none;
        border-radius: 25px;
        padding: 15px 40px;
        color: white;
        font-weight: 600;
        font-size: 17px;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(0, 184, 148, 0.3);
    }
    
    .btn-cancel {
        background: #6c757d;
        border: none;
        border-radius: 25px;
        padding: 15px 40px;
        color: white;
        font-weight: 600;
        font-size: 17px;
        transition: all 0.3s ease;
        margin-right: 15px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9 col-sm-12">
            <div class="form-wizard animate-fade-in">
                <div class="form-header">
                    <i class="bi bi-person-plus" style="font-size: 3rem; margin-bottom: 10px;"></i>
                    <h2 class="mb-2">Add New Student</h2>
                    <p class="mb-0">Fill in the information below to register a new student</p>
                </div>

                <div class="form-container">
                    <form action="{{ route('students.store') }}" method="POST">
                        @csrf

                        <!-- Name Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person"></i>
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Enter student's full name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-envelope"></i>
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="student@example.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-telephone"></i>
                                Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}" placeholder="Enter phone number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Age Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-calendar"></i>
                                Age <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
                                   value="{{ old('age') }}" placeholder="Enter age" min="5" max="100">
                            @error('age')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Gender Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-gender-ambiguous"></i>
                                Gender <span class="text-danger">*</span>
                            </label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Birthday Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-gift"></i>
                                Birthday <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="birthday" class="form-control @error('birthday') is-invalid @enderror"
                                   value="{{ old('birthday') }}">
                            @error('birthday')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Doctor Responsible Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person-badge"></i>
                                Doctor Responsible
                            </label>
                            <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
                                <option value="">Select Doctor</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="text-center mt-3">
                            <a href="{{ route('students.index') }}" class="btn btn-cancel">
                                <i class="bi bi-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-check-circle me-2"></i>Add Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
