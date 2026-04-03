<?= $this->include('partials/main') ?>

<head>
   <?php echo view('partials/title-meta', array('title' => 'Form Editor')); ?>

    <!-- quill css -->
    <link href="/assets/libs/quill/quill.core.css" rel="stylesheet" type="text/css">
    <link href="/assets/libs/quill/quill.bubble.css" rel="stylesheet" type="text/css">
    <link href="/assets/libs/quill/quill.snow.css" rel="stylesheet" type="text/css">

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

                <?php echo view('partials/page-title', array('subtitle' => 'Form', 'title' => 'Editor')); ?>

                <div class="flex flex-col gap-6">

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Snow Editor</h4>
                            </div>

                            <div class="pt-5">
                                <div id="snow-editor" style="height: 300px;">
                                    <h3><span class="ql-size-large">Hello World!</span></h3>
                                    <p><br></p>
                                    <h3>This is a simple editable area.</h3>
                                    <p><br></p>
                                    <ul>
                                        <li>Select a text to reveal the toolbar.</li>
                                        <li>Edit rich document on-the-fly, so elastic!</li>
                                    </ul>
                                    <p><br></p>
                                    <p>End of simple area</p>
                                </div> <!-- end snow-editor -->
                            </div>

                        </div>
                    </div> <!-- end card -->

                    <div class="card">
                        <div class="p-6">

                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Bubble Editor</h4>
                            </div>

                            <div class="pt-5">
                                <div id="bubble-editor" style="height: 300px;">
                                    <h3><span class="ql-size-large">Hello World!</span></h3>
                                    <p><br></p>
                                    <h3>This is a simple editable area.</h3>
                                    <p><br></p>
                                    <ul>
                                        <li>Select a text to reveal the toolbar.</li>
                                        <li>Edit rich document on-the-fly, so elastic!</li>
                                    </ul>
                                    <p><br></p>
                                    <p>End of simple area</p>
                                </div> <!-- end bubble-editor -->
                            </div>

                        </div>
                    </div> <!-- end card -->

                </div> <!-- end flex -->

            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>



    <?= $this->include('partials/footer-scripts') ?>

    <!-- quill js -->
    <script src="/assets/libs/quill/quill.min.js"></script>

    <script src="/assets/js/pages/form-editor.js"></script>

</body>

</html>