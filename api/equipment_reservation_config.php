<?php

declare(strict_types=1);

/**
 * Maximum concurrent equipment reservations (time-overlapping) for trainers.
 * Must match the literal `10` in `database/init.sql` trigger branches
 * `trg_equipment_reservation_user_concurrency_cap_insert` / `_update` (CASE WHEN 'trainer' THEN 10).
 */
const EQUIPMENT_RESERVATION_TRAINER_MAX_CONCURRENT = 10;
