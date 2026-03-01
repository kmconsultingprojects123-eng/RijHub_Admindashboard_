<?php
if (!isset($pageTitle))
    $pageTitle = "Transaction Management";
$pageScript = "transactionmgmt";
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
                    <div class="container wide-xl">
                        <div class="nk-content-inner">
                            <?php include_once('includes/sidebar.php'); ?>
                            <div class="nk-content-body">
                                <div class="nk-content-wrap">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">Transaction Management</h3>
                                                <div class="nk-block-des text-soft">
                                                    <p>View and manage all platform transactions</p>
                                                </div>
                                            </div>
                                            <div class="nk-block-head-content">
                                                <div class="toggle-wrap nk-block-tools-toggle"><a href="#"
                                                        class="btn btn-icon btn-trigger toggle-expand me-n1"
                                                        data-target="pageMenu"><em
                                                            class="icon ni ni-menu-alt-r"></em></a>
                                                    <div class="toggle-expand-content" data-content="pageMenu">
                                                        <ul class="nk-block-tools g-3">
                                                            <li><a href="#" class="btn btn-white btn-outline-light"><em
                                                                        class="icon ni ni-download-cloud"></em><span>Export</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Stats Cards -->
                                    <div class="nk-block">
                                        <style>
                                            .dash-cards { display:flex; gap:1rem; flex-wrap:wrap; }
                                            .dash-card { flex:1 1 220px; border-radius:12px; padding:1rem; color:#fff; min-width:180px; position:relative; overflow:hidden; }
                                            .dash-card .label { font-size:0.85rem; opacity:0.9; }
                                            .dash-card .value { font-size:1.5rem; font-weight:700; margin-top:0.4rem; }
                                            .dash-card .sub { font-size:0.75rem; opacity:0.85; }
                                            .dash-card .icon { position:absolute; right:12px; top:12px; font-size:2.25rem; opacity:0.18; }
                                            .dash-card.bg-gradient-1 { background:linear-gradient(135deg,#5b7cfa,#816bff); }
                                            .dash-card.bg-gradient-2 { background:linear-gradient(135deg,#10b981,#06b6a4); }
                                            .dash-card.bg-gradient-3 { background:linear-gradient(135deg,#f59e0b,#f97316); }
                                            .dash-card.bg-gradient-4 { background:linear-gradient(135deg,#0ea5e9,#2563eb); }
                                            .dash-card.bg-gradient-5 { background:linear-gradient(135deg,#a20025,#d65c74); }
                                        </style>
                                        <div class="dash-cards">
                                            <div class="dash-card bg-gradient-1">
                                                <div class="label">Total Transactions</div>
                                                <div class="value" id="total-transactions">0</div>
                                                <div class="sub">All transactions on platform</div>
                                                <div class="icon"><em class="icon ni ni-tranx"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-2">
                                                <div class="label">Total Amount</div>
                                                <div class="value" id="total-amount">₦0.00</div>
                                                <div class="sub">Sum of all transaction amounts</div>
                                                <div class="icon"><em class="icon ni ni-coins"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-3">
                                                <div class="label">Holding (Escrow)</div>
                                                <div class="value" id="holding-amount">₦0.00</div>
                                                <div class="sub">Funds held in escrow</div>
                                                <div class="icon"><em class="icon ni ni-wallet-alt"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-4">
                                                <div class="label">Paid Out</div>
                                                <div class="value" id="paid-amount">₦0.00</div>
                                                <div class="sub">Total paid to artisans</div>
                                                <div class="icon"><em class="icon ni ni-check-circle"></em></div>
                                            </div>
                                            <div class="dash-card bg-gradient-5">
                                                <div class="label">Net Available</div>
                                                <div class="value" id="net-available">₦0.00</div>
                                                <div class="sub">Total - refunded - pending</div>
                                                <div class="icon"><em class="icon ni ni-activity-round"></em></div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Transactions Table -->
                                    <div class="nk-block">
                                        <div class="card card-bordered card-stretch">
                                            <div class="card-inner-group">
                                                <div class="card-inner position-relative card-tools-toggle">
                                                    <div class="card-title-group">
                                                        <div class="card-tools">
                                                            <div class="form-inline flex-nowrap gx-3">
                                                                <div class="form-wrap w-150px">
                                                                    <select class="form-select js-select2" data-search="on"
                                                                        data-placeholder="Filter Status" id="status-filter">
                                                                        <option value="">All Status</option>
                                                                        <option value="pending">Pending</option>
                                                                        <option value="holding">Holding</option>
                                                                        <option value="released">Released</option>
                                                                        <option value="paid">Paid</option>
                                                                        <option value="refunded">Refunded</option>
                                                                    </select>
                                                                </div>
                                                                <div class="form-wrap">
                                                                    <input type="date" class="form-control" id="date-from" placeholder="From Date">
                                                                </div>
                                                                <div class="form-wrap">
                                                                    <input type="date" class="form-control" id="date-to" placeholder="To Date">
                                                                </div>
                                                                <div class="form-wrap">
                                                                    <button class="btn btn-secondary" id="clear-date-filter" title="Clear date filter">
                                                                        <em class="icon ni ni-cross"></em>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-inner p-0">
                                                    <table class="table table-orders">
                                                        <thead class="tb-odr-head">
                                                            <tr class="tb-odr-item">
                                                                <th class="tb-odr-info">
                                                                    <span class="tb-odr-id">Transaction ID</span>
                                                                    <span class="tb-odr-date d-none d-md-inline-block">Date</span>
                                                                </th>
                                                                <th class="tb-odr-amount">
                                                                    <span class="tb-odr-total">Amount</span>
                                                                    <span class="tb-odr-status d-none d-md-inline-block">Status</span>
                                                                </th>
                                                                <th class="tb-odr-action">&nbsp;</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="tb-odr-body" id="transaction-tbody">
                                                            <!-- Transactions will be loaded here dynamically -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="card-inner">
                                                    <div id="transaction-pagination">
                                                        <!-- Pagination will be rendered here -->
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

    <!-- Transaction Detail Modal -->
    <div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-labelledby="transactionDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionDetailModalLabel">Transaction Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="transaction-detail-content">
                        <!-- Transaction details will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?php include_once('includes/scripts.php'); ?>
</body>

</html>
