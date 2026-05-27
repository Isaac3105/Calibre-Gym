<?php
declare(strict_types=1);

function drawEquipmentList(array $zones): void { ?>

    <main id="equip-main">
        <h1 class="page-title">Equipment List</h1>
        <h3 class="page-description">Find all of our equipments here!</h3>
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
                  $img = !empty($type['image_path']) ? EQUIPMENT_PHOTOS_WEB_DIR . ltrim($type['image_path'], '/') : null;
                  $alt = $type['image_alt'] ?? null;
                  $title = (string)($type['name'] ?? '');
                  $status = (string)($item['status'] ?? '');
                  $description = (string)($type['description'] ?? '');
                  $purchasedAt = $item['purchased_at'] ?? null;
                  $purchasedDate = $purchasedAt ? substr((string)$purchasedAt, 0, 10) : '';
                ?>
                <c-info-card
                  img="<?=htmlspecialchars($img ?: 'images/imagePath.png')?>"
                  alt="<?=htmlspecialchars($alt ?: 'equipment')?>"
                  title="<?=htmlspecialchars($title)?>"
                  status="<?=htmlspecialchars($status)?>"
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

