@extends('website.layouts.base')
@section('title', __('video_player'))
@section('base.content')

<div class="error__page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="errorPage__wrapper text-center">
                    <div class="thumb">
                        <img src="{{static_asset('images/default/404.png')}}" width="50%" alt="{{__('image')}}">
                    </div>
                    <div class="errorPage__content">
                        <h2> {{__('oops_page_not_found')}} </h2>
                        <p> {{__('we_re_working_on_it_try_again_later_or_head_back_home')}} </p>
                        <a href="{{url('/')}}" class="btn btn-primary"> {{__('back_to_home')}} </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection