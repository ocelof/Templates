<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Vector')); ?>

    <!-- plugin css -->
    <link href="/assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css">

    <?= $this->include('partials/head-css') ?>
</head>

<body>

    <div class="flex wrapper">

        <?= $this->include('partials/menu') ?>

        <div class="page-content">

            <?= $this->include('partials/topbar') ?>

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->
            <main class="p-6">

                <?php echo view('partials/page-title', array('subtitle' => 'Maps', 'title' => 'Vector')); ?>

                <div class="grid lg:grid-cols-2 gap-6">

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">World Vector Map</h4>

                            <div class="mb-3">
                                <div id="world-map-markers" style="height: 360px"></div>
                            </div>
                        </div>
                    </div> <!-- card end -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">World Vector Map</h4>

                            <div class="mb-3">
                                <div id="world-map-markers-line" style="height: 360px"></div>
                            </div>
                        </div>
                    </div> <!-- card end -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">India Vector Map</h4>
                            <div class="mb-3">
                                <div id="india-vector-map" style="height: 360px"></div>
                            </div>
                        </div>
                    </div> <!-- card end -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Canada Vector Map</h4>
                            <div class="mb-3">
                                <div id="canada-vector-map" style="height: 360px"></div>
                            </div>
                        </div>
                    </div> <!-- card end -->


                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Russia Vector Map</h4>
                            <div class="mb-3">
                                <div id="russia-vector-map" style="height: 360px"></div>
                            </div>
                        </div>
                    </div><!-- card end -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">US Vector Map</h4>
                            <div class="mb-3">
                                <div id="usa-vector-map" style="height: 360px"></div>
                            </div>
                        </div>
                    </div><!-- card end -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Iraq Vector Map</h4>
                            <div class="mb-3">
                                <div id="iraq-vector-map" style="height: 360px"></div>
                            </div>
                        </div>
                    </div><!-- card end -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Spain Vector Map</h4>
                            <div class="mb-3">
                                <div id="spain-vector-map" style="height: 360px"></div>
                            </div>
                        </div>
                    </div><!-- card end -->

                </div><!-- end grid-->

            </main>
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

            <?= $this->include('partials/footer') ?>

        </div>

    </div>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/footer-scripts') ?>

    <!-- Vector Map Js -->
    <script src="/assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
    <script src="/assets/libs/jsvectormap/maps/world-merc.js"></script>
    <script src="/assets/libs/jsvectormap/maps/world.js"></script>
    <script src="/assets/js/maps/in-mill-en.js"></script>
    <script src="/assets/js/maps/canada.js"></script>
    <script src="/assets/js/maps/iraq.js"></script>
    <script src="/assets/js/maps/russia.js"></script>
    <script src="/assets/js/maps/spain.js"></script>
    <script src="/assets/js/maps/us-aea-en.js"></script>
    <script src="/assets/js/maps/us-lcc-en.js"></script>
    <script src="/assets/js/maps/us-mill-en.js"></script>

    <!-- Vector Map Demo js-->
    <script src="/assets/js/pages/maps-vector.js"></script>

</body>

</html>