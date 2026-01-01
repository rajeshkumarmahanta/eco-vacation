<?php
// redirect.php

/**
 * Redirect to a given URL or relative page.
 *
 * @param string $url The URL or page to redirect to
 */
function redirectTo($url) {
    // If the URL is empty, default to home
    if (empty($url)) {
        $url = 'index.php';
    }

    // Make sure no output has been sent before redirect
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        // Fallback if headers already sent
        echo "<script>window.location.href='$url';</script>";
        exit();
    }
}

// Example usage:
// redirectTo('about.php');
// redirectTo('https://example.com');
?>
