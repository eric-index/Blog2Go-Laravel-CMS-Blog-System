<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
                <div class="container px-5">
                    <a class="navbar-brand" href="/"><span class="fw-bolder text-primary">{{ app_name() }}</span></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small fw-bolder">
                            <li class="nav-item"><a class="nav-link" href="/">{{__('Home')}}</a></li>                                                           
                            <li class="nav-item"><a class="nav-link" href="/about">{{__('About')}}</a></li>
                            <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                            <li class="nav-item"><a class="nav-link"></a></li>

                            @guest
                            <li class="nav-item">                            
                                <a class="btn btn-primary fw-bolder" href="{{ route('login') }}">
                                <div class="d-inline-block bi bi-box-arrow-in-right"></div>
                                    {{__('Login')}}                                
                                </a>
                            </li>
                            
                            <li class="nav-item"><a class="nav-link"></a></li>

                            @if(user_registration())
                            <li class="nav-item">
                                <a class="btn btn-primary fw-bolder" href="{{ route('register') }}">
                                <div class="d-inline-block bi bi-person-circle"></div>
                                    {{__('Register')}}
                                </a>
                            </li>
                            @endif
                            @else

                            <li class="nav-item"><a class="nav-link"></a></li>

                            @endguest

                            @auth
                            
                    <div class=" "  aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">

                        @can('view_backend')  
                        
                        
                        
                            

                        <a class="btn btn-light fw-bolder" href="{{ route('backend.dashboard') }}">
                        <div class="d-inline-block bi bi-speedometer2"></div>
                                {{__('Dashboard')}}                                
                        </a>
                        @endif      
                        
                        
                        <a class="btn btn-light fw-bolder" href="{{ route('frontend.users.profile', encode_id(auth()->user()->id)) }}">
                            <div class="d-inline-block bi bi-person-circle"></div>
                            {{ Auth::user()->name }}
                        </a>
                                                                        
                        <a class="btn btn-light fw-bolder" href="{{ route('frontend.users.profileEdit', encode_id(auth()->user()->id)) }}">
                        <div class="d-inline-block bi bi-gear"></div>
                                    {{__('Settings')}}                                
                        </a>
                                                   
                                <a class="btn btn-primary fw-bolder" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="d-inline-block bi bi-box-arrow-in-left"></div>
                                    {{__('Logout')}}                                
                                </a>
                            

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            {{ csrf_field() }}
                        </form>
                    @endauth
                        </ul>
                    </div>
                </div>
</nav>