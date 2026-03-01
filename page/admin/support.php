<?php
if (!isset($pageTitle))
    $pageTitle = "Support";
    $pageScript = "support";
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
                                    <style>
                                        :root{--muted:#6b7280;--card:#ffffff;--border:#e6eef6;--accent:#1f8ef1}
                                        .support-wrap{display:flex;gap:24px}
                                        .support-left{width:360px}
                                        .support-right{flex:1;display:flex;flex-direction:column}
                                        .card-panel{background:var(--card);border-radius:12px;border:1px solid var(--border);box-shadow:0 6px 18px rgba(16,24,40,0.04);padding:14px}
                                        .thread-item{display:flex;gap:12px;padding:12px;border-radius:10px;cursor:pointer;align-items:flex-start}
                                        .thread-item:hover{background:linear-gradient(90deg,rgba(31,142,241,0.03),transparent)}
                                        .avatar{width:48px;height:48px;border-radius:50%;background:linear-gradient(90deg,#e6f0ff,#d9ecff);color:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
                                        .thread-meta{flex:1;min-width:0}
                                        .thread-sub{font-size:14px;color:#0f172a;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
                                        .thread-small{font-size:13px;color:var(--muted);display:flex;justify-content:space-between;gap:8px}
                                        .unread-badge{background:#ff4d4f;color:#fff;padding:4px 8px;border-radius:999px;font-size:12px}
                                        .messages{background:var(--card);border-radius:12px;border:1px solid var(--border);padding:16px;flex:1;overflow:auto}
                                        .bubble{max-width:78%;padding:10px 14px;margin:8px 0;border-radius:14px;line-height:1.35}
                                        .bubble.me{background:linear-gradient(90deg,var(--accent),#3aa0ff);color:#fff;margin-left:auto;border-bottom-right-radius:6px}
                                        .bubble.them{background:#f8fafc;color:#0f172a;border-bottom-left-radius:6px}
                                        .composer{display:flex;gap:10px;margin-top:14px;align-items:flex-end}
                                        .composer textarea{flex:1;resize:none;border-radius:10px}
                                        .top-controls{display:flex;gap:8px;align-items:center}
                                        .search-input{position:relative}
                                        .search-input input{padding-left:36px}
                                        .search-input .icon{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--muted)}
                                        @media (max-width:900px){.support-wrap{flex-direction:column}.support-left{width:100%}.composer{flex-direction:column}.composer .btn{width:100%}}
                                    </style>

                                    <div class="nk-block-head">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">Support Center</h3>
                                                <div class="nk-block-des text-soft">Real-time support inbox — connects to the API and Socket.IO events.</div>
                                            </div>
                                            <div class="nk-block-head-content top-controls">
                                                <div class="search-input">
                                                    <span class="icon"><em class="icon ni ni-search"></em></span>
                                                    <input id="threadSearch" type="search" class="form-control form-control-sm" placeholder="Search threads or users">
                                                </div>
                                                <button id="btnNewThread" class="btn btn-sm btn-primary">New Thread</button>
                                                <button id="btnRefresh" class="btn btn-sm btn-outline-secondary">Refresh</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="nk-block">
                                        <div class="support-wrap">
                                            <div class="support-left">
                                                <div class="card-panel">
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <div>
                                                            <div class="small text-muted">Threads</div>
                                                            <div class="h6 mb-0">All support conversations</div>
                                                        </div>
                                                        <div><button id="btnMarkAllRead" class="btn btn-sm btn-light">Mark read</button></div>
                                                    </div>
                                                    <div id="threadList" style="max-height:640px;overflow:auto">
                                                        <div class="text-center text-muted py-5">Loading threads…</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="support-right">
                                                <div class="card-panel d-flex flex-column" style="min-height:420px">
                                                    <div id="messagePanel" class="messages mb-3">
                                                        <div class="text-center text-muted">Select a thread to view messages.</div>
                                                    </div>

                                                    <div class="composer">
                                                        <textarea id="composerInput" class="form-control" rows="2" placeholder="Write a message"></textarea>
                                                        <div style="display:flex;flex-direction:column;gap:8px">
                                                            <button id="sendBtn" class="btn btn-primary"><em class="icon ni ni-send"></em> Send</button>
                                                            <button id="closeThreadBtn" class="btn btn-outline-danger">Close</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- New Thread modal (keeps legacy ID selectors) -->
                                                <div id="newThreadModal" class="card-panel mt-3">
                                                    <h6>Create Support Thread</h6>
                                                    <div class="mb-2"><input id="newSubject" class="form-control" placeholder="Subject (optional)"></div>
                                                    <div class="mb-2"><textarea id="newMessage" class="form-control" rows="4" placeholder="Message"></textarea></div>
                                                    <div style="text-align:right">
                                                        <button id="createThreadBtn" class="btn btn-success">Create</button>
                                                        <button id="cancelCreateBtn" class="btn btn-outline-secondary">Cancel</button>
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
<!-- Mirrored from dashlite.net/demo4/history-invoice.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 09 Dec 2025 13:07:59 GMT -->

</html>