<?php
// send_email/config.php  -  QQ SMTP settings. The authorisation code is read from
// a file outside public_html so it never appears in the code, a screenshot or a URL.
define('MAIL_HOST', 'ssl://smtp.qq.com');
define('MAIL_PORT', 465);
define('MAIL_USER', '2393477974@qq.com');
define('MAIL_NAME', 'Ember Grill Support');
define('MAIL_ADMIN', '2393477974@qq.com');
define('MAIL_CODE_FILE', __DIR__ . '/../../../../mail_code.txt');  // outside public_html
