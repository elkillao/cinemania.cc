@extends('admin.layouts.master')
@section('title', __('packages'))
@section('content')

    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="section-title">{{ __('payment_methods') }}</h3>
                    <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30">
                        <div class="row align-items-center g-20">
                            @include('admin.subscription.payment_gateways.offline')
                            @include('admin.subscription.payment_gateways.paypal')
                            @include('admin.subscription.payment_gateways.stripe')
                            @include('admin.subscription.payment_gateways.paddle')
                            @include('admin.subscription.payment_gateways.razor_pay')
                            @include('admin.subscription.payment_gateways.ssl_commerce')
                            @include('admin.subscription.payment_gateways.amar_pay')
                            @include('admin.subscription.payment_gateways.paystack')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection