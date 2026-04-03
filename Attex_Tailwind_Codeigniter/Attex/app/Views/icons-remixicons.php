<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Remix Icons')); ?>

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

                <?php echo view('partials/page-title', array('subtitle' => 'Icons', 'title' => 'Remix Icons')); ?>

                <div class="flex flex-col gap-6" id="icons"></div>

            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/footer-scripts') ?>

    <!-- Remixicons Icons Demo js -->
    <script src="/assets/js/pages/icons-remixicons.js"></script>  

</body>

</html>