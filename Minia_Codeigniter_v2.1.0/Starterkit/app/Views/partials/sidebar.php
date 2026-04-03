<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu"><?= lang('Files.Menu') ?></li>

                <li>
                    <a href="index">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard"><?= lang('Files.Dashboard') ?></span>
                    </a>
                </li>

                
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="users"></i>
                        <span data-key="t-authentication"><?= lang('Files.Authentication') ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="auth-login" data-key="t-login"><?= lang('Files.Login') ?></a></li>
                        <li><a href="auth-register" data-key="t-register"><?= lang('Files.Register') ?></a></li>
                        <li><a href="auth-recoverpw" data-key="t-recover-password"><?= lang('Files.Recover_Password') ?></a></li>
                        <li><a href="auth-lock-screen" data-key="t-lock-screen"><?= lang('Files.Lock_Screen') ?></a></li>
                        <li><a href="auth-logout" data-key="t-logout"><?= lang('Files.Logout') ?></a></li>
                        <li><a href="auth-confirm-mail" data-key="t-confirm-mail"><?= lang('Files.Confirm_Mail') ?></a></li>
                        <li><a href="auth-email-verification" data-key="t-email-verification"><?= lang('Files.Email_Verification') ?></a></li>
                        <li><a href="auth-two-step-verification" data-key="t-two-step-verification"><?= lang('Files.Two_Step_Verification') ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="file-text"></i>
                        <span data-key="t-pages"><?= lang('Files.Pages') ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="pages-starter" data-key="t-starter-page"><?= lang('Files.Starter_Page') ?></a></li>
                        <li><a href="pages-maintenance" data-key="t-maintenance"><?= lang('Files.Maintenance') ?></a></li>
                        <li><a href="pages-comingsoon" data-key="t-coming-soon"><?= lang('Files.Coming_Soon') ?></a></li>
                        <li><a href="pages-404" data-key="t-error-404"><?= lang('Files.Error_404') ?></a></li>
                        <li><a href="pages-500" data-key="t-error-500"><?= lang('Files.Error_500') ?></a></li>
                    </ul>
                </li>

                <li>
                    <a href="layouts-horizontal">
                        <i data-feather="layout"></i>
                        <span data-key="t-horizontal"><?= lang('Files.Horizontal') ?></span>
                    </a>
                </li>

                <li class="menu-title mt-2" data-key="t-components"><?= lang('Files.Elements') ?></li>

                


                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="share-2"></i>
                        <span data-key="t-multi-level"><?= lang('Files.Multi_Level') ?></span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="javascript: void(0);" data-key="t-level-1-1"><?= lang('Files.Level_1_1') ?></a></li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow" data-key="t-level-1-2"><?= lang('Files.Level_1_2') ?></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="javascript: void(0);" data-key="t-level-2-1"><?= lang('Files.Level_2_1') ?></a></li>
                                <li><a href="javascript: void(0);" data-key="t-level-2-2"><?= lang('Files.Level_2_2') ?></a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

            </ul>

            <div class="card sidebar-alert border-0 text-center mx-4 mb-0 mt-5">
                <div class="card-body">
                    <img src="assets/images/giftbox.png" alt="">
                    <div class="mt-4">
                        <h5 class="alertcard-title font-size-16">Unlimited Access</h5>
                        <p class="font-size-13">Upgrade your plan from a Free trial, to select ‘Business Plan’.</p>
                        <a href="#!" class="btn btn-primary mt-2">Upgrade Now</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->