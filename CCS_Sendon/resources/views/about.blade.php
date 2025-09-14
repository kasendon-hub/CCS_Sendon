@extends('layout')

@section('title','About Page')

@section('content')
<div class="home-bg"></div>
<div class="content-container py-5">

<h1 class="fw-bold fs-1" style="color: black;">
    About Us <br>
</h1> <br>

    <section class="mb-5">
        <h2 class="fw-bold text-center text-warning mb-4">📘 Courses Offered</h2>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 text-center p-3">
                    <h5 class="fw-bold">BS in Information Technology</h5>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 text-center p-3">
                    <h5 class="fw-bold">BS in Computer Science</h5>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 text-center p-3">
                    <h5 class="fw-bold">BS in Library & Information Science</h5>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 text-center p-3">
                    <h5 class="fw-bold">BS in Information System</h5>
                </div>
            </div>
        </div>
    </section>


    <section class="mb-5">
        <h2 class="fw-bold text-center text-primary mb-4">💡 Why Choose CCS?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 p-3">
                    <h5 class="fw-bold">👨‍🏫 Expert Faculty</h5>
                    <p>Learn from experienced and dedicated professors.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 p-3">
                    <h5 class="fw-bold">💻 Modern Labs</h5>
                    <p>Hands-on learning in fully equipped computer labs.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 p-3">
                    <h5 class="fw-bold">🛠 Project-Based</h5>
                    <p>Build coding skills with real-world projects.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow h-100 p-3">
                    <h5 class="fw-bold">🤝 Industry Links</h5>
                    <p>Gain opportunities through internships & partnerships.</p>
                </div>
            </div>
        </div>
    </section>

   
    <section class="mb-5 text-center">
        <h2 class="fw-bold text-danger mb-3">🎉 Student Activities</h2>
        <p class="lead">At CCS, learning goes beyond the classroom. Students join hackathons, coding competitions, seminars, and outreach programs that develop teamwork and creativity.</p>
    </section>

   

    <div class="btn-container">
        <a href="/home" class="btn btn-outline-primary mx-2">Back to Home</a>
        <a href="/contact" class="btn btn-outline-success mx-2">Go to Contact Page</a>
    </div>
@endsection


@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("About Page Loaded");
    });
</script>
@endsection
