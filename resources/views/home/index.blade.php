@extends('layouts.main-layout')

@section('main-section')
    <section class="grid grid-cols-3 md:grid-cols-4 gap-2 my-4 mx-10">
        <div
            class="border border-slate-300 rounded min-h-40 md:min-h-70 shadow bg-teal-300 hover:shadow-orange-500 hover:scale-101 flex justify-center items-center">
            <button type="button"
                class="inline-block rounded-sm bg-slate-600 focus:bg-slate-500 px-6 py-2 text-sm font-medium text-white transition hover:scale-110 hover:shadow-xl">Tambah</button>
        </div>

        @for ($i = 0; $i < 10; $i++)
            <div
                class="border border-slate-300 rounded min-h-40 md:min-h-70 shadow bg-teal-300 hover:shadow-orange-500 hover:scale-101">

            </div>
        @endfor
    </section>

    <section class="hidden top-0 left-0 bottom-0 right-0 bg-slate-500/50 flex justify-center items-center">

        <div class="bg-white w-5/12 p-4 rounded shadow-md">
            <h1 class="text-teal-600 text-2xl font-semibold text-center">Tambah</h1>

            <div class="mb-4">
                <label for="file" class="">
                    <span class="font-medium text-gray-700">File</span>

                    <input type="file"
                        class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm" />

                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                </label>
            </div>

            <div class="mb-4">
                <label for="file" class="mb-4">
                    <span class="font-medium text-gray-700">Nama file</span>

                    <input type="text"
                        class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                        placeholder="Nama file" />

                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                </label>
            </div>

            <div class="flex justify-end gap-2">
                <button
                    class="inline-block rounded-sm bg-red-600 px-4 py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Batal</button>

                <button
                    class="inline-block rounded-sm bg-indigo-600 px-4 py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Simpan</button>
            </div>

        </div>

    </section>
@endsection
