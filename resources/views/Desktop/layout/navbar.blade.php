<div class="absolute top-0 left-0 z-20 w-full navbar">
    <header class="flex items-center w-full bg-transparent rounded-b-2xl">
        <div class="container">
            <div class="relative flex items-center justify-between">
                <div class="px-4 lg:w-1/2">
                    <a href="{{route('home')}}" class="block py-6 text-lg font-bold text-third">
                        <img src="{{asset('asset/Logo GFI.png')}}" alt="" class="w-1/2 lg:w-[20%]">
                    </a>
                </div>
                <div class="flex items-center px-4 space-x-4">
                    {{-- <div class="flex items-center space-x-4 icon-sosmed lg:absolute lg:right-16">
                        <a href="">
                            <img src="{{ asset('asset/WhatsApp.png') }}" alt="wa" class="w-6 h-6">
                        </a>
                        <a href="">
                            <img src="{{ asset('asset/Instagram Circle.png') }}" alt="IG" class="w-6 h-6">
                        </a>
                    </div> --}}
                    <div class="flex items-center px-4 btn-togel">
                        <button id="hamburger" name="hamburger" class="absolute block right-4 lg:hidden" type="button">
                            <span class="transition duration-300 ease-in-out origin-top-left hamburger-line"></span>
                            <span class="transition duration-300 ease-in-out hamburger-line"></span>
                            <span class="transition duration-300 ease-in-out origin-bottom-left hamburger-line"></span>
                        </button>
                        <nav id="nav-menu" class="hidden absolute py-5 bg-white
                                    shadow-lg rounded-lg max-w-[250px] w-full right-4 top-full lg:block lg:static lg:bg-transparent lg:max-w-full lg:shadow-none
                                    lg:rounded-none lg:mr-20">
                            <ul class="block lg:flex">
                                <li class="group">
                                    <a href="{{route('home')}}"
                                        class="flex py-2 mx-8 text-base  {{ request()->routeIs('home') ? 'text-third': 'text-secondary' }} group-hover:text-third">Home</a>
                                </li>
                                {{--  <li class="group">
                                    <a href="{{route('aboute')}}"
                                        class="flex py-2 mx-8 text-base {{ request()->routeIs('aboute') ? 'text-third': 'text-secondary' }} group-hover:text-third">Tentang Kami</a>
                                </li>  --}}
                                <li class="group">
                                    <a href="{{route('career')}}"
                                        class="flex py-2 mx-8 text-base {{ request()->routeIs('career') ? 'text-third': 'text-secondary' }} group-hover:text-third">Karir</a>
                                </li>
                                <li class="group">
                                    <a href="{{ route('articel') }}"
                                        class="flex py-2 mx-8 text-base {{ request()->routeIs('articel') ? 'text-third': 'text-secondary' }} group-hover:text-third">Artikel</a>
                                </li>
                                <li class="group">
                                    <a href="{{route('ContactUs')}}"
                                        class="flex py-2 mx-8 text-base {{ request()->routeIs('ContactUs') ? 'text-third': 'text-secondary' }} group-hover:text-third">Hubungi kami</a>
                                </li>

                            </ul>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
    </header>
</div>
