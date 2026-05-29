<?php
declare(strict_types=1);

require_once(__DIR__ . '/../includes/config.php');

function drawEquipmentList(array $zones, array $itemReservations = []): void {
        $zonesMinimal = [];
        foreach ($zones as $z) {
          $zonesMinimal[] = [
            'id' => (int)($z['id'] ?? 0),
            'name' => (string)($z['name'] ?? ''),
          ];
        }
        $zonesJson = htmlspecialchars(
          json_encode(
            $zonesMinimal,
            JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
          ),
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

        <c-add-custom-equipment zones-json="<?=$zonesJson?>"></c-add-custom-equipment>

        <?php foreach ($zones as $zone) {
          $zoneId = (int)($zone['id'] ?? 0);
          $zoneName = (string)($zone['name'] ?? '');
          $items = is_array($zone['items'] ?? null) ? $zone['items'] : [];
          $zoneTypes = is_array($zone['types'] ?? null) ? $zone['types'] : [];
          $typesJson = htmlspecialchars(
            json_encode(
              $zoneTypes,
              JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ),
            ENT_QUOTES,
            'UTF-8'
          );
        ?>
        <section class="section-zone">
            <h2><?=htmlspecialchars($zoneName)?></h2>
            <c-add-equipment
              zone-id="<?=htmlspecialchars((string)$zoneId)?>"
              zone-name="<?=htmlspecialchars($zoneName)?>"
              types-json="<?=$typesJson?>"
            ></c-add-equipment>
            <div class="section-cards" data-zone-id="<?=htmlspecialchars((string)$zoneId)?>">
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
                ?>
                <c-info-card
                  mode="admin"
                  <?php if ($itemId > 0) { ?>item-id="<?=htmlspecialchars((string)$itemId)?>" <?php } ?>
                  img="<?=htmlspecialchars($img ?: 'images/imagePath.png')?>"
                  alt="<?=htmlspecialchars($alt ?: 'equipment')?>"
                  title="<?=htmlspecialchars($title)?>"
                  status="<?=htmlspecialchars($derivedStatus)?>"
                  description="<?=htmlspecialchars($description)?>"
                  purchasedDate="<?=htmlspecialchars($purchasedDate)?>"
                ></c-info-card>
                <?php } ?>
            </div>
        </section>
        <?php } ?>
    </main>

<?php }
