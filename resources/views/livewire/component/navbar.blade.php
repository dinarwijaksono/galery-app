<header class="bg-teal-50 shadow">
    <div class="mx-auto max-w-screen-xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="md:flex md:items-center md:gap-12">
                <a href="/" class="block text-teal-600 text-xl font-semibold">Galery App</a>
            </div>

            <div class="block">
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
                    <a class="inline-block rounded px-2 py-2 text-sm font-medium text-teal-600 transition hover:underline"
                        href="/profile">{{ auth()->user()->name }}</a>

                    <button type="button" wire:click="doLogout"
                        class="inline-block rounded bg-red-600 px-2 py-2 text-sm font-medium text-white transition hover:scale-110 hover:shadow-xl">Logout</button>
                </div>
            </div>
        </div>
    </div>
</header>
