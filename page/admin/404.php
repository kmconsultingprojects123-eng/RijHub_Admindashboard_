<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>404 — Page Not Found</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
        <style>
                :root{--bg:#f6f8fa;--card:#ffffff;--muted:#6b7280;--accent:#4f46e5}
                *{box-sizing:border-box}
                html,body{height:100%}
                body{margin:0;font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,Arial;background:var(--bg);color:#0f172a;display:flex;align-items:center;justify-content:center;padding:32px}
                .container{max-width:920px;width:100%;display:flex;gap:24px;align-items:center}
                .card{background:var(--card);border-radius:12px;padding:36px;box-shadow:0 8px 24px rgba(15,23,42,0.08);display:flex;align-items:center;gap:24px;width:100%}
                .visual{flex:0 0 160px;display:flex;align-items:center;justify-content:center;font-size:72px}
                .content{flex:1}
                h1{margin:0;font-size:40px;letter-spacing:-0.5px}
                p{margin:12px 0;color:var(--muted)}
                .actions{display:flex;gap:12px;margin-top:16px}
                .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:8px;text-decoration:none;font-weight:600}
                .btn-primary{background:var(--accent);color:#fff}
                .btn-outline{background:transparent;border:1px solid rgba(15,23,42,0.08);color:var(--muted)}
                .small{font-size:13px;color:var(--muted);margin-top:8px}
                @media(max-width:640px){.container{flex-direction:column}.visual{font-size:56px;padding:8px}}
        </style>
</head>
<body>
        <main class="container" role="main" aria-labelledby="page-title">
                <section class="card">
                        <div class="visual" aria-hidden="true">🔍</div>
                        <div class="content">
                                <h1 id="page-title">404 — Page not found</h1>
                                <p>Sorry — the page you were looking for doesn't exist. It might have been moved or removed.</p>
                                <div class="actions">
                                        <a class="btn btn-primary" href="https://www.rijhub.com">Back to site</a>
                                        <a class="btn btn-outline" href="https://www.rijhub.com/aa/admin/">Admin dashboard</a>
                                </div>
                                <div class="small">If you believe this is an error, contact the site administrator.</div>
                        </div>
                </section>
        </main>
</body>
</html>