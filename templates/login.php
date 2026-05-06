<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<link rel="stylesheet" href="<?php echo plugin_dir_url(dirname(__FILE__)) . 'assets/style.css'; ?>">

<div class="cau-wrap">

  <!-- ── LEFT: Form ── -->
  <div class="cau-form-side">
    <div class="cau-blob cau-blob--tl"></div>
    <div class="cau-blob cau-blob--br"></div>

    <div class="cau-form-inner">

      <div class="cau-brand">
        <div class="cau-brand__icon">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
          </svg>
        </div>
        <span class="cau-brand__name">Loggie</span>
      </div>

      <h1 class="cau-heading">Welcome<br><em>back.</em></h1>
      <p class="cau-subheading">Sign in to continue to your account.</p>

      <?php if (!empty($login_error)): ?>
        <div class="cau-alert cau-alert--error">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
          </svg>
          <?php echo esc_html($login_error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="cau-form">
        <?php wp_nonce_field('cau_login_nonce', 'cau_nonce'); ?>

        <div class="cau-field">
          <label class="cau-label">Username</label>
          <div class="cau-input-wrap">
            <span class="cau-input-icon">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
              </svg>
            </span>
            <input class="cau-input" type="text" name="username" placeholder="your_username" required>
          </div>
        </div>

        <div class="cau-field">
          <div class="cau-label-row">
            <label class="cau-label">Password</label>
            <a href="<?php echo wp_lostpassword_url(); ?>" class="cau-forgot">Forgot?</a>
          </div>
          <div class="cau-input-wrap">
            <span class="cau-input-icon">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
              </svg>
            </span>
            <input class="cau-input" type="password" name="password" placeholder="••••••••" required>
            <button type="button" class="cau-eye-btn" onclick="cauTogglePwd(this)">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </button>
          </div>
        </div>

        <label class="cau-checkbox-label">
          <input type="checkbox" name="remember" value="1" class="cau-checkbox">
          <span>Remember me for 30 days</span>
        </label>

        <input type="hidden" name="cau_login" value="1">
        <button type="submit" class="cau-btn">Sign in</button>
      </form>

      <p class="cau-switch">Don't have an account? <a href="<?php echo home_url('/register'); ?>">Create one</a></p>
    </div>
  </div>

  <!-- ── RIGHT: Lottie Panel ── -->
  <div class="cau-lottie-side">
    <div class="cau-lottie-glow cau-lottie-glow--1"></div>
    <div class="cau-lottie-glow cau-lottie-glow--2"></div>
    <div class="cau-lottie-dots"></div>
    <div class="cau-lottie-content">
      <lottie-player
        src="https://assets2.lottiefiles.com/packages/lf20_jcikwtux.json"
        background="transparent"
        speed="1"
        style="width:400px;height:400px"
        loop autoplay>
      </lottie-player>
      <h2 class="cau-lottie-title">Your space,<br><em>secured.</em></h2>
      <p class="cau-lottie-desc">Sign in to access your personalised dashboard and everything waiting for you.</p>
      <div class="cau-dots-row">
        <span class="cau-dot"></span>
        <span class="cau-dot cau-dot--wide"></span>
        <span class="cau-dot cau-dot--dim"></span>
      </div>
    </div>
  </div>

</div>

<script>
function cauTogglePwd(btn) {
  var input = btn.closest('.cau-input-wrap').querySelector('input');
  input.type = input.type === 'password' ? 'text' : 'password';
}
</script>