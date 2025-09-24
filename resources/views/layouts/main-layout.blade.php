<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')

    <link rel="stylesheet" href="/css/style.css">

</head>

<body class="bg-zinc-100">

    <header class="bg-teal-50 shadow">
        <div class="mx-auto max-w-screen-xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="md:flex md:items-center md:gap-12">
                    <a href="/" class="block text-teal-600 text-xl font-semibold" href="#">Galery App</a>
                </div>

                <div class="hidden md:block">
                    <nav aria-label="Global">
                        <ul class="flex items-center gap-6 text-sm">
                            <li>
                                <a class="text-gray-500 transition hover:text-teal-600 hover:underline"
                                    href="/">Home</a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <div class="flex items-center gap-4">
                    <div class="sm:flex sm:gap-4">
                        <button
                            class="inline-block rounded px-2 py-2 text-sm font-medium text-teal-600 transition hover:underline"
                            href="#">Profile</button>

                        <button
                            class="inline-block rounded bg-red-600 px-2 py-2 text-sm font-medium text-white transition hover:scale-110 hover:shadow-xl"
                            href="#">Logout</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('main-section')

</body>

</html>
