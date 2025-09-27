<section @class([
    'fixed top-0 left-0 bottom-0 right-0 flex bg-slate-500/50 justify-center items-center',
    'hidden' => $isHidden,
])>

    <div class="bg-white w-5/12 p-4 rounded shadow-md">
        <h1 class="text-teal-600 text-2xl font-semibold text-center">Tambah</h1>

        <div class="mb-4">
            <label for="file">
                <span class="font-medium text-gray-700">File</span>

                <input type="file" wire:model="file"
                    class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm" />

                @error('file')
                    <p class="text-red-600 italic">{{ $message }}</p>
                @enderror
            </label>
        </div>

        <div class="mb-4">
            <label for="file" class="mb-4">
                <span class="font-medium text-gray-700">Nama file</span>

                <input type="text" wire:model="fileName"
                    class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                    placeholder="Nama file" />

                @error('fileName')
                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                @enderror
            </label>
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" wire:click="doSetHidden"
                class="inline-block rounded-sm bg-red-600 px-4 py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Batal</button>

            <button type="button" wire:click="doUpload"
                class="inline-block rounded-sm bg-indigo-600 px-4 py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Simpan</button>
        </div>

    </div>

</section>
