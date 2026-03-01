<?php
if (!isset($pageTitle))
    $pageTitle = "Company Management";
$pageScript = "companymgmt";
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
                                                <h3 class="nk-block-title page-title">Company Management</h3>
                                                <div class="nk-block-des text-soft">
                                                    <p>Manage companies, fees and view earnings.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hero / Commission Editor -->
                                    <div class="nk-block mb-3">
                                        <style>
                                            .cm-hero { display:flex; justify-content:space-between; align-items:center; gap:12px; background:linear-gradient(135deg,#f1f5f9 0%, #eef2ff 100%); color:#0f172a; padding:18px; border-radius:12px; box-shadow:0 8px 24px rgba(15,23,42,0.06); }
                                            .cm-hero .title { font-size:1.35rem; font-weight:700; margin:0; }
                                            .cm-hero .subtitle { opacity:0.75; font-size:0.95rem; margin-top:4px; }
                                            .cm-hero .actions { display:flex; gap:8px; align-items:center; }
                                            .cm-hero .fee-input { width:140px; }
                                            .table-modern thead th { position:sticky; top:0; z-index:2; }
                                        </style>
                                        <div class="cm-hero">
                                            <div>
                                                <div class="title">Company Earnings</div>
                                                <div class="subtitle">Overview of platform fees and payouts — update commission below</div>
                                            </div>
                                            <div class="actions">
                                                <div style="display:flex; align-items:center; gap:8px;">
                                                    <label for="company-fee-input" style="margin:0; font-weight:600;">Commission</label>
                                                    <input id="company-fee-input" class="form-control fee-input" type="number" step="0.1" min="0" max="100" placeholder="%">
                                                    <button id="company-fee-save" class="btn btn-primary">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="nk-block">
                                        <style>
                                            .dash-cards { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem; }
                                            .dash-card { flex:1 1 280px; border-radius:12px; padding:1rem 1.25rem; color:#fff; min-width:220px; position:relative; overflow:hidden; box-shadow:0 8px 24px rgba(15,23,42,0.06); }
                                            .company-fee-card { background: linear-gradient(135deg,#ff7a18,#af0e54); }
                                            .metric-card { background: linear-gradient(135deg,#0ea5e9,#2563eb); }
                                            .dash-card .label { font-size:0.875rem; opacity:0.95; }
                                            .dash-card .value { font-size:1.8rem; font-weight:700; margin-top:0.35rem; }
                                            .dash-card .sub { font-size:0.78rem; opacity:0.9; margin-top:0.35rem; }
                                            .table-modern { width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; }
                                            .table-modern thead th { background:linear-gradient(180deg,#f8fafc,#eef2ff); color:#0f172a; font-weight:600; padding:12px 16px; text-align:left; font-size:0.9rem; }
                                            .table-modern tbody td { padding:12px 16px; border-top:1px solid rgba(15,23,42,0.04); vertical-align:middle; font-size:0.92rem; }
                                            .table-modern tbody tr:hover { background:linear-gradient(90deg, rgba(14,165,233,0.03), rgba(139,92,246,0.02)); }
                                            .toolbar { display:flex; gap:8px; align-items:center; margin-bottom:12px; }
                                            .toolbar .search { flex:1; }
                                            .fee-badge { background:rgba(255,255,255,0.12); padding:6px 10px; border-radius:8px; font-weight:600; }
                                            /* Booking cell compact display */
                                            .booking-cell { display:flex; flex-direction:column; gap:4px; }
                                            .booking-line { display:flex; gap:8px; align-items:center; }
                                            .booking-label { font-size:0.75rem; color:#6b7280; font-weight:600; min-width:72px; }
                                            .booking-value { font-weight:800; color:#0b1220; font-size:1.02rem; display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
                                        </style>

                                        <div class="dash-cards">
                                            <div class="dash-card company-fee-card">
                                                <div class="label">Company Fee Rate</div>
                                                <div class="value" id="company-fee-amount">0%</div>
                                                <div class="sub">Platform fee applied to transactions</div>
                                                <div style="position:absolute; right:14px; top:14px; opacity:0.14; font-size:2rem;"><em class="icon ni ni-coins"></em></div>
                                            </div>
                                            <div class="dash-card metric-card">
                                                <div class="label">Total Company Earnings</div>
                                                <div class="value" id="company-total-earnings">₦0.00</div>
                                                <div class="sub">Earnings from fees and commissions</div>
                                            </div>
                                            <!-- Pending payouts removed - space reclaimed for other cards -->
                                        </div>

                                        <div class="card card-bordered">
                                            <div class="card-inner">
                                                <div class="toolbar">
                                                    <input class="form-control search" id="company-search" placeholder="Search transaction, booking, note...">
                                                    <button id="company-comm-history" class="btn btn-primary d-inline-flex align-items-center" title="View commission history">
                                                        <em class="icon ni ni-chart-bar me-2" aria-hidden="true"></em>
                                                        <span>Commission History</span>
                                                    </button>
                                                    <button class="btn btn-outline-secondary" id="company-export">Export</button>
                                                </div>

                                                <!-- Earnings meta (legacy JS may still populate this) -->
                                                <div id="company-earnings-meta" class="mb-2"></div>

                                                <div class="table-responsive">
                                                    <table class="table-modern" id="companies-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Participant</th>
                                                                <th>Commission</th>
                                                                <th>Notes</th>
                                                                <th>Created At</th>
                                                                <th style="text-align:right;">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <!-- populated by JS -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Company Details Modal -->
                                    <div class="modal fade" id="companyDetailModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Company Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body" id="company-detail-content">
                                                    <!-- populated by JS -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Commission History Modal -->
                                    <div class="modal fade" id="companyCommissionHistoryModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md">
                                            <div class="modal-content" style="border-radius:14px; overflow:hidden;">
                                                <div class="modal-header" style="background:linear-gradient(90deg,#eef2ff,#fff); border-bottom:0;">
                                                    <h5 class="modal-title">Commission History</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body" id="company-commission-history-content" style="background:linear-gradient(180deg,#fff,#fbfdff);">
                                                    <style>
                                                        .ch-grid { display:flex; gap:12px; justify-content:space-between; }
                                                        .ch-card { flex:1; padding:14px; border-radius:10px; background:linear-gradient(180deg,#ffffff,#f1f5f9); box-shadow:0 6px 18px rgba(15,23,42,0.06); }
                                                        .ch-label { font-size:0.9rem; color:#475569; }
                                                        .ch-value { font-size:1.4rem; font-weight:700; margin-top:6px; color:#0f172a; }
                                                    </style>
                                                    <div class="ch-grid mb-3">
                                                        <div class="ch-card">
                                                            <div class="ch-label">Last 12 months</div>
                                                            <div id="ch-year" class="ch-value">₦0.00</div>
                                                        </div>
                                                        <div class="ch-card">
                                                            <div class="ch-label">This Month</div>
                                                            <div id="ch-this-month" class="ch-value">₦0.00</div>
                                                        </div>
                                                        <div class="ch-card">
                                                            <div class="ch-label">Last Month</div>
                                                            <div id="ch-last-month" class="ch-value">₦0.00</div>
                                                        </div>
                                                    </div>
                                                    <div class="text-muted small">Values represent company commissions earned in the selected intervals.</div>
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