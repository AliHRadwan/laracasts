<header class="sticky top-0 z-40 border-b border-gray-100 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
        <a href="/"
            class="rounded-xs text-sm font-semibold tracking-tight text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">
             Home
        </a>

        <nav aria-label="Global" class="hidden md:block">
            <ul class="flex items-center gap-8 text-sm text-gray-600">
                <li>
                    <a href="/work"
                        class="rounded-xs transition hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">Work</a>
                </li>
                <li>
                    <a href="/about"
                        class="rounded-xs transition hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">About</a>
                </li>
                <li>
                    <a href="/contact"
                        class="rounded-xs transition hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">Contact</a>
                </li>
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <a href="/contact"
                class="hidden rounded-md bg-violet-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-violet-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600 sm:block">
                Book a call
            </a>

            <button type="button" id="nav-toggle" aria-expanded="false" aria-controls="mobile-nav"
                class="rounded-md p-2 text-gray-600 transition hover:bg-gray-100 focus-visible:ring-2 focus-visible:ring-violet-600 focus-visible:ring-offset-2 md:hidden">
                <span class="sr-only">Toggle menu</span>
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" hidden aria-label="Global Mobile" class="border-t border-gray-100 bg-white md:hidden">
        <ul class="space-y-1 px-4 py-4 text-sm">
            <li>
                <a href="/work"
                    class="block rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">Work</a>
            </li>
            <li>
                <a href="/about"
                    class="block rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">About</a>
            </li>
            <li>
                <a href="/contact"
                    class="block rounded-lg px-3 py-2 text-gray-600 hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600">Contact</a>
            </li>
        </ul>
    </nav>
</header>