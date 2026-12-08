<!DOCTYPE html>
<html>
<head>
  <title>Time Counter</title>
</head>
<body>
  <div class='main'>
    <div class='main_head_A'>
      <div class='head_text'>
        <?php echo get_theme_mod('banner_section_1') ?>
      </div>
    </div>
    <div class='main_head_B'>
      <div class='head_text'>Oops! Offer Ended.</div>
    </div>
    <div class='timer'>
      <div class='timer_down'>
        <div class='timer_units'>
          <span class='days'>00</span>
          <span class='unit'>Days</span>
        </div>
        <div class='timer_units'>
          <span class='hours'>00</span>
          <span class='unit'>Hours</span>
        </div>
        <div class='timer_units'>
          <span class='minutes'>00</span>
          <span class='unit'>Mins</span>
        </div>
        <div class='timer_units'>
          <span class='seconds'>00</span>
          <span class='unit'>Secs</span>
        </div>
      </div>
    </div>
    <div class="main_text_C">
      <?php echo get_theme_mod('banner_section_2') ?>
    </div>
    <div class="coupon_section">
    	<div class="coupon">
        <?php echo get_theme_mod('banner_section_3') ?></div>
    	<div class="coupon">
        <?php echo get_theme_mod('banner_section_4') ?></div>
    </div>
</div>

<script>
  const day = document.querySelector('.timer_units .days'),
    hour = document.querySelector('.timer_units .hours'),
    minute = document.querySelector('.timer_units .minutes'),
    second = document.querySelector('.timer_units .seconds'),
    main = document.querySelector('.main'),
    endDate = new Date('<?php echo get_theme_mod('banner_date') ?>');
  
  let eventEnded = !1;
  const updateTimer = () => {
    let e = new Date;
    var t = endDate.getTime() - e.getTime();
    t <= 1e3 && (eventEnded = !0);
    var n = 36e5,
      o = Math.floor(t / 864e5),
      a = Math.floor(t % 864e5 / n),
      n = Math.floor(t % n / 6e4),
      t = Math.floor(t % 6e4 / 1e3);
    day.innerText = o < 10 ? '0' + o :o, hour.innerText = a < 10 ? '0' + a :a, minute.innerText = n < 10 ? '0' + n :n, second.innerText = t < 10 ? '0' + t :t
  };
  setInterval(() => {
    eventEnded ? (main.classList.add('ended')) : updateTimer()
  }, 1e3);
</script>

</body>
</html>