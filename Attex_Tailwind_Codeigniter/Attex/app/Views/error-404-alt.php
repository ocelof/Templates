<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Error 404 Alt Page')); ?>

    <?= $this->include('partials/head-css') ?>
</head>

<body>

    <div class="flex wrapper">

        <?= $this->include('partials/menu') ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="page-content">

            <?= $this->include('partials/topbar') ?>

            <main class="p-6">

                <?php echo view('partials/page-title', array('subtitle' => 'Extra Pages', 'title' => '404 Page')); ?>

                <div class="flex flex-col items-center justify-center">

                        <div class="text-center max-w-xl">
                            <h1 class="text-primary text-7xl drop-shadow-xl">404</h1>
                            <h4 class="text-danger text-lg uppercase my-7">Page Not Found</h4>
                            <p>It's looking like you may have taken a wrong turn. Don't worry... it happens to the best of us. Here's a little tip that might help you get back on track.</p>
                            <a href="index.html" role="button" class="btn bg-info text-white mt-10"><i class="ri-home-4-line me-2"></i> Back to Home</a>
                        </div>

                </div> <!-- end flex -->

            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/footer-scripts') ?>

</body>

</html>