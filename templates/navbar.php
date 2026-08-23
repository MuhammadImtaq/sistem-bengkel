<div class="right">
    <div class="top">

        <!-- Tanggal & Jam -->
        <div class="datetime">
            <span class="material-symbols-sharp">
                calendar_month
            </span>

            <div class="datetime-info">
                <p><?= date('d F Y') ?></p>
                <small id="clock"></small>
            </div>
        </div>

        <!-- Theme Toggle -->
        <div class="theme-toggler">
            <span class="material-symbols-sharp active">
                light_mode
            </span>

            <span class="material-symbols-sharp">
                dark_mode
            </span>
        </div>

        <!-- User -->
        <div class="profile">

            <div class="info">

                <?php
                date_default_timezone_set('Asia/Jakarta');

                $jam = date('H');

                if ($jam >= 5 && $jam < 12) {
                    $salam = "Selamat Pagi";
                } elseif ($jam >= 12 && $jam < 15) {
                    $salam = "Selamat Siang";
                } elseif ($jam >= 15 && $jam < 18) {
                    $salam = "Selamat Sore";
                } else {
                    $salam = "Selamat Malam";
                }
                ?>

                <small><?= $salam ?>,</small>

                <h4>
                    <?= htmlspecialchars($_SESSION['username']) ?>
                </h4>

            </div>

            <div class="profile-photo">
                <img src="<?= $base_url ?>assets/img/profile-1.jpg">
            </div>

        </div>

    </div>
</div>