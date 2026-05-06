<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<link rel="stylesheet" href="<?php echo plugin_dir_url(dirname(__FILE__)) . 'assets/style.css'; ?>">

<div class="cau-wrap cau-wrap--register">

  <!-- ── RIGHT: Form (visually right on register) ── -->
  <div class="cau-form-side">
    <div class="cau-blob cau-blob--tr"></div>
    <div class="cau-blob cau-blob--bl"></div>

    <div class="cau-form-inner">

      <div class="cau-brand">
        <div class="cau-brand__icon">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
          </svg>
        </div>
        <span class="cau-brand__name">Loggie</span>
      </div>

      <h1 class="cau-heading">Join us<br><em>today.</em></h1>
      <p class="cau-subheading">Create your free account in seconds.</p>

      <?php if (!empty($register_error)): ?>
        <div class="cau-alert cau-alert--error">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
          </svg>
          <?php echo esc_html($register_error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="cau-form">
        <?php wp_nonce_field('cau_register_nonce', 'cau_nonce'); ?>

        <div class="cau-field">
          <label class="cau-label">Username</label>
          <div class="cau-input-wrap">
            <span class="cau-input-icon">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
              </svg>
            </span>
            <input class="cau-input" type="text" name="username" placeholder="cool_username" required>
          </div>
        </div>

        <div class="cau-field">
          <label class="cau-label">Email</label>
          <div class="cau-input-wrap">
            <span class="cau-input-icon">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
              </svg>
            </span>
            <input class="cau-input" type="email" name="email" placeholder="you@example.com" required>
          </div>
        </div>

        <div class="cau-field">
          <label class="cau-label">Password</label>
          <div class="cau-input-wrap">
            <span class="cau-input-icon">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
              </svg>
            </span>
            <input class="cau-input" type="password" name="password" id="cau-reg-pwd" placeholder="Min. 8 characters" required>
            <button type="button" class="cau-eye-btn" onclick="cauTogglePwd(this)">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </button>
          </div>
          <div class="cau-strength-bar">
            <div class="cau-strength-fill" id="cau-strength-fill"></div>
          </div>
          <span class="cau-strength-label" id="cau-strength-label"></span>
        </div>

        <label class="cau-checkbox-label">
          <input type="checkbox" required class="cau-checkbox">
          <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
        </label>

        <input type="hidden" name="cau_register" value="1">
        <button type="submit" class="cau-btn">Create account</button>
      </form>

      <p class="cau-switch">Already have an account? <a href="<?php echo home_url('/login'); ?>">Sign in</a></p>
    </div>
  </div>

  <!-- ── LEFT: Lottie Panel ── -->
  <div class="cau-lottie-side cau-lottie-side--alt">
    <div class="cau-lottie-glow cau-lottie-glow--1"></div>
    <div class="cau-lottie-glow cau-lottie-glow--2"></div>
    <div class="cau-lottie-dots"></div>
    <div class="cau-lottie-content">
      <lottie-player
        src="https://assets5.lottiefiles.com/packages/lf20_khzniaya.json"
        background="transparent"
        speed="0.8"
        style="width:400px;height:400px"
        loop autoplay>
      </lottie-player>
      <h2 class="cau-lottie-title">Start your<br><em>journey.</em></h2>
      <p class="cau-lottie-desc">Join thousands of users who trust us. Set up your account and hit the ground running.</p>
      <div class="cau-steps">
        <div class="cau-step">
          <div class="cau-step__num">1</div>
          <span class="cau-step__text">Fill in your details</span>
        </div>
        <div class="cau-step">
          <div class="cau-step__num">2</div>
          <span class="cau-step__text">Verify your email</span>
        </div>
        <div class="cau-step">
          <div class="cau-step__num">3</div>
          <span class="cau-step__text">Access your dashboard</span>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
function cauTogglePwd(btn) {
  var input = btn.closest('.cau-input-wrap').querySelector('input');
  input.type = input.type === 'password' ? 'text' : 'password';
}

var pwdInput = document.getElementById('cau-reg-pwd');
if (pwdInput) {
  pwdInput.addEventListener('input', function () {
    var val = this.value;
    var score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    var fill  = document.getElementById('cau-strength-fill');
    var label = document.getElementById('cau-strength-label');
    var map   = [
      { w: '0%',   cls: '',                  txt: ''       },
      { w: '25%',  cls: 'cau-strength--weak',   txt: 'Weak'   },
      { w: '50%',  cls: 'cau-strength--fair',   txt: 'Fair'   },
      { w: '75%',  cls: 'cau-strength--good',   txt: 'Good'   },
      { w: '100%', cls: 'cau-strength--strong', txt: 'Strong' },
    ];
    fill.style.width = map[score].w;
    fill.className   = 'cau-strength-fill ' + map[score].cls;
    label.textContent = map[score].txt;
    label.className  = 'cau-strength-label ' + map[score].cls;
  });
}
</script>