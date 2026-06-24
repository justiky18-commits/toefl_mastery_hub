<?php
require 'config/database.php';
require 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; color: #1e272e; }
        .sidebar { min-height: 100vh; background: #1e272e; color: white; position: fixed; width: 250px; z-index: 1000; }
        .sidebar a { color: #d2dae2; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { background: #00a8ff; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        .game-menu-card { background: white; border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; cursor: pointer; text-align: center; padding: 30px 15px; height: 100%; }
        .game-menu-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,168,255,0.15); border: 1px solid #00a8ff; }
        .game-menu-card i { font-size: 3rem; margin-bottom: 15px; display: block; }
        
        .game-area-card { background: white; border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-game { background: transparent; border: 2px solid #00a8ff; color: #00a8ff; transition: 0.3s; font-weight: bold; }
        .btn-game:hover { background: #00a8ff; color: white; transform: scale(1.02); }
        .btn-game:disabled { opacity: 1; cursor: not-allowed; transform: none; }
        
        .hidden { display: none; }
        .reading-text-box { font-size: 1.1rem; line-height: 1.8; background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #00a8ff; max-height: 300px; overflow-y: auto; margin-bottom: 20px; color: #333; }
        .timer-circle { width: 60px; height: 60px; border-radius: 50%; background: #e74c3c; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 20px; color: white; }

        .battle-arena { display: flex; justify-content: space-around; align-items: flex-end; margin-bottom: 30px; padding: 30px 10px; background: linear-gradient(135deg, #eef2f3 0%, #ffffff 100%); border-radius: 15px; border: 1px solid #e9ecef; min-height: 220px; }
        .fighter { text-align: center; width: 40%; position: relative; }
        .fighter-avatar { font-size: 5rem; margin-bottom: 10px; transition: transform 0.3s ease-out; }
        .fighter-info { background: #fff; padding: 10px 15px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .hp-bar-bg { height: 20px; background: #ddd; border-radius: 10px; overflow: hidden; margin-top: 5px; }
        .hp-bar-fill { height: 100%; width: 100%; background: #2ecc71; transition: width 0.5s ease-out; }
        .hp-bar-fill.low { background: #e74c3c; }
        .vs-badge { font-size: 2rem; font-weight: 900; color: #e74c3c; align-self: center; }
        
        .attacking-right { animation: attackRight 0.5s ease-out; }
        .attacking-left { animation: attackLeft 0.5s ease-out; }
        .damaged { animation: shake 0.5s ease-in-out; filter: brightness(2) sepia(1) hue-rotate(-50deg) saturate(5); }

        @keyframes attackRight { 0% { transform: translateX(0); } 50% { transform: translateX(60px) scale(1.1); } 100% { transform: translateX(0); } }
        @keyframes attackLeft { 0% { transform: translateX(0); } 50% { transform: translateX(-60px) scale(1.1); } 100% { transform: translateX(0); } }
        @keyframes shake { 0% { transform: translateX(0); } 25% { transform: translateX(-10px); } 75% { transform: translateX(10px); } 100% { transform: translateX(0); } }
        
        .battle-log { min-height: 40px; text-align: center; font-weight: bold; color: #636e72; margin-bottom: 15px; font-size: 1.1rem; }
        .battle-options.disabled { pointer-events: none; opacity: 0.5; }
        
        .btn-locked-correct { background: #2ecc71 !important; color: white !important; border-color: #2ecc71 !important; opacity: 1 !important; }
        .btn-locked-wrong { background: #e74c3c !important; color: white !important; border-color: #e74c3c !important; opacity: 1 !important; }
        
        .level-card { background: white; border: 2px solid #f4f7f6; border-radius: 15px; padding: 20px; text-align: center; transition: 0.3s; cursor: pointer; }
        .level-card:hover { border-color: #00a8ff; transform: translateY(-3px); }
        .level-card.locked { opacity: 0.6; cursor: not-allowed; background: #f8f9fa; }
        .review-box { background: #f8f9fa; border-left: 4px solid #00a8ff; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">TOEFL Hub</h4>
        <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="materials.php"><i class="bi bi-book"></i> Materials</a>
        <a href="practice.php"><i class="bi bi-pencil-square"></i> Practice Test</a>
        <a href="games.php" class="active"><i class="bi bi-controller"></i> Games</a>
        <a href="leaderboard.php"><i class="bi bi-trophy"></i> Leaderboard</a>
        <a href="logout.php" class="text-danger mt-auto" onclick="return confirm('Are you sure you want to logout?')"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4" data-aos="fade-up"><i class="bi bi-controller me-2"></i>Game Center</h2>
        
        <!-- MAIN MENU -->
        <div id="gameMenu" data-aos="fade-up">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="game-menu-card" onclick="openLevelSelect('grammar')">
                        <i class="bi bi-sword-fill text-primary"></i>
                        <h4 class="fw-bold">Grammar Battle</h4>
                        <p class="text-muted">Fight a robot by answering grammar questions!</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="game-menu-card" onclick="openLevelSelect('reading')">
                        <i class="bi bi-book-half text-success"></i>
                        <h4 class="fw-bold">Speed Reading</h4>
                        <p class="text-muted">Read fast and find the main idea before time runs out!</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="game-menu-card" onclick="openLevelSelect('listening')">
                        <i class="bi bi-headphones text-warning"></i>
                        <h4 class="fw-bold">Listening Challenge</h4>
                        <p class="text-muted">Listen to the audio and answer the question.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- LEVEL SELECT -->
        <div id="levelSelect" class="hidden">
            <button class="btn btn-sm btn-outline-secondary mb-4" onclick="backToMenu()"><i class="bi bi-arrow-left me-1"></i> Back to Menu</button>
            <h3 class="fw-bold mb-3" id="levelSelectTitle"></h3>
            <p class="text-muted mb-4">You must get at least <b>4 out of 5</b> correct to unlock the next level.</p>
            <div class="row g-3" id="levelList"></div>
        </div>

        <!-- GAME AREA -->
        <div id="gameArea" class="hidden">
            <div class="card game-area-card p-5">
                <div id="gameContent"></div>
            </div>
        </div>

        <!-- REVIEW AREA -->
        <div id="reviewArea" class="hidden">
            <div class="card game-area-card p-5">
                <h3 class="fw-bold text-center mb-4" id="reviewTitle"></h3>
                <div class="text-center mb-4">
                    <span class="badge bg-primary fs-5 p-2">Score: <span id="reviewScore">0</span>/5</span>
                </div>
                <div id="reviewList" class="mb-4"></div>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button class="btn btn-secondary" onclick="openLevelSelect(currentGameType)"><i class="bi bi-list me-1"></i> Level List</button>
                    <button id="retryBtn" class="btn btn-warning" onclick="startLevel(currentGameType, currentLevel)"><i class="bi bi-arrow-clockwise me-1"></i> Retry</button>
                    <button id="nextLevelBtn" class="btn btn-success hidden" onclick="startLevel(currentGameType, currentLevel + 1)"><i class="bi bi-arrow-right-circle me-1"></i> Next Level</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        // --- SOUND EFFECTS ---
        let audioCtx = null;
        function initAudio() { if (!audioCtx) try { audioCtx = new (window.AudioContext || window.webkitAudioContext)(); } catch(e) {} }
        function playSfx(type) {
            if(!audioCtx) return;
            const o = audioCtx.createOscillator(); const g = audioCtx.createGain();
            o.connect(g); g.connect(audioCtx.destination);
            if(type === 'tick') { o.type='square'; o.frequency.value=800; g.gain.setValueAtTime(0.05, audioCtx.currentTime); g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.05); o.start(); o.stop(audioCtx.currentTime + 0.05); } 
            else if(type === 'correct') { o.type='sine'; o.frequency.setValueAtTime(523.25, audioCtx.currentTime); o.frequency.setValueAtTime(783.99, audioCtx.currentTime + 0.1); g.gain.setValueAtTime(0.2, audioCtx.currentTime); g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.2); o.start(); o.stop(audioCtx.currentTime + 0.2); } 
            else if(type === 'wrong') { o.type='sawtooth'; o.frequency.setValueAtTime(196, audioCtx.currentTime); o.frequency.exponentialRampToValueAtTime(98, audioCtx.currentTime + 0.3); g.gain.setValueAtTime(0.2, audioCtx.currentTime); g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.3); o.start(); o.stop(audioCtx.currentTime + 0.3); }
        }

        // --- GAME DATA ---
        const gameData = {
            grammar: {
                name: "Grammar Battle",
                levels: [
                    { questions: [ {q:"She ___ to school every day.", o:["go","goes","going","gone"], a:1, exp:"Third person singular requires 'goes'."}, {q:"They are ___ a movie.", o:["watch","watches","watching","watched"], a:2, exp:"Present continuous uses verb-ing."}, {q:"He has ___ his homework.", o:["do","did","doing","done"], a:3, exp:"After 'has', use past participle (done)."}, {q:"The data ___ very accurate.", o:["is","are","were","be"], a:0, exp:"'Data' can be treated as singular uncountable noun."}, {q:"___ she arrived, the meeting had started.", o:["When","While","Until","Since"], a:0, exp:"'When' is used for sequential actions."} ] },
                    { questions: [ {q:"Neither the teacher nor the students ___ in the class.", o:["is","was","are","be"], a:2, exp:"Verb agrees with the nearer subject (students)."}, {q:"If I ___ rich, I would travel.", o:["am","was","were","be"], a:2, exp:"Conditional type 2 uses 'were' for all subjects."}, {q:"The book ___ by the author last year.", o:["wrote","is written","was written","writes"], a:2, exp:"Passive voice in past simple."}, {q:"He suggested ___ a break.", o:["take","to take","taking","took"], a:2, exp:"After 'suggest', use verb-ing."}, {q:"This is the man ___ car was stolen.", o:["who","which","whose","whom"], a:2, exp:"'Whose' shows possession."} ] }
                ]
            },
            reading: {
                name: "Speed Reading",
                levels: [
                    { questions: [ {text:"Coffee before bed keeps people awake. However, for some, caffeine has no effect if consumed 6 hours prior. Metabolism is key.", q:"Main idea?", o:["Coffee always keeps you awake.","Metabolism affects caffeine's impact on sleep.","Never drink coffee.","Studies are wrong."], a:1, exp:"The text emphasizes metabolism as the key factor."}, {text:"Gutenberg's printing press revolutionized information sharing. Books were copied by hand before, making them rare. Mass production increased literacy in Europe.", q:"Main idea?", o:["Books were cheap.","Gutenberg invented internet.","Printing press changed history and literacy.","People couldn't read."], a:2, exp:"The passage centers on the printing press's historical impact."}, {text:"Honey never spoils. Archaeologists found 2000-year-old honey in Egyptian tombs that was still edible. Its low moisture prevents bacteria.", q:"Main idea?", o:["Egyptians loved honey.","Honey's properties prevent spoiling.","Bacteria need moisture.","Honey is sweet."], a:1, exp:"The focus is on why honey doesn't spoil."}, {text:"Owls are nocturnal. They have large eyes for seeing in the dark. Unlike humans, they can turn their heads 270 degrees.", q:"Main idea?", o:["Owls are birds.","Owls have unique adaptations for night life.","Owls have big eyes.","Humans can't turn heads."], a:1, exp:"The text describes adaptations like night vision and head turning."}, {text:"Water boils at 100 degrees Celsius at sea level. At higher altitudes, it boils at lower temps due to decreased atmospheric pressure.", q:"Main idea?", o:["Water always boils at 100C.","Altitude affects water's boiling point.","Sea level is best.","Pressure is unimportant."], a:1, exp:"The passage explains how altitude changes boiling point."} ] },
                    { questions: [ {text:"Plastics take centuries to decompose. This leads to polluted oceans. Switching to biodegradable materials is crucial.", q:"Main idea?", o:["Plastic is cheap.","Plastic pollution demands biodegradable alternatives.","Oceans are dirty.","Decomposition is slow."], a:1, exp:"The text argues for biodegradable materials due to plastic pollution."}, {text:"Sharks have a bad reputation, but most are harmless. They play a vital role in the ocean's ecosystem by eating sick fish.", q:"Main idea?", o:["Sharks are dangerous.","Sharks are important for ocean balance.","Sick fish are bad.","Sharks eat fish."], a:1, exp:"The passage highlights the shark's positive ecological role."}, {text:"Sleep is essential for memory consolidation. During sleep, the brain processes information learned during the day.", q:"Main idea?", o:["Sleep is a waste of time.","Sleep helps memory.","The brain stops at night.","Day is for learning."], a:1, exp:"The text links sleep directly to memory processing."}, {text:"The Great Wall of China wasn't built in one go. It was constructed over centuries by different dynasties for defense.", q:"Main idea?", o:["The Wall is long.","The Wall was built over time by various dynasties.","One emperor built it.","Defense is easy."], a:1, exp:"The text explains the long, collective history of the Wall."}, {text:"Bees communicate through a 'waggle dance'. This tells other bees the direction and distance of flowers.", q:"Main idea?", o:["Bees can dance.","Bees use dance to communicate flower locations.","Flowers are far.","Dancing is fun."], a:1, exp:"The passage explains the communicative purpose of the waggle dance."} ] }
                ]
            },
            listening: {
                name: "Listening Challenge",
                levels: [
                    { questions: [ {audio:"The library is closed on Sundays due to budget cuts.", q:"Why is the library closed?", o:["Budget cuts","Renovation","Holiday","Staff shortage"], a:0, exp:"The audio explicitly mentions 'budget cuts'."}, {audio:"Professor Smith will postpone the exam until next Friday.", q:"When is the exam?", o:["Today","Next Friday","Sunday","Next Month"], a:1, exp:"The speaker states 'postpone... until next Friday'."}, {audio:"Photosynthesis is the process by which plants convert sunlight into energy.", q:"What is the main topic?", o:["Plant energy","Animal cells","Sunlight","Chemistry"], a:0, exp:"The audio defines photosynthesis as plant energy conversion."}, {audio:"I need to return this book by Tuesday, or I will have to pay a fine.", q:"What must the speaker do?", o:["Pay a fine now","Return the book by Tuesday","Buy a book","Read the book"], a:1, exp:"The speaker needs to return the book to avoid a fine."}, {audio:"The meeting has been moved from room 101 to room 202.", q:"Where is the meeting now?", o:["Room 101","Room 202","Hall","Canceled"], a:1, exp:"The audio says 'moved... to room 202'."} ] },
                    { questions: [ {audio:"Despite the rain, the marathon will continue as scheduled.", q:"What happens to the marathon?", o:["It is canceled","It continues","It is delayed","It moves indoors"], a:1, exp:"The word 'continue' indicates it will proceed."}, {audio:"Please submit your assignments electronically rather than printing them.", q:"How should assignments be submitted?", o:["Printed","Electronically","Mailed","Hand-delivered"], a:1, exp:"The speaker asks for electronic submission 'rather than' printing."}, {audio:"The museum offers free admission on the first Sunday of every month.", q:"When is the museum free?", o:["Every Sunday","First Sunday of the month","Weekdays","Never"], a:1, exp:"The audio specifies 'first Sunday of every month'."}, {audio:"I accidentally deleted the file, so I have to retype the whole report.", q:"What happened?", o:["The report is finished","The file was deleted","The computer broke","The report was printed"], a:1, exp:"The speaker states they 'deleted the file'."}, {audio:"The flight to Tokyo has been delayed by two hours due to heavy snow.", q:"Why is the flight delayed?", o:["Heavy snow","Mechanical issues","Late passengers","Rain"], a:0, exp:"The audio mentions 'due to heavy snow'."} ] }
                ]
            }
        };

        // --- STATE VARIABLES ---
        let currentGameType = null;
        let currentLevel = 1;
        let unlockedLevels = { grammar: 1, reading: 1, listening: 1 };
        let qIndex = 0, score = 0, userAnswers = [];
        let playerHP = 100, botHP = 100, battleTimer, readingTimer;

        // --- NAVIGATION ---
        function backToMenu() {
            document.getElementById('gameMenu').classList.remove('hidden');
            document.getElementById('levelSelect').classList.add('hidden');
            document.getElementById('gameArea').classList.add('hidden');
            document.getElementById('reviewArea').classList.add('hidden');
        }

        function openLevelSelect(gameType) {
            initAudio();
            currentGameType = gameType;
            document.getElementById('gameMenu').classList.add('hidden');
            document.getElementById('levelSelect').classList.remove('hidden');
            document.getElementById('reviewArea').classList.add('hidden');
            document.getElementById('gameArea').classList.add('hidden');
            
            document.getElementById('levelSelectTitle').innerText = gameData[gameType].name + " - Select Level";
            
            let html = '';
            for(let i=0; i<gameData[gameType].levels.length; i++) {
                let isLocked = (i+1) > unlockedLevels[gameType];
                html += `
                <div class="col-md-4">
                    <div class="level-card ${isLocked ? 'locked' : ''}" onclick="${isLocked ? '' : `startLevel('${gameType}', ${i+1})`}">
                        <h4 class="fw-bold ${isLocked ? 'text-muted' : 'text-primary'}">Level ${i+1}</h4>
                        <p class="text-muted mb-0">5 Questions</p>
                        ${isLocked ? '<div class="mt-2"><i class="bi bi-lock-fill fs-4 text-muted"></i></div>' : '<div class="mt-2"><i class="bi bi-unlock-fill fs-4 text-success"></i></div>'}
                    </div>
                </div>`;
            }
            document.getElementById('levelList').innerHTML = html;
        }

        function startLevel(gameType, level) {
            currentLevel = level;
            qIndex = 0; score = 0; userAnswers = [];
            document.getElementById('levelSelect').classList.add('hidden');
            document.getElementById('reviewArea').classList.add('hidden');
            document.getElementById('gameArea').classList.remove('hidden');
            
            if(gameType === 'grammar') initGrammarBattle();
            else if(gameType === 'reading') initReadingGame();
            else if(gameType === 'listening') initListeningGame();
        }

        // --- GENERIC REVIEW SYSTEM ---
        function showReview() {
            clearInterval(battleTimer); clearInterval(readingTimer);
            document.getElementById('gameArea').classList.add('hidden');
            document.getElementById('reviewArea').classList.remove('hidden');
            
            let passed = score >= 4;
            document.getElementById('reviewTitle').innerText = passed ? "🎉 Level Passed!" : "❌ Level Failed";
            document.getElementById('reviewTitle').className = "fw-bold text-center mb-4 " + (passed ? "text-success" : "text-danger");
            document.getElementById('reviewScore').innerText = score;
            
            if(passed && currentLevel == unlockedLevels[currentGameType] && currentLevel < gameData[currentGameType].levels.length) {
                unlockedLevels[currentGameType]++;
                document.getElementById('nextLevelBtn').classList.remove('hidden');
            } else if(passed && currentLevel < gameData[currentGameType].levels.length) {
                document.getElementById('nextLevelBtn').classList.remove('hidden');
            } else {
                document.getElementById('nextLevelBtn').classList.add('hidden');
            }

            let html = '';
            userAnswers.forEach((ans, i) => {
                let qData = gameData[currentGameType].levels[currentLevel-1].questions[i];
                let isCorrect = ans.selected === qData.a;
                html += `
                <div class="review-box">
                    <p class="fw-bold mb-1">Q${i+1}. ${qData.q || qData.question}</p>
                    <p class="mb-1 text-success">Correct Answer: ${qData.o[qData.a]}</p>
                    ${!isCorrect ? `<p class="mb-1 text-danger">Your Answer: ${qData.o[ans.selected]}</p>` : ''}
                    <p class="mt-2 mb-0 text-muted"><i class="bi bi-info-circle me-1"></i> ${qData.exp}</p>
                </div>`;
            });
            document.getElementById('reviewList').innerHTML = html;
        }

        // --- GAME 1: GRAMMAR BATTLE ---
        function initGrammarBattle() {
            playerHP = 100; botHP = 100; 
            document.getElementById('gameContent').innerHTML = `
                <div class="battle-arena">
                    <div class="fighter" id="playerFighter"><div class="fighter-avatar">🧑‍🎓</div><div class="fighter-info"><div class="fw-bold">You</div><div class="hp-bar-bg"><div class="hp-bar-fill" id="playerHP" style="width: 100%;"></div></div></div></div>
                    <div class="vs-badge">VS</div>
                    <div class="fighter" id="botFighter"><div class="fighter-avatar">🤖</div><div class="fighter-info"><div class="fw-bold">TOEFL Bot</div><div class="hp-bar-bg"><div class="hp-bar-fill" id="botHP" style="width: 100%;"></div></div></div></div>
                </div>
                <div class="battle-log" id="battleLog">Level ${currentLevel} Battle Begins!</div>
                <div class="text-center mb-3"><span class="badge bg-danger p-2"><i class="bi bi-clock-fill me-1"></i> Time Left: <span id="grammarTimer">10</span>s</span></div>
                <h5 id="grammarQuestion" class="text-center fw-bold mb-4"></h5>
                <div id="grammarOptions" class="d-grid gap-2 col-md-8 mx-auto battle-options"></div>
            `;
            loadGrammarQuestion();
        }
        function loadGrammarQuestion() {
            clearInterval(battleTimer);
            if(qIndex >= 5) { showReview(); return; }
            let time = 10;
            document.getElementById('grammarTimer').innerText = time;
            battleTimer = setInterval(() => {
                time--;
                document.getElementById('grammarTimer').innerText = time;
                if(time <= 3 && time > 0) playSfx('tick');
                if(time <= 0) { clearInterval(battleTimer); resolveGrammar(-1); }
            }, 1000);

            let q = gameData.grammar.levels[currentLevel-1].questions[qIndex];
            document.getElementById('grammarQuestion').innerText = q.q;
            let html = '';
            q.o.forEach((opt, i) => { html += `<button class="btn btn-game p-3" onclick="resolveGrammar(${i})">${opt}</button>`; });
            document.getElementById('grammarOptions').innerHTML = html;
        }
        function resolveGrammar(selectedIndex) {
            clearInterval(battleTimer);
            const q = gameData.grammar.levels[currentLevel-1].questions[qIndex];
            userAnswers.push({ selected: selectedIndex });
            const buttons = document.querySelectorAll('#grammarOptions button');
            buttons.forEach(btn => btn.disabled = true);
            let isCorrect = selectedIndex === q.a;

            if(selectedIndex !== -1) { buttons[selectedIndex].classList.remove('btn-game'); buttons[selectedIndex].classList.add(isCorrect ? 'btn-locked-correct' : 'btn-locked-wrong'); }
            if(!isCorrect) { buttons[q.a].classList.remove('btn-game'); buttons[q.a].classList.add('btn-locked-correct'); }

            let log = document.getElementById('battleLog');
            if(isCorrect) { playSfx('correct'); botHP -= 20; score++; log.innerHTML = "✅ Correct! Player attacks!"; }
            else { playSfx('wrong'); playerHP -= 20; let reason = selectedIndex === -1 ? "⏱️ Time's up!" : "❌ Wrong!"; log.innerHTML = `${reason} Bot attacks!`; }

            document.getElementById('playerHP').style.width = Math.max(0, playerHP) + '%';
            document.getElementById('botHP').style.width = Math.max(0, botHP) + '%';
            
            qIndex++;
            setTimeout(() => { if(playerHP <= 0 || botHP <= 0 || qIndex >= 5) showReview(); else loadGrammarQuestion(); }, 2000);
        }

        // --- GAME 2: SPEED READING ---
        function initReadingGame() {
            document.getElementById('gameContent').innerHTML = `
                <h4 class="mb-4 text-center fw-bold text-success"><i class="bi bi-book-half me-2"></i>Speed Reading: Level ${currentLevel}</h4>
                <div id="readingPlay"><div class="timer-circle" id="readingTimer">10</div><div id="readingText" class="reading-text-box"></div></div>
                <div id="readingQuestion" class="hidden"><h5 class="mb-4 text-center" id="readingQuestionText"></h5><div id="readingOptions" class="d-grid gap-2 col-md-8 mx-auto"></div><div id="readingFeedback" class="text-center mt-3 fw-bold fs-5"></div></div>
            `;
            loadReadingQuestion();
        }
        function loadReadingQuestion() {
            if(qIndex >= 5) { showReview(); return; }
            let q = gameData.reading.levels[currentLevel-1].questions[qIndex];
            document.getElementById('readingText').innerText = q.text;
            document.getElementById('readingPlay').classList.remove('hidden');
            document.getElementById('readingQuestion').classList.add('hidden');
            let time = 10;
            document.getElementById('readingTimer').innerText = time;
            clearInterval(readingTimer);
            readingTimer = setInterval(() => {
                time--;
                document.getElementById('readingTimer').innerText = time;
                if(time <= 3 && time > 0) playSfx('tick');
                if(time <= 0) { clearInterval(readingTimer); showReadingOptions(); }
            }, 1000);
        }
        function showReadingOptions() {
            document.getElementById('readingPlay').classList.add('hidden');
            document.getElementById('readingQuestion').classList.remove('hidden');
            let q = gameData.reading.levels[currentLevel-1].questions[qIndex];
            document.getElementById('readingQuestionText').innerText = q.q;
            let html = '';
            q.o.forEach((opt, i) => { html += `<button class="btn btn-game p-3" onclick="checkReadingAnswer(${i})">${opt}</button>`; });
            document.getElementById('readingOptions').innerHTML = html;
            document.getElementById('readingFeedback').innerHTML = '';
        }
        function checkReadingAnswer(i) {
            const q = gameData.reading.levels[currentLevel-1].questions[qIndex];
            userAnswers.push({ selected: i });
            const buttons = document.querySelectorAll('#readingOptions button');
            buttons.forEach(btn => btn.disabled = true);
            let isCorrect = i === q.a; let fb = document.getElementById('readingFeedback');
            buttons[i].classList.remove('btn-game'); buttons[i].classList.add(isCorrect ? 'btn-locked-correct' : 'btn-locked-wrong');
            if(isCorrect) { playSfx('correct'); score++; fb.className = 'text-center mt-3 fw-bold fs-5 text-success'; fb.innerHTML = '✅ Correct!'; }
            else { playSfx('wrong'); buttons[q.a].classList.remove('btn-game'); buttons[q.a].classList.add('btn-locked-correct'); fb.className = 'text-center mt-3 fw-bold fs-5 text-danger'; fb.innerHTML = `❌ Wrong!`; }
            qIndex++;
            setTimeout(() => { if(qIndex >= 5) showReview(); else loadReadingQuestion(); }, 2000);
        }

        // --- GAME 3: LISTENING CHALLENGE ---
        function initListeningGame() {
            document.getElementById('gameContent').innerHTML = `
                <h4 class="mb-4 text-center fw-bold text-warning"><i class="bi bi-headphones me-2"></i>Listening Challenge: Level ${currentLevel}</h4>
                <div class="text-center">
                    <div id="listeningPlayArea"><p class="text-muted">Click play to listen to the audio.</p><button class="btn btn-warning btn-lg mb-4 fw-bold" onclick="playAudio()"><i class="bi bi-play-circle-fill"></i> Play Audio</button></div>
                    <div id="listeningQuestion" class="hidden mt-3"><h5 class="mb-4" id="listeningQuestionText"></h5><div id="listeningOptions" class="d-grid gap-2 col-md-8 mx-auto"></div><div id="listeningFeedback" class="text-center mt-3 fw-bold fs-5"></div></div>
                </div>
            `;
            loadListeningQuestion();
        }
        function loadListeningQuestion() {
            if(qIndex >= 5) { showReview(); return; }
            document.getElementById('listeningPlayArea').classList.remove('hidden');
            document.getElementById('listeningQuestion').classList.add('hidden');
        }
        function playAudio() {
            let q = gameData.listening.levels[currentLevel-1].questions[qIndex];
            let utterance = new SpeechSynthesisUtterance(q.audio);
            utterance.lang = 'en-US'; speechSynthesis.speak(utterance);
            utterance.onend = function() {
                document.getElementById('listeningPlayArea').classList.add('hidden');
                document.getElementById('listeningQuestion').classList.remove('hidden');
                document.getElementById('listeningQuestionText').innerText = q.q;
                let html = '';
                q.o.forEach((opt, i) => { html += `<button class="btn btn-game p-3" onclick="checkListeningAnswer(${i})">${opt}</button>`; });
                document.getElementById('listeningOptions').innerHTML = html;
                document.getElementById('listeningFeedback').innerHTML = '';
            };
        }
        function checkListeningAnswer(i) {
            const q = gameData.listening.levels[currentLevel-1].questions[qIndex];
            userAnswers.push({ selected: i });
            const buttons = document.querySelectorAll('#listeningOptions button');
            buttons.forEach(btn => btn.disabled = true);
            let isCorrect = i === q.a; let fb = document.getElementById('listeningFeedback');
            buttons[i].classList.remove('btn-game'); buttons[i].classList.add(isCorrect ? 'btn-locked-correct' : 'btn-locked-wrong');
            if(isCorrect) { playSfx('correct'); score++; fb.className = 'text-center mt-3 fw-bold fs-5 text-success'; fb.innerHTML = '✅ Correct!'; }
            else { playSfx('wrong'); buttons[q.a].classList.remove('btn-game'); buttons[q.a].classList.add('btn-locked-correct'); fb.className = 'text-center mt-3 fw-bold fs-5 text-danger'; fb.innerHTML = `❌ Wrong!`; }
            qIndex++;
            setTimeout(() => { if(qIndex >= 5) showReview(); else loadListeningQuestion(); }, 2000);
        }
    </script>

    <!-- AUDIO PLAYER FLOATING WIDGET -->
    <?php require 'includes/audio_player.php'; ?>
</body>
</html>