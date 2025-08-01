// fifteen.js
document.addEventListener('DOMContentLoaded', () => {
  const area        = document.getElementById('puzzlearea');
  const shuffleBtn  = document.getElementById('shufflebutton');
  const pauseBtn    = document.getElementById('pausebutton');
  const restartBtn  = document.getElementById('restartbutton');
  const cheatBtn    = document.getElementById('cheatbutton');
  const moveCount   = document.getElementById('moveCount');
  const timerEl     = document.getElementById('timer');
  const winMsg      = document.getElementById('winMessage');
  const bgSelect    = document.getElementById('bgSelect');
  const music       = document.getElementById('bgMusic');
  const overlay     = document.getElementById('winOverlay');
  const overlayMsg  = document.getElementById('overlayMsg');
  const playAgain   = document.getElementById('playAgainBtn');
  const profileBtn  = document.getElementById('profileBtn');
  const leadBtn     = document.getElementById('leaderboardBtn');
  const logoutBtn   = document.getElementById('logoutBtn');

  let emptyX = 300, emptyY = 300;
  let moves = 0, elapsed = 0, paused = false;
  let usedCheat = false;
  let shuffleMoves = [], startTime, timerID;

  function buildBoard() {
    area.innerHTML = '';
    for (let i = 0; i < 15; i++) {
      const tile = document.createElement('div');
      tile.className = 'tile';
      tile.textContent = i + 1;
      placeTile(tile, i);
      tile.addEventListener('click', () => {
        if (tile.classList.contains('active')) attemptMove(tile);
      });
      area.appendChild(tile);
    }
    emptyX = 300; emptyY = 300;
    updateMovables();
  }

  function placeTile(t, i) {
    const x = (i % 4) * 100, y = Math.floor(i / 4) * 100;
    t.style.left = x + 'px';
    t.style.top  = y + 'px';
    t.style.backgroundPosition = `-${x}px -${y}px`;
  }

  function updateMovables() {
    document.querySelectorAll('.tile').forEach(t => {
      const tx = parseInt(t.style.left,10),
            ty = parseInt(t.style.top,10);
      t.classList.toggle('movablepiece',
        Math.abs(tx - emptyX) + Math.abs(ty - emptyY) === 100
      );
    });
  }

  function canMove(t) {
    const tx = parseInt(t.style.left,10),
          ty = parseInt(t.style.top,10);
    return Math.abs(tx - emptyX) + Math.abs(ty - emptyY) === 100;
  }

  function slideTile(t) {
    const tx = parseInt(t.style.left,10),
          ty = parseInt(t.style.top,10);
    t.style.left = emptyX + 'px';
    t.style.top  = emptyY + 'px';
    emptyX = tx; emptyY = ty;
  }

  function attemptMove(t) {
    if (!paused && canMove(t)) {
      slideTile(t);
      moves++;
      moveCount.textContent = moves;
      updateMovables();
      if (checkWin()) celebrateWin();
    }
  }

  function shuffleViaNeighbors(n) {
    shuffleMoves = [];
    for (let i = 0; i < n; i++) {
      const candidates = Array.from(document.querySelectorAll('.tile')).filter(canMove);
      const t = candidates[Math.floor(Math.random() * candidates.length)];
      slideTile(t);
      shuffleMoves.push(t);
    }
    updateMovables();
  }

  function startTimer() {
    clearInterval(timerID);
    startTime = Date.now() - elapsed * 1000;
    timerID = setInterval(() => {
      elapsed = Math.floor((Date.now() - startTime) / 1000);
      timerEl.textContent = `${elapsed}s`;
    }, 1000);
  }

  function pauseGame() {
    paused = true;
    clearInterval(timerID);
    document.querySelectorAll('.tile').forEach(t => t.classList.remove('active'));
    pauseBtn.textContent = 'Resume';
    cheatBtn.disabled    = true;
  }

  function resumeGame() {
    paused = false;
    activateTiles();
    startTimer();
    pauseBtn.textContent = 'Pause';
    cheatBtn.disabled    = false;
  }

  function activateTiles() {
    document.querySelectorAll('.tile').forEach(t => t.classList.add('active'));
  }

  function checkWin() {
    return Array.from(document.querySelectorAll('.tile')).every((t,i) => {
      const cx = (i % 4) * 100,
            cy = Math.floor(i / 4) * 100;
      return parseInt(t.style.left,10) === cx &&
             parseInt(t.style.top,10)  === cy;
    });
  }

  function celebrateWin() {
    paused = true;
    clearInterval(timerID);
    music.pause();
    music.currentTime = 0;
    const s = elapsed;
    winMsg.textContent = `🎉 You won in ${moves} moves and ${s}s! 🎉`;
    launchParty();

    // Send stats (skips on cheat)
    fetch('save_stats.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        puzzle_size:        '4x4',
        time_taken_seconds: s,
        moves_count:        moves,
        win_status:         1,
        used_cheat:         usedCheat ? 1 : 0
      })
    })
    .then(r => r.json())
    .then(res => {
      overlayMsg.textContent = winMsg.textContent;
      overlay.classList.remove('hidden');
    });
  }

  function launchParty() {
    for (let i = 0; i < 40; i++) {
      // balloons
      const b = document.createElement('div');
      b.className = 'balloon';
      b.style.left = `${Math.random()*(window.innerWidth-30)}px`;
      b.style.backgroundColor = ['#E74C3C','#8E44AD','#3498DB','#16A085','#F39C12'][Math.floor(Math.random()*5)];
      document.body.appendChild(b);
      setTimeout(()=>b.remove(),6000);

      // confetti
      const c = document.createElement('div');
      c.className = 'confetti';
      c.style.setProperty('--confetti-color',
        ['#e74c3c','#f1c40f','#2ecc71','#3498db','#9b59b6','#f39c12'][Math.floor(Math.random()*6)]
      );
      c.style.setProperty('--dx', `${(Math.random()*2-1)*300}px`);
      c.style.setProperty('--dy', `${Math.random()*(window.innerHeight*0.6)+100}px`);
      c.style.setProperty('--rot', `${Math.random()*360}deg`);
      c.style.left = `${window.innerWidth/2}px`;
      c.style.top  = `${window.innerHeight/2}px`;
      document.body.appendChild(c);
      setTimeout(()=>c.remove(),3000);
    }
  }

  // ─── Wire up buttons ───
  shuffleBtn.addEventListener('click', () => {
    // reset everything
    clearInterval(timerID);
    elapsed = moves = 0;
    usedCheat = false;
    moveCount.textContent = '0';
    timerEl.textContent   = '0s';
    winMsg.textContent    = '';
    overlay.classList.add('hidden');
    paused = false;
    pauseBtn.disabled = restartBtn.disabled = cheatBtn.disabled = false;
    pauseBtn.textContent = 'Pause';

    buildBoard();
    setBackground(bgSelect.value);
    shuffleViaNeighbors(300);
    activateTiles();
    startTimer();
    music.currentTime = 0;
    music.play();
  });

  pauseBtn   .addEventListener('click', () => paused ? resumeGame() : pauseGame());
  restartBtn .addEventListener('click', () => shuffleBtn.click());
  cheatBtn   .addEventListener('click', async () => {
    usedCheat = true;
    shuffleBtn.disabled = pauseBtn.disabled = restartBtn.disabled = true;
    for (let i = shuffleMoves.length - 1; i >= 0; i--) {
      slideTile(shuffleMoves[i]);
      updateMovables();
      await new Promise(r=>setTimeout(r,120));
    }
    celebrateWin();
    shuffleBtn.disabled = pauseBtn.disabled = restartBtn.disabled = false;
  });

  playAgain .addEventListener('click', () => { overlay.classList.add('hidden'); shuffleBtn.click(); });
  profileBtn.addEventListener('click', () => location.href='profile.php');
  leadBtn   .addEventListener('click', () => location.href='leaderboard.php');
  logoutBtn .addEventListener('click', () => location.href='logout.php');

  // background chooser
  function setBackground(url) {
    document.querySelectorAll('.tile').forEach(t => {
      t.style.backgroundImage = `url('${url}')`;
    });
  }
  bgSelect.addEventListener('change', () => setBackground(bgSelect.value));
  setBackground(bgSelect.value);

  // initial draw
  buildBoard();
});
