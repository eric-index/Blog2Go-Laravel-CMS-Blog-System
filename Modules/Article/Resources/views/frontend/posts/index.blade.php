@extends('frontend.layouts.app')

@section('title') {{ __("Posts") }} @endsection

@section('content')


            <!-- Projects Section-->
            <section class="py-5">
                <div class="container px-5 mb-5">
                    <div class="text-center mb-5">
                        <h1 class="display-5 fw-bolder mb-0">
                            <span class="text-gradient d-inline">{{ __("Articles") }}</span>
                        </h1>
						<p>
						    We publish articles on a number of topics.			
                            <br>
							We encourage you to read our posts and let us know your feedback. It would be really help us to move forward.
						</p>
                    </div>
                    <div class="row gx-5 justify-content-center">
					@foreach ($$module_name as $$module_name_singular)
                    @php
                    $details_url = route("frontend.$module_name.show",[encode_id($$module_name_singular->id), $$module_name_singular->slug]);
                    @endphp
                        <div class="col-lg-11 col-xl-9 col-xxl-8">
						
                            <!-- Project Card 1-->
                            <div class="card overflow-hidden shadow rounded-4 border-0 mb-5">
                                <div class="card-body p-0">
                                <img class="img-fluid" src="{{$$module_name_singular->featured_image}}" alt="..." />
                                    <div class="d-flex align-items-center">
                                        <div class="p-5">                                            
                                            <h2 href="{{$details_url}}" class="fw-bolder">{{$$module_name_singular->name}}</h2>											                                 
                                            											
                                            <p>{{$$module_name_singular->intro}}</p>

                                            <div class="d-flex align-items-center">
                                            
                                            <p class="bi bi-pencil-fill">
                                                {{__('Written by')}}:
                                                
                                                {!!isset($$module_name_singular->created_by_alias)? $$module_name_singular->created_by_alias : '
                                                '.$$module_name_singular->created_by_name.'
                                                '!!}
                                            </p> 
                                            <img class="rounded-circle" style="width: 25px;" src="{{$$module_name_singular->avatar}}">
                                            
                                            <p>ㅤ</p>
											
											<p class="bi bi-list-ul">
                                                {{__('Category')}}:
											    <a class="btn btn-outline fw-bolder" href="{{route('frontend.categories.show', [encode_id($$module_name_singular->category_id), $$module_name_singular->category->slug])}}">{{$$module_name_singular->category_name}}</a>
											</p>

                                            </div>
											
											<p class="bi bi-tag-fill">
                                                {{__('Tags')}}:
                                                @foreach ($$module_name_singular->tags as $tag)
                                                <a class="btn btn-outline fw-bolder" href="{{route('frontend.tags.show', [encode_id($tag->id), $tag->slug])}}">
                                                {{$tag->name}}
                                                </a>
                                                <!-- text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-200 dark:text-blue-800 -->
                                                @endforeach
                                            </p>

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
					<div class="d-flex justify-content-center w-100 mt-3">
        {{$$module_name->links()}}
    </div>
                </div>
            </section>
            <!-- Call to action section-->
            <section class="py-5 bg-gradient-primary-to-secondary text-white">
                <div class="container px-5 my-5">
                    <div class="text-center">
                        <h2 class="display-4 fw-bolder mb-4">Let's post something together</h2>
                        <a class="btn btn-outline-light btn-lg px-5 py-3 fs-6 fw-bolder" href="contact">{{__('Contact me')}}</a>
                    </div>
                </div>
            </section>
        

@endsection