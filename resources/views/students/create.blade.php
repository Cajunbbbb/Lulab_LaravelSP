@extends('layout')

@section('title', 'Add Student - Student Portal')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('students.index') }}" style="
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: transparent;
            color: #1b1b18;
            text-decoration: none;
            border: 1px solid #e3e3e0;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s ease-out;
        " onmouseover="this.style.borderColor='#1b1b18'; this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.borderColor='#e3e3e0'; this.style.backgroundColor='transparent'">
            ← Back to Student List
        </a>
    </div>

    <style>
        @media (prefers-color-scheme: dark) {
            .form-card {
                background-color: #161615 !important;
                border-color: #3E3E3A !important;
            }
            
            .form-card h1 {
                color: #EDEDEC !important;
            }
            
            .form-group label {
                color: #EDEDEC !important;
            }
            
            .form-group input,
            .form-group select {
                background-color: #0a0a0a !important;
                border-color: #3E3E3A !important;
                color: #EDEDEC !important;
            }
            
            .form-group input:focus,
            .form-group select:focus {
                border-color: #62605b !important;
                outline: none;
            }

            .error-message {
                color: #FF4433 !important;
            }
        }

        .error-message {
            color: #F53003;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>

    <div class="form-card" style="
        background-color: white;
        border: 1px solid #e3e3e0;
        border-radius: 0.5rem;
        padding: 2rem;
        max-width: 600px;
        margin: 0 auto;
    ">
        <h1 style="
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 2rem;
            color: #1b1b18;
        ">Add Student</h1>

        @if ($errors->any())
            <div style="
                background-color: #fff2f2;
                border: 1px solid #f5b3b3;
                border-radius: 0.375rem;
                padding: 1rem;
                margin-bottom: 1.5rem;
            ">
                <ul style="margin: 0; padding-left: 1.5rem; color: #F53003;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST" style="display: grid; gap: 1.5rem;">
            @csrf

            <!-- Name Field -->
            <div class="form-group">
                <label for="name" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Name *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter student name"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                        @if($errors->has('name')) border-color: #F53003; @endif
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='{{ $errors->has('name') ? '#F53003' : '#e3e3e0' }}'"
                >
                @if ($errors->has('name'))
                    <div class="error-message">{{ $errors->first('name') }}</div>
                @endif
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="student@university.edu"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                        @if($errors->has('email')) border-color: #F53003; @endif
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='{{ $errors->has('email') ? '#F53003' : '#e3e3e0' }}'"
                >
                @if ($errors->has('email'))
                    <div class="error-message">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <!-- Course Field -->
            <div class="form-group">
                <label for="course" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Course *</label>
                <input
                    type="text"
                    id="course"
                    name="course"
                    value="{{ old('course') }}"
                    placeholder="e.g., Bachelor of Science in Information Technology"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                        @if($errors->has('course')) border-color: #F53003; @endif
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='{{ $errors->has('course') ? '#F53003' : '#e3e3e0' }}'"
                >
                @if ($errors->has('course'))
                    <div class="error-message">{{ $errors->first('course') }}</div>
                @endif
            </div>

            <!-- Year Level Field -->
            <div class="form-group">
                <label for="year_level" style="
                    display: block;
                    font-size: 0.875rem;
                    font-weight: 500;
                    color: #1b1b18;
                    margin-bottom: 0.5rem;
                ">Year Level *</label>
                <select
                    id="year_level"
                    name="year_level"
                    required
                    style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 1px solid #e3e3e0;
                        border-radius: 0.375rem;
                        font-size: 1rem;
                        font-family: inherit;
                        transition: all 0.15s ease-out;
                        cursor: pointer;
                        @if($errors->has('year_level')) border-color: #F53003; @endif
                    "
                    onmouseover="this.style.borderColor='#1b1b18'"
                    onmouseout="this.style.borderColor='{{ $errors->has('year_level') ? '#F53003' : '#e3e3e0' }}'"
                >
                    <option value="">Select year level</option>
                    <option value="1st Year" @if(old('year_level') === '1st Year') selected @endif>1st Year</option>
                    <option value="2nd Year" @if(old('year_level') === '2nd Year') selected @endif>2nd Year</option>
                    <option value="3rd Year" @if(old('year_level') === '3rd Year') selected @endif>3rd Year</option>
                    <option value="4th Year" @if(old('year_level') === '4th Year') selected @endif>4th Year</option>
                </select>
                @if ($errors->has('year_level'))
                    <div class="error-message">{{ $errors->first('year_level') }}</div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div style="
                display: flex;
                gap: 1rem;
                margin-top: 2rem;
                padding-top: 2rem;
                border-top: 1px solid #e3e3e0;
            ">
                <button
                    type="submit"
                    style="
                        display: inline-block;
                        padding: 0.75rem 1.5rem;
                        background-color: #1b1b18;
                        color: white;
                        border: none;
                        border-radius: 0.375rem;
                        font-weight: 500;
                        transition: all 0.15s ease-out;
                        cursor: pointer;
                        flex: 1;
                        font-size: 1rem;
                        font-family: inherit;
                    "
                    onmouseover="this.style.backgroundColor='#000'"
                    onmouseout="this.style.backgroundColor='#1b1b18'"
                >
                    Add Student
                </button>
                <a href="{{ route('students.index') }}" style="
                    display: inline-block;
                    padding: 0.75rem 1.5rem;
                    background-color: transparent;
                    color: #1b1b18;
                    text-decoration: none;
                    border: 1px solid #e3e3e0;
                    border-radius: 0.375rem;
                    font-weight: 500;
                    transition: all 0.15s ease-out;
                    flex: 1;
                    text-align: center;
                    font-size: 1rem;
                "
                    onmouseover="this.style.borderColor='#1b1b18'; this.style.backgroundColor='#f9f9f9'"
                    onmouseout="this.style.borderColor='#e3e3e0'; this.style.backgroundColor='transparent'"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
