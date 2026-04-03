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

                <?php echo view('partials/page-title', array('subtitle' => 'Components', 'title' => 'List Group')); ?>


                <div class="grid xl:grid-cols-3 md:grid-cols-2 gap-6">

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Basic example</h5>

                            <div class="pt-5">
                                <ul class="flex flex-col">
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-drive-line"></i>
                                        Google Drive
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-messenger-line"></i>
                                        Facebook Messenger
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-apple-line"></i>
                                        Apple Technology Company
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-lifebuoy-line"></i>
                                        Intercom Support System
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-paypal-line"></i>
                                        Paypal Payment Gateway
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Active items</h5>

                            <div class="pt-5">
                                <ul class="flex flex-col">
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-primary border text-white -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        <i class="ri-drive-line"></i>
                                        Google Drive
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-messenger-line"></i>
                                        Facebook Messenger
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-apple-line"></i>
                                        Apple Technology Company
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-lifebuoy-line"></i>
                                        Intercom Support System
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-paypal-line"></i>
                                        Paypal Payment Gateway
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Disabled items</h5>

                            <div class="pt-5">
                                <ul class="flex flex-col">
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-gray-50 border text-gray-800 -mt-px opacity-60 first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600" disabled>
                                        <i class="ri-drive-line"></i>
                                        Google Drive
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-messenger-line"></i>
                                        Facebook Messenger
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-apple-line"></i>
                                        Apple Technology Company
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-lifebuoy-line"></i>
                                        Intercom Support System
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <i class="ri-paypal-line"></i>
                                        Paypal Payment Gateway
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Links and Buttons</h5>

                            <div class="pt-5">
                                <div class="flex flex-col">
                                    <a class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-primary border text-white -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600" href="#">
                                        Paypal Payment Gateway
                                    </a>
                                    <a class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md transition-all duration-300 hover:bg-gray-50 hover:text-gray-400 focus:bg-gray-50 focus:text-gray-400 dark:bg-gray-800 dark:border-gray-600 dark:text-white" href="#">
                                        Google Drive
                                    </a>
                                    <a class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md transition-all duration-300 hover:bg-gray-50 hover:text-gray-400 focus:bg-gray-50 focus:text-gray-400 dark:bg-gray-800 dark:border-gray-600 dark:text-white" href="#">
                                        Facebook Messenger
                                    </a>
                                    <a class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md transition-all duration-300 hover:bg-gray-50 hover:text-gray-400 focus:bg-gray-50 focus:text-gray-400 dark:bg-gray-800 dark:border-gray-600 dark:text-white" href="#">
                                        Apple Technology Company
                                    </a>
                                    <a class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-gray-50 border text-gray-800 -mt-px opacity-60 first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 cursor-default" href="#" disabled>
                                        Intercom Support System
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Flush</h5>

                            <div class="pt-5">
                                <ul class="flex flex-col divide-y divide-gray-200 dark:divide-gray-700">
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal text-gray-800 dark:text-white">
                                        Google Drive
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal text-gray-800 dark:text-white">
                                        Facebook Messenger
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal text-gray-800 dark:text-white">
                                        Apple Technology Company
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal text-gray-800 dark:text-white">
                                        Intercom Support System
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal text-gray-800 dark:text-white">
                                        Paypal Payment Gateway
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Horizontal</h5>

                            <div class="pt-5">
                                <ul class="flex mb-6">
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Google
                                    </li>
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Whatsapp
                                    </li>
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Facebook
                                    </li>
                                </ul> <!-- flex-end -->

                                <ul class="flex mb-6">
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Apple
                                    </li>
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        PayPal
                                    </li>
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Intercom
                                    </li>
                                </ul> <!-- flex-end -->

                                <ul class="flex">
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Google
                                    </li>
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Whatsapp
                                    </li>
                                    <li class="inline-flex items-center gap-x-2.5 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-lg last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Facebook
                                    </li>
                                </ul> <!-- flex-end -->
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Contextual classes</h5>

                            <div class="pt-5">
                                <ul class="flex flex-col">
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border bg-white/10 text-black -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        Dapibus ac facilisis in
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-primary/10 border-primary/40 text-primary -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple primary list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-secondary/10 border-secondary/40 text-secondary -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple secondary list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-success/10 border-success/40 text-success -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple success list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-danger/10 border-danger/40 text-danger -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple danger list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-warning/10 border-warning/40 text-warning -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple warning list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-info/10 border-info/40 text-info -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple info list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-light/10 border-light/40 text-gray-200 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple light list group item
                                    </li>
                                    <li class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-dark/10 border-dark/40 text-dark -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        A simple dark list group item
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Contextual classes with Link</h5>

                            <div class="pt-5">
                                <div class="flex flex-col">
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border bg-white/10 text-black -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-gray-50 hover:text-gray-500 focus:bg-gray-50 focus:text-gray-500">
                                        Dapibus ac facilisis in
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-primary/10 border-primary/40 text-primary -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-primary/30 hover:text-gray-900 focus:bg-primary/30 focus:text-gray-900">
                                        A simple primary list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-secondary/10 border-secondary/40 text-secondary -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-secondary/30 hover:text-gray-900 focus:bg-secondary/30 focus:text-gray-900">
                                        A simple secondary list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-success/10 border-success/40 text-success -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-success/30 hover:text-gray-900 focus:bg-success/30 focus:text-gray-900">
                                        A simple success list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-danger/10 border-danger/40 text-danger -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-danger/30 hover:text-gray-900 focus:bg-danger/30 focus:text-gray-900">
                                        A simple danger list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-warning/10 border-warning/40 text-warning -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-warning/30 hover:text-gray-900 focus:bg-warning/30 focus:text-gray-900">
                                        A simple warning list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-info/10 border-info/40 text-info -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-info/30 hover:text-gray-900 focus:bg-info/30 focus:text-gray-900">
                                        A simple info list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-light/10 border-light/40 text-gray-200 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-light/30 hover:text-gray-900 focus:bg-light/30 focus:text-gray-900">
                                        A simple light list group item
                                    </a>
                                    <a href="#" class="inline-flex items-center gap-x-2 py-3 px-5 font-normal border border-t-0 bg-dark/10 border-dark/40 text-dark -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white transition-all duration-300 hover:bg-dark/20 hover:text-gray-900 focus:bg-dark/20 focus:text-gray-900">
                                        A simple dark list group item
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Custom content</h5>

                            <div class="pt-5">
                                <a href="#" class="flex flex-col py-3 px-5 font-normal bg-primary border text-white -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                    <div class="flex justify-between">
                                        <h5 class="mb-1">List group item heading</h5>
                                        <small>3 days ago</small>
                                    </div>
                                    <p class="mb-2">Donec id elit non mi porta gravida at eget metus. Maecenas sed diam eget risus varius blandit.</p>
                                    <small class="text-gray-100">Donec id elit non mi porta.</small>
                                </a> <!-- end -->

                                <a href="#" class="flex flex-col py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600 transition-all duration-300 hover:bg-gray-50 hover:text-gray-600 focus-within:bg-gray-50 focus:text-gray-600">
                                    <div class="flex justify-between">
                                        <h5 class="mb-1">List group item heading</h5>
                                        <small>3 days ago</small>
                                    </div>
                                    <p class="mb-2">Donec id elit non mi porta gravida at eget metus. Maecenas sed diam eget risus varius blandit.</p>
                                    <small class="text-gray-400">Donec id elit non mi porta.</small>
                                </a> <!-- end -->

                                <a href="#" class="flex flex-col py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600 transition-all duration-300 hover:bg-gray-50 hover:text-gray-600 focus-within:bg-gray-50 focus:text-gray-600">
                                    <div class="flex justify-between">
                                        <h5 class="mb-1">List group item heading</h5>
                                        <small>3 days ago</small>
                                    </div>
                                    <p class="mb-2">Donec id elit non mi porta gravida at eget metus. Maecenas sed diam eget risus varius blandit.</p>
                                    <small class="text-gray-400">Donec id elit non mi porta.</small>
                                </a> <!-- end -->
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">With badges</h5>

                            <div class="pt-5">
                                <div class="flex flex-col">
                                    <div class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        Gmail Emails
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-primary text-white">14</span>
                                    </div>
                                    <div class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        Pending Payments
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-success text-white">2</span>
                                    </div>
                                    <div class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        Action Needed
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-danger text-white">99+</span>
                                    </div>
                                    <div class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        Payments Done
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-success text-white">20+</span>
                                    </div>
                                    <div class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        Pending Payments
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-warning text-white">12</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Checkboxes and radios</h5>

                            <div class="pt-5">
                                <div class="flex flex-col mb-3">
                                    <div class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <div class="flex items-center">
                                            <input type="checkbox" class="form-checkbox rounded text-primary" id="customCheck1">
                                            <label class="ms-1.5" for="customCheck1"> First checkbox</label>
                                        </div>
                                    </div>
                                    <div class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <div class="flex items-center">
                                            <input type="checkbox" class="form-checkbox rounded text-primary" id="customCheck1">
                                            <label class="ms-1.5" for="customCheck1">Second checkbox</label>
                                        </div>
                                    </div>
                                </div> <!-- checkbox-end -->

                                <div class="flex flex-col">
                                    <div class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <div class="flex items-center">
                                            <input type="radio" class="form-radio text-primary" name="formRadio" id="formRadio01" checked>
                                            <label class="ms-1.5" for="formRadio01"> First radio</label>
                                        </div>
                                    </div>
                                    <div class="inline-flex items-center gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                        <div class="flex items-center">
                                            <input type="radio" class="form-radio text-primary" name="formRadio" id="formRadio01" checked>
                                            <label class="ms-1.5" for="formRadio01">Second radio</label>
                                        </div>
                                    </div>
                                </div> <!-- radio-end -->
                            </div>

                        </div>
                    </div> <!-- card-end -->

                    <div class="card">
                        <div class="p-6">
                            <h5 class="card-title mb-1">Numbered</h5>

                            <div class="pt-5">
                                <ol class="flex flex-col">
                                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        <div class="flex flex-wrap gap-x-2">
                                            <span>1.</span>
                                            <div>
                                                <h6 class="font-semibold">Attex Admin</h6>
                                                <p>Attex Admin</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-primary text-white">865</span>
                                    </li> <!-- li-end -->

                                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        <div class="flex flex-wrap gap-x-2">
                                            <span>2.</span>
                                            <div>
                                                <h6 class="font-semibold">Attex React Admin</h6>
                                                <p>Attex React Admin</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-primary text-white">140</span>
                                    </li> <!-- li-end -->

                                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-5 font-normal bg-white border text-gray-800 -mt-px first:rounded-t-md last:rounded-b-md dark:border-gray-600">
                                        <div class="flex flex-wrap gap-x-2">
                                            <span>3.</span>
                                            <div>
                                                <h6 class="font-semibold">Angular Version</h6>
                                                <p>Angular Version</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1.5 px-1 rounded-full text-xs font-normal bg-primary text-white">85</span>
                                    </li> <!-- li-end -->
                                </ol> <!-- ol-end -->
                            </div>

                        </div>
                    </div> <!-- card-end -->

                </div> <!-- grid-end -->


                <!-- <div class="grid lg:grid-cols-2 grid-cols-1 gap-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Example</h4>

                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="ExampalListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="max-w-xs flex flex-col">
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Profile
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Settings
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Newsletter
                                </li>
                            </ul>

                            <div id="ExampalListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;ul class=&quot;max-w-xs flex flex-col&quot;&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Profile
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Settings
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Newsletter
                                            &lt;/li&gt;
                                        &lt;/ul&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Icons</h4>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="IconListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="max-w-xs flex flex-col">
                                <li class="inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z">
                                    </svg>
                                    Newsletter
                                </li>
                                <li class="inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.646 10.854a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 9.293V5.5a.5.5 0 0 0-1 0v3.793L6.354 8.146a.5.5 0 1 0-.708.708l2 2z">
                                            <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z">
                                    </svg>
                                    Downloads
                                </li>
                                <li class="inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z">
                                    </svg>
                                    Team Account
                                </li>
                            </ul>

                            <div id="IconListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;ul class=&quot;max-w-xs flex flex-col&quot;&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path d=&quot;M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z&quot; &gt;
                                                &lt;/svg&gt;
                                                Newsletter
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path fill-rule=&quot;evenodd&quot; d=&quot;M7.646 10.854a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 9.293V5.5a.5.5 0 0 0-1 0v3.793L6.354 8.146a.5.5 0 1 0-.708.708l2 2z&quot; &gt;
                                                    &lt;path d=&quot;M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z&quot; &gt;
                                                &lt;/svg&gt;
                                                Downloads
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path d=&quot;M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z&quot; &gt;
                                                &lt;/svg&gt;
                                                Team Account
                                            &lt;/li&gt;
                                        &lt;/ul&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Links</h4>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="LinkListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="max-w-xs flex flex-col">
                                <a class="inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium border text-primary -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg focus:z-10 focus:outline-none focus:ring-2 focus:ring-primary dark:border-gray-600" href="#">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z">
                                    </svg>
                                    Active
                                </a>
                                <a class="inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg hover:text-primary focus:z-10 focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:hover:text-primary" href="#">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.646 10.854a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 9.293V5.5a.5.5 0 0 0-1 0v3.793L6.354 8.146a.5.5 0 1 0-.708.708l2 2z">
                                            <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z">
                                    </svg>
                                    Link
                                </a>
                                <a class="inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium border text-gray-400 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg cursor-not-allowed focus:z-10 focus:outline-none focus:ring-2 focus:ring-primary dark:border-gray-600 dark:text-gray-700" href="#">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z">
                                    </svg>
                                    Disabled
                                </a>
                            </div>

                            <div id="LinkListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;div class=&quot;max-w-xs flex flex-col&quot;&gt;
                                            &lt;a class=&quot;inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium border text-primary -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg focus:z-10 focus:outline-none focus:ring-2 focus:ring-primary dark:border-gray-600&quot; href=&quot;#&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path d=&quot;M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z&quot; &gt;
                                                &lt;/svg&gt;
                                                Active
                                            &lt;/a&gt;
                                            &lt;a class=&quot;inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg hover:text-primary focus:z-10 focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:hover:text-primary&quot; href=&quot;#&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path fill-rule=&quot;evenodd&quot; d=&quot;M7.646 10.854a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 9.293V5.5a.5.5 0 0 0-1 0v3.793L6.354 8.146a.5.5 0 1 0-.708.708l2 2z&quot; &gt;
                                                    &lt;path d=&quot;M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z&quot; &gt;
                                                &lt;/svg&gt;
                                                Link
                                            &lt;/a&gt;
                                            &lt;a class=&quot;inline-flex items-center gap-x-3.5 py-2.5 px-4 text-sm font-medium border text-gray-400 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg cursor-not-allowed focus:z-10 focus:outline-none focus:ring-2 focus:ring-primary dark:border-gray-600 dark:text-gray-700&quot; href=&quot;#&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path d=&quot;M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z&quot; &gt;
                                                &lt;/svg&gt;
                                                Disabled
                                            &lt;/a&gt;
                                        &lt;/div&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Striped</h4>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="StripedListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="max-w-xs flex flex-col">
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Profile
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Settings
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Newsletter
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Downloads
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    Team Account
                                </li>
                            </ul>

                            <div id="StripedListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;ul class=&quot;max-w-xs flex flex-col&quot;&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Profile
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Settings
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Newsletter
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Downloads
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium odd:bg-gray-100 bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:odd:bg-slate-800 dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                Team Account
                                            &lt;/li&gt;
                                        &lt;/ul&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Flush</h4>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="FlushListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="max-w-xs flex flex-col divide-y divide-gray-200 dark:divide-gray-700">
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium text-gray-800 dark:text-white">
                                    Profile
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium text-gray-800 dark:text-white">
                                    Settings
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium text-gray-800 dark:text-white">
                                    Newsletter
                                </li>
                            </ul>

                            <div id="FlushListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;ul class=&quot;max-w-xs flex flex-col divide-y divide-gray-200 dark:divide-gray-700&quot;&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium text-gray-800 dark:text-white&quot;&gt;
                                                Profile
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium text-gray-800 dark:text-white&quot;&gt;
                                                Settings
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium text-gray-800 dark:text-white&quot;&gt;
                                                Newsletter
                                            &lt;/li&gt;
                                        &lt;/ul&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Horizontal</h4>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="HorizontalListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="flex flex-col sm:flex-row">
                                <li class="inline-flex items-center gap-x-2.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z">
                                    </svg>
                                    Newsletter
                                </li>
                                <li class="inline-flex items-center gap-x-2.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.646 10.854a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 9.293V5.5a.5.5 0 0 0-1 0v3.793L6.354 8.146a.5.5 0 1 0-.708.708l2 2z">
                                            <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z">
                                    </svg>
                                    Downloads
                                </li>
                                <li class="inline-flex items-center gap-x-2.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <svg class="flex-none" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z">
                                    </svg>
                                    Team Account
                                </li>
                            </ul>

                            <div id="HorizontalListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;ul class=&quot;flex flex-col sm:flex-row&quot;&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path d=&quot;M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z&quot; &gt;
                                                &lt;/svg&gt;
                                                Newsletter
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path fill-rule=&quot;evenodd&quot; d=&quot;M7.646 10.854a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 9.293V5.5a.5.5 0 0 0-1 0v3.793L6.354 8.146a.5.5 0 1 0-.708.708l2 2z&quot; &gt;
                                                    &lt;path d=&quot;M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z&quot; &gt;
                                                &lt;/svg&gt;
                                                Downloads
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2.5 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg sm:-ms-px sm:mt-0 sm:first:rounded-tr-none sm:first:rounded-bl-lg sm:last:rounded-bl-none sm:last:rounded-tr-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;svg class=&quot;flex-none&quot; width=&quot;16&quot; height=&quot;16&quot; viewBox=&quot;0 0 16 16&quot; fill=&quot;currentColor&quot;&gt;
                                                    &lt;path d=&quot;M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z&quot; &gt;
                                                &lt;/svg&gt;
                                                Team Account
                                            &lt;/li&gt;
                                        &lt;/ul&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="flex justify-between items-center">
                                <h4 class="card-title">Badges</h4>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="btn-code" data-fc-type="collapse" data-fc-target="BadgeListHtml">
                                        <i class="mgc_eye_line text-lg"></i>
                                        <span class="ms-2">Code</span>
                                    </button>

                                    <button class="btn-code" data-clipboard-action="copy">
                                        <i class="mgc_copy_line text-lg"></i>
                                        <span class="ms-2">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="max-w-xs flex flex-col">
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <div class="flex justify-between w-full">
                                        Profile
                                        <span class="inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-white">New</span>
                                    </div>
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <div class="flex justify-between w-full">
                                        Settings
                                        <span class="inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-white">2</span>
                                    </div>
                                </li>
                                <li class="inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                                    <div class="flex justify-between w-full">
                                        Newsletter
                                        <span class="inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-white">99+</span>
                                    </div>
                                </li>
                            </ul>

                            <div id="BadgeListHtml" class="hidden w-full overflow-hidden transition-[height] duration-300">
                                <pre class="language-html h-56">
                                    <code>
                                        &lt;ul class=&quot;max-w-xs flex flex-col&quot;&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;div class=&quot;flex justify-between w-full&quot;&gt;
                                                    Profile
                                                    &lt;span class=&quot;inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-white&quot;&gt;New&lt;/span&gt;
                                                &lt;/div&gt;
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;div class=&quot;flex justify-between w-full&quot;&gt;
                                                    Settings
                                                    &lt;span class=&quot;inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-white&quot;&gt;2&lt;/span&gt;
                                                &lt;/div&gt;
                                            &lt;/li&gt;
                                            &lt;li class=&quot;inline-flex items-center gap-x-2 py-2.5 px-4 text-sm font-medium bg-white border text-gray-800 -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg dark:bg-gray-800 dark:border-gray-600 dark:text-white&quot;&gt;
                                                &lt;div class=&quot;flex justify-between w-full&quot;&gt;
                                                    Newsletter
                                                    &lt;span class=&quot;inline-flex items-center py-1 px-2 rounded-full text-xs font-medium bg-primary text-white&quot;&gt;99+&lt;/span&gt;
                                                &lt;/div&gt;
                                            &lt;/li&gt;
                                        &lt;/ul&gt;
                                    </code>
                                </pre>
                            </div>
                        </div>
                    </div>
                </div> -->

            </main>

            <?= $this->include('partials/footer') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>

    <?= $this->include('partials/customizer') ?>
    <?= $this->include('partials/footer-scripts') ?>

</body>

</html>