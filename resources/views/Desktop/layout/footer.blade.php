<section class="p-4 lg:pt-7 bg-wh1">
        <div class="container lg:flex lg:justify-between lg:items-center lg:space-x-4">
            <div class="flex justify-center py-4 lg:w-2/5">
                <img src="{{asset('asset/Logo GFI.png')}}" alt="" class="w-full">
            </div>
            <div class="flex justify-between px-4 text-primary gap-x-3 lg:justify-evenly lg:w-1/2">
                <div class="text-xl">
                    <p class="font-bold lg:text-xl">Menu :</p>
                    <ul class="pt-5 space-y-2 lg:text-base ">
                        <li><a href="{{ Route('home') }}" class="hover:text-third">Home</a></li>
                        <li><a href="{{ Route('career') }}" class="hover:text-third">Karir</a></li>
                        {{--  <li><a href="{{Route('aboute')}}" class="hover:text-third">Tentang Kami</a></li>  --}}
                        <li><a href="{{ Route('articel') }}" class="hover:text-third">Artikel</a></li>
                        <li><a href="{{Route('ContactUs')}}" class="hover:text-third">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div class="text-xl">
                    <p class="font-bold lg:text-xl">Group Kami :</p>
                    <ul class="pt-5 space-y-2 lg:text-base">
                        <li><a href="https://gudangfurniture.com/" class="hover:text-third">Gudang Furniture</a></li>
                        <li><a href="https://gfdesainkreasi.com/" class="hover:text-third">Desain Kreasi</a></li>
                    </ul>
                </div>

            </div>
            <div class="p-4 lg:w-[35%]">
                <p class="text-base font-bold text-primary lg:text-xl">Kunjungi Kami</p>
                <p class="py-3 text-sm text-secondary lg:text-base">
                    Jl. Boulevard Bintaro Jaya, Kebayoran Arcade 5 Blok F5 No.19, Bintaro Sektor 7, Kec. Pondok Aren, Tangerang Selatan
                </p>
                <p class="text-base font-bold text-primary lg:text-xl">Jam Kerja : <span class="font-bold text-secondary">08.30 - 16.30</span></p>
                <p class="text-base font-bold text-primary lg:text-xl">021-74866390</p>
            </div>

        </div>
        <div class="flex flex-col items-center justify-center p-0 m-0">
                {{-- <div class="flex items-center justify-center space-x-4">
                    <a href="">
                        <img src="{{ asset('asset/WhatsApp.png') }}" alt="wa" class="w-6 h-6">
                    </a>
                    <a href="">
                        <img src="{{ asset('asset/Instagram Circle.png') }}" alt="IG" class="w-6 h-6">
                    </a>
                </div> --}}
                <span class="items-center text-[10px] text-secondary pt-1 lg:text-sm">Copyright 2025 V.2 © PT.Griya Fortuna Internasional All Rights Reserved.</span>
        </div>

    </section>
