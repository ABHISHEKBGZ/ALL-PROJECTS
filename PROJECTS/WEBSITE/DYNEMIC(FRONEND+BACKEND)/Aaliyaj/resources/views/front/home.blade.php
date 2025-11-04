{{-- @extends('front.layouts.app') --}}

<!DOCTYPE html>
  <html class="no-js" lang="en_AU">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Aaliyas | Find Best Jobs</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no" />
    <meta name="HandheldFriendly" content="True" />
    <meta name="pinterest" content="nopin" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css" integrity="sha512-Fm8kRNVGCBZn0sPmwJbVXlqfJmPC13zRsMElZenX6v721g/H7OukJd8XzDEBRQ2FSATK8xNF9UYvzsCtUpfeJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}" />
      <style>
        a{
          color:rgb(68, 136, 232);
        }

        /* Bottom Navigation Styles */
        @media (max-width: 767px) {
            .mobile-bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #ffffff;
                border-top: 1px solid #e9ecef;
                box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 10px 0;
                z-index: 1050;
            }

            .bottom-nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-decoration: none;
                color: #6c757d;
                font-size: 12px;
                font-weight: 500;
                transition: all 0.3s ease;
                padding: 5px;
                min-width: 60px;
            }

            .bottom-nav-item:hover,
            .bottom-nav-item.active {
                color: #007bff;
                transform: translateY(-2px);
            }

            .bottom-nav-item i {
                font-size: 18px;
                margin-bottom: 4px;
            }

            .bottom-nav-item span {
                font-size: 10px;
            }

            /* Adjust body padding to account for bottom nav */
            body {
                padding-bottom: 70px !important;
            }

            /* Floating Action Button Styles - Mobile Only */
            @media (max-width: 767px) {
                .mobile-fab {
                    position: fixed;
                    bottom: 90px;
                    right: 20px;
                    z-index: 1040;
                }

            .fab-main {
                width: 56px;
                height: 56px;
                border-radius: 50%;
                background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
                border: none;
                color: white;
                font-size: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 12px rgba(0,123,255,0.4);
                transition: all 0.3s ease;
                cursor: pointer;
                position: relative;
                z-index: 1041;
            }

            .fab-main:hover {
                transform: scale(1.1);
                box-shadow: 0 6px 16px rgba(0,123,255,0.5);
            }

            .fab-main.active {
                transform: rotate(45deg);
            }

            .fab-menu {
                position: absolute;
                bottom: 70px;
                right: 0;
                display: flex;
                flex-direction: column;
                gap: 10px;
                opacity: 0;
                visibility: hidden;
                transform: translateY(20px);
                transition: all 0.3s ease;
            }

            .fab-menu.active {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .fab-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                background: white;
                color: #495057;
                text-decoration: none;
                border-radius: 25px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.15);
                font-size: 14px;
                font-weight: 500;
                white-space: nowrap;
                transition: all 0.3s ease;
                min-width: 140px;
                justify-content: flex-start;
            }

            .fab-item:hover {
                transform: translateX(-5px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                color: #007bff;
            }

            .fab-item i {
                font-size: 16px;
                min-width: 16px;
            }

            .fab-item.logout {
                color: #dc3545;
            }

            .fab-item.logout:hover {
                color: #dc3545;
                background: #f8d7da;
            }
        }
        }
        @media (min-width: 800px) {
            .mobile-fab {
                display: none !important;
            }
            .mobile-bottom-nav{
                display: none !important;
            }
        }
      </style>
    <!-- Fav Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="#" />
  </head>
  <body data-instant-intensity="mousedown">
    <header>
      <nav class="navbar navbar-expand-lg navbar-light bg-white shadow ">
        <div class="container header-container">
          <div class="logo">
              @if (!Auth::check())
                <div class="logo-icon  m-2">
                      <i class="fas fa-hands-helping"></i>
                </div>
              @elseif (Auth::check())
                <a href="{{ route('account.profile') }}">
                  <div class="logo-icon  m-2">
                    @if (Auth::user()->image != '')
                      <img src="{{ asset('profile_pic/thumb/'.Auth::user()->image) }}" alt="avatar"  class="rounded-circle img-fluid" style="width: 150px;">
                    @else
                      <img src="data:image/png;base64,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" alt="avatar"  class="rounded-circle img-fluid" style="width: 2.9rem; height:2.9rem;">
                    @endif
                  </div>
                </a>
              @endif
              <a class="navbar-brand" href="{{ route('home') }}">Aaliyas</a>
          </div>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <nav>
              <ul class="mx-5">
                <li  class="nav-item"><a  href="{{ route('home') }}">Home</a></li>
                <li  class="nav-item"><a href="{{ route('jobs') }}">Find Services</a></li>
                @if (!Auth::check())
                    <li  class="nav-item"><a href="{{ route('list.professional') }}">Professionals</a></li>
                @elseif (Auth::user()->role == 'user')
                  <li  class="nav-item"><a href="{{ route('list.professional') }}">Professionals</a></li>
                @elseif(Auth::user()->role == 'workperson')
                @else
                    <li  class="nav-item"><a href="{{ route('list.professional') }}">Professionals</a></li>
                     
                @endif
                <li  class="nav-item"><a href="#">How It Works</a></li>
                <li  class="nav-item"><a href="{{ route('contact.form') }}">Contact</a></li>
              </ul>
            </nav>
            <div class="header-buttons" style="margin-left:50px;">
                {{-- it is for professional --}}
               {{-- @if(!Auth::check())	
                    
               @else
                @if (Auth::user()->role == 'user')
                    <a href="{{ route('list.professional') }}">Professionals</a>
                @elseif(Auth::user()->role == 'workperson')
                @else
                    <a href="{{ route('list.professional') }}">Professionals</a>
                @endif
               @endif --}}


              @if(!Auth::check())	
                  <a  class="btn btn-outline" href="{{ route('account.login') }}" type="submit"><i class="fas fa-sign-in-alt"></i>Login</a>
              @else
                  @if (Auth::user()->role == 'admin')
                        <a class="btn btn-outline" href="{{ route('admin.dashboard') }}" type="submit">Admin</a>
                  @else
                      @if (Auth::user()->role == 'creater')
                          <a class="btn btn-outline" href="{{ route('admin.dashboard') }}" type="submit">Creator</a>
                      @endif  
                  @endif
                  <a class="btn btn-outline" href="{{ route('account.profile') }}" type="submit">Account</a>
              @endif		
              @if (!Auth::check())
                <a class="btn btn-primary" href="{{ route('account.registration') }}"><i class="fas fa-user-plus"></i> Register</a>
              @elseif(Auth::user()->role == 'admin')
              @elseif(Auth::user()->role == 'creater')
              @elseif (Auth::user()->role == 'workperson')
                <a class="btn btn-primary" href="{{ route('account.createJob') }}" type="submit">Post a Job</a>
              @endif
            </div>
          </div>
        </div>
      </nav>
    </header>

    @if(!Auth::check())	
    <input type="text" name="location" placeholder="Add Your location" class="form-control" >
    @else
        <input type="text" name="location" placeholder="location" class="form-control" value="{{ $user->location }}">
    @endif
    
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text lg">
                    <h1>YOUR HOME IS UNDER YOUR <span> SUPERVIS<span id="text">ION</span></span></h1>
                    <div>
                        <input type="number" name="speed" id="speed" value="2" min="1" max="10" step="1" style="display:none">
                    </div>
                    <p>Connect with skilled electricians, mechanics, plumbers, and other service providers in your neighborhood. Quality service at your convenience.</p>
                    <div class="hero-buttons">
                        <a class="btn btn-outline" href="{{ route('jobs') }}"><i class="fas fa-search"></i> Find Services</a>
                        @if (Auth::check())
                        <a class="btn btn-secondary" href="{{ route('account.myJobs') }}"><i class="fas fa-tools"></i> My Jobs</a>
                        @else
                            <a class="btn btn-secondary" href="{{ route('account.registration') }}"><i class="fas fa-tools"></i> Join as Professional</a>
                        @endif
                    </div>
                </div>
                <div class="hero-image d-flex ">
                    <div id="carouselExampleIndicators" class="carousel slide">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                            <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Professionals">
                            </div>
                            <div class="carousel-item">
                            <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Professionals">
                            </div>
                            <div class="carousel-item">
                            <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Professionals">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-1 py-5 "> 
        <div class="container">
            <form action="{{ route('jobs') }}" method="GET">
                <div class="row">
                    <div class="col-md-5 mb-5 mb-sm-5 mb-lg-0 d-flex" style="margin:auto;">
                        <input  type="text" class="form-control" name="location" id="location" placeholder="SEARCH SERVICE BY THE LOCATION" required style="border:1px solid black; border-radius:10px 0px 0px 10px; border-right:none;"><button type="submit" class="btn" style="border:1px solid black; border-radius:0px 10px 10px 0px; border-left:none;"><i class="fas fa-search"></i></button>
                    </div>
                </div> 
            </form>           
        </div>
    </section>

  
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Services</h2>
                <p class="section-subtitle">Find skilled professionals for all your home and business needs</p>
            </div>

            {{-- Desktop Carousel --}}
            <div id="carouselDesktop" class="carousel slide d-none d-md-block" data-bs-interval="false">
                <div class="carousel-inner">
                    @foreach ($categories->chunk(8) as $key => $chunk) {{-- 8 cards per desktop slide --}}
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <div class="row">
                                @foreach ($chunk as $category)
                                    <div class="col-md-3">
                                        <div class="category-card my-2 text-center">
                                            <p style="display:flex; justify-content:center; align-items:center; text-align:center; padding:5px; background-color:rgb(49,49,247); width:25px; height:25px; border-radius:50%; color:#fff; margin:auto 0 10px 0;">
                                                {{ $category->id }}
                                            </p>
                                            <div class="category-icon">
                                                <i class="{{ $category->name == 'electrician' ? 'fas fa-bolt' : 'fas fa-briefcase' }}"></i>
                                            </div>
                                            <h3 class="pb-2">{{ $category->name }}</h3>
                                            <a class="btn btn-outline" href="{{ route('jobs').'?category='.$category->id }}">
                                                Find {{ $category->name }}
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDesktop" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselDesktop" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>

            {{-- Mobile Carousel --}}
            <div id="carouselMobile" class="carousel slide d-block d-md-none" data-bs-interval="false">
                <div class="carousel-inner">
                    @foreach ($categories->chunk(4) as $key => $chunk) {{-- 4 cards per mobile slide --}}
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <div class="row">
                                @php
                                    $cards = $chunk->toArray();
                                    $totalCards = count($cards);
                                    $needed = 4 - $totalCards; // placeholders if less than 4
                                @endphp

                                @foreach ($chunk->chunk(2) as $subChunk) {{-- 2 cards per row --}}
                                    <div class="row mb-2">
                                        @foreach ($subChunk as $category)
                                            <div class="col-6">
                                                <div class="category-card my-2 text-center">
                                                    <p style="display:flex; justify-content:center; align-items:center; text-align:center; padding:5px; background-color:rgb(49,49,247); width:25px; height:25px; border-radius:50%; color:#fff; margin:auto 0 10px 0;">
                                                        {{ $category->id }}
                                                    </p>
                                                    <div class="category-icon">
                                                        <i class="{{ $category->name == 'electrician' ? 'fas fa-bolt' : 'fas fa-briefcase' }}"></i>
                                                    </div>
                                                    <h3 class="pb-2">{{ $category->name }}</h3>
                                                    <a class="btn btn-outline" href="{{ route('jobs').'?category='.$category->id }}">
                                                        Find {{ $category->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- Fill placeholders in last row if needed --}}
                                        @if ($loop->last && $needed > 0)
                                            @for ($i = 0; $i < $needed; $i++)
                                                <div class="col-6">
                                                    <div class="category-card category-placeholder my-2"></div>
                                                </div>
                                            @endfor
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselMobile" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselMobile" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

    

    <section class="featured-services py-5">
        <div class="container">
            <h2 class="section-title mb-4 text-center">Featured Services</h2>

            <div class="services-carousel">
                @if ($featuredJobs->isNotEmpty())
                    <div class="carousel-wrapper">
                        @foreach ($featuredJobs as $featuredJob)
                            <div class="service-card">
                                <h5 class="title">{{ $featuredJob->title }}</h5>
                                <p class="desc">{{ Str::words(strip_tags($featuredJob->description), 6, '...') }}</p>
                                <div class="info">
                                    <span><i class="fa fa-clock-o"></i> {{ $featuredJob->jobType->name }}</span>
                                    <span><i class="fa fa-map-marker"></i> {{ $featuredJob->location }}</span>
                                    @if (!is_null($featuredJob->salary))
                                        <span><i class="fa fa-usd"></i> {{ $featuredJob->salary }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('jobDetail', $featuredJob->id) }}" class="btn btn-outline mt-2">Details</a>
                            </div>
                        @endforeach
                        @php
                            $totalCards = count($featuredJobs);
                            $remainder = $totalCards % 4;
                            if ($remainder > 0) $placeholders = 4 - $remainder;
                        @endphp
                        @if(isset($placeholders))
                            @for($i=0; $i<$placeholders; $i++)
                                <div class="service-card placeholder"></div>
                            @endfor
                        @endif
                    </div>
                @else
                    <p class="text-center">No Featured Jobs Found</p>
                @endif
            </div>
        </div>
    </section>

    <section class="join-section " >
        
        <div class="container" >
            <h2>Join Our Community Today</h2>
            <p>Whether you need a service or provide one, we connect local professionals with customers in your area</p>
            <div class="join-buttons">
                {{-- <a class="btn btn-secondary" style="font-size: 18px; padding: 15px 30px;"  href="{{ route('jobs') }}">
                    <i class="fas fa-search"></i> Find a Service Professional
                </a> --}}
                <a class="btn btn-secondary" style="font-size: 18px; padding: 15px 30px;"  href="{{ route('jobs') }}">
                    <i class="fas fa-search"></i> Find a Service Professional
                </a> 
                @if (Auth::check())
                @else
                <a class="btn btn-outline" style="background: white; color: var(--primary); font-size: 18px; padding: 15px 30px;"  href="{{ route('account.registration') }}">
                    <i class="fas fa-tools"></i> Register as a Professional
                </a>
                @endif
            </div>
        </div>
    </section>


    <section class="section how-it-works">
        <div class="container">
            <div class="section-header text-center">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Simple steps to get your service done</p>
            </div>

            <!-- ✅ Mobile Carousel -->
            <div class="steps d-block d-md-none">
            <div id="howitworksCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                <div class="carousel-indicators howitworks-indicators">
                <button type="button" data-bs-target="#howitworksCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#howitworksCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#howitworksCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#howitworksCarousel" data-bs-slide-to="3"></button>
                </div>

                <div class="carousel-inner howitworks-inner">
                <div class="carousel-item active">
                    <div class="step text-center">
                    <div class="step-number">1</div>
                    <div class="step-icon"><i class="fas fa-search"></i></div>
                    <h3>Search Services</h3>
                    <p>Find the service you need in your local area</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="step text-center">
                    <div class="step-number">2</div>
                    <div class="step-icon"><i class="fas fa-user-check"></i></div>
                    <h3>Choose Professional</h3>
                    <p>View profiles, ratings, and reviews to select the right pro</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="step text-center">
                    <div class="step-number">3</div>
                    <div class="step-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>Book Appointment</h3>
                    <p>Schedule a convenient time for the service</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="step text-center">
                    <div class="step-number">4</div>
                    <div class="step-icon"><i class="fas fa-handshake"></i></div>
                    <h3>Get Service Done</h3>
                    <p>Enjoy quality service from local professionals</p>
                    </div>
                </div>
                </div>
            </div>
            </div>

            <!-- ✅ Desktop Grid -->
            <div class="steps d-none d-md-flex justify-content-between">
            <div class="step text-center">
                <div class="step-number">1</div>
                <div class="step-icon"><i class="fas fa-search"></i></div>
                <h3>Search Services</h3>
                <p>Find the service you need in your local area</p>
            </div>
            <div class="step text-center">
                <div class="step-number">2</div>
                <div class="step-icon"><i class="fas fa-user-check"></i></div>
                <h3>Choose Professional</h3>
                <p>View profiles, ratings, and reviews to select the right pro</p>
            </div>
            <div class="step text-center">
                <div class="step-number">3</div>
                <div class="step-icon"><i class="fas fa-calendar-check"></i></div>
                <h3>Book Appointment</h3>
                <p>Schedule a convenient time for the service</p>
            </div>
            <div class="step text-center">
                <div class="step-number">4</div>
                <div class="step-icon"><i class="fas fa-handshake"></i></div>
                <h3>Get Service Done</h3>
                <p>Enjoy quality service from local professionals</p>
            </div>
            </div>

        </div>
    </section>



    {{-- <section class="section how-it-works">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">How It Works</h2>
                <p class="section-subtitle">Simple steps to get your service done</p>
            </div>
            <div class="steps">
                <div id="carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators " style="background-color: #e9edf1; padding-bottom:10px;">
                        <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 4"></button>
                    </div>
                    <div class="carousel-inner" style="height:250px;">
                       <div class="carousel-item active">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-icon">
                                <i class="fas fa-search"></i>
                                </div>
                                <h3>Search Services</h3>
                                <p>Find the service you need in your local area</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="step">
                                <div class="step-number">2</div>
                                <div class="step-icon">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <h3>Choose Professional</h3>
                                <p>View profiles, ratings, and reviews to select the right pro</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="step">
                                <div class="step-number">3</div>
                                <div class="step-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <h3>Book Appointment</h3>
                                <p>Schedule a convenient time for the service</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                             <div class="step">
                                <div class="step-number">4</div>
                                <div class="step-icon">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <h3>Get Service Done</h3>
                                <p>Enjoy quality service from local professionals</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <h5 style="text-align: center; background-color:rgb(213, 213, 230);">Consumer Review</h5>
    <div class="testimonial-container" style="height: 400px; border:1px solid black;">
        <div class="progress-bar"></div>
        <div class="fas fa-quote-right fa-quote"></div>
        <div class="fas fa-quote-left fa-quote"></div>
        <p class="testimonial">
            I've worked with literally hundreds of HTML/CSS developers and I have to
            say the top spot goes to this guy. This guy is an amazing developer. He
            stresses on good, clean code and pays heed to the details. I love
            developers who respect each and every aspect of a throughly thought out
            design and do their best to put it in code. He goes over and beyond and
            transforms ART into PIXELS - without a glitch, every time.
        </p>
        <div class="user">
            <img
            src="https://randomuser.me/api/portraits/women/46.jpg"
            alt="user"
            class="user-image"
            />
            <div class="user-details">
            <h4 class="username">Abhishek</h4>
            <p class="role">Software enginner</p>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation for Mobile -->
    <nav class="mobile-bottom-nav">
        <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="fa fa-home"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('jobs') }}" class="bottom-nav-item {{ request()->routeIs('jobs') ? 'active' : '' }}">
            <i class="fa fa-search"></i>
            <span>Services</span>
        </a>
        <a href="{{ route('list.professional') }}" class="bottom-nav-item {{ request()->routeIs('list.professional') ? 'active' : '' }}">
            <i class="fa fa-users"></i>
            <span>Professionals</span>
        </a>
        @if(Auth::check())
        <a href="{{ route('account.profile') }}" class="bottom-nav-item {{ request()->routeIs('account.profile') ? 'active' : '' }}">
            <i class="fa fa-user"></i>
            <span>Account</span>
        </a>
        @else
        <a href="{{ route('contact.form') }}" class="bottom-nav-item {{ request()->routeIs('contact.form') ? 'active' : '' }}">
            <i class="fa fa-envelope"></i>
            <span>Contact</span>
        </a>
        @endif
    </nav>

    @if(Auth::check())
    <!-- Floating Action Button for Mobile -->
    <div class="mobile-fab">
        <button class="fab-main" id="fab-main">
            <i class="fa fa-plus"></i>
        </button>
        <div class="fab-menu" id="fab-menu">
            @if(Auth::user()->role == 'user')
                <a href="{{ route('account.myJobApplications') }}" class="fab-item">
                    <i class="fa fa-briefcase"></i>
                    <span>Jobs Applied</span>
                </a>
                <a href="{{ route('account.savedJobs') }}" class="fab-item">
                    <i class="fa fa-heart"></i>
                    <span>Saved Jobs</span>
                </a>
            @else
                <a href="{{ route('account.createJob') }}" class="fab-item">
                    <i class="fa fa-plus-circle"></i>
                    <span>Post Service</span>
                </a>
                <a href="{{ route('account.myJobs') }}" class="fab-item">
                    <i class="fa fa-list"></i>
                    <span>My Services</span>
                </a>
                <a href="{{ route('account.myJobApplications') }}" class="fab-item">
                    <i class="fa fa-briefcase"></i>
                    <span>Applied</span>
                </a>
                <a href="{{ route('account.wallet') }}" class="fab-item">
                    <i class="fa fa-wallet"></i>
                    <span>Wallet</span>
                </a>
                <a href="{{ route('account.savedJobs') }}" class="fab-item">
                    <i class="fa fa-heart"></i>
                    <span>Saved</span>
                </a>
                <a href="{{ route('bank-details.show') }}" class="fab-item">
                    <i class="fa fa-bank"></i>
                    <span>Bank Details</span>
                </a>
            @endif
            <a href="{{ route('account.profile') }}" class="fab-item">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
            <a href="{{ route('account.logout') }}" class="fab-item logout">
                <i class="fa fa-sign-out"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    @endif

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Khojmitra</h3>
                    <p>Connecting skilled professionals with local customers for reliable and convenient services.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#">Electrical Services</a></li>
                        <li><a href="#">Auto Mechanics</a></li>
                        <li><a href="#">Plumbing</a></li>
                        <li><a href="#">Painting</a></li>
                        <li><a href="#">Carpentry</a></li>

                        @if(Auth::check())
                            @if(Auth::user()->role == 'user' || Auth::user()->role == 'workpersion')
                                <li><a href="{{ route('Query.page') }}">Help</a></li>
                            @elseif(Auth::user()->role == 'Admin' || Auth::user()->role == 'creater')
                                <li><a href="{{ route('Query.page') }}">Help</a></li>
                            {{-- @else
                                <li><a href="{{ route('Query.page',$user->id) }}">Help</a></li> --}}
                            @endif
                        @else
                            <li><a href="{{ route('Query.page') }}">Help</a></li>
                        @endif
                        @if(Auth::check())
                            @if(Auth::user()->role == 'user' || Auth::user()->role == 'workpersion')
                                <li><a href="{{ route('Review.page',$user->id) }}">Review</a></li>
                            @elseif(Auth::user()->role == 'Admin' || Auth::user()->role == 'creater')
                                <li><a href="{{ route('Review.page',$user->id) }}">Review</a></li>
                            @endif
                        @else
                            <li><a href="#">Review</a></li>
                        @endif
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>For Professionals</h3>
                    <ul>
                        <li><a href="#">Join as Professional</a></li>
                        <li><a href="{{ route('list.professional') }}">Professionals</a></li>
                        <li><a href="#">Service Areas</a></li>
                        <li><a href="#">Resources</a></li>
                        <li><a href="{{ route('contact.form')  }}">Contact</a></li>
                        <li><a href="{{ route('complaint.form')  }}">Complaint</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Service Street, City</li>
                        <li><i class="fas fa-phone"></i> (+91) 9572616459</li>
                        <li><i class="fas fa-envelope"></i> support@Khojmintra.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 10AM-05PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Khojmitra. All rights reserved. | Designed with <i class="fas fa-heart" style="color:#f97316;"></i> for Local Communities</p>
            </div>
        </div>
    </footer>

  <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.5.1.3.min.js') }}"></script>
  <script src="{{ asset('assets/js/instantpages.5.1.0.min.js') }}"></script>
  <script src="{{ asset('assets/js/lazyload.17.6.0.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js" integrity="sha512-YJgZG+6o3xSc0k5wv774GS+W1gx0vuSI/kr0E0UylL/Qg/noNspPtYwHPN9q6n59CTR/uhgXfjDXLTRI+uIryg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>

 <script>
    $('.textaria').trumbowyg();

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Floating Action Button functionality
    $('#fab-main').on('click', function() {
        $(this).toggleClass('active');
        $('#fab-menu').toggleClass('active');
    });

    // Close FAB menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.mobile-fab').length) {
            $('#fab-main').removeClass('active');
            $('#fab-menu').removeClass('active');
        }
    });

    // $("#profilePi").submit(function(e) {
    //     e.preventDefault();
    // });

    // $("#profilePicForm").submit(function(e) {
    //     e.preventDefault();

    //     var formData = new FormData(this);

    //     $.ajax({
    //         url: '{{ route("account.updateProfilePic") }}',
    //         type: 'post',
    //         data: formData,
    //         dataType: 'json',
    //         contentType: false,
    //         processData: false,
    //         success: function(response){
    //         if(response.status == false){
    //             var errors = response.errors;
    //             if(errors.image){
    //             $("#image-error").html(errors.image)
    //             }
    //         }else{
    //             window.location.href = '{{ url()->current() }}';
    //         }
    //         }
    //     });
    // });



 </script>
</body>
</html>