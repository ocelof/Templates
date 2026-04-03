<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'File Upload')); ?>

    <!-- Dropzone Plugin Css -->
    <link href="/assets/libs/dropzone/min/dropzone.min.css" rel="stylesheet" type="text/css">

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

                <?php echo view('partials/page-title', array('subtitle' => 'Forms', 'title' => 'File Upload')); ?>

                <div class="card">
                    <div class="p-6">

                        <div class="flex justify-between items-center">
                            <h4 class="card-title mb-1">Dropzone</h4>
                        </div>

                        <div class="pt-5">
                            <form action="#" class="dropzone">
                                <div class="fallback">
                                    <input name="file" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick w-full">
                                    <div class="mb-3">
                                        <i class="ri-upload-cloud-line text-4xl text-gray-300 dark:text-gray-200"></i>
                                    </div>

                                    <h5 class="text-xl text-gray-600 dark:text-gray-200">Drop files here or click to upload.</h5>
                                </div>
                            </form> <!-- end form -->

                            <div class="text-center mt-4">
                                <button type="button" class="btn bg-violet-500 border-violet-500 text-white">Send Files</button>
                            </div> <!-- end button -->

                        </div>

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



    <?= $this->include('partials/footer-scripts') ?>

    <!-- Dropzone js -->
    <script src="/assets/libs/dropzone/min/dropzone.min.js"></script>

</body>

</html>