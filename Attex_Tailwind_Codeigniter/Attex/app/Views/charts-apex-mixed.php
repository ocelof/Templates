<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Dashboard')); ?>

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

                <?php echo view('partials/page-title', array('subtitle' => 'Documentation', 'title' => 'Changelog')); ?>

                <div class="grid xl:grid-cols-2 gap-6">
                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Line & Column Chart</h4>
                            <div dir="ltr">
                                <div id="line-column-mixed" class="apex-charts" data-colors="#3e60d5,#47ad77"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Multiple Y-Axis Chart</h4>
                            <div dir="ltr">
                                <div id="multiple-yaxis-mixed" class="apex-charts" data-colors="#3e60d5,#39afd1,#fa5c7c"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Line & Area Chart</h4>
                            <div dir="ltr">
                                <div id="line-area-mixed" class="apex-charts" data-colors="#47ad77,#fa5c7c"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Line, Column & Area Chart</h4>
                            <div dir="ltr">
                                <div id="all-mixed" class="apex-charts" data-colors="#3e60d5,#39afd1,#fa5c7c"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                </div><!-- end Grid -->


            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/footer-scripts') ?>

    <!-- Apex Charts js -->
    <script src="/assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Apex Chart Mixed Demo js -->
    <script src="/assets/js/pages/apex-mixed.js"></script>

</body>

</html>