@extends('Desktop.layout.main')
@section('title','GFI || Home')
@section('content')

{{-- herro section start --}}
<section id="Home" class="overfow-hidden ">
    <div class="p-0 m-0 " role="region" aria-label="Hero Section">
        <div class="hero-section ">
            <div class="image-card ">
                <img loading="lazy" src="{{ asset('asset/image jombroton.png') }}" class="img-hero"
                    alt="Interior design showcase background" />
            </div>


            <div class="card-hero">
                <h1 class="text-sm font-bold md:text-base lg:text-3xl text-primary">
                    Mitra Terpercaya dalam mewujudkan ruang impian Anda untuk Desain Interior, dan Pengadaan Furniture

                </h1>
                <p class="mt-3.5 text-xs lg:text-base  text-secondary">
                    Perusahaan kami hadir sebagai mitra profesional untuk konsultasi desain interior, dan pengadaan furniture, untuk ruang impian Anda.
                </p>
                <div class="flex gap-3.5  mt-3 " role="group" aria-label="Contact section">

                    <a href="{{route('ContactUs')}}"
                        class="px-4 lg:px-8 py-2 cursor-pointer bg-third rounded-[30px] text-xs text-zinc-100 hover:bg-wh1 hover:text-third"
                        aria-label="Contact us">
                        Hubungi
                    </a>
                </div>
            </div>
        </div>

    </div>

</section>
{{-- end herro section --}}
{{-- service start --}}
<section id="service" class="py-5 lg:pt-[3rem]">
    <div class="flex flex-wrap justify-around gap-3 p-6 bg-softBlue lg:flex-raw ">
        
        <div class="flex items-center space-x-3">
            <img src="{{ asset('asset/City Buildings.png') }}" alt="Project Interior" class="w-10 h-10">
            <div>
                <div class="flex">
                    <span class="text-xl font-bold" id="counter1">0</span><p class="text-xl font-bold">+</p>
                </div>
                
                <p class="text-sm text-gray-600">Project Interior</p>
            </div>
        </div>

        {{-- <div class="mx-6 border-l-2 border-stone-100"></div> --}}

        <div class="flex items-center space-x-3">
            <img src="{{ asset('asset/Chair.png') }}" alt="Custom Furniture" class="w-10 h-10">
            <div>
                <div class="flex">
                     <span class="text-xl font-bold" id="counter2">0</span><p class="text-xl font-bold">+</p>

                </div>
                <p class="text-sm text-gray-600">Custom Furniture</p>
            </div>
        </div>

        {{-- <div class="hidden mx-6 border-l-2 border-stone-100"></div> --}}

        <div class="flex items-center space-x-3">
            <img src="{{ asset('asset/People.png') }}" alt="Client" class="w-10 h-10">
            <div>
                <div class="flex">
                       <span class="text-xl font-bold" id="counter3">0</span><p class="text-xl font-bold">+</p>

                </div>
                <p class="text-sm text-gray-600">Client</p>
            </div>
        </div>

        {{-- <div class="mx-6 border-l-2 border-stone-100"></div> --}}

        <div class="flex items-center space-x-3">
            <img src="{{ asset('asset/architect.png') }}" alt="Karyawan" class="w-10 h-10">
            <div>
                <div class="flex">
                    <span class="text-xl font-bold" id="counter4">0</span><p class="text-xl font-bold">+</p>

                </div>
                <p class="text-sm text-gray-600">Karyawan</p>
            </div>
        </div>
        
    </div>
</section>
{{-- end service --}}

{{-- about --}}
<section class="py-5 mb-4 lg:px-6">
    <div class="container">
        <div class="flex flex-col items-center justify-between gap-6 lg:flex-row lg:px-6">
            <div class="flex flex-col lg:pl-5">
                <p class="text-xl font-bold text-start mb-7 lg:text-2xl lg:mb-3">Tentang Kami</p>
                <p class="mt-3 lg:w-[83%] text-base lg:text-[20px] text-secondary">
                   PT. Griya Fortuna Internasional (GFI) adalah sebuah perusahaan 
                   yang bergerak di bidang jasa konsultan, pengadaan furniture dan pelaksanaan renovasi interior . 
                   Berdiri sejak tahun 2019. Yang merupakan pengembangan usaha dari PT. Saptakarsa Prima 
                   sebagai produsen furnitures, yang telah berdiri sejak tahun 1995
                </p>
            </div>
            <img src="{{asset('asset/Group 72.png')}}" alt="" class="lg:w-[50%]">
           

        </div>
    </div>



