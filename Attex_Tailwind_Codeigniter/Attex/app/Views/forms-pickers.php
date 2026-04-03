<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Picker')); ?>

    <!-- datepicker css -->
    <link rel="stylesheet" href="/assets/libs/flatpickr/flatpickr.min.css">

    <!-- One of the following themes -->
    <link rel="stylesheet" href="/assets/libs/@simonwep/pickr/themes/classic.min.css"> <!-- 'classic' theme -->
    <link rel="stylesheet" href="/assets/libs/@simonwep/pickr/themes/monolith.min.css"> <!-- 'monolith' theme -->
    <link rel="stylesheet" href="/assets/libs/@simonwep/pickr/themes/nano.min.css"> <!-- 'nano' theme -->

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

                <?php echo view('partials/page-title', array('subtitle' => 'Form', 'title' => 'Picker')); ?>

                <div class="grid 2xl:grid-cols-2 grid-cols-1 gap-6">
                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">Basic Example</h4><!-- end card title -->
                            <input type="text" class="form-input" id="datepicker-basic">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">DateTime</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-datetime">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">Human-friendly Dates</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-humanfd">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">MinDate and MaxDate</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-minmax">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">Disabling dates</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-disable">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">Selecting multiple dates</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-multiple">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">Range</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-range">
                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">
                            <h4 class="card-title mb-5">Picker</h4><!-- end card title -->

                            <input type="text" class="form-input" id="datepicker-timepicker">
                        </div>
                    </div> <!-- end card -->

                    <div class="2xl:col-span-2">
                        <div class="card">
                            <div class="p-6">
                                <h4 class="card-title mb-5">Colorpicker</h4><!-- end card title -->
                                <div>
                                    <h5 class="text-base mb-3">Themes</h5>
                                    <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6">
                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Classic Demo</h5>
                                            <p class="text-gray-400 grow">Use <code>classic-colorpicker</code> class to set
                                                classic colorpicker.</p>
                                            <div class="classic-colorpicker"></div>
                                        </div>
                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Monolith Demo</h5>
                                            <p class="text-gray-400 grow">Use <code>monolith-colorpicker</code> class to set
                                                monolith colorpicker.</p>
                                            <div class="monolith-colorpicker"></div>
                                        </div>
                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Nano Demo</h5>
                                            <p class="text-gray-400 grow">Use <code>nano-colorpicker</code> class to set nano
                                                colorpicker.</p>
                                            <div class="nano-colorpicker"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <h5 class="text-base mb-2">Options</h5>

                                    <div class="grid lg:grid-cols-5 md:grid-cols-3 gap-6">
                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Demo</h5>
                                            <p class="text-gray-400 grow">Use <code>colorpicker-demo</code> class to set demo
                                                option colorpicker.</p>
                                            <div class="colorpicker-demo"></div>
                                        </div>

                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Picker with Opacity & Hue</h5>
                                            <p class="text-gray-400 grow">Use <code>colorpicker-opacity-hue</code> class to set
                                                colorpicker with opacity & hue.</p>
                                            <div class="colorpicker-opacity-hue"></div>
                                        </div>

                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Switches</h5>
                                            <p class="text-gray-400 grow">Use <code>colorpicker-switch</code> class to set switch
                                                colorpicker.</p>
                                            <div class="colorpicker-switch"></div>
                                        </div>

                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Picker with Input</h5>
                                            <p class="text-gray-400 grow">Use <code>colorpicker-input</code> class to set
                                                colorpicker with input.</p>
                                            <div class="colorpicker-input"></div>
                                        </div>

                                        <div class="bg-slate-100 p-4 rounded-md flex flex-col">
                                            <h5 class="text-base text-gray-400 mb-2 shrink-0">Color Format</h5>
                                            <p class="text-gray-400 grow">Use <code>colorpicker-format</code> class to set
                                                colorpicker with format option.</p>
                                            <div class="colorpicker-format"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end preview -->
                            </div><!-- end p-6 -->
                        </div> <!-- end card -->
                    </div> <!-- end 2xl:col-span-2 -->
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

    <!-- datepicker js -->
    <script src="/assets/libs/flatpickr/flatpickr.min.js"></script>

    <!-- Modern colorpicker bundle js -->
    <script src="/assets/libs/@simonwep/pickr/pickr.min.js"></script>

    <!-- init js -->
    <script src="/assets/js/pages/form-flatpickr.js"></script>

    <!-- init js -->
    <script src="/assets/js/pages/form-color-pickr.js"></script>

</body>

</html>