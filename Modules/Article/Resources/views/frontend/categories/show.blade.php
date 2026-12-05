@extends('frontend.layouts.app')

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>{{ app_name() }}</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="/assets/favicon.ico" />
        <!-- Custom Google font-->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="/frontend/css/styles.css" rel="stylesheet" />
        
    </head>

@section('title') {{$$module_name_singular->name}} - {{ __("Category") }} @endsection

@section('content')

<section class="bg-gray-100 text-gray-600 py-20">
    <div class="container mx-auto flex px-5 items-center justify-center flex-col">
        <div class="text-center lg:w-2/3 w-full">
            <p class="mb-8 leading-relaxed">
                <a href="{{route('frontend.categories.index')}}" class="outline outline-1 outline-gray-800 bg-gray-200 hover:bg-gray-100 text-gray-800 text-sm font-semibold mr-2 px-3 py-1 rounded dark:bg-gray-700 dark:text-gray-300">
                    {{ __("Category") }}
                </a>
            </p>
            <h1 class="display-5 fw-bolder mb-0">
                <span class="text-gradient d-inline">{{$$module_name_singular->name}}</span>
            </h1>
            <p class="mb-8 leading-relaxed">
                {{$$module_name_singular->description}}
            </p>

            @include('frontend.includes.messages')
        </div>
    </div>
</section>

<section class="bg-white text-gray-600 py-20 px-20">
<div class="row gx-5 justify-content-center">
        @foreach ($posts as $post)
        @php
        $details_url = route("frontend.posts.show",[encode_id($post->id), $post->slug]);
        @endphp

        <div class="col-lg-11 col-xl-9 col-xxl-8">
						
                            <!-- Project Card 1-->
                            <div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
                                <div class="card-body p-0">
                                <img class="img-fluid" src="{{$post->featured_image}}" alt="{{$post->name}}" />
                                    <div class="d-flex align-items-center">
                                        <div class="p-5">                                            
                                            <h2 href="{{$details_url}}" class="fw-bolder">{{$post->name}}</h2>											                                 
                                            											
                                            <p>{{$post->intro}}</p>                                            

                                            <div class="text-end">
                                                <a class="btn btn-primary fw-bolder" href="{{$details_url}}">
                                                {{__('Read More')}}     
                                                <div class="d-inline-block bi bi-arrow-right-short"></div>                         
                                                </a>                            
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                            </div>                            
        </div>

        @endforeach
    </div>
    <div class="d-flex justify-content-center w-100 mt-4">
        {{$posts->links()}}
    </div>
</section>

@endsection