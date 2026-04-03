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

                <?php echo view('partials/page-title', array('subtitle' => 'Apps', 'title' => 'Calendar')); ?>

                <div class="grid md:grid-cols-2 gap-6">

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title mb-1">Rater Js Example</h4>
                            </div> <!-- card-title end -->

                            <div class="pt-5">
                                <div id="basic-rater"></div>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title mb-1">5 star rater with step</h4>
                            </div> <!-- card-title end -->

                            <div class="pt-5">
                                <div id="rater-step"></div>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title mb-1">Random Number Betweeen</h4>
                            </div> <!-- card-title end -->

                            <div class="pt-5">
                                <div id="rater-message"></div>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title mb-1">On hover Event</h4>
                            </div> <!-- card-title end -->

                            <div class="pt-5">
                                <div>
                                    <div id="rater-onhover" class="align-middle"></div>
                                    <span class="ratingnum inline-block text-center rounded-full w-6 h-full text-sm bg-info text-white align-middle ms-2"></span>
                                </div>
                            </div>
                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title mb-1">Clear/Reset rater</h4>
                            </div> <!-- card-title end -->

                            <div class="pt-5">
                                <div class="flex items-center">
                                    <div id="raterreset" class="align-middle"></div>
                                    <span class="clear-rating"></span>
                                    <button id="raterreset-button" class="btn btn-sm bg-primary text-white ms-4">Reset</button>
                                </div>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                </div> <!-- grid-end -->
            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>



    <?= $this->include('partials/footer-scripts') ?>

    <!-- rater-js plugin -->
    <script src="/assets/libs/rater-js/index.js"></script>

    <!-- Rating Demo js -->
    <script src="/assets/js/pages/extended-ratings.js"></script>

</body>

</html>