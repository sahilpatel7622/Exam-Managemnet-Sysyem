@extends('layouts.admin')

@section('title','Dashboard')
@section('page-title','Admin Dashboard')

@section('content')

<style>

.dashboard-header{
    margin-bottom:35px;
}

.dashboard-header h2{
    font-size:34px;
    font-weight:800;
    color:#111827;
}

.dashboard-header p{
    color:#64748b;
    margin-top:6px;
}

.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.dashboard-card{
    background:#fff;
    border-radius:18px;
    padding:28px;
    box-shadow:0 10px 30px rgba(15,23,42,.08);
    border-left:6px solid #2563eb;
    transition:.3s;
    cursor:pointer;
}

.dashboard-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(37,99,235,.18);
}

.card-icon{
    width:60px;
    height:60px;
    border-radius:16px;
    background:#eff6ff;
    color:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
    margin-bottom:20px;
}

.dashboard-card h1{
    font-size:38px;
    font-weight:900;
    color:#111827;
    margin-bottom:6px;
}

.dashboard-card h5{
    font-weight:700;
    color:#64748b;
}

.dashboard-card small{
    color:#94a3b8;
}

.dashboard-link{
    text-decoration:none;
}

@media(max-width:1200px){
    .dashboard-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:768px){
    .dashboard-grid{
        grid-template-columns:1fr;
    }
}

</style>

<div class="dashboard-header">

    <h2>
        Welcome Back 👋
    </h2>

    <p>
        Here is your Exam Management System Overview
    </p>

</div>

<div class="dashboard-grid">

    {{-- Users --}}

    <a href="{{ route('admin.users') }}" class="dashboard-link">

        <div class="dashboard-card">

            <div class="card-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h1>{{ $totalUsers }}</h1>

            <h5>Total Users</h5>

            <small>View all registered users</small>

        </div>

    </a>

    {{-- Exams --}}

    <a href="{{ route('admin.exams') }}" class="dashboard-link">

        <div class="dashboard-card">

            <div class="card-icon">
                <i class="fa-solid fa-file-pen"></i>
            </div>

            <h1>{{ $totalExams }}</h1>

            <h5>Total Exams</h5>

            <small>Manage available exams</small>

        </div>

    </a>

    {{-- Questions --}}

    <a href="{{ route('admin.questions') }}" class="dashboard-link">

        <div class="dashboard-card">

            <div class="card-icon">
                <i class="fa-solid fa-circle-question"></i>
            </div>

            <h1>{{ $totalQuestions }}</h1>

            <h5>Total Questions</h5>

            <small>Manage exam questions</small>

        </div>

    </a>

    {{-- Results --}}

    <a href="{{ route('admin.results') }}" class="dashboard-link">

        <div class="dashboard-card">

            <div class="card-icon">
                <i class="fa-solid fa-chart-column"></i>
            </div>

            <h1>{{ $totalResults }}</h1>

            <h5>Total Results</h5>

            <small>View exam results</small>

        </div>

    </a>

</div>

@endsection