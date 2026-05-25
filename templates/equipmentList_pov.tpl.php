<?php
declare(strict_types=1);

/**
 * @param array<int, array<string, mixed>> $zones
 * @param array{
 *   viewer_logged_in: bool,
 *   can_reserve: bool,
 *   max_concurrent: int,
 *   role: ?string
 * } $reservationUi
 */
function drawEquipmentList(array $zones, array $reservationUi): void {
    $loggedIn = $reservationUi['viewer_logged_in'] ?? false;
    $canReserve = $reservationUi['can_reserve'] ?? false;
    $maxConcurrent = (int)($reservationUi['max_concurrent'] ?? 0);
    $role = $reservationUi['role'] ?? null;
    ?>

    <main id="equip-main">
        <h1 class="page-title">Equipment List</h1>
        <h3 class="page-description">Encontre todos os nossos equipamentos aqui.</h3>

        <section class="equip-pov-notice" aria-label="Reservations">
            <?php if (!$loggedIn) { ?>
              <p class="equip-pov-notice__text">
                <a href="./logIn.php">Sign in</a> to reserve equipment. Availability below reflects live reservations (broken items stay unavailable).
              </p>
            <?php } elseif ($canReserve) { ?>
              <p class="equip-pov-notice__text">
                You can book up to <strong><?=htmlspecialchars((string)$maxConcurrent)?></strong> overlapping equipment reservation<?=$maxConcurrent === 1 ? '' : 's'?> at a time (per your plan or trainer limits).
              </p>
              <c-equipment-pov-reservations></c-equipment-pov-reservations>
            <?php } elseif ($role === 'member') { ?>
              <p class="equip-pov-notice__text">
                Equipment reservations are included in <strong>Sargento</strong> and <strong>Almirante</strong> plans. Upgrade your plan to book machines here.
              </p>
            <?php } else { ?>
              <p class="equip-pov-notice__text">
                Equipment reservations are only available to members and trainers.
              </p>
            <?php } ?>
        </section>

        <section class="section-status">
            <h3>Status: </h3>
            <c-status status="available"></c-status>
            <c-status status="broken"></c-status>
            <c-status status="reserved"></c-status>
        </section>

        <?php foreach ($zones as $zone) {
          $zoneName = (string)($zone['name'] ?? '');
          $items = is_array($zone['items'] ?? null) ? $zone['items'] : [];
        ?>
        <section class="section-zone">
            <h2><?=htmlspecialchars($zoneName)?></h2>
            <?php if (count($items) === 0) { ?>
              <div class="section-cards"></div>
            <?php } else { ?>
            <section class="section-cards">
                <?php foreach ($items as $item) {
                  $type = is_array($item['type'] ?? null) ? $item['type'] : [];
                  $img = $type['image_path'] ?? null;
                  $alt = $type['image_alt'] ?? null;
                  $title = (string)($type['name'] ?? '');
                  $displayStatus = (string)($item['pov_display_status'] ?? $item['status'] ?? 'available');
                  $description = (string)($type['description'] ?? '');
                  $purchasedAt = $item['purchased_at'] ?? null;
                  $purchasedDate = $purchasedAt ? substr((string)$purchasedAt, 0, 10) : '';
                  $itemId = (int)($item['id'] ?? 0);
                  $povHold = (string)($item['pov_hold'] ?? 'none');
                  $povCanReserveAttr = ($canReserve && $displayStatus !== 'broken') ? '1' : '0';
                ?>
                <c-info-card
                  equipment-context="pov"
                  <?php if ($itemId > 0) { ?>item-id="<?=htmlspecialchars((string)$itemId)?>" <?php } ?>
                  pov-can-reserve="<?=$povCanReserveAttr?>"
                  pov-hold="<?=htmlspecialchars($povHold)?>"
                  img="<?=htmlspecialchars($img ?: 'images/imagePath.png')?>"
                  alt="<?=htmlspecialchars($alt ?: 'equipment')?>"
                  title="<?=htmlspecialchars($title)?>"
                  status="<?=htmlspecialchars($displayStatus)?>"
                  description="<?=htmlspecialchars($description)?>"
                  purchasedDate="<?=htmlspecialchars($purchasedDate)?>"
                ></c-info-card>
                <?php } ?>
            </section>
            <?php } ?>
        </section>
        <?php } ?>
    </main>

<?php }