</section>
{{-- end about --}}
{{-- service  --}}
<section id="service" class="py-5 lg:pt-[3rem]">
    <div class="flex flex-wrap items-center justify-between w-full p-3 mt-4 space-y-1 lg:px-5 lg:py-2 lg:flex-nowrap bg-softBlue md:px-6">
        <div class="card-service">
            <img src="{{ asset('asset/cooperate.png') }}" alt="" class="w-10">
            <div class="text-service">
                <div class="text-sm font-bold text-primary md:text-xl">Profesional</div>
                <p class="text-[10px] text-primary lg:text-sm md:text-base">Menjunjung tinggi profesionalisme dalam
                    pekerjaan</p>

            </div>
        </div>
        <div class="card-service">
            <img src="{{ asset('asset/darts.png') }}" alt="" class="w-10">
            <div class="text-service">
                <div class="text-sm font-bold text-primary md:text-xl">Target</div>
                <p class="text-[10px] text-primary lg:text-sm md:text-base">Berjuang untuk mencapai target dan ekpektasi
                    yang
                    diharapkan client</p>

            </div>
        </div>
        <div class="card-service">
            <img src="{{ asset('asset/peopel1.png') }}" alt="" class="w-10">
            <div class="text-service">
                <div class="text-sm font-bold text-primary md:text-xl">Kepuasan Pelanggan</div>
                <p class="text-[10px] text-primary lg:text-sm md:text-base">Kepuasan Pelanggan adalah prioritas kami</p>

            </div>
        </div>
        <div class="card-service">
            <img src="{{ asset('asset/time.png') }}" alt="" class="w-10">
            <div class="text-service">
                <div class="text-sm font-bold text-primary md:text-xl">Komitmen dengan Waktu</div>
                <p class="text-[10px] text-primary lg:text-sm md:text-base">Berkomitmen dengan waktu yang sudah di
                    tentukan
                    dengan client</p>

            </div>
        </div>
    </div>
</section>
{{-- end service --}}
{{-- visi misi --}}
<section class="px-0 py-5">
    <div class="items-center lg:flex lg:flex-row-reverse">
        <div class="w-full overflow-hidden">
            {{-- <img src="{{ asset('asset/gfi2.png') }}" alt=""
                class="object-cover w-full h-full lg:w-[79%] lg:translate-x-[22%]"> --}}
            <div class="flex flex-row gap-4  translate-x-[11%] lg:translate-x-[25%]">
                <div class="overflow-hidden w-[254px] max-h-[100%] rounded-xl mt-5 lg:w-[307px]">
                    <img src="{{ asset('asset/visi2.jpg') }}" alt="" class="object-cover w-full h-full">
                </div>
                <div class="flex flex-col gap-4 w-[194px] lg:w-[291px]">
                    <div class="overflow-hidden w-[100%] rounded-xl h-[143px] lg:h-[180px]">
                        <img src="{{ asset('asset/visi1.jpg') }}" alt="" class="object-cover w-full h-full">
                    </div>
                    <div class="overflow-hidden w-[100%] rounded-xl h-[180px] lg:h-[241px]">
                        <img src="{{ asset('asset/4.png') }}" alt="" class="object-cover w-full h-full">
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full my-2 lg:pl-[7rem] lg:w-[83%] px-6 ">
            <p class="text-xl font-bold text-start mb-7 lg:text-2xl lg:mb-3 ">Misi & Visi Kami</p>

            <p class="my-4 lg:text-[20px]">Menjadi perusahaan terpercaya dan terdepan dalam bidang 
                jasa konsultan, pengadaan furniture, 
                pelaksanaan renovasi interior
            </p>
            <p class="lg:text-[20px]">
                Mengembangkan Sumber Daya Manusia (SDM) yang professional dan ahli dibidangnya Menjunjung tinggi 
                manajemen yang professional dan berpengalaman Memberikan 
                nilai terbaik bagi seluruh pihak terkait Menjadi perusahaan jasa yang bersertifikasi dibidangnya
            </p>

        </div>
    </div>

</section>
{{-- end visi misi --}}

{{-- our group start --}}
{{-- <section id="group">
    <div class="container lg:px-[4%]">
        <h1 class="mb-3 text-2xl font-bold text-primary lg:text-3xl">Group Kami</h1>
        <div class="section-group">
            <div class="card-group">
                <img src="{{ asset('asset/GF.png') }}" alt="" class="object-cover w-full">
                <div class="absolute w-full h-full top-0 z-10 p-5 bg-blue overflow-hidden bg-opacity-[42%]">
                    <div class="border-in-object"></div>
                    <div class="hover-card">
                        <div class="mb-4 text-white">
                            <h2 class="text-lg font-semibold md:text-xl lg:text-2xl">Belanja Furniture</h2>
                            <p class="text-sm md:text-base lg:text-xl">Terlengkap di Gudang Furniture</p>
                        </div>
                        <!-- Tombol -->
                        <a href="https://gudangfurniture.com/" terget="_blank"
                            class="px-4 py-2 text-sm font-medium text-white rounded bg-third hover:bg-teal-600">
                            Detail
                        </a>
                    </div>

                </div>
            </div>
            <div class="card-group">
                <img src="{{ asset('asset/deka.png') }}" alt="" class="object-cover w-full">
                <div class="absolute w-full h-full top-0 z-10 p-5 bg-blue overflow-hidden bg-opacity-[42%]">
                    <div class="border-in-object"></div>
                    <div class="hover-card">
                        <div class="mb-4 text-white">
                            <h2 class="text-lg font-semibold md:text-xl lg:text-2xl">Belanja Furniture</h2>
                            <p class="text-sm md:text-base lg:text-xl">Terlengkap di Gudang Furniture</p>
                        </div>
                        <!-- Tombol -->
                        <a href="https://gfdesainkreasi.com/" terget="_blank"
                            class="px-4 py-2 text-sm font-medium text-white rounded bg-third hover:bg-teal-600">
                            Detail
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section> --}}
{{-- end our group --}}

{{-- project --}}

<div class="container my-6 lg:px-[5%]">
    <div class="flex justify-between py-5">
        <p class="text-xl font-bold text-primary lg:text-2xl">Project Kami</p>
        <a href="https://www.gfdesainkreasi.com/category/Home" class="text-base text-third" target="_blank">Lihat
            Semua</a>
    </div>
    <div class="relative w-full overflow-hidden translate-x ">
        <!-- Carousel Container -->
        <div class="owl-carousel" id="project">
            <!-- Slide 1 -->
            <a href="https://www.gfdesainkreasi.com/detail/Master-Bedroom%20-%20Mrs.L" target="_blank">
                <div class="relative flex-shrink-0 w-auto overflow-hidden group rounded-2xl">
                    <img src="{{ asset('asset/img/1.png') }}" alt="Slide 1" class="object-cover w-full h-56">
                    <div class="gradient-card"></div>
                    <div
                        class="absolute inset-0 flex flex-col items-start justify-center p-4 pt-[30%] transition-opacity duration-300 ease-in-out rounded-lg opacity-0 text-white group-hover:opacity-100">
                        <h2 class="text-lg font-bold">Master Bedroom - Mrs.L</h2>
                        <p class="text-sm">Bintaro - Tanggerang Selatan-2022</p>
                    </div>
                </div>
            </a>
            <!-- Slide 2 -->
            <a href="https://www.gfdesainkreasi.com/detail/Director-Office%20-%20RSCM" target="_blank">
                <div class="relative flex-shrink-0 w-auto overflow-hidden group rounded-2xl">
                    <img src="{{ asset('asset/img/2.png') }}" alt="Slide 2" class="object-cover w-full h-56">
                    <div class="gradient-card"></div>
                    <div
                        class="absolute inset-0 flex flex-col items-start justify-center p-4 pt-[30%] transition-opacity duration-300 ease-in-out rounded-lg opacity-0 text-white  group-hover:opacity-100">
                        <h2 class="text-lg font-bold">Director Room - RSCM</h2>
                        <p class="text-sm">Jakarta Pusat-2021</p>
                    </div>
                </div>

            </a>
            <!-- Slide 3 -->
            <a href="https://www.gfdesainkreasi.com/detail/Dental-Clinic" target="_blank">
                <div class="relative flex-shrink-0 w-auto overflow-hidden group rounded-2xl">
                    <img src="{{ asset('asset/img/11.png') }}" alt="Slide 3" class="object-cover w-full h-56">
                    <div class="gradient-card"></div>
                    <div
                        class="absolute inset-0 flex flex-col items-start justify-center p-4 pt-[30%] transition-opacity duration-300 ease-in-out rounded-lg opacity-0 text-white  group-hover:opacity-100">
                        <h2 class="text-lg font-bold">Dental Clinic (Bio Denta)</h2>
                        <p class="text-sm">BSD - Tanggerang Selatan-2022</p>
                    </div>
                </div>

            </a>
            <!-- Slide 4 -->
            <a href="https://www.gfdesainkreasi.com/detail/PT.Personel-Alih-Daya" target="_blank">
                <div class="relative flex-shrink-0 w-auto overflow-hidden group rounded-2xl">
                    <img src="{{ asset('asset/img/333.png') }}" alt="Slide 3" class="object-cover w-full h-56">
                    <div class="gradient-card"></div>
                    <div
                        class="absolute inset-0 flex flex-col items-start justify-center p-4 pt-[30%] transition-opacity duration-300 ease-in-out rounded-lg opacity-0 text-white  group-hover:opacity-100">
                        <h2 class="text-lg font-bold">PT. Personel Alih Daya</h2>
                        <p class="text-sm">Jagakarsa, Jakarta Selatan</p>
                    </div>
                </div>

            </a>
            <!-- Slide 5 -->
            <a href="https://www.gfdesainkreasi.com/detail/HEXAGONAL-CAFE" target="_blank">
                <div class="relative flex-shrink-0 w-auto overflow-hidden group rounded-2xl">
                    <img src="{{ asset('asset/img/a.png') }}" alt="Slide 3" class="object-cover w-full h-56">
                    <div class="gradient-card"></div>
                    <div
                        class="absolute inset-0 flex flex-col items-start justify-center p-4 pt-[30%] transition-opacity duration-300 ease-in-out rounded-lg opacity-0 text-white  group-hover:opacity-100">
                        <h2 class="text-lg font-bold">HEXAGONAL CAFE</h2>
                        <p class="text-sm">3D Concept-2021</p>
                    </div>
                </div>

            </a>
            <a href="https://www.gfdesainkreasi.com/detail/Philips-Shop" target="_blank">
                <div class="relative flex-shrink-0 w-auto overflow-hidden group rounded-2xl">
                    <img src="{{ asset('asset/img/a1.png') }}" alt="Slide 3" class="object-cover w-full h-56">
                    <div class="gradient-card"></div>
                    <div
                        class="absolute inset-0 flex flex-col items-start justify-center p-4 pt-[30%] transition-opacity duration-300 ease-in-out rounded-lg opacity-0 text-white  group-hover:opacity-100">
                        <h2 class="text-lg font-bold">PHILIPS SHOP</h2>
                        <p class="text-sm">Bekasi-2021</p>
                    </div>
                </div>

            </a>
        </div>


    </div>
</div>

{{-- end project --}}


