<?php
declare(strict_types=1);

require_once(__DIR__ . '/../includes/config.php');

function drawEquipmentList(
  array $zones,
  array $viewer = [],
  array $itemReservations = [],
  array $myReservations = []
): void {
  $canReserve = !empty($viewer['can_reserve']);
  $loggedIn = !empty($viewer['logged_in']);
  $role = (string)($viewer['role'] ?? '');
  $maxConcurrent = (int)($viewer['max_concurrent'] ?? 0);
  $planInfo = $viewer['plan_info'] ?? null;
  $planName = is_array($planInfo) ? (string)($planInfo['plan_name'] ?? '') : '';

  $jsonFlags = JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
  $myReservationsJson = htmlspecialchars(
    json_encode($myReservations, $jsonFlags),
    ENT_QUOTES,
    'UTF-8'
  );
?>

    <main class="equip-main">
        <h1 class="page-title">Equipment List</h1>
        <p class="page-description">Find all of our equipments here!</p>
        <section class="section-status" aria-labelledby="equip-status-label">
            <p class="section-status__label" id="equip-status-label">Status</p>
            <c-status status="available"></c-status>
            <c-status status="broken"></c-status>
            <c-status status="reserved"></c-status>
        </section>

        <?php if ($canReserve) { ?>
            <c-my-reservations
                max="<?=htmlspecialchars((string)$maxConcurrent)?>"
                reservations-json="<?=$myReservationsJson?>"
            ></c-my-reservations>
        <?php } elseif ($loggedIn && $role === 'member') { ?>
            <section class="reserve-eligibility">
                <p>
                    Equipment reservations are included in the
                    <strong>Sargento</strong> and <strong>Almirante</strong> plans.
                    <?php if ($planName !== '') { ?>
                        Your current plan is <strong><?=htmlspecialchars($planName)?></strong>.
                    <?php } ?>
                </p>
            </section>
        <?php } elseif (!$loggedIn) { ?>
            <section class="reserve-eligibility">
                <p><a href="./logIn.php">Sign in</a> to reserve equipment.</p>
            </section>
        <?php } ?>

        <?php foreach ($zones as $zone) {
          $zoneName = (string)($zone['name'] ?? '');
          $items = is_array($zone['items'] ?? null) ? $zone['items'] : [];
        ?>
        <section class="section-zone">
            <h2><?=htmlspecialchars($zoneName)?></h2>
            <?php if (count($items) === 0) { ?>
              <div class="section-cards"></div>
            <?php } else { ?>
            <div class="section-cards">
                <?php foreach ($items as $item) {
                  $type = is_array($item['type'] ?? null) ? $item['type'] : [];
                  $img = equipment_type_image_web_url($type['image_path'] ?? null);
                  $alt = $type['image_alt'] ?? null;
                  $title = (string)($type['name'] ?? '');
                  $rawStatus = (string)($item['status'] ?? '');
                  $description = (string)($type['description'] ?? '');
                  $purchasedAt = $item['purchased_at'] ?? null;
                  $purchasedDate = $purchasedAt ? substr((string)$purchasedAt, 0, 10) : '';
                  $itemId = (int)($item['id'] ?? 0);
                  $res = $itemReservations[$itemId] ?? null;

                  if ($rawStatus === 'broken') {
                    $derivedStatus = 'broken';
                  } elseif ($res !== null) {
                    $derivedStatus = 'reserved';
                  } else {
                    $derivedStatus = 'available';
                  }

                  $reservedByOther = is_array($res) ? !empty($res['reserved_by_other']) : false;
                ?>
                <c-info-card
                  mode="reserve"
                  <?php if ($itemId > 0) { ?>item-id="<?=htmlspecialchars((string)$itemId)?>"<?php } ?>
                  img="<?=htmlspecialchars($img ?: 'images/imagePath.png')?>"
                  alt="<?=htmlspecialchars($alt ?: 'equipment')?>"
                  title="<?=htmlspecialchars($title)?>"
                  status="<?=htmlspecialchars($derivedStatus)?>"
                  description="<?=htmlspecialchars($description)?>"
                  purchasedDate="<?=htmlspecialchars($purchasedDate)?>"
                  <?php if ($canReserve) { ?>can-reserve="true"<?php } ?>
                  <?php if ($reservedByOther) { ?>reserved-by-other="true"<?php } ?>
                ></c-info-card>
                <?php } ?>
            </div>
            <?php } ?>
        </section>
        <?php } ?>
    </main>

<?php }
