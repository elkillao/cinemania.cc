@extends('admin.layouts.base')
@section('base.content')
  
    @include('admin.layouts.sidebar')
    <main class="main-wrapper">
        @include('admin.layouts.header')
        <div class="main-content-wrapper">
            @yield('content')
        </div>
    </main>
    @include('admin.layouts.footer')
@endsection
