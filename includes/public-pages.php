<?php
// Legacy compatibility. Real page markup is in the root .php files.
http_response_code(404);
exit('Open a public page such as index.php directly.');
