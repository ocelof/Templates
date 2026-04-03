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
                            <h4 class="card-title mb-4">Basic Area Chart</h4>
                            <div dir="ltr">
                                <div id="basic-area" class="apex-charts" data-colors="#fa6767"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Spline Area</h4>
                            <div dir="ltr">
                                <div id="spline-area" class="apex-charts" data-colors="#3e60d5,#6c757d"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Area Chart - Datetime X-axis</h4>
                            <div class="toolbar apex-toolbar">
                                <button id="one_month" class="btn btn-sm btn-light">1M</button>
                                <button id="six_months" class="btn btn-sm btn-light">6M</button>
                                <button id="one_year" class="btn btn-sm btn-light active">1Y</button>
                                <button id="ytd" class="btn btn-sm btn-light">YTD</button>
                                <button id="all" class="btn btn-sm btn-light">ALL</button>
                            </div>
                            <div dir="ltr">
                                <div id="area-chart-datetime" class="apex-charts" data-colors="#6c757d"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Area with Negative Values</h4>
                            <div dir="ltr">
                                <div id="area-chart-negative" class="apex-charts" data-colors="#47ad77,#ffbc00"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Selection - Github Style</h4>
                            <div dir="ltr">
                                <div id="area-chart-github" class="apex-charts" data-colors="#7BD39A"></div>
                                <div class="pt-2 pb-2">
                                    <div class="flex items-center gap-3">
                                        <div class="col-auto">
                                            <img src="/assets/images/users/avatar-2.jpg" class="h-8 rounded" alt="file-image">
                                        </div>
                                        <div class="col ps-0">
                                            <a href="javascript:void(0);" class="text-muted fw-bold">Coderthemes</a>
                                        </div>
                                    </div>
                                </div>
                                <div id="area-chart-github2" class="apex-charts" data-colors="#FF7F00"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Stacked Area</h4>
                            <div dir="ltr">
                                <div id="stacked-area" class="apex-charts" data-colors="#3e60d5,#47ad77,#e3eaef"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Irregular TimeSeries</h4>
                            <div dir="ltr">
                                <div id="area-timeSeries" class="apex-charts" data-colors="#39afd1,#fa5c7c,#3e60d5"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-4">Area Chart with Null values</h4>
                            <div dir="ltr">
                                <div id="area-chart-nullvalues" class="apex-charts" data-colors="#6c757d"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                </div>
               


            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/footer-scripts') ?>

    <!-- Apex Charts Plugin js -->
    <script src="/assets/libs/moment/moment.js"></script>
    <script src="/assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Apex Chart Area Plugin js -->
    <script src="https://apexcharts.com/samples/assets/stock-prices.js"></script>
    <script src="https://apexcharts.com/samples/assets/series1000.js"></script>
    <script src="https://apexcharts.com/samples/assets/github-data.js"></script>
    <script src="https://apexcharts.com/samples/assets/irregular-data-series.js"></script>
    
    <!-- Apex Chart Demo Js -->
    <script src="/assets/js/pages/apex-area.js"></script>

</body>

</html>