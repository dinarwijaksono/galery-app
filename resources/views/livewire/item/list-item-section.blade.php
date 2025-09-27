<section class="grid grid-cols-3 md:grid-cols-4 gap-2 my-4 mx-10">
    <div
        class="border border-slate-300 rounded min-h-40 md:min-h-70 shadow bg-teal-300 hover:shadow-orange-500 hover:scale-101 flex justify-center items-center">
        <button type="button" wire:click="doShowFormUpload"
            class="inline-block rounded-sm bg-slate-600 focus:bg-slate-500 px-2 md:px-6 py-1 md:py-2 text-[10px] md:text-sm text-white transition hover:scale-110 hover:shadow-xl">Tambah</button>
    </div>

    @for ($i = 0; $i < 10; $i++)
        <div class="border border-slate-300 rounded min-h-40 md:min-h-70 shadow bg-teal-300 hover:shadow-orange-500 hover:scale-101"
            style="background-image: url('/storage/foto.png'); background-size: cover; background-position: center; ">

        </div>
    @endfor
</section>
