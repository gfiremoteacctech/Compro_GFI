@extends('Desktop.layout.main')
@section('title','GFI || Artikel')
@section('content')
<section class="py-6 lg:py-0">
    <div class="container">
        <p class="mb-4 text-2xl font-bold text-primary lg:mb-4 lg:text-3xl md:mt-12 lg:mt-3">Artikel Populer</p>
        <div class="flex flex-row justify-between lg:h-[876px]">
            <div class="w-full flex flex-col lg:w-[64%] lg:h-auto">
                <div class="overflow-hidden lg:h-[50%]">
                    <img src="{{ $firstNew->gambar_1 }}" alt="" class="object-cover w-full h-full bg-center rounded-2xl">
                </div>
                <div class="pt-3 text-xl font-bold text-primary hover:text-third lg:text-2xl">
                    {{ $firstNew->judul }}
                </div>
                <div class="py-4 text-base truncate max-h-[30%]  lg:w-full lg:h-[16%] lg:text-base text-secondary lg:mb-4">
                   {!! $firstNew->descript_1 !!}
                </div>
                <a href="{{ route('articel-detail', ($firstNew->slug_)) }}" class="w-[12rem] lg:w-[15rem] p-4 font-bold text-center border  rounded-xl lg:text-xl border-third text-third hover:bg-third hover:text-white">
                    Baca Lebih Lanjut..
                </a>
            </div>

            <div class="lg:w-[35%] pt-3 lg:pt-0">
                {{-- <p class="mb-4 text-xl font-semibold text-primary">Baca Artikel Populer Lainnya</p> --}}
                <div class="flex flex-wrap gap-3">
                    @foreach ($populerArticle as $itm )
                    <div class="w-[48%] h-[50%] lg:w-full">
                        <a href="{{ route('articel-detail', ($itm->slug_)) }}">
                            <div class="relative w-full overflow-hidden h-[200px] rounded-2xl">
                                <img src="{{ $itm->gambar_1 }}" alt=""
                                    class="object-cover w-full h-full transition-transform duration-500 ease-in-out transform bg-center rounded-2xl hover:scale-110 hover:rounded-2xl">
                                <div class="absolute bg-third inset-0 bg-opacity-30  px-5 pt-[27%]
                                transition-opacity duration-300 ease-in-out">
                                    <p class="pt-3 text-base font-bold text-white">
                                        {{ $itm->judul }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
        <div class="py-6">
            <p class="text-xl font-bold text-primary lg:text-3xl">Other Articel</p>
            <div class="flex flex-wrap justify-between lg:flex-wrap lg:gap-5 md:flex-wrap md:gap-4 ">
               @foreach  ($getAll as $itmes)
                <div class="flex flex-col py-5 w-full lg:max-w-[30%] md:max-w-[35%] lg:w-1/2">
                    <div class="relative flex-shrink-0 w-full overflow-hidden rounded-2xl group">
                        <img src="{{ $itmes->gambar_1 }}" alt="Slide 1"
                            class="object-cover w-full h-56 transition-transform duration-500 ease-in-out transform hover:scale-110">
                    </div>
                    <p class="pt-3 text-base font-bold text-primary hover:text-third ">
                       {{$itmes->judul}}
                    </p>
                    {{-- <div class="w-full lg:w-[366px] h-[116px] py-4 text-sm truncate  text-secondary">
                       {!! $itmes->descript_1 !!}
                    </div> --}}
                    <a href="{{ route('articel-detail', ($itmes->slug_)) }}" class="text-sm font-bold underline text-third">Baca Lebih Lanjut..</a>
                </div>
               @endforeach
                <!-- Pagination -->
                <div class="w-full mt-4">
                    {{ $getAll->links() }}
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
