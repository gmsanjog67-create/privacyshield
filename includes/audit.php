<?php
require_once __DIR__ . '/db.php';

/**
 * Write an entry to the audit log.
 *
 * @param int    $user_id
 * @param string $action  Short action label e.g. "consent_saved"
 * @param string $detail  Human-readable detail string
 */
function logAudit($user_id, $action, $detail = '') {
    global $pdo;
    $stmt = $pdo->prepare(
        "INSERT INTO audit_log (user_id, action, detail) VALUES (?, ?, ?)"
    );
    $stmt->execute([$user_id, $action, $detail]);
}

/**
 * Fetch all audit log entries for a user, newest first.
 */
function getAuditLog($user_id) {
    global $pdo;
    $stmt = $pdo->prepare(
        "SELECT * FROM audit_log WHERE user_id = ? ORDER BY created_at DESC"
    );
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}