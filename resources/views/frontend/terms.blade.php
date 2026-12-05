@extends('frontend.layouts.app')

@section('title')
    Terms &amp; Conditions - {{ config('app.name') }}
@endsection

@section('content')
    <div class="page-header page-header-small clear-filter" filter-color="orange">
        <div class="page-header-image" data-parallax="true"
            style="background-image:url('{{ asset('img/cover-01.jpg') }}');">
        </div>
        <div class="container">
            <h3 class="title">
                Terms &amp; Conditions - {{ config('app.name') }}
            </h3>
        </div>
    </div>

    <div class="section">
        <div class="container text-center">
            <strong>Terms &amp; Conditions</strong>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque luctus suscipit libero, sed
                pellentesque nisl eleifend ac. Phasellus varius nunc quis urna hendrerit, bibendum vulputate nibh dapibus.
                Sed auctor tincidunt est, quis luctus orci porta dignissim. Praesent ut congue augue. Pellentesque a
                vehicula arcu. Duis tincidunt, risus id fringilla tristique, ex leo lacinia quam, eu euismod justo quam a
                eros. In suscipit tortor sit amet nisl egestas, non venenatis eros sagittis. Morbi elementum leo est, a
                blandit dolor finibus in. Nunc vehicula cursus sapien nec convallis. Proin id nisi venenatis, mollis ante
                id, pellentesque nibh. Nunc quis risus in odio tincidunt tempor. Donec fringilla urna quis arcu feugiat
                euismod. Aenean maximus sapien at nunc sagittis, at auctor nisi volutpat.
            </p>
        </div>
    </div>
@endsection