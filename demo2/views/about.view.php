<?php $heading = "About"; ?>

<!DOCTYPE html>
<html lang="en">
    
<?php require __DIR__ . '/partials/head.php'; ?>

<body class="flex min-h-screen flex-col">
    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/banner.php'; ?>

    <main class="flex-1">

        <section id="about" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16 sm:px-6 sm:py-20 mt-20">
            <div class="grid gap-12 sm:grid-cols-5 sm:items-start">
                <div class="sm:col-span-2">
                    <img alt=""
                        src="https://images.unsplash.com/photo-1758874383661-2bb57a2b2379?q=80&w=2664&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                        class="aspect-square w-full rounded-lg object-cover" />
                </div>

                <div class="sm:col-span-3">
                    <p class="text-sm font-medium text-violet-600">About</p>

                    <h2 class="mt-2 text-2xl font-semibold text-gray-900 sm:text-3xl">
                        Seven years in, still happiest in the messy middle of a project.
                    </h2>

                    <p class="mt-4 text-gray-600">
                        I spent four years as an in-house designer at two Series A startups before going
                        independent in 2021. Now I work with two or three teams a year, usually stepping in
                        right after a fundraise or right before one, when product decisions carry the most
                        weight.
                    </p>

                    <dl class="mt-8 grid grid-cols-3 gap-4 border-t border-gray-200 pt-8">
                        <div>
                            <dt class="text-xs text-gray-500">Years independent</dt>
                            <dd class="mt-1 text-2xl font-semibold text-gray-900">4</dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Products shipped</dt>
                            <dd class="mt-1 text-2xl font-semibold text-gray-900">23</dd>
                        </div>

                        <div>
                            <dt class="text-xs text-gray-500">Repeat clients</dt>
                            <dd class="mt-1 text-2xl font-semibold text-gray-900">9</dd>
                        </div>
                    </dl>

                    <ul class="mt-8 flex flex-wrap gap-2">
                        <li class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            Product strategy
                        </li>
                        <li class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            Design systems
                        </li>
                        <li class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            User research
                        </li>
                        <li class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            Figma &amp; code
                        </li>
                    </ul>
                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>