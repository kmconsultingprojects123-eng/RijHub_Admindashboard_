<?php
if (!isset($pageTitle))
    $pageTitle = "Dashboard";
$pageScript = "index";//load specific page script
if (!isset($pageScript))
    $pageScript = null;
?>
<?php include_once('includes/head.php'); ?>

<body class="nk-body bg-white npc-default has-aside ">
    <div class="nk-app-root">
        <div class="nk-main ">
            <div class="nk-wrap ">
                <?php include_once('includes/header.php'); ?>
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <?php include_once('includes/sidebar.php'); ?>
                            <div class="nk-content-body">
                                <div class="nk-content-wrap">
                                    <!-- Page Header -->
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">Platform Dashboard</h3>
                                                <div class="nk-block-des text-soft">
                                                    <p>Welcome to your admin dashboard overview.</p>
                                                </div>
                                            </div>
                                            <div class="nk-block-head-content">
                                                <button type="button" class="btn"
                                                    style="background-color: rgb(0, 0, 0); color: white;"
                                                    id="refreshDashboard">
                                                    <em class="icon ni ni-reload"></em><span>Refresh</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Platform Snapshot Stats -->
                                    <div class="nk-block">
                                        <style>
                                            .dash-cards {
                                                display: flex;
                                                gap: 1rem;
                                                flex-wrap: wrap;
                                            }

                                            .dash-card {
                                                flex: 1 1 240px;
                                                border-radius: 12px;
                                                padding: 1rem 1.25rem;
                                                color: #fff;
                                                min-width: 200px;
                                                position: relative;
                                                overflow: hidden;
                                                box-shadow: 0 6px 18px rgba(13, 15, 18, 0.06);
                                            }

                                            .dash-card .label {
                                                font-size: 0.85rem;
                                                opacity: 0.95;
                                            }

                                            .dash-card .value {
                                                font-size: 1.6rem;
                                                font-weight: 700;
                                                margin-top: 0.35rem;
                                            }

                                            .dash-card .sub {
                                                font-size: 0.75rem;
                                                opacity: 0.9;
                                                margin-top: 0.35rem;
                                            }

                                            .dash-card .icon {
                                                position: absolute;
                                                right: 14px;
                                                top: 14px;
                                                font-size: 2.3rem;
                                                opacity: 0.16;
                                            }

                                            .dash-card.bg-gradient-a {
                                                background: linear-gradient(135deg, #6b21a8, #8b5cf6);
                                            }

                                            .dash-card.bg-gradient-b {
                                                background: linear-gradient(135deg, #0ea5e9, #2563eb);
                                            }

                                            .dash-card.bg-gradient-c {
                                                background: linear-gradient(135deg, #10b981, #06b6a4);
                                            }

                                            .dash-card.bg-gradient-d {
                                                background: linear-gradient(135deg, #f97316, #f59e0b);
                                            }
                                        </style>
                                        <div class="dash-cards">
                                            <div class="dash-card bg-gradient-a">
                                                <div class="label">Active Artisans</div>
                                                <div class="value" id="totalArtisans">0</div>
                                                <div class="sub">Registered artisans on platform</div>
                                                <div class="icon"><em class="icon ni ni-users"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-b">
                                                <div class="label">Total Customers</div>
                                                <div class="value" id="totalCustomers">0</div>
                                                <div class="sub">Users who placed orders</div>
                                                <div class="icon"><em class="icon ni ni-user-list"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-c">
                                                <div class="label">Jobs Completed</div>
                                                <div class="value" id="jobsCompleted">0</div>
                                                <div class="sub">Successfully finished jobs</div>
                                                <div class="icon"><em class="icon ni ni-check-circle"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-d">
                                                <div class="label">Total Revenue</div>
                                                <div class="value" id="totalRevenue">₦0</div>
                                                <div class="sub">Gross platform revenue</div>
                                                <div class="icon"><em class="icon ni ni-coins"></em></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Secondary Stats removed (clean dashboard design) -->

                                    <!-- Redesigned Lists: compact, consistent dashboard cards -->
                                    <div class="nk-block">
                                        <style>
                                            .list-card {
                                                border-radius: 12px;
                                                box-shadow: 0 6px 18px rgba(13, 15, 18, 0.06);
                                                overflow: hidden;
                                            }

                                            .list-card .card-inner {
                                                padding: 12px 16px;
                                            }

                                            .list-card .list-head {
                                                font-weight: 600;
                                                display: flex;
                                                justify-content: space-between;
                                                align-items: center;
                                            }

                                            .compact-list {
                                                list-style: none;
                                                margin: 0;
                                                padding: 0;
                                            }

                                            .compact-list li {
                                                display: flex;
                                                justify-content: space-between;
                                                padding: 10px 0;
                                                border-bottom: 1px solid rgba(15, 23, 42, 0.03);
                                            }

                                            .compact-list li:last-child {
                                                border-bottom: 0;
                                            }

                                            .compact-meta {
                                                color: rgba(0, 0, 0, 0.6);
                                                font-size: 0.9rem;
                                            }
                                        </style>

                                        <div class="row g-gs">
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="card list-card">
                                                    <div class="card-inner">
                                                        <div class="list-head">
                                                            <div>
                                                                <h6 class="title">Top Artisans by Jobs</h6>
                                                                <div class="compact-meta">Most active artisans this
                                                                    month</div>
                                                            </div>
                                                            <div><a href="/aa/artisansmgmt/" class="link">View All</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-inner p-0">
                                                        <ul class="compact-list" id="top-artisans-list">
                                                            <li class="px-3 py-2">
                                                                <div>#</div>
                                                                <div style="flex:1; padding-left:12px;">Artisan</div>
                                                                <div class="text-end" style="min-width:64px;">Jobs</div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="card list-card">
                                                    <div class="card-inner">
                                                        <div class="list-head">
                                                            <div>
                                                                <h6 class="title">Recent Bookings</h6>
                                                                <div class="compact-meta">Latest bookings from users
                                                                </div>
                                                            </div>
                                                            <div><a href="/aa/bookings-overview/" class="link">View
                                                                    All</a></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-inner p-0">
                                                        <ul class="compact-list" id="recent-bookings-list">
                                                            <li class="px-3 py-2">
                                                                <div style="flex:1;">Service</div>
                                                                <div style="min-width:140px; text-align:right;">Price
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-gs mt-2">
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="card list-card">
                                                    <div class="card-inner">
                                                        <div class="list-head">
                                                            <div>
                                                                <h6 class="title">Pending KYC Verifications</h6>
                                                                <div class="compact-meta">Profiles waiting for documents
                                                                </div>
                                                            </div>
                                                            <div><a href="/aa/artisansmgmt/" class="link">Review</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-inner p-0">
                                                        <ul class="compact-list" id="pending-verifications-list">
                                                            <li class="px-3 py-2">
                                                                <div style="flex:1">Artisan</div>
                                                                <div style="min-width:120px; text-align:right;">Status
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="card list-card">
                                                    <div class="card-inner">
                                                        <div class="list-head">
                                                            <div>
                                                                <h6 class="title">Recent Users</h6>
                                                                <div class="compact-meta">New signups on platform</div>
                                                            </div>
                                                            <div><a href="/aa/usersmgmt/" class="link">View All</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-inner p-0">
                                                        <ul class="compact-list" id="recent-users-list">
                                                            <li class="px-3 py-2">
                                                                <div style="flex:1">User</div>
                                                                <div style="min-width:120px; text-align:right;">Joined
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-gs mt-2">
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="card list-card">
                                                    <div class="card-inner">
                                                        <div class="list-head">
                                                            <div>
                                                                <h6 class="title">Recent Jobs Posted</h6>
                                                                <div class="compact-meta">Newest jobs on the platform
                                                                </div>
                                                            </div>
                                                            <div><a href="/aa/jobmgmt/" class="link">View All</a></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-inner p-0">
                                                        <ul class="compact-list" id="recent-jobs-list">
                                                            <li class="px-3 py-2">
                                                                <div style="flex:1">Job</div>
                                                                <div style="min-width:120px; text-align:right;">Posted
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="card list-card">
                                                    <div class="card-inner">
                                                        <div class="list-head">
                                                            <div>
                                                                <h6 class="title">Recent Quotes</h6>
                                                                <div class="compact-meta">Latest quotes from artisans
                                                                </div>
                                                            </div>
                                                            <div><a href="/aa/quotes-overview/" class="link">View
                                                                    All</a></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-inner p-0">
                                                        <ul class="compact-list" id="recent-quotes-list">
                                                            <li class="px-3 py-2">
                                                                <div style="flex:1">From</div>
                                                                <div style="min-width:120px; text-align:right;">Amount
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <?php include_once('includes/footer.php'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once('includes/scripts.php'); ?>
</body>

</html>