<?php

declare(strict_types=1);

require_once __DIR__ . '/../api/member.php';

/**
 * Short label for the header (Portuguese): Membro · {plan name}, Treinador, or Admin.
 *
 * @param array<string, mixed> $user Row from users (must include id, role).
 */
function ltw_header_nav_badge(PDO $db, array $user): string
{
    $role = (string)($user['role'] ?? '');
    if ($role === 'admin') {
        return 'Admin';
    }
    if ($role === 'trainer') {
        return 'Treinador';
    }
    if ($role !== 'member') {
        return '';
    }

    $details = getMemberPlanDetails($db, (int)$user['id']);
    $planName = is_array($details) ? trim((string)($details['plan_name'] ?? '')) : '';
    if ($planName !== '') {
        return 'Membro · ' . $planName;
    }

    return 'Membro';
}
