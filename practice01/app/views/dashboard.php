<section class="dash">
    <div>
        <h3>Live visitors</h3>
        <b><?= (int) $stats['visitors'] ?></b> Today
        <div class="alert"><b><?= (int) $stats['online'] ?></b> Online now</div>
    </div>
    <div>
        <h3>Traffic today</h3>
        <b><?= (int) $stats['views'] ?></b> Page views
        <b><?= (int) $stats['yesterday'] ?></b> Visitors yesterday
    </div>
    <div>
        <h3>Logged in</h3>
        <div class="chart-box"><canvas id="loggedChart" data-value="<?= (int)$stats['logged'] ?>"></canvas></div>
        <b><?= (int) $stats['logged'] ?>%</b>
    </div>
    <div class="alert">
        <h3>Users</h3>
        <b><?= (int) $stats['users'] ?></b> Registered
    </div>
    <div>
        <h3>Top pages</h3>
        <?php foreach ($stats['pages'] as $row): ?>
            <div class="list-row">
                <span><?= htmlspecialchars($row['page']) ?></span>
                <span><?= (int) $row['cnt'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="wide">
        <h3>Views vs visitors</h3>
        <div class="chart-box"><canvas id="visitsChart" data-hours="<?= htmlspecialchars(json_encode($stats['hours'])) ?>"></canvas></div>
    </div>
    <div class="wide">
        <h3>Latest products</h3>
        <?php foreach ($stats['latest'] as $row): ?>
            <div class="list-row">
                <span><?= htmlspecialchars($row['title']) ?></span>
                <span>$<?= number_format((float) $row['price'], 2) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div>
        <h3>User status</h3>
        <?php foreach ($stats['statuses'] as $row): ?>
            <div class="list-row">
                <span><?= htmlspecialchars($row['name']) ?></span>
                <span><?= $row['online'] ? 'Online' : 'Offline' ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>