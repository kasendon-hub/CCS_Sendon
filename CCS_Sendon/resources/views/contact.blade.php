@extends('layout')


@section('title','Contact Page')


@section('content')
<div class="home-bg"></div>
<div class="content-container py-5">

    <h1 class="fw-bold fs-1 text-yellow text-center mb-4">Get in Touch</h1>
    <p class="text-white text-center mb-5">We’d love to hear from you! Fill out the form or reach us through the details below.</p>

    <div class="row g-4">
        {{-- Contact Info (Left Side) --}}
        <div class="col-md-5">
            <div class="bg-dark text-white p-4 rounded shadow h-100">
                <h3 class="fw-bold mb-3">📍 Our Office</h3>
                <p><i class="bi bi-geo-alt-fill"></i> Hogwart, CCS Department</p>
                <p><i class="bi bi-telephone-fill"></i> +63 912 345 6789</p>
                <p><i class="bi bi-envelope-fill"></i> ccsdepartment@email.com</p>

                <h3 class="fw-bold mt-4">🔗 Follow Us</h3>
                <div class="d-flex gap-2 mt-2">
                    <a href="#" class="btn btn-outline-light btn-sm"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm"><i class="bi bi-instagram"></i></a>
                </div>

                <div class="map mt-4">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3857.318282017919!2d121.0583!3d14.6760!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b7f8d72e!2sSan%20Roque%20High%20School!5e0!3m2!1sen!2sph!4v0000000000" 
                        width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>

        {{-- Contact Form (Right Side) --}}
        <div class="col-md-7">
            <div class="bg-white p-4 rounded shadow h-100">
                <h3 class="fw-bold mb-3 text-primary">✉️ Send Us a Message</h3>
                <form action="" method="POST" class="contact-form">
                    <div class="mb-3">
                        <label class="form-label">Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message:</label>
                        <textarea name="message" rows="4" class="form-control" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Send</button>
                </form>
            </div>
        </div>
    </div>



    <div class="mt-3">
        <a href="/home" class="btn btn-outline-primary m-2">Back to Home</a>
        <a href="/about" class="btn btn-outline-success m-2">Go to About Page</a>
    </div>
@endsection


@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Contact Page Loaded");


            const form = document.querySelector("form");
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                alert("Form submitted successfully!");
            });
        });
    </script>
@endsection
