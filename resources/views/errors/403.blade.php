@extends('website.layouts.base')
@section('title', __('video_player'))
@section('base.content')

<div class="error__page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="errorPage__wrapper text-center">
                    <div class="thumb">
                        <img src="{{static_asset('images/default/403.png')}}" width="50%" alt="{{__('image')}}">
                    </div>
                    <div class="errorPage__content">
                        <h2> {{__('hold_on!_you’re_not_allowed_here')}} </h2>
                        <p> {{__('let’s_get_you_back_on_track')}} </p>
                        <a href="{{url('/')}}" class="btn btn-primary"> {{__('back_to_home')}} </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection