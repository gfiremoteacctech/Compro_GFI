@extends('Desktop.layout.main')
@section('title', 'GFI || Contact Us')
@section('content')
<section id="Home" class="overfow-hidden ">
    <div class="container p-0 m-0" role="region" aria-label="Hero Section">
        <div class="hero-section ">
            <div class="image-card">
                <img src="{{ asset('asset/img/contactus.png') }}" class="img-hero">
            </div>

            <div class="card-hero">
                <h1 class="text-sm font-bold md:text-base lg:text-3xl text-primary">
                    Ingin membangun sebuah proyek?
                </h1>
                <p class="mt-3.5 text-xs lg:text-base  text-secondary">
                    Jangan ragu untuk menghubungi kami,
                    bagikan imajinasi Anda tentang interior dan furnitur impian,
                    dan biarkan kami mewujudkannya menjadi kenyataan.
                </p>

            </div>
        </div>

    </div>

</section>
<section class="py-6">
    <div class="container">
        <div class="lg:py-5">
            <div class="flex flex-wrap items-center justify-between gap-5">
                <div class="w-full lg:w-[50%]">
                    <div class="flex flex-col gap-4">
                        <div class="lg:w-full">
                            <p class="text-base font-bold text-primary lg:text-2xl">Kunjungi Kami</p>
                            <p class="py-3 text-sm text-secondary lg:text-xl">
                                Jl. Boulevard Bintaro Jaya, Kebayoran Arcade 5 Blok F5 No.19, Bintaro Sektor 7, Kec.
                                Pondok Aren, Tangerang Selatan
                            </p>
                            <p class="text-base font-bold text-primary lg:text-xl">Jam Kerja : <span
                                    class="font-bold text-secondary">08.30 - 16.30</span></p>
                            <p class="text-base font-bold text-primary lg:text-xl">021-74866390</p>
                        </div>
                        <div
                            style="max-width: 100%;overflow: hidden;color: red;width: 100%;height: 36vw;border-radius: 19px;">
                            <div id="gmap-canvas" style="height:100%; width:100%;max-width:100%;"><iframe
                                    style="height:100%;width:100%;border:0;" frameborder="0"
                                    src="https://www.google.com/maps/embed/v1/place?q=Kebayoran+Arcade+5+Blok+F5+No.19,+Bintaro,+Jl.+Boulevard+Bintaro+Jaya+Sektor+7,+Pd.+Pucung,+Kec.+Pd.+Aren,+Kota+Tangerang+Selatan,+Banten+15229&key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"></iframe>
                            </div>
                            <a class="embedded-map-code" rel="nofollow" href="https://www.bootstrapskins.com/themes"
                                id="enable-maps-data">premium bootstrap themes</a>

                        </div>
                       
                    </div>

                </div>
                <div class="w-full lg:w-[48%]">
                    <h1 class="mb-5 text-sm font-bold md:text-base lg:text-3xl text-primary">
                        Mari Diskusikan Proyek Impian Anda
                    </h1>
                    <form class="flex flex-col gap-4" action="">
                        <div class="flex flex-col gap-3 py-2">
                            <label for="" class="text-base font-bold text-primary">Subject</label>
                            <input type="text" class="p-3 border rounded-xl" placeholder="Subject Pesan">
                        </div>
                        <div class="flex flex-col gap-3 py-2">
                            <label for="" class="text-base font-bold text-primary">Nama</label>
                            <input type="text" class="p-3 border rounded-xl" placeholder="Nama Lengkap">
                        </div>
                        <div class="flex flex-col gap-3 py-2">
                            <label for="" class="text-base font-bold text-primary">Email</label>
                            <input type="email" class="p-3 border rounded-xl" placeholder="Email">
                        </div>
                        <div class="flex flex-col gap-3 py-2">
                            <label for="" class="text-base font-bold text-primary">Telphone</label>
                            <input type="number" class="p-3 border rounded-xl" placeholder="Nomer Whatsapp Aktif">
                        </div>
                        <div class="flex flex-col gap-3 py-2">
                            <label for="" class="text-base font-bold text-primary">Pesan</label>
                            <textarea type="number" class="p-3 border rounded-xl"
                                placeholder="Tulis pesan kamu di sini"></textarea>
                        </div>
                        <button class="btn">Kirim</button>
                    </form>
                </div>
            </div>

        </div>


    </div>
</section>

@endsection