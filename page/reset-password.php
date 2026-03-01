<?php
if (!isset($pageTitle)) $pageTitle = 'Reset Password';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="/aa/public/admin/assets/css/dashlite9b70.css">
    <style>
        body { background:#f5f6fa; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        .card { max-width:520px; margin:72px auto; padding:28px; border-radius:8px; box-shadow:0 8px 30px rgba(20,20,40,0.06); background:white }
        .form-group { margin-bottom:12px }
        .btn { cursor:pointer }
        .alert { padding:10px 14px; border-radius:6px; margin-bottom:12px }
        .alert-success { background:#e6ffed; color:#0b8043 }
        .alert-error { background:#ffe8e8; color:#a00 }
    </style>
</head>
<body>
    <div class="card">
        <h3>Reset your password</h3>
        <p id="desc">Enter a new password for your account.</p>

        <div id="message"></div>

        <div class="form-group">
            <label for="newPassword">New password</label>
            <input id="newPassword" type="password" class="form-control" placeholder="Choose a new password" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label for="confirmPassword">Confirm password</label>
            <input id="confirmPassword" type="password" class="form-control" placeholder="Confirm password" autocomplete="new-password">
        </div>

        <input type="hidden" id="resetToken" value="">

        <div style="display:flex;gap:8px;align-items:center">
            <button id="resetBtn" class="btn btn-primary">Reset Password</button>
            <a id="homeLink" href="https://rijhub.com" style="margin-left:auto;color:#666;text-decoration:none">Back to home</a>
        </div>
        <p style="margin-top:12px;color:#888;font-size:13px">The reset token expires in 1 hour. If it has expired request a new reset from the app.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        (function(){
            const qs = new URLSearchParams(window.location.search);
            const token = qs.get('token') || '';
            const messageEl = document.getElementById('message');
            const tokenInput = document.getElementById('resetToken');
            tokenInput.value = token;

            function showMessage(text, type='error'){
                messageEl.innerHTML = '<div class="alert '+(type==='success'?'alert-success':'alert-error')+'">'+text+'</div>';
            }

            if(!token){
                showMessage('No reset token found in the link. Please use the link from your email.', 'error');
            }

            document.getElementById('resetBtn').addEventListener('click', async function(e){
                e.preventDefault();
                messageEl.innerHTML = '';
                const pw = document.getElementById('newPassword').value || '';
                const pw2 = document.getElementById('confirmPassword').value || '';
                if(!token){ showMessage('Missing reset token.'); return; }
                if(pw.length < 6){ showMessage('Password must be at least 6 characters.'); return; }
                if(pw !== pw2){ showMessage('Passwords do not match.'); return; }

                try{
                    const resp = await axios.post('/api/auth/reset-password', {
                        resetToken: token,
                        newPassword: pw
                    }, { headers: { 'Content-Type': 'application/json' } });

                    const data = resp.data || {};
                    if(data.success){
                        // Do not store token for customers/artisans on this page.
                        showMessage(data.message || 'Password reset successfully. Please sign in.', 'success');
                        // Redirect to public site after a short delay
                        setTimeout(()=>{ window.location.href = 'https://rijhub.com'; }, 1800);
                    } else {
                        showMessage(data.message || 'Failed to reset password.');
                    }
                }catch(err){
                    console.error(err);
                    const msg = err?.response?.data?.message || err?.response?.data?.error || err.message || 'Request failed';
                    showMessage(msg, 'error');
                }
            });
        })();
    </script>
</body>
</html>
