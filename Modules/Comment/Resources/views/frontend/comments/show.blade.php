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

@section('title') {{$$module_name_singular->name}} - {{ __("Comments") }} @endsection


@section('content')

<section class="bg-gray-100 text-gray-600 py-20">
    <div class="container mx-auto flex px-5 items-center justify-center flex-col">
        <div class="text-center lg:w-2/3 w-full">
            <p class="mb-8 leading-relaxed">
                <a href="{{route('frontend.comments.index')}}" class="outline outline-1 outline-gray-800 bg-gray-200 hover:bg-gray-100 text-gray-800 text-sm font-semibold mr-2 px-3 py-1 rounded dark:bg-gray-700 dark:text-gray-300">
                    {{ __("Comments") }}
                </a>
            </p>
            <h1 class="display-5 fw-bolder mb-0">
                <span class="text-gradient d-inline">{{$$module_name_singular->name}}</span>
            </h1>

            @include('frontend.includes.messages')
        </div>
    </div>
</section>


<section class="bg-white text-gray-600 py-20 px-20">
    <div class="grid grid-cols-1 gap-6">
        <div class="">
            <div class=" bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                <div class="p-5 flex flex-col items-stretch">
                    <h2 class="mb-2 text-2xl tracking-tight text-gray-900 dark:text-white">
                        Comment about {{$$module_name_singular->name}}
                    </h2>
                    <p class="my-4 flex-1 h-full font-normal text-gray-700 dark:text-gray-400">
                        {!! $$module_name_singular->comment !!}
                    </p>
                    <p class="my-4">
                        <small>{{$$module_name_singular->published_at_formatted}}</small>
                    </p>

                    <hr class="my-4">

                    @php
                    $post = $$module_name_singular->post;
                    $post_details_url = route("frontend.posts.show",[encode_id($post->id), $post->slug]);
                    @endphp

                    <h6>
                        {{ __('Post') }}: <a class="underline hover:text-gray-800" href="{{ $post_details_url }}">{{$$module_name_singular->post->name}}</a>
                    </h6>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white text-gray-600 py-20 px-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">        
        <div class="row gx-5 justify-content-center">
            @php
            $post = $$module_name_singular->post;
            $post_details_url = route("frontend.posts.show",[encode_id($post->id), $post->slug]);
            @endphp
            <div class="col-lg-11 col-xl-9 col-xxl-8">
						
                            <!-- Project Card 1-->
                            <div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
                                <div class="card-body p-0">
                                <img class="img-fluid" src="{{$post->featured_image}}" alt="{{$post->name}}" />
                                    <div class="d-flex align-items-center">
                                        <div class="p-5">                                            
                                            <h2 href="{{ $post_details_url }}" class="fw-bolder">{{$post->name}}</h2>											                                 
                                            											
                                            <p>{{$post->intro}}</p> 
											
											<p class="bi bi-list-ul card-text">
                                            {{__('Category')}}:
												<a href="{{route('frontend.categories.show', [encode_id($post->category_id), $post->category->slug])}}" class="badge bg-primary">{{$post->category_name}}</a>
											</p>

											<p class="card-text">
												@foreach ($post->tags as $tag)
												<a href="{{route('frontend.tags.show', [encode_id($tag->id), $tag->slug])}}" class="badge bg-warning text-dark">{{$tag->name}}</a>
												@endforeach
											</p>

											<p class="card-text">
												<span class="badge bg-primary">
													<i class="now-ui-icons ui-2_chat-round"></i> Total {{$post->comments->count()}} comments
												</span>
											</p>

											<p class="card-text">
												<small class="text-muted">{{$post->published_at_formatted}}</small>
											</p>

                                            <div class="text-end">
                                                <a class="btn btn-primary fw-bolder" href="{{ $post_details_url }}">
                                                {{__('Read More')}}     
                                                <div class="d-inline-block bi bi-arrow-right-short"></div>                         
                                                </a>                            
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                            </div>                            
        </div>
            </div>
        </div>
        <div class="">
            <div class=" bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                <div class="p-5 flex flex-col items-stretch">
                    <h3 class="mb-2 text-xl tracking-tight text-gray-900 dark:text-white">
                        Other Comments of the this post
                    </h3>
                    <!-- <p class="my-4 flex-1 h-full font-normal text-gray-700 dark:text-gray-400">
                        {!! $$module_name_singular->comment !!}
                    </p>
                    <p class="my-4">
                        <small>{{$$module_name_singular->published_at_formatted}}</small>
                    </p> -->

                    <hr>

                    @foreach ($post->comments as $comment)
                    <div class="pb-4">
                        <h6>
                            {{$comment->name}}
                        </h6>
                        {!! $comment->comment !!}
                        <br>
                        -- {{$comment->user_name}}
                    </div>
                    <hr>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection