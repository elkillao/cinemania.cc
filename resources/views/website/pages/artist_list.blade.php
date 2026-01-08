@extends('website.layouts.master')
@section('title', __('movie_details'))
@section('content')
    <!-- Breadcrumb Start -->
    <div class="breadcrumb__area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb__title">
                        <ul class="link">
                            <li><a href="index.html">{{ __('home') }}</a></li>
                            <li>{{ __('actor_single_page') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

@endsection