<?php
if (!isset($pageTitle))
    $pageTitle = "Users Management";
if (!isset($pageScript))
    $pageScript = 'usersmgmt';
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
                                    <div class="nk-block-head">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">Users Management</h3>
                                                <div class="nk-block-des text-soft">Manage platform users — search,
                                                    filter and perform actions.</div>
                                            </div>
                                            <div class="nk-block-head-content d-flex align-items-center">
                                                <div class="me-2">
                                                    <input id="users-search" class="form-control form-control-sm" placeholder="Search users by name, email or phone">
                                                </div>
                                                <div>
                                                    <select id="users-role-filter" class="form-select form-select-sm">
                                                        <option value="">All roles</option>
                                                        <option value="customer" selected>Users</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="nk-block">
                                        <div class="card card-bordered">
                                            <div class="card-inner">
                                                <div id="users-loader" style="display:none; text-align:center; margin-bottom:8px">
                                                    <div class="spinner-border text-primary" role="status" style="width:28px;height:28px"><span class="visually-hidden">Loading...</span></div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table id="users-table" class="table table-hover table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:40px"></th>
                                                                <th>Name</th>
                                                                <th>Email</th>
                                                                <th>Role</th>
                                                                <th>Joined</th>
                                                                <th class="text-end">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <!-- rows populated by usersmgmt.js -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <div id="users-meta" class="text-muted small">Showing 0 users</div>
                                                    <nav><ul id="users-pagination" class="pagination pagination-sm mb-0"></ul></nav>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <!-- User Profile Modal -->
                                        <div class="modal fade" id="userProfileModal" tabindex="-1" aria-labelledby="userProfileModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="userProfileModalLabel">User Profile</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body" id="user-profile-content">
                                                        <!-- Populated by JS -->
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
<!-- Mirrored from dashlite.net/demo4/history-invoice.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 09 Dec 2025 13:07:59 GMT -->

</html>