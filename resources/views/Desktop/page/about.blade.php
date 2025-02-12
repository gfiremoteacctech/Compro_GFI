@extends('Desktop.layout.main')
@section('title','GFI || Tentang Kami')
@section('content')
{{-- herro section start --}}
<section id="Home" class="overfow-hidden ">
    <div class="" role="region" aria-label="Hero Section">
        <div class="flex relative flex-col  lg:items-end rounded-none min-h-[419px]
                max-md:pr-0 max-md:max-w-full max-sm:max-w-full lg:pr-0">
            <div class="lg:max-w-[683px] lg:max-h-[621px] lg:-translate-x-[27%]">
                <img loading="lazy" src="{{ asset('asset/Image jombroton2.png') }}" class="lg:relative translate-x-0 object-fill size-full top-[-30px] lg:top-0"  alt="Interior design showcase background" />
            </div>
            <div class="card-hero translate-x-[42px] translate-y-[15px]">
                <div class="flex items-center justify-between space-x-3">
                    <div class="flex justify-center flex-1">
                        <img src="{{ asset('asset/gfi 1.png') }}" alt="" class="object-fill h-16">
                    </div>
                    <div class="flex justify-center flex-1">
                        <h1 class="text-sm font-bold text-center md:text-base lg:text-xl lg:text-start text-primary">
                            PT. GRIYA FORTUNA INTERNASIONAL
                        </h1>
                    </div>
                </div>

                <p class="mt-3 text-[11.5px] lg:text-base  text-secondary">
                    PT. Griya Fortuna Internasional (GFI) adalah sebuah perusahaan yang bergerak di bidang jasa
                    konsultan, pengadaan furniture dan pelaksanaan renovasi interior maupun arsitektur.
                    Berdiri sejak tahun 2019. Yang merupakan pengembangan usaha dari
                    PT. Saptakarsa Prima sebagai produsen furnitures, yang telah berdiri sejak tahun 1995
                </p>

            </div>
        </div>

    </div>

</section>
{{-- end herro section --}}
{{-- service start --}}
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

{{--  visi misi  --}}
{{--  <section class="px-6 py-5 lg:px-0">
    <p class="text-xl font-bold text-start mb-7 lg:text-3xl lg:pl-[7rem] lg:mb-3 lg:w-[20%]">Misi & Visi</p>
    <div class=" lg:flex lg:flex-row-reverse">
        <div class="w-full lg:overflow-hidden">
            <img src="{{ asset('asset/gfi2.png') }}" alt="" class="object-cover w-full h-full lg:w-[79%] lg:translate-x-[22%]">
        </div>
        <div class="w-full my-2 lg:pl-[7rem] lg:w-[55%]">
            <p class="my-4 lg:text-xl">Menjadi perusahaan terpercaya dan terdepan dalam
                bidang jasa konsultan, pengadaan furniture,
                pelaksanaan renovasi interior maupun arsitektur.
            </p>
            <p class="lg:text-xl">
                Mengembangkan Sumber Daya Manusia (SDM) yang professional
                dan ahli dibidangnya Menjunjung tinggi manajemen yang professional dan berpengalaman
                Memberikan nilai terbaik bagi seluruh pihak
                terkait Menjadi perusahaan jasa yang bersertifikasi dibidangnya
            </p>

        </div>
    </div>

</section>  --}}
{{--  end visi misi  --}}

{{--  our Leadership  --}}
<section class="py-5">
    <div class="container lg:px-[7rem]">
        <p class="py-6 text-xl font-bold lg:text-3xl lg:mb-6">Pemimpin Kami</p>
        <div class="flex flex-row items-center justify-between lg:flex-row lg:space-x-5">
            <div class="relative w-[34%] h-[14rem] lg:h-[24rem] self-center overflow-hidden rounded-xl bg-gradient-to-b from-third to-blue">
                <img src="{{asset('asset/pak kusuma.png')}}" alt="" class="object-cover w-full h-full bg-center">
                <div class="absolute top-0 z-10 w-full h-full p-5 overflow-hidden">
                    <div class="absolute inset-0 flex flex-col justify-end p-4 m-[8px] transition-opacity duration-300 border-2 pointer-events-none
                    border-third rounded-xl group-hover:opacity-100"></div>
                    <div class="absolute bg-blue/30 inset-0 bg-opacity-50px-5 pt-[151px] lg:pt-[80%] transition-opacity duration-300 ease-in-out opacity-0 hover:opacity-100">
                        <div class="px-2 text-center text-white lg:px-4">
                            <p class="text-[12px] font-bold md:text-xl lg:text-2xl">KUSUMA WIJAYA</p>
                            <p class="text-[9px] font-semibold md:text-base lg:text-xl">Directur Utama</p>

                        </div>
                    </div>
                </div>
            </div>
            <div class="relative w-[34%] h-[14rem] lg:h-[24rem] self-center overflow-hidden rounded-xl bg-gradient-to-b from-third to-blue">
                <img src="{{asset('asset/pak paulus.png')}}" alt="" class="object-cover w-full h-full bg-center">
                <div class="absolute top-0 z-10 w-full h-full p-5 overflow-hidden">
                    <div class="absolute inset-0 flex flex-col justify-end p-4 m-[8px] transition-opacity duration-300 border-2 pointer-events-none
                    border-third rounded-xl group-hover:opacity-100"></div>
                    <div class="absolute bg-blue/30 inset-0 bg-opacity-50px-5 lg:pt-[80%] pt-[137px] transition-opacity duration-300 ease-in-out opacity-0 hover:opacity-100">
                        <div class="px-2 text-center text-white lg:px-4">
                            <p class="text-[12px] font-bold md:text-xl lg:text-2xl">PAULUS SULASTRI</p>
                            <p class="text-[9px] font-semibold md:text-base lg:text-xl">President Commisioner (Fianance & IT)</p>

                        </div>
                    </div>
                </div>
            </div>
            <div class="relative w-[34%] h-[14rem] lg:h-[24rem] self-center overflow-hidden rounded-xl bg-gradient-to-b from-third to-blue">
                <img src="{{asset('asset/pak tato.png')}}" alt="" class="object-cover w-full h-full bg-center">
                <div class="absolute top-0 z-10 w-full h-full p-5 overflow-hidden">
                    <div class="absolute inset-0 flex flex-col justify-end p-4 m-[8px] transition-opacity duration-300 border-2 pointer-events-none
                    border-third rounded-xl group-hover:opacity-100"></div>
                    <div class="absolute bg-blue/30 inset-0 bg-opacity-50px-5 lg:pt-[80%] pt-[137px] transition-opacity duration-300 ease-in-out opacity-0 hover:opacity-100">
                        <div class="px-2 text-center text-white lg:px-4">
                            <p class="text-[12px] font-bold md:text-xl lg:text-2xl">RESTIANTO</p>
                            <p class="text-[9px] font-semibold md:text-base lg:text-xl">Commisioner (Business & Design Development)</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
{{--  end our Leadership  --}}


{{-- project --}}

<div class="container p-9 lg:px-[7rem]">
    <div class="flex justify-between py-5">
        <p class="text-xl font-bold text-primary lg:text-3xl">Project Kami</p>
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
<div class="container pb-8">
    <div class="flex flex-col items-center justify-center p-8 py-5">
        <p class="text-xl font-bold text-primary lg:text-3xl lg:pb-5">Klien Kami</p>
        <p class="text-sm text-center text-secondary lg:text-xl ">
            Kami bangga telah dipercaya oleh berbagai perusahaan terkemuka dalam menghadirkan furniture dan desain interior
            yang sesuai dengan kebutuhan mereka. Bersama  Griya Fortuna Internasional, wujudkan ruang impian Anda.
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
        </div>
    </div>
    <div class="relative w-full pt-3 overflow-hidden">
        <div class="items-center owl-carousel" id="client2">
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
            <img src="{{asset('asset/img/client_img/prefot.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/prefot.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/univ padjajaran.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/Waskita_Karya.svg (1).png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
            <img src="{{asset('asset/img/client_img/zenius.png')}}" alt=""
                class="object-contain w-32 h-20 transition duration-300 grayscale hover:grayscale-0">
        </div>
    </div>
</div>
{{-- end client --}}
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
