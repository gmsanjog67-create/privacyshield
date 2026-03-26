<?php
/**
 * Sanitize output to prevent XSS.
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a URL and stop execution.
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}