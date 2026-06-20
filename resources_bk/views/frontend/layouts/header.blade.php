<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- caption -->
    <title>{{ $setting->title }}</title>
    <!-- favicon -->
    <link rel="icon" href="{{ asset('storage/' . $setting->fav_icon) }}" />

    <!-- css link -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/style.css">

    <!-- responsive file -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/responsive.css">

    <!--bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- <link rel="stylesheet" href="{{ asset('frontend') }}/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/plugin/magnific-popup.min.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/plugin/owl.carousel.min.css">
    <!-- font awesome link -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/font-awesome-4.7.0/css/font-awesome.min.css">









</head>

<body>
    <!-- =====Header Section Start===== -->








    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a class="navbar-brand" href="{{ route('welcome') }}">
                    <div class="main__logo__section">
                        <img class="img-fluid" src="{{ asset('storage/' . $setting->logo) }}" alt="">
                    </div>
                </a>
                <div class="navbar-toggle" onclick="toggleMenu()">
                    <div class="toggle-icon"></div>
                    <div class="toggle-icon"></div>
                    <div class="toggle-icon"></div>
                </div>
                <ul class="navbar-menu" id="navbarMenu">
                    <li>
                        <a class="{{ request()->routeIs('welcome') ? 'activate' : '' }} "
                            href="{{ route('welcome') }}">Home</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('project') ? 'activate' : '' }}"
                            href="{{ route('project') }}">Projects</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('gallery') ? 'activate' : '' }}"
                            href="{{ route('gallery') }}">Gallery</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('managing-committee') ? 'activate' : '' }}"
                            href="{{ route('managing-committee') }}">Management</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('project-director') ? 'activate' : '' }}"
                            href="{{ route('project-director') }}">Project Director</a>
                    </li>
                    <li>
                        <a class="{{ request()->routeIs('contact') ? 'activate' : '' }}"
                            href="{{ route('contact') }}">Book Now</a>
                    </li>
                    <li class="login_class">
                        <a class="{{ request()->routeIs('contact') ? 'activate' : '' }} login_btn"
                            href="{{ url('/member/login') }}">login</a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="fixed_footer_menu">
            <ul>
                <li>
                    <a href="{{ route('welcome') }}" class="fixed_footer_menu_link">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <p class="home_text">Home</p>
                    </a>
                </li>


                <li>
                    <a href="tel:{{ $setting->contact_number }}" class="fixed_footer_menu_link">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-phone-call">
                            <path
                                d="M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.94m-1 7.98v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                            </path>
                        </svg>
                        <p>Call</p>
                    </a>
                </li>
                <li>
                    <a href="#offcanvasMenuId" data-bs-toggle="offcanvas" class="fixed_footer_menu_link">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-grid">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <p>Book Now</p>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/member/login') }}" class="fixed_footer_menu_link">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-user">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <p>Login</p>
                    </a>
                </li>

            </ul>
        </div>
    </header>











    <!-- =====Header Section End===== -->
