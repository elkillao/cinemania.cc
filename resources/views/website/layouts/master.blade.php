@extends('website.layouts.base')
@section('base.content')
    <!-- website header -->
    @include('website.layouts.header')
    <!-- website page content -->
    @yield('content')

    @include('layouts.modal')
    @include('website.layouts.footer')
    @include('layouts.script')
@endsection