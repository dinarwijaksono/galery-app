@extends('layouts.main-layout')

@section('main-section')
    <section class="mt-8 mx-10">

        <div class="bg-white mb-4">
            <dl class="-my-3 divide-y divide-gray-200 rounded border border-gray-200 text-sm">
                <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                    <dt class="font-medium text-gray-900">Nama</dt>

                    <dd class="text-gray-700 sm:col-span-2">{{ auth()->user()->name }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                    <dt class="font-medium text-gray-900">Email</dt>

                    <dd class="text-gray-700 sm:col-span-2">{{ auth()->user()->email }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                    <dt class="font-medium text-gray-900">Pendaftaran</dt>

                    <dd class="text-gray-700 sm:col-span-2">{{ date('d F Y', strtotime(auth()->user()->created_at)) }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                    <dt class="font-medium text-gray-900">Jumlah file</dt>

                    <dd class="text-gray-700 sm:col-span-2">1234</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 p-3 sm:grid-cols-3 sm:gap-4">
                    <dt class="font-medium text-gray-900">Kapasitas galery</dt>

                    <dd class="text-gray-700 sm:col-span-2">10 mb / 1024 Mb (<span class="text-green-600">
                            {{ number_format((100 / 1024) * 100, 2) }}% </span>)</dd>
                </div>
            </dl>
        </div>

    </section>
@endsection
