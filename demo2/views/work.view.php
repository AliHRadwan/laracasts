<?php $heading = "Work"; ?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/partials/head.php'; ?>

<body class="flex min-h-screen flex-col">

    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/banner.php'; ?>

    <main class="flex-1">

        <section id="work" class="scroll-mt-16 border-t border-gray-100 bg-gray-50">
            <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 sm:py-20">
                <div class="max-w-lg">
                    <p class="text-sm font-medium text-violet-600">Selected work</p>
                    <h2 class="mt-2 text-2xl font-semibold text-gray-900 sm:text-3xl">
                        Three projects, three different kinds of hard problem.
                    </h2>
                </div>

                <div class="mt-12 space-y-16">
                    <article
                        class="group relative grid items-center gap-8 rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-8 has-[a:focus-visible]:outline-violet-600 sm:grid-cols-2 sm:gap-12">
                        <img alt=""
                            src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&q=80&w=1160"
                            class="aspect-4/3 w-full rounded-lg object-cover" />

                        <div>
                            <p class="text-xs font-medium tracking-wide text-gray-500 uppercase">
                                Fieldnote &middot; Product design &middot; 2025
                            </p>

                            <h3 class="mt-2 text-xl font-semibold text-gray-900">
                                <a href="#"
                                    class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent">Redesigning
                                    the editor that field engineers actually trust</a>
                            </h3>

                            <p class="mt-3 text-gray-600">
                                Cut average report time from 11 minutes to 4 by rebuilding the note editor around
                                offline-first sync, not adding features on top of it.
                            </p>

                            <p aria-hidden="true"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-violet-600 transition group-hover:text-violet-700">
                                View case study
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 rtl:rotate-180">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </p>
                        </div>
                    </article>

                    <article
                        class="group relative grid items-center gap-8 rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-8 has-[a:focus-visible]:outline-violet-600 sm:grid-cols-2 sm:gap-12">
                        <div class="sm:order-last">
                            <img alt=""
                                src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=1160"
                                class="aspect-4/3 w-full rounded-lg object-cover" />
                        </div>

                        <div>
                            <p class="text-xs font-medium tracking-wide text-gray-500 uppercase">
                                Orbitly &middot; 0&rarr;1 &middot; 2024
                            </p>

                            <h3 class="mt-2 text-xl font-semibold text-gray-900">
                                <a href="#"
                                    class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent">Taking
                                    a team dashboard from spreadsheet to shippable</a>
                            </h3>

                            <p class="mt-3 text-gray-600">
                                Designed the first version of Orbitly's workspace, from onboarding through
                                billing, and stayed on through their seed round launch.
                            </p>

                            <p aria-hidden="true"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-violet-600 transition group-hover:text-violet-700">
                                View case study
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 rtl:rotate-180">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </p>
                        </div>
                    </article>

                    <article
                        class="group relative grid items-center gap-8 rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-8 has-[a:focus-visible]:outline-violet-600 sm:grid-cols-2 sm:gap-12">
                        <img alt=""
                            src="https://images.unsplash.com/photo-1522252234503-e356532cafd5?auto=format&fit=crop&q=80&w=1160"
                            class="aspect-4/3 w-full rounded-lg object-cover" />

                        <div>
                            <p class="text-xs font-medium tracking-wide text-gray-500 uppercase">
                                Northwind Studio &middot; Design system &middot; 2023
                            </p>

                            <h3 class="mt-2 text-xl font-semibold text-gray-900">
                                <a href="#"
                                    class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent">A
                                    component library three teams could actually share</a>
                            </h3>

                            <p class="mt-3 text-gray-600">
                                Unified four inconsistent product surfaces into one Figma and code library,
                                reducing new-screen build time by roughly a third.
                            </p>

                            <p aria-hidden="true"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-violet-600 transition group-hover:text-violet-700">
                                View case study
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 rtl:rotate-180">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>