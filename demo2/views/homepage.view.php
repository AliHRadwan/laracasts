<?php $heading = "About"; ?>

<!DOCTYPE html>
<html lang="en">
    
<?php require __DIR__ . '/partials/head.php'; ?>

<body class="flex min-h-screen flex-col">
    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/banner.php'; ?>

    <main class="flex-1">

        <section class="mx-auto max-w-5xl px-4 pt-16 pb-20 sm:px-6 sm:pt-20 mt-20">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-gray-200 py-1 ps-2 pe-3 text-xs font-medium text-gray-600">
                <span class="relative flex size-2">
                    <span
                        class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                </span>
                Available for one new project in Q3
            </span>

            <h1 class="mt-6 max-w-2xl text-4xl font-semibold tracking-tight text-gray-900 sm:text-5xl">
                I help funded product teams ship decisions they can still defend a year later.
            </h1>

            <p class="mt-5 max-w-xl text-lg text-pretty text-gray-600">
                Contract product designer working end-to-end &mdash; research, flows, UI, and the handoff
                that keeps engineering from guessing. Based in Lisbon, working with teams everywhere.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a
                    href="/contact"
                    class="rounded-md bg-violet-600 px-6 py-3 text-sm font-medium text-white transition hover:bg-violet-700">
                    Start a project
                </a>

                <a
                    href="/work"
                    class="inline-flex items-center gap-1 text-sm font-medium text-gray-700 transition hover:text-gray-900">
                    See the work
                    <svg
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        class="size-4 rtl:rotate-180">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>