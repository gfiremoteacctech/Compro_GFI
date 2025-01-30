@extends('Desktop.layout.main')
@section('title','GFI || DetailArticel')
@section('content')
<section class="py-5">
    <div class="container">
        <div class="mb-5">
            <p class="pt-3 text-xl font-bold text-primary hover:text-third lg:text-3xl">
                {{ $articles->judul }}
            </p>
            <p class="pt-3 text-xl text-grey2 hover:text-third lg:text-xl">
               {{ explode(' ', $articles['created_at'])[0] }}
            </p>
            <p class="text-xl text-grey2 hover:text-third lg:text-xl">
                @if (! $articles->created_by === null)
                    {{ $articles->Users->Name }}
                @else
                    Admin
                @endif
            </p>
        </div>

        <div class="flex flex-wrap justify-between">
            <div class="flex flex-col lg:w-[60%]">
                <div class="overflow-hidden ">
                    <img src="{{ $articles->gambar_1 }}" alt="" class="object-cover w-full bg-center rounded-2xl">
                </div>

                <p class="py-4 text-base lg:text-base text-secondary">
                     {!! $articles->keterangan !!}
                </p>
                <p class="py-4 text-base lg:text-base text-secondary">
                      {!! $articles->descript_1 !!}
                </p>
                <p class="py-4 text-base lg:text-base text-secondary">
                    {!! $articles->descript_2 !!}
                </p>
                <p class="py-4 text-base lg:text-base text-secondary">
                    {!! $articles->descript_3 !!}
                </p>

            </div>
            <div class="lg:w-[35%]">
                <p class="mb-4 text-2xl font-bold text-primary">Artikel Lainnya </p>
                <div class="flex flex-wrap gap-3">
                    @foreach ($morePopuler as $items )
                    <div class="w-[48%] h-[50%] lg:w-[81%]">
                        <a href="{{ route('articel-detail', ($items->slug_)) }}" class="pt-3 text-xl font-bold text-primary hover:text-third lg:text-2xl">
                            {{ $items->judul }}
                        </a>
                        <p class="pt-3 text-xl text-grey2 hover:text-third lg:text-xl">
                            {{ explode(' ', $items['created_at'])[0] }}
                        </p>
                        <p class="text-xl text-grey2 hover:text-third lg:text-xl">
                           @if (! $items->created_by === null)
                                {{ $items->Users->Name }}
                            @else
                                Admin
                            @endif
                        </p>
                    </div>
                    @endforeach
                    
                    
                    




                </div>
            </div>
        </div>

    </div>
</section>
@endsection