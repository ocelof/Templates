<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Form Rang')); ?>


    <link rel="stylesheet" href="/assets/libs/nouislider/nouislider.min.css">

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

                <?php echo view('partials/page-title', array('subtitle' => 'Form', 'title' => 'Range')); ?>

                <div class="grid 2xl:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Basic Example</h4><!-- end card title -->
                                </div>

                                <div id="slider"></div>
                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Using HTML5 input elements</h4><!-- end card title -->
                                </div>

                                <div id="html5"></div>
                                <div class="flex mt-3 gap-2">
                                    <select id="input-select" class="form-select w-auto"></select>
                                    <input type="number" class="form-input w-auto" min="-20" max="40" step="1" id="input-number">
                                </div>
                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Locking sliders together</h4><!-- end card title -->
                                </div>

                                <div class="">
                                    <div class="slider" id="slider1"></div>
                                    <span class="example-val text-gray-600 dark:text-zinc-100 mt-2" id="slider1-span"></span>

                                    <div class="slider" id="slider2"></div>
                                    <span class="example-val text-gray-600 dark:text-zinc-100 mt-2" id="slider2-span"></span>

                                    <button id="lockbutton" class="btn bg-primary text-white">Lock</button>
                                </div>
                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Only showing tooltips when sliding handle</h4><!-- end card title -->
                                </div>

                                <div class="slider" id="slider-hide"></div>
                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Colored Connect Elements</h4><!-- end card title -->
                                </div>

                                <div class="slider" id="slider-color"></div>
                            </div>
                        </div><!-- Card End -->
                    </div><!-- space-y-6 End -->

                    <div class="space-y-6">
                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Colorpicker</h4><!-- end card title -->
                                </div>

                                <div class="sliders" id="red"></div>
                                <div class="sliders" id="green"></div>
                                <div class="sliders" id="blue"></div>

                                <div id="result"></div>

                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Non linear slider</h4><!-- end card title -->
                                </div>

                                <div id="nonlinear"></div>
                                <span class="example-val text-gray-600 dark:text-zinc-100" id="lower-value"></span>
                                <span class="example-val text-gray-600 dark:text-zinc-100" id="upper-value"></span>
                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Creating a toggle</h4><!-- end card title -->
                                </div>

                                <div id="slider-toggle"></div>
                            </div>
                        </div><!-- Card End -->

                        <div class="card">
                            <div class="p-6">
                                <div>
                                    <h4 class="card-title mb-5">Soft limits</h4><!-- end card title -->
                                </div>

                                <div class="mb-8" id="soft"></div>
                            </div>
                        </div><!-- Card End -->
                    </div><!-- space-y-6 End -->
                </div><!-- Grid End -->
            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/footer-scripts') ?>

    <script src="/assets/libs/nouislider/nouislider.min.js"></script>
    <script src="/assets/libs/wnumb/wNumb.min.js"></script>

    <script src="/assets/js/pages/form-rangeslider.js"></script>

</body>

</html>