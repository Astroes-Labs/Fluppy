<?php
require_once './includes/db.php';
require_once './includes/settings.php';
require_once './includes/csrf.php';

$settings = get_settings($pdo);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Fluppy WL</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/crypto-js@4.2.0/crypto-js.min.js"></script>

<link rel="stylesheet" href="./assets/css/app.css">
</head>

<body class="min-h-screen relative overflow-x-hidden">

<!-- CLOUDS -->
<div class="cloud cloud-1"></div>
<div class="cloud cloud-2"></div>
<div class="cloud cloud-3"></div>

<!-- HEADER -->
<img src="./assets/images/fluppy-header.jpg" class="flup-header">

<!-- MAIN CARD -->
<div class="max-w-md mx-auto mt-6 p-4 pixel-card relative z-10">

<div class="pixel-step mb-2">STEP 1 / 3</div>

<h1 class="pixel text-lg mb-3">
<?= htmlspecialchars($settings['headline_text']) ?>
</h1>

<p class="mb-4 text-sm">
<?= htmlspecialchars($settings['intro_text']) ?>
</p>

<form id="csrf-holder">
  <?php csrf_field(); ?>
</form>

<!-- STEP 1 -->
<div id="step-tasks">

  <a target="_blank"
     href="<?= $settings['twitter_follow_url'] ?>"
     class="pixel-link">
    FOLLOW TWITTER
  </a>

  <a target="_blank"
     href="<?= $settings['twitter_like_url'] ?>"
     class="pixel-link mb-4">
    LIKE PINNED TWEET
  </a>

  <label class="block mb-2">
    <input type="checkbox" id="followed"> I’ve followed
  </label>

  <label class="block mb-4">
    <input type="checkbox" id="liked"> I’ve liked
  </label>

  <button type="button" id="to-user"
    class="pixel-btn w-full" disabled>
    CONTINUE
  </button>
</div>

<!-- STEP 2 -->
<div id="step-user" class="hidden">
  <div class="pixel-step mb-2">STEP 2 / 3</div>

  <input id="username"
    class="pixel-input mb-4"
    placeholder="@username">

  <button type="button" id="submit-user"
    class="pixel-btn w-full">
    NEXT
  </button>
</div>

<!-- STEP 3 -->
<div id="step-wallet" class="hidden">
  <div class="pixel-step mb-2">STEP 3 / 3</div>

  <input id="wallet"
    class="pixel-input mb-4"
    placeholder="0x...">

  <button type="button" id="submit-wallet"
    class="pixel-btn w-full">
    SUBMIT
  </button>
</div>

<!-- SUCCESS -->
<div id="step-success" class="hidden pixel-success">
  <p class="pixel text-sm">
    <?= htmlspecialchars($settings['success_message']) ?>
  </p>
</div>

</div>

<!-- GRASS -->
<div class="grass-strip">
  <div class="grass-blade"></div>
  <div class="grass-blade"></div>
  <div class="grass-blade"></div>
  <div class="grass-blade"></div>
  <div class="grass-blade"></div>
</div>

<script src="./assets/js/fingerprint.js"></script>
<script src="./assets/js/app.js"></script>

</body>
</html>
