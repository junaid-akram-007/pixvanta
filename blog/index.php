<?php
// Serve the Pixvanta single-page frontend at the canonical /blog/ URL.
$frontend = dirname(__DIR__) . '/index.html';
if (!is_file($frontend)) { http_response_code(500); exit('Pixvanta frontend file is missing.'); }
readfile($frontend);
