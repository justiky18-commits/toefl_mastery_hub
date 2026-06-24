<?php
require 'config/database.php';
require 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

 $base_questions = [
    ['section' => 'Listening', 'question' => 'What is the main topic of the lecture?', 'a' => 'The history of Rome', 'b' => 'The process of photosynthesis', 'c' => 'The French Revolution', 'd' => 'Modern architecture', 'ans' => 'b'],
    ['section' => 'Listening', 'question' => 'Why does the professor mention the example of the frog?', 'a' => 'To explain adaptation', 'b' => 'To tell a joke', 'c' => 'To discuss colors', 'd' => 'To scare students', 'ans' => 'a'],
    ['section' => 'Listening', 'question' => 'What will the student probably do next?', 'a' => 'Go to the library', 'b' => 'Talk to the dean', 'c' => 'Write a paper', 'd' => 'Go home', 'ans' => 'a'],
    ['section' => 'Listening', 'question' => 'According to the conversation, when is the assignment due?', 'a' => 'Monday', 'b' => 'Tuesday', 'c' => 'Friday', 'd' => 'Next month', 'ans' => 'c'],
    ['section' => 'Listening', 'question' => 'What can be inferred about the woman?', 'a' => 'She is tired', 'b' => 'She is happy', 'c' => 'She is confused', 'd' => 'She is angry', 'ans' => 'a'],
    
    ['section' => 'Structure', 'question' => 'The children ___ playing in the garden right now.', 'a' => 'is', 'b' => 'are', 'c' => 'was', 'd' => 'be', 'ans' => 'b'],
    ['section' => 'Structure', 'question' => '___ he worked hard, he failed the exam.', 'a' => 'Although', 'b' => 'Because', 'c' => 'Since', 'd' => 'And', 'ans' => 'a'],
    ['section' => 'Structure', 'question' => 'Neither the teacher nor the students ___ in the classroom.', 'a' => 'is', 'b' => 'was', 'c' => 'are', 'd' => 'be', 'ans' => 'c'],
    ['section' => 'Structure', 'question' => 'The information you gave me ___ very useful.', 'a' => 'are', 'b' => 'were', 'c' => 'is', 'd' => 'be', 'ans' => 'c'],
    ['section' => 'Structure', 'question' => 'She bought three ___ at the supermarket.', 'a' => 'apple', 'b' => 'apples', 'c' => 'apple\'s', 'd' => 'apples\'', 'ans' => 'b'],
    
    ['section' => 'Reading', 'question' => 'What is the main idea of the passage?', 'a' => 'Coffee is bad', 'b' => 'The printing press changed history', 'c' => 'Gutenberg was poor', 'd' => 'Books are cheap', 'ans' => 'b'],
    ['section' => 'Reading', 'question' => 'Before the printing press, books were ___.', 'a' => 'cheap', 'b' => 'mass-produced', 'c' => 'copied by hand', 'd' => 'everywhere', 'ans' => 'c'],
    ['section' => 'Reading', 'question' => 'The word "revolutionized" is closest in meaning to ___.', 'a' => 'destroyed', 'b' => 'changed completely', 'c' => 'started', 'd' => 'printed', 'ans' => 'b'],
    ['section' => 'Reading', 'question' => 'According to the passage, what increased because of the printing press?', 'a' => 'Book prices', 'b' => 'Libraries', 'c' => 'Literacy rates', 'd' => 'Writing speed', 'ans' => 'c'],
    ['section' => 'Reading', 'question' => 'Where was the printing press invented?', 'a' => 'America', 'b' => 'Asia', 'c' => 'Europe', 'd' => 'Africa', 'ans' => 'c']
];

 $questions = [];
 $id_counter = 1;
