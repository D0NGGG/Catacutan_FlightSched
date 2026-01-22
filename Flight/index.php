<?php 
include('includes/header.php'); 

$flights = [
    [
        'no' => 'SF 101', 'airline' => 'SweetFlight', 'from' => 'MNL', 'to' => 'CEB', 
        'dep' => '2026-02-10 08:00', 'dur' => 90, 'tz' => 'Asia/Manila', 'type' => 'PH',
        'img' => 'https://picsum.photos/seed/cebu/400/200' 
    ],
    [
        'no' => 'SF 202', 'airline' => 'SweetFlight', 'from' => 'MNL', 'to' => 'DVO', 
        'dep' => '2026-02-10 10:30', 'dur' => 110, 'tz' => 'Asia/Manila', 'type' => 'PH',
        'img' => 'https://picsum.photos/seed/davao/400/200'
    ],
    [
        'no' => 'SF 303', 'airline' => 'SweetFlight', 'from' => 'MNL', 'to' => 'PPS', 
        'dep' => '2026-02-10 13:00', 'dur' => 85, 'tz' => 'Asia/Manila', 'type' => 'PH',
        'img' => 'https://picsum.photos/seed/palawan/400/200'
    ],
    [
        'no' => 'SF 404', 'airline' => 'SweetFlight', 'from' => 'MNL', 'to' => 'MPH', 
        'dep' => '2026-02-10 15:45', 'dur' => 60, 'tz' => 'Asia/Manila', 'type' => 'PH',
        'img' => 'https://picsum.photos/seed/boracay/400/200'
    ],
    [
        'no' => 'SF 505', 'airline' => 'SweetFlight', 'from' => 'CEB', 'to' => 'ILO', 
        'dep' => '2026-02-10 17:00', 'dur' => 50, 'tz' => 'Asia/Manila', 'type' => 'PH',
        'img' => 'https://tourismo-filipino.com/destinations/iloilo/'
    ],
    

    [
        'no' => 'SF 801', 'airline' => 'SweetFlight Int', 'from' => 'MNL', 'to' => 'NRT', 
        'dep' => '2026-02-11 06:00', 'dur' => 260, 'tz' => 'Asia/Tokyo', 'type' => 'INT',
        'img' => 'https://picsum.photos/seed/tokyo/400/200'
    ],
    [
        'no' => 'SF 802', 'airline' => 'SweetFlight Int', 'from' => 'MNL', 'to' => 'SIN', 
        'dep' => '2026-02-11 09:00', 'dur' => 220, 'tz' => 'Asia/Singapore', 'type' => 'INT',
        'img' => 'https://picsum.photos/seed/singapore/400/200'
    ],
    [
        'no' => 'SF 803', 'airline' => 'SweetFlight Int', 'from' => 'MNL', 'to' => 'HKG', 
        'dep' => '2026-02-11 11:30', 'dur' => 130, 'tz' => 'Asia/Hong_Kong', 'type' => 'INT',
        'img' => 'https://picsum.photos/seed/hongkong/400/200'
    ],
    [
        'no' => 'SF 804', 'airline' => 'SweetFlight Int', 'from' => 'MNL', 'to' => 'ICN', 
        'dep' => '2026-02-11 23:50', 'dur' => 240, 'tz' => 'Asia/Seoul', 'type' => 'INT',
        'img' => 'https://picsum.photos/seed/seoul/400/200'
    ],
    [
        'no' => 'SF 805', 'airline' => 'SweetFlight Int', 'from' => 'MNL', 'to' => 'DXB', 
        'dep' => '2026-02-12 01:00', 'dur' => 540, 'tz' => 'Asia/Dubai', 'type' => 'INT',
        'img' => 'https://picsum.photos/seed/dubai/400/200'
    ],
];
?>

<main class="container">
    <section>
        <h2 class="section-title">PH Domestic Flights</h2>
        <div class="grid">
            <?php foreach ($flights as $f): if($f['type'] == 'PH'): ?>
                <?php 
                    $d = new DateTime($f['dep'], new DateTimeZone('Asia/Manila'));
                    $a = clone $d;
                    $a->modify("+{$f['dur']} minutes");
                    $diff = $d->diff($a);
                ?>
                <div class="card">
                    <div class="card-img" style="background-image: url('https://picsum.photos/seed/<?php echo $f['to']; ?>/300/150')"></div>
                    <div class="card-body">
                        <span class="status-badge">ON TIME</span>
                        <h3><?php echo $f['no']; ?> <small><?php echo $f['airline']; ?></small></h3>
                        <p class="route"><strong><?php echo $f['from']; ?></strong> ✈ <strong><?php echo $f['to']; ?></strong></p>
                        <div class="details">
                            <p><strong>DEP:</strong> <?php echo $d->format('M d, H:i'); ?></p>
                            <p><strong>ARR:</strong> <?php echo $a->format('M d, H:i'); ?></p>
                            <p><strong>Duration:</strong> <?php echo $diff->format('%h hr %i m'); ?></p>
                            <p class="tz-label"><?php echo $f['tz']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
    </section>

    <section>
        <h2 class="section-title">Overseas Flights</h2>
        <div class="grid">
            <?php foreach ($flights as $f): if($f['type'] == 'INT'): ?>
                <?php 
                    $d = new DateTime($f['dep'], new DateTimeZone('Asia/Manila'));
                    $a = clone $d;
                    $a->modify("+{$f['dur']} minutes");
                    $a->setTimezone(new DateTimeZone($f['tz']));
                    $diff = $d->diff($a);
                ?>
                <div class="card">
                    <div class="card-img" style="background-image: url('https://picsum.photos/seed/<?php echo $f['to']; ?>/300/150')"></div>
                    <div class="card-body">
                        <span class="status-badge">BOARDING</span>
                        <h3><?php echo $f['no']; ?> <small><?php echo $f['airline']; ?></small></h3>
                        <p class="route"><strong><?php echo $f['from']; ?></strong> ✈ <strong><?php echo $f['to']; ?></strong></p>
                        <div class="details">
                            <p><strong>DEP:</strong> <?php echo $d->format('M d, H:i'); ?></p>
                            <p><strong>ARR:</strong> <?php echo $a->format('M d, H:i'); ?></p>
                            <p><strong>Duration:</strong> <?php echo $diff->format('%h hr %i m'); ?></p>
                            <p class="tz-label"><?php echo $f['tz']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
    </section>
</main>

<?php include('includes/footer.php'); ?>