@extends('layout')

@section('title', 'Student List - Student Portal')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 600;">Student List</h1>
        <a href="{{ route('students.create') }}" style="
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #1b1b18;
            color: white;
            text-decoration: none;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.15s ease-out;
            border: 1px solid transparent;
        " onmouseover="this.style.backgroundColor='#000'" onmouseout="this.style.backgroundColor='#1b1b18'">
            + Add New Student
        </a>
    </div>

    <div style="
        overflow-x: auto;
        border-radius: 0.5rem;
        border: 1px solid #e3e3e0;
    ">
        <style>
            @media (prefers-color-scheme: dark) {
                .students-table-wrapper {
                    border-color: #3E3E3A !important;
                }
                
                .students-table {
                    background-color: #161615 !important;
                    color: #EDEDEC !important;
                }
                
                .students-table thead {
                    background-color: #0a0a0a !important;
                    border-bottom-color: #3E3E3A !important;
                }
                
                .students-table th {
                    color: #EDEDEC !important;
                }
                
                .students-table tbody tr:hover {
                    background-color: #1b1b18 !important;
                }
                
                .students-table td {
                    border-bottom-color: #3E3E3A !important;
                }
            }
        </style>

        <table class="students-table" style="
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            font-size: 0.875rem;
        ">
            <thead style="
                background-color: #f9f9f9;
                border-bottom: 1px solid #e3e3e0;
            ">
                <tr>
                    <th style="
                        padding: 1rem;
                        text-align: left;
                        font-weight: 600;
                        color: #1b1b18;
                        white-space: nowrap;
                    ">Name</th>
                    <th style="
                        padding: 1rem;
                        text-align: left;
                        font-weight: 600;
                        color: #1b1b18;
                        white-space: nowrap;
                    ">Course</th>
                    <th style="
                        padding: 1rem;
                        text-align: left;
                        font-weight: 600;
                        color: #1b1b18;
                        white-space: nowrap;
                    ">Year Level</th>
                    <th style="
                        padding: 1rem;
                        text-align: center;
                        font-weight: 600;
                        color: #1b1b18;
                        white-space: nowrap;
                    ">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sample Student Data -->
                <tr style="border-bottom: 1px solid #e3e3e0; transition: background-color 0.15s ease-out;">
                    <td style="padding: 1rem; color: #1b1b18;">John Doe</td>
                    <td style="padding: 1rem; color: #1b1b18;">Bachelor of Science in Information Technology</td>
                    <td style="padding: 1rem; color: #1b1b18;">3rd Year</td>
                    <td style="padding: 1rem; text-align: center; white-space: nowrap;">
                        <a href="{{ route('students.show', 1) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">View</a>
                        <a href="{{ route('students.edit', 1) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">Edit</a>
                    </td>
                </tr>

                <tr style="border-bottom: 1px solid #e3e3e0; transition: background-color 0.15s ease-out;">
                    <td style="padding: 1rem; color: #1b1b18;">Jane Smith</td>
                    <td style="padding: 1rem; color: #1b1b18;">Bachelor of Science in Computer Science</td>
                    <td style="padding: 1rem; color: #1b1b18;">2nd Year</td>
                    <td style="padding: 1rem; text-align: center; white-space: nowrap;">
                        <a href="{{ route('students.show', 2) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">View</a>
                        <a href="{{ route('students.edit', 2) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">Edit</a>
                    </td>
                </tr>

                <tr style="border-bottom: 1px solid #e3e3e0; transition: background-color 0.15s ease-out;">
                    <td style="padding: 1rem; color: #1b1b18;">Michael Johnson</td>
                    <td style="padding: 1rem; color: #1b1b18;">Bachelor of Science in Information Systems</td>
                    <td style="padding: 1rem; color: #1b1b18;">4th Year</td>
                    <td style="padding: 1rem; text-align: center; white-space: nowrap;">
                        <a href="{{ route('students.show', 3) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">View</a>
                        <a href="{{ route('students.edit', 3) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">Edit</a>
                    </td>
                </tr>

                <tr style="border-bottom: 1px solid #e3e3e0; transition: background-color 0.15s ease-out;">
                    <td style="padding: 1rem; color: #1b1b18;">Sarah Williams</td>
                    <td style="padding: 1rem; color: #1b1b18;">Bachelor of Engineering in Software</td>
                    <td style="padding: 1rem; color: #1b1b18;">1st Year</td>
                    <td style="padding: 1rem; text-align: center; white-space: nowrap;">
                        <a href="{{ route('students.show', 4) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">View</a>
                        <a href="{{ route('students.edit', 4) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">Edit</a>
                    </td>
                </tr>

                <tr style="border-bottom: 1px solid #e3e3e0; transition: background-color 0.15s ease-out;">
                    <td style="padding: 1rem; color: #1b1b18;">Emily Brown</td>
                    <td style="padding: 1rem; color: #1b1b18;">Bachelor of Science in Data Science</td>
                    <td style="padding: 1rem; color: #1b1b18;">3rd Year</td>
                    <td style="padding: 1rem; text-align: center; white-space: nowrap;">
                        <a href="{{ route('students.show', 5) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">View</a>
                        <a href="{{ route('students.edit', 5) }}" style="
                            color: #1b1b18;
                            text-decoration: none;
                            margin: 0 0.5rem;
                            font-weight: 500;
                            border-bottom: 1px solid transparent;
                            transition: all 0.15s ease-out;
                        " onmouseover="this.style.borderBottomColor='#1b1b18'" onmouseout="this.style.borderBottomColor='transparent'">Edit</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <p style="margin-top: 1.5rem; color: #706f6c; font-size: 0.875rem;">
        Showing 5 students
    </p>
@endsection
