<?php $heading = "Not Found"; ?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/partials/head.php'; ?>

<body class="flex min-h-screen flex-col">

    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/banner.php'; ?>

    <main class="flex-1">

        <section id="not-found" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16 sm:px-6 sm:py-20 mt-20">
            <div class="rounded-2xl bg-gray-900 px-6 py-12 text-center sm:px-12 sm:py-16">
                <h2 class="text-2xl font-semibold text-white sm:text-3xl">
                    Sorry, page not found!
                </h2>

                <p class="mt-5 text-blue-600 underline"><a href="/">Back to Homepage</a></p>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
    
</body>

</html>