for($i=0; $i<10; $i++) { 
    foreach($base_questions as $q) {
        $q['id'] = $id_counter++;
        $questions[] = $q;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total = count($questions);
    $sectionScores = ['Listening' => 0, 'Structure' => 0, 'Reading' => 0];
    $sectionTotals = ['Listening' => 50, 'Structure' => 50, 'Reading' => 50];

    foreach($questions as $q) {
        $answer = $_POST['q' . $q['id']] ?? '';
        if ($answer === $q['ans']) {
            $score++;
            $sectionScores[$q['section']]++;
        }
    }
    
    $finalScore = round(($score / $total) * 100);
    $predictedToefl = round($finalScore * 1.2);

    $stmt = $pdo->prepare("INSERT INTO scores (user_id, quiz_id, score) VALUES (?, 1, ?)");
    $stmt->execute([$_SESSION['user_id'], $finalScore]);
    
    echo "<script>
        alert('Test Submitted!\\n\\n--- RESULT ANALYSIS ---\\nTotal Correct: $score / $total\\nOverall Score: $finalScore / 100\\nPredicted TOEFL iBT: $predictedToefl / 120\\n\\nListening: {$sectionScores['Listening']}/50\\nStructure: {$sectionScores['Structure']}/50\\nReading: {$sectionScores['Reading']}/50');
        window.location='dashboard.php';
    </script>";
}

 $mode = isset($_GET['mode']) ? $_GET['mode'] : 'menu';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOEFL Full Test - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .menu-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: 0.3s; cursor: pointer; }
        .menu-card:hover { transform: translateY(-10px); }
        .test-header { background: #1e272e; color: white; padding: 15px 30px; position: sticky; top: 0; z-index: 1000; }
        .timer { font-size: 1.5rem; font-weight: bold; color: #00a8ff; }
        .sidebar-palette { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); position: sticky; top: 100px; max-height: 80vh; overflow-y: auto; }
        .question-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .nav-btn { width: 35px; height: 35px; margin: 3px; border: 1px solid #ddd; background: #f8f9fa; color: #333; border-radius: 8px; font-size: 0.8rem; cursor: pointer; }
        .nav-btn.answered { background: #2ecc71; color: white; border-color: #2ecc71; }
        .reading-text { background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #00a8ff; max-height: 300px; overflow-y: auto; margin-bottom: 20px; }
    </style>
</head>
<body>

<?php if ($mode == 'menu'): ?>
    <div class="container py-5">
        <div class="mb-4">
            <a href="dashboard.php" class="text-decoration-none fw-bold text-primary" style="font-size: 1.1rem;">
                <i class="bi bi-arrow-left-circle-fill me-2"></i>Back to Dashboard
            </a>
        </div>
        <h2 class="fw-bold text-center mb-3"><i class="bi bi-clipboard-check-fill text-primary me-2"></i>Choose Your Practice Mode</h2>
        <p class="text-center text-muted mb-5">You are about to take a 150-Question TOEFL Simulation Test.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <a href="practice.php?mode=timed" class="text-decoration-none text-dark">
                    <div class="card menu-card p-5 text-center h-100">
                        <div class="display-4 mb-3 text-primary"><i class="bi bi-stopwatch-fill"></i></div>
                        <h3 class="fw-bold text-primary">Timed Mode</h3>
                        <p class="text-muted">Simulate the real TOEFL test environment. You will have <b>120 minutes</b> to complete 150 questions.</p>
                        <button class="btn btn-primary mt-3 fw-bold">Start Timed Test</button>
                    </div>
                </a>
            </div>
            <div class="col-md-5">
                <a href="practice.php?mode=untimed" class="text-decoration-none text-dark">
                    <div class="card menu-card p-5 text-center h-100">
                        <div class="display-4 mb-3 text-success"><i class="bi bi-infinity"></i></div>
                        <h3 class="fw-bold text-success">Untimed Mode</h3>
                        <p class="text-muted">Practice at your own pace. No time limit. Focus on understanding the questions deeply.</p>
                        <button class="btn btn-success mt-3 fw-bold">Start Untimed Test</button>
                    </div>
                </a>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="test-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-4">
            <a href="practice.php" class="btn btn-sm btn-outline-light" onclick="return confirm('Are you sure you want to exit the test? Your progress will be lost.')">
                <i class="bi bi-box-arrow-left"></i> Exit
            </a>
            <h4 class="mb-0"><i class="bi bi-clipboard-check-fill me-2"></i>TOEFL Simulation (150 Questions)</h4>
        </div>
        <div class="d-flex align-items-center gap-4">
            <span id="currentSection" class="badge bg-primary fs-6">Listening Section</span>
            <?php if ($mode == 'timed'): ?>
                <div class="timer"><i class="bi bi-clock-fill me-1"></i><span id="timer">120:00</span></div>
            <?php else: ?>
                <div class="timer text-success"><i class="bi bi-infinity me-1"></i>Untimed</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-9">
                <form method="POST" id="testForm">
                    
                    <div id="section-listening">
                        <div class="question-card">
                            <h4 class="text-primary border-bottom pb-2 mb-3"><i class="bi bi-headphones me-2"></i>Part A: Listening Comprehension (1-50)</h4>
                            <p class="text-muted">Listen to the following lecture/conversation. (Video audio simulation)</p>
                            <div class="ratio ratio-16x9 mb-4">
                                <iframe src="https://www.youtube.com/embed/Vj8dioSqEgk" title="YouTube video player" allowfullscreen></iframe>
                            </div>
                        </div>
                        <?php foreach($questions as $q): if($q['section'] == 'Listening'): ?>
                        <div class="question-card" id="qcard-<?= $q['id'] ?>">
                            <p class="fw-bold fs-5"><?= $q['id'] ?>. <?= htmlspecialchars($q['question']) ?></p>
                            <div class="row ms-2">
                                <?php foreach(['a', 'b', 'c', 'd'] as $opt): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="q<?= $q['id'] ?>" value="<?= $opt ?>" id="q<?= $q['id'] ?><?= $opt ?>" onchange="updatePalette(<?= $q['id'] ?>)">
                                        <label class="form-check-label" for="q<?= $q['id'] ?><?= $opt ?>"><?= strtoupper($opt) ?>. <?= htmlspecialchars($q[$opt]) ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>

                    <div id="section-structure" style="display:none;">
                        <div class="question-card">
                            <h4 class="text-primary border-bottom pb-2 mb-3"><i class="bi bi-spellcheck me-2"></i>Part B: Structure and Written Expression (51-100)</h4>
                        </div>
                        <?php foreach($questions as $q): if($q['section'] == 'Structure'): ?>
                        <div class="question-card" id="qcard-<?= $q['id'] ?>">
                            <p class="fw-bold fs-5"><?= $q['id'] ?>. <?= htmlspecialchars($q['question']) ?></p>
                            <div class="row ms-2">
                                <?php foreach(['a', 'b', 'c', 'd'] as $opt): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="q<?= $q['id'] ?>" value="<?= $opt ?>" id="q<?= $q['id'] ?><?= $opt ?>" onchange="updatePalette(<?= $q['id'] ?>)">
                                        <label class="form-check-label" for="q<?= $q['id'] ?><?= $opt ?>"><?= strtoupper($opt) ?>. <?= htmlspecialchars($q[$opt]) ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>

                    <div id="section-reading" style="display:none;">
                        <div class="question-card">
                            <h4 class="text-primary border-bottom pb-2 mb-3"><i class="bi bi-book-half me-2"></i>Part C: Reading Comprehension (101-150)</h4>
                            <div class="reading-text">
                                <p>The invention of the printing press by Johannes Gutenberg in the 15th century revolutionized the way information was shared. Before this, books were copied by hand, making them rare and expensive. The printing press allowed for mass production, leading to increased literacy rates across Europe. As books became more accessible, the spread of ideas accelerated, fundamentally changing society and education.</p>
                            </div>
                        </div>
                        <?php foreach($questions as $q): if($q['section'] == 'Reading'): ?>
                        <div class="question-card" id="qcard-<?= $q['id'] ?>">
                            <p class="fw-bold fs-5"><?= $q['id'] ?>. <?= htmlspecialchars($q['question']) ?></p>
                            <div class="row ms-2">
                                <?php foreach(['a', 'b', 'c', 'd'] as $opt): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="q<?= $q['id'] ?>" value="<?= $opt ?>" id="q<?= $q['id'] ?><?= $opt ?>" onchange="updatePalette(<?= $q['id'] ?>)">
                                        <label class="form-check-label" for="q<?= $q['id'] ?><?= $opt ?>"><?= strtoupper($opt) ?>. <?= htmlspecialchars($q[$opt]) ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between mt-4 mb-5">
                        <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeSection(-1)" style="display:none;"><i class="bi bi-arrow-left me-1"></i> Previous Section</button>
                        <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeSection(1)">Next Section <i class="bi bi-arrow-right ms-1"></i></button>
                        <button type="submit" class="btn btn-success" id="submitBtn" style="display:none;"><i class="bi bi-check-circle-fill me-1"></i> Submit Test</button>
                    </div>
                </form>
            </div>

            <div class="col-md-3">
                <div class="sidebar-palette">
                    <h6 class="text-center mb-3"><i class="bi bi-grid-3x3-gap-fill me-1"></i>Question Palette</h6>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Listening (1-50)</small>
                        <div class="d-flex flex-wrap">
                            <?php foreach($questions as $q): if($q['section'] == 'Listening'): ?>
                                <div class="nav-btn" id="nav-<?= $q['id'] ?>" onclick="scrollToQuestion(<?= $q['id'] ?>)"><?= $q['id'] ?></div>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Structure (51-100)</small>
                        <div class="d-flex flex-wrap">
                            <?php foreach($questions as $q): if($q['section'] == 'Structure'): ?>
                                <div class="nav-btn" id="nav-<?= $q['id'] ?>" onclick="scrollToQuestion(<?= $q['id'] ?>)"><?= $q['id'] ?></div>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Reading (101-150)</small>
                        <div class="d-flex flex-wrap">
                            <?php foreach($questions as $q): if($q['section'] == 'Reading'): ?>
                                <div class="nav-btn" id="nav-<?= $q['id'] ?>" onclick="scrollToQuestion(<?= $q['id'] ?>)"><?= $q['id'] ?></div>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        <?php if ($mode == 'timed'): ?>
        let timeLeft = 7200;
        const timerEl = document.getElementById('timer');
        const interval = setInterval(() => {
            timeLeft--;
            let m = Math.floor(timeLeft / 60).toString().padStart(2, '0');
            let s = (timeLeft % 60).toString().padStart(2, '0');
            timerEl.textContent = `${m}:${s}`;
            if(timeLeft <= 0) {
                clearInterval(interval);
                alert("Time's up! Auto-submitting your test.");
                document.getElementById('testForm').submit();
            }
        }, 1000);
        <?php endif; ?>

        let currentSection = 1; 
        function changeSection(dir) {
            let newSection = currentSection + dir;
            if(newSection > 0 && newSection <= 3) {
                let sections = ['listening', 'structure', 'reading'];
                document.getElementById(`section-${sections[currentSection-1]}`).style.display = 'none';
                document.getElementById(`section-${sections[newSection-1]}`).style.display = 'block';
                currentSection = newSection;
                document.getElementById('currentSection').innerText = `${sections[currentSection-1].charAt(0).toUpperCase() + sections[currentSection-1].slice(1)} Section`;
                document.getElementById('prevBtn').style.display = currentSection > 1 ? 'inline-block' : 'none';
                document.getElementById('nextBtn').style.display = currentSection < 3 ? 'inline-block' : 'none';
                document.getElementById('submitBtn').style.display = currentSection === 3 ? 'inline-block' : 'none';
                window.scrollTo(0, 0);
            }
        }
        function scrollToQuestion(id) { document.getElementById(`qcard-${id}`).scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        function updatePalette(id) { document.getElementById(`nav-${id}`).classList.add('answered'); }
    </script>
<?php endif; ?>

<!-- AUDIO PLAYER FLOATING WIDGET -->
<?php require 'includes/audio_player.php'; ?>
</body>
</html>