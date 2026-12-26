<?php
// This legacy form accepted an email address and a new password without
// verifying ownership of the account. Password reset is intentionally disabled
// until a one-time, email-verified reset-token flow is implemented.
http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
exit('Password reset is temporarily unavailable. Contact the site administrator.');
