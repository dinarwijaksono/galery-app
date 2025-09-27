@extends('layouts.main-layout')

@section('main-section')
    @livewire('item.list-item-section')

    @livewire('item.upload-file-form')

    <section class="hidden justify-center items-center fixed top-0 left-0 bottom-0 right-0 bg-slate-500/50">
        <div class="bg-white w-10/12 md:w-7/12 border border-red-500">
            <div>
                <img src="/storage/foto.png" alt="foto" class="w-full">
            </div>

            <div class="flex justify-center gap-4 py-2">
                <button
                    class="inline-block rounded-sm bg-red-600 px-2 py-1 md:px-4 md:py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Hapus</button>

                <button
                    class="inline-block rounded-sm bg-slate-500 px-2 py-1 md:px-4 md:py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Kembali</button>
            </div>
        </div>
    </section>
@endsection
