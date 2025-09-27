<div class="flex justify-center items-center h-screen">
    <section class="bg-white shadow w-10/12 md:w-5/12 p-4 border border-slate-300 rounded">
        <h1 class="font-semibold text-center text-xl text-teal-600">LOGIN</h1>

        @error('general')
            <div role="alert" class="border-s-4 border-red-700 bg-red-50 p-4 my-4 shadow">
                <div class="flex items-center gap-2 text-red-700">
                    <strong class="font-medium"> Gagal </strong>
                </div>

                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            </div>
        @enderror

        <div class="mb-4">
            <label for="email">
                <span class="text-gray-700">Email</span>

                <input type="text" wire:model="email" autocomplete="off"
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

        <div class="mb-8 flex justify-end">
            <button type="button" wire:click="doLogin"
                class="inline-block rounded-sm bg-indigo-600 px-2 py-1 md:px-4 md:py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Login</button>
        </div>

        <div class="mb-4 flex justify-center">
            <a href="/register" class="text-indigo-600 text-sm hover:underline">Saya belum punya akun</a>
        </div>

    </section>
</div>
