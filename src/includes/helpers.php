<?php
/**
 * UI helper functions shared by every page.
 * Owner: Rhyvac Lawrence B. Hassan (Frontend / UI Developer)
 */

if (!function_exists('e')) {
    /** Escape a value for safe output inside HTML (prevents XSS). */
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('ui_alert')) {
    /**
     * Print a status message.
     * $type: 'success' | 'error' | 'info'
     */
    function ui_alert(string $type, string $message): void
    {
        $allowed = ['success', 'error', 'info'];
        $type = in_array($type, $allowed, true) ? $type : 'info';
        $role = $type === 'error' ? 'alert' : 'status';
        echo '<div class="alert alert-' . e($type) . '" role="' . $role . '">' . e($message) . '</div>';
    }
}
