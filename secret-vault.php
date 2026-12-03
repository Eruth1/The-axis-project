<?php
// Roll a number from 1 to 100
$roll = random_int(1, 100);

if ($roll <= 65) {
    // Possibility A: 65% chance
    $outcome = 'cute';
} elseif ($roll <= 95) {
    // Possibility B: 30% chance
    $outcome = 'deepfried';
} else {
    // Possibility C: 5% chance (rarest)
    $outcome = 'void';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $outcome === 'void' ? '...' : 'Secret Vault' ?></title>
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      font-family: system-ui, -apple-system, sans-serif;
      background: <?= $outcome === 'void' ? '#000000' : '#111318' ?>;
      color: #f3f4f6;
      overflow: hidden;
    }

    .vault-box {
      max-width: 480px;
      padding: 2rem;
      border: 1px solid #2a2f3a;
      border-radius: 12px;
      background: #191d24;
      text-align: center;
    }

    .egg-img {
      width: 240px;
      height: auto;
      border-radius: 10px;
      display: block;
      margin: 0 auto 1rem;
    }

    /* Deep-fried CSS filter + shake for Possibility B */
    .deep-fried {
      filter: contrast(320%) saturate(450%) brightness(115%) hue-rotate(-15deg);
      animation: shake 0.12s infinite;
    }


    .btn {
      display: inline-block;
      margin-top: 1rem;
      padding: 0.6rem 1.1rem;
      border-radius: 8px;
      background: #3b82f6;
      color: #ffffff;
      text-decoration: none;
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }
  </style>
</head>
<body>

  <?php if ($outcome === 'void'): ?>
    <!-- Possibility C: Pure blank void of darkness (no text, no sound, no buttons) -->

  <?php elseif ($outcome === 'cute'): ?>
    <main class="vault-box">
      <img src="nihahaha.jpg" alt="Cute secret" class="egg-img">
      <h1>Nihahaha!</h1>
      <audio id="egg-audio" src="nihahahaha.mp3" autoplay></audio>
      <br>
      <a href="index.php" class="btn">Call Yuuka</a>
    </main>

  <?php else: ?>
    <main class="vault-box">
      <img src="deepfried_nihahaha.jpg" alt="Deep fried secret" class="egg-img deep-fried">
      <h1>WHY SENSEI?</h1>
      <audio id="egg-audio" src="deepfried_nihahahaha.wav" autoplay></audio>
      <br>
      <a href="index.php" class="btn">Run back to SCHALE(you will not escape)</a>
    </main>
  <?php endif; ?>

  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const audio = document.getElementById('egg-audio');
    const fallbackBtn = document.getElementById('play-fallback');

    if (!audio) return;

    function startAudio() {
      audio.muted = false;
      audio.currentTime = 0;
      return audio.play().then(() => {
        if (fallbackBtn) {
          fallbackBtn.style.display = 'none';
        }
      });
    }

    startAudio().catch(() => {
      if (fallbackBtn) {
        fallbackBtn.style.display = 'inline-block';
      }

      const unlockOnce = () => {
        startAudio().catch(() => {});
        document.removeEventListener('click', unlockOnce);
        document.removeEventListener('keydown', unlockOnce);
      };

      document.addEventListener('click', unlockOnce);
      document.addEventListener('keydown', unlockOnce);
    });

    if (fallbackBtn) {
      fallbackBtn.addEventListener('click', (event) => {
        event.stopPropagation();
        startAudio().catch(() => {});
      });
    }
  });
</script>
</body>
</html>
