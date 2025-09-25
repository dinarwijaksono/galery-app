<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ env('APP_NAME') }}</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-zinc-100">

    <div class="flex justify-center items-center h-screen">
        <section class="bg-white shadow w-10/12 md:w-5/12 p-4 border border-slate-300 rounded">
            <h1 class="font-semibold text-center text-xl text-teal-600">DAFTAR</h1>

            <div class="mb-4">
                <label for="name">
                    <span class="text-gray-700">Nama</span>

                    <input type="text" id="name"
                        class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                        placeholder="Nama" />

                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                </label>
            </div>

            <div class="mb-4">
                <label for="email">
                    <span class="text-gray-700">Email</span>

                    <input type="text"
                        class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                        placeholder="Email" />

                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                </label>
            </div>

            <div class="mb-4">
                <label for="password">
                    <span class="text-gray-700">Password</span>

                    <input type="password"
                        class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                        placeholder="Kata sandi" />

                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                </label>
            </div>

            <div class="mb-4">
                <label for="confirmPassword">
                    <span class="text-gray-700">Konfirmasi Password</span>

                    <input type="password" id="confirmPassword"
                        class="my-1 w-full rounded border border-slate-300 bg-slate-200 p-2 shadow-sm sm:text-sm"
                        placeholder="Kata sandi" />

                    <p class="text-red-600 italic">Lorem ipsum, dolor sit amet consectetur adipisicing.</p>
                </label>
            </div>

            <div class="mb-8 flex justify-end">
                <button
                    class="inline-block rounded-sm bg-indigo-600 px-2 py-1 md:px-4 md:py-2 text-sm text-white transition hover:scale-110 hover:shadow-xl focus:ring-3 focus:outline-hidden">Simpan</button>
            </div>

            <div class="mb-4 flex justify-center">
                <a href="/login" class="text-indigo-600 text-sm hover:underline">Saya sudah punya akun</a>
            </div>

        </section>
    </div>

</body>

</html>
