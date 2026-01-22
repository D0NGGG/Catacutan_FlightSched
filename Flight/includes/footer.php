<footer class="main-footer">
    <div class="footer-top">
        <div class="timezone-grid">
            <h3>Live World Clock</h3>
            <div class="tz-clocks">
                <?php 
                $bonus_tzs = [
                    'New York' => 'America/New_York',
                    'Tokyo' => 'Asia/Tokyo',
                    'London' => 'Europe/London'
                ];
                foreach($bonus_tzs as $label => $zone): 
                    $now = new DateTime('now', new DateTimeZone($zone));
                ?>
                    <div class="clock-item">
                        <strong><?php echo $label; ?></strong>
                        <span><?php echo $now->format('H:i'); ?></span>
                        <small><?php echo $now->format('M d, Y'); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 SweetFlight Philippines | CYB201 Catacutan, Carlo J.</p>
    </div>
</footer>
</body>
</html>