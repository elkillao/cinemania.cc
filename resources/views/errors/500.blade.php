@extends('website.layouts.base')
@section('title', __('video_player'))
@section('base.content')

<div class="error__page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="errorPage__wrapper text-center">
                    <div class="thumb">
                        <img src="{{static_asset('images/default/500.png')}}" width="50%" alt="{{__('image')}}">
                    </div>
                    <div class="errorPage__content">
                        <h2> {{__('sorry_:(_internal_server_error')}} </h2>
                        <p> {{__('server’s_having_a_moment.')}} </p>
                        <a href="{{url('/')}}" class="btn btn-primary"> {{__('back_to_home')}} </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection