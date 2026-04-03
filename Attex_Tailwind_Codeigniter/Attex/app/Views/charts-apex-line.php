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
                            <h4 class="card-title">Simple line chart</h4>
                            <div dir="ltr">
                                <div id="line-chart" data-colors="#ffbc00"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Line with Data Labels</h4>
                            <div dir="ltr">
                                <div id="line-chart-datalabel" data-colors="#6c757d,#3e60d5"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Zoomable Timeseries</h4>
                            <div dir="ltr">
                                <div id="line-chart-zoomable" data-colors="#fa5c7c"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Line Chart with Annotations</h4>
                            <div dir="ltr">
                                <div id="line-chart-annotations" data-colors="#39afd1"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Syncing charts</h4>
                            <div id="line-chart-syncing2" data-colors="#3e60d5"></div>
                            <div dir="ltr">
                                <div id="line-chart-syncing" data-colors="#6c757d"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Gradient Line Chart</h4>
                            <div dir="ltr">
                                <div id="line-chart-gradient" class="apex-charts"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Missing / Null values</h4>
                            <div dir="ltr">
                                <div id="line-chart-missing" data-colors="#ffbc00,#47ad77,#39afd1"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Dashed Line Chart</h4>
                            <div dir="ltr">
                                <div id="line-chart-dashed" data-colors="#6c757d,#47ad77,#39afd1"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Stepline Chart</h4>
                            <div dir="ltr">
                                <div id="line-chart-stepline" data-colors="#47ad77"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Brush Chart</h4>
                            <div dir="ltr">
                                <div id="chart-line2" data-colors="#3e60d5"></div>
                                <div id="chart-line" data-colors="#39afd1"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title">Realtime Chart</h4>
                            <div dir="ltr">
                                <div id="line-chart-realtime" data-colors="#39afd1"></div>
                            </div>
                        </div>
                    </div> <!-- end card -->

                </div><!-- end Grid -->

        </div> <!-- container -->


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

    <!-- Apex Chart js -->
    <script src="/assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Apex Chart line Demo js -->
    <script src="https://apexcharts.com/samples/assets/stock-prices.js"></script>
    <script src="https://apexcharts.com/samples/assets/irregular-data-series.js"></script>
    <script src="/assets/js/pages/apex-line.js"></script>

</body>

</html>