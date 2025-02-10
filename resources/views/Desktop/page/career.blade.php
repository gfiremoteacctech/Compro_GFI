@extends('Desktop.layout.main')
@section('title','GFI || Karir')
@section('content')
<section class="flex items-center justify-center w-full h-20 py-6 bg-third">
    <p class="text-3xl font-bold text-white">Karir</p>
</section>
<div class="container pb-10">
    <div class="flex justify-between py-6 w-[350px] lg:w-[400px] gap-4 @if($career->isEmpty()) hidden @endif">
        <input type="text" class="relative p-3 border rounded-full w-80 lg:w-full"
            placeholder="Temukan yang sesuai pekerjaan mu">
        <div class="flex items-center justify-center w-20 rounded-full bg-softBlue">
            <img src="{{asset('asset/Search.png')}}" alt="" class="object-cover w-5 bg-center">
        </div>
    </div>
    <div class="flex flex-col justify-between gap-4 my-4">
        @if($career->isNotEmpty())


        @foreach ($career as $items)
        <div class="flex flex-col justify-between gap-4 p-4 bg-white shadow-lg rounded-xl lg:flex-row lg:items-center">
            <p class="text-2xl font-bold text-primary lg:text-3xl lg:w-[40%]">{{ $items->name_job }}</p>
            <div class="flex flex-col">
                <span class="text-sm text-gray-400 lg:text-base">Departement</span>
                <p class="text-base font-bold text-primary lg:text-xl">{{ $items->department->depart_name }}</p>
            </div>
            <div class="flex flex-col">
                <span class="text-sm text-gray-400 lg:text-base">Penempatan</span>
                <p class="text-base font-bold text-primary lg:text-xl">{{ $items->lokasi }}</p>
            </div>
            <div class="flex items-end justify-end">
                <div class="text-base cursor-pointer text-third lg:text-xl detail-career"
                    target="career-modal-popup{{ $items->career_id }}">
                    Detail
                </div>
            </div>
            <div class="fixed top-0 left-0 z-30 flex items-center justify-center hidden w-full h-full Modal-career bg-gray-800/30"
                data="career-modal-popup{{ $items->career_id }}">
                <div class=" bg-white p-8 rounded-lg h-[400px] w-[83%] lg:w-1/2">
                    <div class="flex justify-between ">
                        <p class="text-xl font-bold text-primery">Detail Job</p>
                        <span class="font-bold cursor-pointer text-primary close">X</span>
                    </div>
                    <div class="relative h-[336px] overflow-scroll">
                        <div class="flex flex-row justify-between gap-3 pt-4">
                            <p class="text-2xl font-bold text-primary lg:text-3xl">{{ $items->name_job }}</p>
                            <div class="flex flex-col">
                                <span class="text-sm text-gray-400 lg:text-base">Departement</span>
                                <p class="text-base font-bold text-primary lg:text-xl">{{
                                    $items->department->depart_name }}</p>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm text-gray-400 lg:text-base">Penempatan</span>
                                <p class="text-base font-bold text-primary lg:text-xl">{{ $items->lokasi }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col pt-5 details">
                            {!! $items->qualifikasi !!}
                        </div>

                        <div class="w-32 p-3 my-3 font-bold text-center text-white cursor-pointer bg-third rounded-xl applay"
                            target="applay-modal-popup{{ $items->career_id }}">
                            Applay Now
                        </div>
                    </div>
                </div>
            </div>
            <div class="fixed top-0 left-0 z-40 flex items-center justify-center hidden w-full h-full applay-cv bg-gray-800/30"
                data="applay-modal-popup{{ $items->career_id }}">
                <div class=" bg-white p-8 rounded-lg h-[400px] w-[83%] lg:w-1/2">
                    <div class="flex justify-between ">
                        <p class="text-xl font-bold text-primery">Applay Cv</p>
                        <span class="font-bold cursor-pointer text-primary close">X</span>
                    </div>
                    <div class="relative h-[336px] overflow-scroll px-3 @if(empty($career)) hidden @endif">
                        <form class="flex flex-col gap-4" action="{{route('apply')}}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="flex flex-col gap-3 py-2">
                                <select name="id_career" class="p-3 border rounded-xl">
                                    <option value="{{ $items->career_id }}" selected>{{ $items->name_job }}</option>
                                </select>
                                @error('id_career')
                                <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-3 py-2">
                                <label for="" class="text-base font-bold text-primary">Nama Lengkap</label>
                                <input type="text" name="name" class="p-3 border rounded-xl" placeholder="Nama Lengkap">
                                @error('name')
                                <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-3 py-2">
                                <label for="" class="text-base font-bold text-primary">Email</label>
                                <input type="email" name="email" class="p-3 border rounded-xl"
                                    placeholder="Email Aktif">
                                @error('email')
                                <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-3 py-2">
                                <label for="" class="text-base font-bold text-primary">Telphone</label>
                                <input type="number" name="phone" class="p-3 border rounded-xl"
                                    placeholder="Nomer Whatsapp Aktif">
                                @error('phone')
                                <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-3 py-2">
                                <label for="" class="text-base font-bold text-primary">CV</label>
                                <input type="file" name="file_cv" class="p-3 border rounded-xl" placeholder="CV Anda">
                                @error('file_cv')
                                <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-3 py-2">
                                <label for="" class="text-base font-bold text-primary">Pesan</label>
                                <textarea type="number" name="message" class="p-3 border rounded-xl"
                                    placeholder="Tulis pesan anda disni serta tujuan melamar di bagian apa "></textarea>
                                @error('message')
                                <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            <button class="btn" type="submit">Kirim</button>
                        </form>


                    </div>
                </div>
            </div>
        </div>
        @endforeach
        @else
        <p class="py-3 text-sm font-bold text-center lg:text-2xl text-secondary">
            Saat ini, belum ada lowongan yang tersedia.
            Tetapi jika Anda tertarik bergabung, kirimkan CV Anda melalui formulir di bawah.
            Kami akan menghubungi Anda saat ada kesempatan yang sesuai!
        </p>
        <div class="flex flex-col items-center justify-between lg:flex-row">
            <div class="flex flex-col items-center w-full gap-3 lg:w-1/2">

                <img src="{{ asset('asset/img/job_vacancy.jpg') }}" alt="" class="object-cover w-full h-full bg-center">
            </div>
            <form class="flex flex-col w-full gap-4 lg:w-1/2" action="{{route('apply')}}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="flex flex-col gap-3 py-2">
                    <label for="" class="text-base font-bold text-primary">Nama Lengkap</label>
                    <input type="text" name="name" class="p-3 border rounded-xl" placeholder="Nama Lengkap">
                    @error('name')
                    <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col gap-3 py-2">
                    <label for="" class="text-base font-bold text-primary">Email</label>
                    <input type="email" name="email" class="p-3 border rounded-xl" placeholder="Email Aktif">
                    @error('email')
                    <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 py-2">
                    <label for="" class="text-base font-bold text-primary">Telphone</label>
                    <input type="number" name="phone" class="p-3 border rounded-xl" placeholder="Nomer Whatsapp Aktif">
                    @error('phone')
                    <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col gap-3 py-2">
                    <label for="" class="text-base font-bold text-primary">CV</label>
                    <input type="file" name="file_cv" class="p-3 border rounded-xl" placeholder="CV Anda">
                    @error('file_cv')
                    <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col gap-3 py-2">
                    <label for="" class="text-base font-bold text-primary">Pesan</label>
                    <textarea type="number" name="message" class="p-3 border rounded-xl"
                        placeholder="Tulis pesan anda disni serta tujuan melamar di bagian apa "></textarea>
                    @error('message')
                    <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <button class="btn" type="submit">Kirim</button>
            </form>
        </div>

        @endif



    </div>

</div>
@endsection
@section('script')
<script>
    // Cek apakah ada pesan success
        @if(session('success'))
            Swal.fire({
                title: 'Sukses!',
                text: '{{ session('success') }}',
                icon: 'success',
                customClass: {
                    popup: 'bg-green-50 border border-green-200 rounded-lg shadow-lg',
                    title: 'text-green-800 font-bold text-xl',
                    content: 'text-green-600 mt-2',
                    confirmButton: 'bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline'
                },
                confirmButtonText: 'OK'
            });
        @endif

        // Cek apakah ada pesan error
        @if(session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                customClass: {
                    popup: 'bg-red-50 border border-red-200 rounded-lg shadow-lg',
                    title: 'text-red-800 font-bold text-xl',
                    content: 'text-red-600 mt-2',
                    confirmButton: 'bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline'
                },
                confirmButtonText: 'OK'
            });
        @endif
</script>
@stop
