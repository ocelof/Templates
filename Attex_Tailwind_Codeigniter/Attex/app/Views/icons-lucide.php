<?= $this->include('partials/main') ?>

    <head>
       <?php echo view('partials/title-meta', array('title' => 'Lucide Icons')); ?>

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

                    <?php echo view('partials/page-title', array('subtitle' => 'Icons', 'title' => 'Lucide Icons')); ?>

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-4">All Icons</h5>
                            <p class="card-title-desc mb-6">Use <code>&lt;i icon-name="menu"&gt;&lt;/i&gt;</code></p>

                            <div class="grid lg:grid-cols-5 md:grid-cols-3 gap-6 icons-list-demo" id="icons"> </div>
                        </div>
                    </div> <!-- end card -->

                </main>

                <?= $this->include('partials/footer') ?>

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

        </div>

        <?= $this->include('partials/customizer') ?>

        <!-- Lucide Icons Demo js -->
        <script src="/assets/js/pages/icons-lucide.js"></script>

        <?= $this->include('partials/footer-scripts') ?>

    </body>

</html>