<div class="flex justify-center items-center h-screen">


    <section class="bg-white shadow w-10/12 md:w-5/12 p-4 border border-slate-300 rounded">
        <h1 class="font-semibold text-center text-xl text-teal-600">DAFTAR</h1>

        @if (session()->has('success'))
            <div role="alert" class="border-s-4 border-green-700 bg-green-50 p-4 my-4 shadow">
                <div class="flex items-center gap-2 text-green-700">
                    <strong class="font-medium"> Success </strong>
                </div>

                <p class="mt-2 text-sm text-green-700">{{ session()->get('success') }}</p>
            </div>
        @endif

        <div class="mb-4">
            <label for="name">
                <span class="text-gray-700">Nama</span>

                <input type="text" id="name" wire:model="name"
                    class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                    placeholder="Nama" />

                @error('name')
                    <p class="text-red-600 italic">{{ $message }}</p>
                @enderror
            </label>
        </div>

        <div class="mb-4">
            <label for="email">
                <span class="text-gray-700">Email</span>

                <input type="text" wire:model="email"
                    class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                    placeholder="Email" />

                @error('email')
                    <p class="text-red-600 italic">{{ $message }}</p>
                @enderror
            </label>
        </div>

        <div class="mb-4">
            <label for="password">
                <span class="text-gray-700">Password</span>

                <input type="password" wire:model="password"
                    class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                    placeholder="Kata sandi" />

                @error('password')
                    <p class="text-red-600 italic">{{ $message }}</p>
                @enderror
            </label>
        </div>

        <div class="mb-4">
            <label for="confirmPassword">
                <span class="text-gray-700">Konfirmasi Password</span>

                <input type="password" id="confirmPassword" wire:model="confirmPassword"
                    class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                    placeholder="Kata sandi" />

                @error('confirmPassword')
                    <p class="text-red-600 italic">{{ $message }}</p>
                @enderror
            </label>
        </div>

        <div class="mb-8 flex justify-end">
            <button type="button" wire:click="doRegister"
                class="inline-block rounded-sm bg-indigo-600 px-2 py-1 md:px-4 md:py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Simpan</button>
        </div>

        <div class="mb-4 flex justify-center">
            <a href="/login" class="text-indigo-600 text-sm hover:underline">Saya sudah punya akun</a>
        </div>

    </section>
</div>