{{-- client --}}
<div class="container lg:px-[5%]">
    <div class="flex flex-col py-5">
        <p class="text-xl font-bold text-primary lg:text-2xl lg:pb-5">Klien Kami</p>
        <p class="text-sm text-strat text-secondary lg:text-base ">
            Kami bangga telah dipercaya oleh berbagai perusahaan terkemuka dalam menghadirkan furniture dan desain
            interior
            yang sesuai dengan kebutuhan mereka. Bersama Griya Fortuna Internasional, wujudkan ruang impian Anda.
        </p>
    </div>
    <div class="relative w-full pt-5 overflow-hidden">
        <div class="items-center owl-carousel" id="client1">
            <img src="{{asset('asset/img/client_img/acc.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/1200px-OCBC_Bank_logo (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/1200px-CIMB_Niaga_logo.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/aice.webp')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Arutmin.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/atc.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/BPKAD.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/BRI.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Bumi.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/cbn-og-fb (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Djp.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Freeport.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/HAM.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Holcim_logo.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/KAI.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Logo_LKPP.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/LippoBank.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
                <img src="{{asset('asset/img/client_img/logo_persada (1) (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/logo-bpkad (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/logo-kpk.webp')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/logo-RSCM (1).webp')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/logo-us.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/mandiri.webp')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/mayapada-color (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Mega Central Finance.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/mowilex.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/New_Logo_JNE.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Philips.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/univ padjajaran.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Waskita_Karya.svg (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/zenius.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
        </div>
    </div>
    {{-- <div class="relative w-full pt-3 overflow-hidden">
        <div class="items-center owl-carousel" id="client2">
            
        </div>
    </div> --}}
</div>
{{-- end client --}}

{{-- articel --}}
<div class="container lg:px-[5%]">
    <div class="flex justify-between py-5">
        <p class="text-xl font-bold text-primary lg:text-2xl">Artikel</p>
        <a href="{{ route('articel') }}" class="text-base text-third" target="_blank">Lihat
            Semua</a>
    </div>
    <div class="flex flex-col lg:flex-row lg:space-x-10 md:flex-row md:space-x-5 ">
        @foreach ($article as $item)

        <div class="flex flex-col py-5 lg:max-w-[48%] md:max-w-[35%] lg:w-1/2">
            <div class="relative flex-shrink-0 w-full overflow-hidden rounded-2xl group">
                <img src="{{ $item->gambar_1 }}" alt="Slide 1"
                    class="object-cover w-full h-56 transition-transform duration-500 ease-in-out transform bg-center hover:scale-110">
            </div>
            <a class="pt-3 text-base font-bold text-primary hover:text-third ">
                {{$item->judul}}
            </a>
            {{-- <div class=" lg:w-[366px] h-[116px] py-4 text-sm truncate  text-secondary">
                {!! $item->descript_1 !!}
            </div> --}}
            <a href="{{route('articel-detail', $item->slug_)}}"
                class="text-sm font-bold underline text-third">Baca Lebih Lanjut..</a>
        </div>
        @endforeach

    </div>

</div>
{{-- end articel --}}

@endsection
@section('script')
<script>
    $('.owl-carousel#project').owlCarousel({
            loop:true,
            margin:10,
            autoplay:true,
            dots:true,
            responsiveClass:true,
            responsive:{
                0:{
                    items:1,
                    nav:false,
                    dots:true,
                },
                600:{
                    items:2,
                    nav:false,
                    dots:true,
                },
                1000:{
                    items:3,
                    nav:false,
                    loop:false,
                    dots:true,
                }
            }
    });
    $('.owl-carousel#client1').owlCarousel({
            loop:true,
            margin:15,
            autoplay:true,
            dots:true,
            responsiveClass:true,
            responsive:{
                0:{
                    items:3,
                    nav:false,
                    dots:true,
                },
                600:{
                    items:2,
                    nav:false,
                    dots:true,
                },
                1000:{
                    items:6,
                    nav:false,
                    loop:false,
                    dots:true,
                }
            }
    });
    $('.owl-carousel#client2').owlCarousel({
            loop:true,
            margin:15,
            autoplay:true,
            dots:true,
            responsiveClass:true,
            responsive:{
                0:{
                    items:3,
                    nav:false,
                    dots:true,
                },
                600:{
                    items:2,
                    nav:false,
                    dots:true,
                },
                1000:{
                    items:6,
                    nav:false,
                    loop:false,
                    dots:true,
                }
            }
    });
</script>
@endsection
