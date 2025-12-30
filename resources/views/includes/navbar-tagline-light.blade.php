<!-- resources/views/includes/navbar-tagline-light.blade.php -->

<!-- TAGLINE START-->
<div class="tagline bg-slate-100 dark:bg-slate-800">
    <div class="container relative">
        <div class="grid grid-cols-1">
            <div class="flex justify-center">
                <span class="text-[16px]">Inform the best course offers with discounts up to 60%, <a href=""
                        class="hover:text-violet-600 font-semibold">get it now</a> 🔥</span>
            </div>
        </div>
    </div><!--end container-->
</div><!--end tagline-->
<!-- TAGLINE END-->

<!-- Start Navbar -->
<nav id="topnav" class="defaultscroll is-sticky tagline-height">
    <div class="container relative">
        <!-- Start Logo container-->
        <a class="logo" href="{{ url('/') }}">
            <span class="inline-block dark:hidden">
                <img src="{{ asset('assets/images/logo-dark.png') }}" class="l-dark" height="24" alt="">
                <img src="{{ asset('assets/images/logo-light.png') }}" class="l-light" height="24" alt="">
            </span>
            <img src="{{ asset('assets/images/logo-light.png') }}" height="24" class="hidden dark:inline-block"
                alt="">
        </a>
        <!-- End Logo container-->

        <!-- Start Mobile Toggle -->
        <div class="menu-extras">
            <div class="menu-item">
                <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
            </div>
        </div>
        <!-- End Mobile Toggle -->

        <!--Login button Start-->
        <ul class="buy-button list-none mb-0">
            <li class="inline-block relative me-1">
                <button class="text-[20px]" onclick="navbarSearch.showModal()" type="button">
                    <i class="iconoir-search align-middle login-btn-primary"></i>
                    <i class="iconoir-search text-white align-middle login-btn-light"></i>
                </button>
            </li>

            <li class="dropdown inline-block relative">
                <button data-dropdown-toggle="dropdown"
                    class="dropdown-toggle size-8 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center rounded-full bg-violet-600 border border-violet-600 text-white"
                    type="button">
                    <i data-feather="shopping-cart" class="size-4"></i>
                </button>
                <!-- Dropdown menu -->
                <div class="dropdown-menu absolute end-0 m-0 mt-4 z-10 w-60 rounded-md bg-white dark:bg-slate-900 shadow dark:shadow-gray-800 hidden"
                    onclick="event.stopPropagation();">
                    <ul class="py-3 text-start" aria-labelledby="dropdownDefault">
                        <li class="px-3">Your shopping cart is empty.</li>
                    </ul>
                </div>
            </li>

            <li class="dropdown inline-block relative">
                <button data-dropdown-toggle="dropdown" class="dropdown-toggle items-center" type="button">
                    <span
                        class="size-8 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center rounded-full bg-violet-600 border border-violet-600 text-white"><img
                            src="{{ asset('assets/images/team/1.jpg') }}" class="rounded-full size-[30px]"
                            alt=""></span>
                </button>
                <!-- Dropdown menu -->
                <div class="dropdown-menu absolute end-0 m-0 mt-4 z-10 w-44 rounded-md overflow-hidden bg-white dark:bg-slate-900 shadow dark:shadow-gray-700 hidden"
                    onclick="event.stopPropagation();">
                    <ul class="py-2 text-start">
                        <li>
                            <a href=""
                                class="flex items-center font-medium py-2 px-4 dark:text-white/70 hover:text-violet-600 dark:hover:text-white"><i
                                    data-feather="user" class="size-4 me-2"></i>Profile</a>
                        </li>
                        <li>
                            <a href=""
                                class="flex items-center font-medium py-2 px-4 dark:text-white/70 hover:text-violet-600 dark:hover:text-white"><i
                                    data-feather="settings" class="size-4 me-2"></i>Settings</a>
                        </li>
                        <li class="border-t border-gray-100 dark:border-gray-800 my-2"></li>
                        <li>
                            <a href=""
                                class="flex items-center font-medium py-2 px-4 dark:text-white/70 hover:text-violet-600 dark:hover:text-white"><i
                                    data-feather="lock" class="size-4 me-2"></i>Lockscreen</a>
                        </li>
                        <li>
                            <a href=""
                                class="flex items-center font-medium py-2 px-4 dark:text-white/70 hover:text-violet-600 dark:hover:text-white"><i
                                    data-feather="log-out" class="size-4 me-2"></i>Logout</a>
                        </li>
                    </ul>
                </div>
            </li><!--end dropdown-->
        </ul>
        <!--Login button End-->

        <div id="navigation">
            <!-- Navigation Menu-->
            <ul class="navigation-menu justify-start nav-light">
                <li class="has-submenu parent-parent-menu-item">
                    <a href="javascript:void(0)">Home</a><span class="menu-arrow"></span>

                    <ul class="submenu megamenu">
                        <li>
                            <ul>
                                <li>
                                    <a href="{{ url('/') }}" class="sub-menu-item">
                                        <div class="min-[992px]:text-center">
                                            <span class="hidden min-[992px]:block"><img
                                                    src="{{ asset('assets/images/demos/1.png') }}"
                                                    class="img-fluid rounded shadow-md" alt=""></span>
                                            <span class="min-[992px]:mt-2 block">Hero One</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <ul>
                                <li>
                                    <a href="{{ url('/index-two') }}" class="sub-menu-item">
                                        <div class="min-[992px]:text-center">
                                            <span class="hidden min-[992px]:block"><img
                                                    src="{{ asset('assets/images/demos/2.png') }}"
                                                    class="img-fluid rounded shadow-md" alt=""></span>
                                            <span class="min-[992px]:mt-2 block">Hero Two</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <ul>
                                <li>
                                    <a href="{{ url('/index-three') }}" class="sub-menu-item">
                                        <div class="min-[992px]:text-center">
                                            <span class="hidden min-[992px]:block"><img
                                                    src="{{ asset('assets/images/demos/3.png') }}"
                                                    class="img-fluid rounded shadow-md" alt=""></span>
                                            <span class="min-[992px]:mt-2 block">Hero Three</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <ul>
                                <li>
                                    <a href="{{ url('/index-four') }}" class="sub-menu-item">
                                        <div class="min-[992px]:text-center">
                                            <span class="hidden min-[992px]:block"><img
                                                    src="{{ asset('assets/images/demos/4.png') }}"
                                                    class="img-fluid rounded shadow-md" alt=""></span>
                                            <span class="min-[992px]:mt-2 block">Hero Four</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <ul>
                                <li>
                                    <a href="{{ url('/index-five') }}" class="sub-menu-item">
                                        <div class="min-[992px]:text-center">
                                            <span class="hidden min-[992px]:block"><img
                                                    src="{{ asset('assets/images/demos/5.png') }}"
                                                    class="img-fluid rounded shadow-md" alt=""></span>
                                            <span class="min-[992px]:mt-2 block">Hero Five</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="has-submenu parent-parent-menu-item">
                    <a href="javascript:void(0)">Courses</a><span class="menu-arrow"></span>
                    <ul class="submenu">
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Grid Courses </a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/grid') }}" class="sub-menu-item">Grid Listing</a></li>
                                <li><a href="{{ url('/grid-sidebar') }}" class="sub-menu-item">Grid Sidebar </a></li>
                            </ul>
                        </li>
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> List Courses </a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/list') }}" class="sub-menu-item">List Listing</a></li>
                                <li><a href="{{ url('/list-sidebar') }}" class="sub-menu-item">List Sidebar </a></li>
                            </ul>
                        </li>
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Video Courses </a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/youtube-listing') }}" class="sub-menu-item">Youtube Listing</a>
                                </li>
                                <li><a href="{{ url('/video-listing') }}" class="sub-menu-item">Video Listing</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Courses Detail</a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/course-detail') }}" class="sub-menu-item">Courses Detail</a>
                                </li>
                                <li><a href="{{ url('/course-detail-two') }}" class="sub-menu-item">Courses Detail
                                        Two</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li><a href="{{ url('/aboutus') }}" class="sub-menu-item">About Us</a></li>

                <li class="has-submenu parent-parent-menu-item">
                    <a href="javascript:void(0)">Pages</a><span class="menu-arrow"></span>
                    <ul class="submenu">
                        <li><a href="{{ url('/features') }}" class="sub-menu-item">Features</a></li>
                        <li><a href="{{ url('/pricing') }}" class="sub-menu-item">Pricing</a></li>
                        <li><a href="{{ url('/instructors') }}" class="sub-menu-item">Instructors</a></li>
                        <li><a href="{{ url('/faqs') }}" class="sub-menu-item">Faqs</a></li>
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Auth Pages </a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/login') }}" class="sub-menu-item">Login</a></li>
                                <li><a href="{{ url('/signup') }}" class="sub-menu-item">Signup</a></li>
                                <li><a href="{{ url('/forgot-password') }}" class="sub-menu-item">Reset Password</a>
                                </li>
                                <li><a href="{{ url('/verification-code') }}" class="sub-menu-item">Verification
                                        Code</a></li>

                            </ul>
                        </li>
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Blog </a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/blogs') }}" class="sub-menu-item"> Blogs</a></li>
                                <li><a href="{{ url('/blog-sidebar') }}" class="sub-menu-item"> Blog Sidebar</a></li>
                                <li><a href="{{ url('/blog-detail') }}" class="sub-menu-item"> Blog Detail</a></li>
                            </ul>
                        </li>
                        <li class="has-submenu parent-menu-item"><a href="javascript:void(0)"> Special </a><span
                                class="submenu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="{{ url('/comingsoon') }}" class="sub-menu-item">Comingsoon</a></li>
                                <li><a href="{{ url('/maintenance') }}" class="sub-menu-item">Maintenance</a></li>
                                <li><a href="{{ url('/404') }}" class="sub-menu-item">404! Error</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li><a href="{{ url('/contactus') }}" class="sub-menu-item">Contact Us</a></li>

                {{-- @auth --}}
                {{-- تحققي من الدور لو هتستخدمي role --}}
                {{-- @if (Auth::user()->role == 'admin' || Auth::user()->role == 'teacher') --}}
                <li class="has-submenu parent-parent-menu-item">
                    <a href="javascript:void(0)">Dashboard</a><span class="menu-arrow"></span>
                    <ul class="submenu">
                        <li><a href="{{ url('/dashboard/courses') }}" class="sub-menu-item"> إدارة الكورسات</a>
                        </li>
                        <li><a href="#" class="sub-menu-item">متابعة أرباح وعمولات</a></li>
                        <li><a href="#" class="sub-menu-item">إدارة الطلاب </a>
                        </li>
                        <li><a href="#" class="sub-menu-item">إصدار أكواد خصم</a></li>
                        <li><a href="#" class="sub-menu-item"> تقييمات الكورسات</a></li>
                    </ul>
                </li>
                {{-- @endif --}}
                {{-- @endauth --}}
            </ul><!--end navigation menu-->
        </div><!--end navigation-->
    </div><!--end container-->
</nav><!--end header-->
<!-- End Navbar -->
