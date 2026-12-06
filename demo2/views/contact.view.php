<?php $heading = "Contact"; ?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/partials/head.php'; ?>

<body class="flex min-h-screen flex-col">

    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/banner.php'; ?>

    <main class="flex-1">

        <section id="contact" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16 sm:px-6 sm:py-20 mt-20">
            <div class="rounded-2xl bg-gray-900 px-6 py-12 text-center sm:px-12 sm:py-16">
                <h2 class="text-2xl font-semibold text-white sm:text-3xl">
                    Have a project taking shape?
                </h2>

                <p class="mx-auto mt-3 max-w-md text-gray-400">
                    I take on one new engagement at a time, usually starting four to six weeks out. Tell me
                    what you're building and I'll reply within two days.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a href="hello@alihradwan.com"
                        class="rounded-md bg-white px-6 py-3 text-sm font-medium text-gray-900 transition hover:bg-gray-100">
                        hello@alihradwan.com
                    </a>

                    <a href="https://wa.me/+201001192593"
                        class="rounded-md border border-gray-700 px-6 py-3 text-sm font-medium text-white transition hover:bg-gray-800">
                        WhatsApp
                    </a>
                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>

</html>