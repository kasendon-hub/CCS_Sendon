@extends('layout')


@section('title','Home Page')


@section('content')
    <div class="home-bg"></div>
    <div class="content-container">
       
        <h1 class="fw-bold fs-1 text-yellow">
            Welcome to the College of Computer Studies
        </h1>
        <br>


    <p class="lead fw-bold fs-5 text-white-shadow">
        The College of Computer Studies is where we learn and explore <br>
        the world of Information and Communications Technology. <br>
        From writing code to debugging errors, we gain skills and knowledge <br>
        that prepare us for our future careers.  
    </p><br>


        <p class="lead fw-bold fs-5 text-white-shadow">
            Let's bleed Yellow and be a part of MatitiniCCS
        </p>
        <br>


        <div class="btn-container">
            <a href="/about" class="btn btn-outline-primary m-2">About Us</a>
            <a href="/contact" class="btn btn-outline-success m-2">Go to Contact Page</a>
        </div>
    </div>
@endsection
