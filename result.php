<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProQuiz | Your Results & Mastery Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #f0f4fc 0%, #d9e2ef 100%);
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            padding: 2rem 1.5rem;
            min-height: 100vh;
        }

        /* main container glassmorphic */
        .result-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(2px);
            border-radius: 2.5rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* header area */
        .result-header {
            background: linear-gradient(135deg, #1e2b3c, #0f1a24);
            padding: 1.8rem 2.2rem;
            border-bottom: 4px solid #f5b042;
        }

        .result-header h2 {
            color: white;
            font-size: 1.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .result-header h2:before {
            content: "📊";
            font-size: 2rem;
            background: #f5b042;
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 60px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .score-badge {
            background: #2c4c6e;
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #f5e7c8;
            margin-top: 10px;
        }

        /* main score card */
        .score-card {
            background: linear-gradient(115deg, #ffffff 0%, #fef9ef 100%);
            margin: 2rem 2rem 1.5rem 2rem;
            padding: 1.8rem;
            border-radius: 2rem;
            text-align: center;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(245, 176, 66, 0.3);
        }

        .score-number {
            font-size: 4.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1f4e6e, #2c6e9e);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1;
        }

        .score-outof {
            font-size: 1.8rem;
            font-weight: 500;
            color: #5e6f8d;
        }

        .feedback-message {
            margin-top: 1rem;
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        .feedback-emoji {
            font-size: 2rem;
            vertical-align: middle;
        }

        /* detailed answers table */
        .details-section {
            padding: 0.5rem 2rem 2rem 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a2c3e;
            margin-bottom: 1.2rem;
            border-left: 6px solid #f5b042;
            padding-left: 1rem;
        }

        .answers-table {
            background: #ffffff;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            border: 1px solid #e9edf2;
        }

        .table-row {
            display: flex;
            flex-wrap: wrap;
            border-bottom: 1px solid #edf2f7;
            transition: background 0.15s;
        }

        .table-row.header {
            background: #f1f5f9;
            font-weight: 700;
            color: #1f3e53;
            border-bottom: 2px solid #dce5f0;
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .col {
            flex: 1;
            padding: 1rem 1.2rem;
            word-break: break-word;
        }

        .col-question {
            flex: 2.5;
            font-weight: 500;
        }

        .col-status {
            flex: 0.8;
            text-align: center;
        }

        .correct-badge {
            background: #d1fae5;
            color: #065f46;
            padding: 0.3rem 0.8rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .wrong-badge {
            background: #fee2e2;
            color: #991b1b;
            padding: 0.3rem 0.8rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .missing-badge {
            background: #fff3e0;
            color: #b45309;
            padding: 0.3rem 0.8rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .user-answer {
            font-family: monospace;
            background: #f8fafc;
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
        }

        .correct-answer-highlight {
            color: #065f46;
            font-weight: 500;
        }

        /* action buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 1.2rem;
            margin: 1.5rem 2rem 2rem 2rem;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 0.9rem 2rem;
            border-radius: 60px;
            font-weight: 600;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(100deg, #1f3e53, #0f2c3f);
            color: white;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-primary:hover {
            background: linear-gradient(100deg, #2a4b66, #143a51);
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: white;
            color: #1f3e53;
            border: 2px solid #cbdbe6;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            border-color: #98b1e0;
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            font-size: 0.75rem;
            color: #4a627a;
            padding: 1.5rem;
            opacity: 0.7;
        }

        @media (max-width: 760px) {
            body {
                padding: 1rem;
            }
            .col {
                padding: 0.8rem;
                font-size: 0.85rem;
            }
            .col-question {
                flex: 2;
            }
            .score-number {
                font-size: 3rem;
            }
            .feedback-message {
                font-size: 1.2rem;
            }
            .result-header h2 {
                font-size: 1.4rem;
            }
            .btn {
                padding: 0.7rem 1.3rem;
            }
        }
    </style>
</head>
<body>

<div class="result-wrapper">
    <div class="result-header">
        <h2>🏆 Assessment Report</h2>
        <div class="score-badge">✨ PHP knowledge evaluation • detailed analysis ✨</div>
    </div>

    <?php
    // ---------- CORRECT ANSWERS DATABASE (same as quiz) ----------
    $correctAnswers = [
        1 => "Personal Home Page",
        2 => "$",
        3 => "Both A and B",
        4 => ".php",
        5 => "repeat"
    ];

    // Questions text array for better display (matching the quiz)
    $questionsText = [
        1 => "What does PHP stand for?",
        2 => "Which symbol is used for variables in PHP?",
        3 => "Which function is used to print in PHP?",
        4 => "PHP files have extension?",
        5 => "Which loop is NOT in PHP?"
    ];

    $score = 0;
    $total = count($correctAnswers);
    $userResponses = [];

    // Collect and sanitize user answers
    if (isset($_POST['answers']) && is_array($_POST['answers'])) {
        foreach ($_POST['answers'] as $qno => $answer) {
            $qno = (int)$qno;
            $userResponses[$qno] = trim(htmlspecialchars(strip_tags($answer), ENT_QUOTES, 'UTF-8'));
        }
    }

    // Calculate score and prepare detailed results
    $detailedResults = [];
    for ($i = 1; $i <= $total; $i++) {
        $isCorrect = false;
        $userAnswer = isset($userResponses[$i]) ? $userResponses[$i] : null;
        $correctAns = $correctAnswers[$i];
        
        if ($userAnswer !== null && $userAnswer === $correctAns) {
            $isCorrect = true;
            $score++;
        }
        
        $detailedResults[$i] = [
            'question' => $questionsText[$i],
            'user_answer' => $userAnswer,
            'correct_answer' => $correctAns,
            'is_correct' => $isCorrect,
            'has_answer' => ($userAnswer !== null && $userAnswer !== '')
        ];
    }

    // Calculate percentage
    $percentage = ($total > 0) ? round(($score / $total) * 100) : 0;
    ?>

    <!-- SCORE CARD with dynamic feedback -->
    <div class="score-card">
        <div>
            <span class="score-number"><?php echo $score; ?></span>
            <span class="score-outof"> / <?php echo $total; ?></span>
        </div>
        <div style="font-size: 1rem; color: #3b5c7a; margin-top: 8px;">✅ Accuracy: <?php echo $percentage; ?>%</div>
        
        <?php
        // Dynamic feedback messages with professional styling
        if ($score == $total) {
            echo '<div class="feedback-message"><span class="feedback-emoji">🎉🌟</span> Perfect Mastery! <span class="feedback-emoji">🏅</span></div>';
            echo '<p style="color: #2b6e3c; margin-top: 0.5rem;">Outstanding! You have an excellent command of PHP fundamentals.</p>';
        } elseif ($score >= 3) {
            echo '<div class="feedback-message"><span class="feedback-emoji">👍📚</span> Good Job! <span class="feedback-emoji">🎯</span></div>';
            echo '<p style="color: #b45f06; margin-top: 0.5rem;">Solid understanding! Review the missed questions to become an expert.</p>';
        } else {
            echo '<div class="feedback-message"><span class="feedback-emoji">💪📖</span> Keep Practicing! <span class="feedback-emoji">🚀</span></div>';
            echo '<p style="color: #b91c1c; margin-top: 0.5rem;">Don\'t worry — every expert was once a beginner. Review the correct answers and try again!</p>';
        }
        ?>
    </div>

    <!-- DETAILED ANSWER BREAKDOWN -->
    <div class="details-section">
        <div class="section-title">📋 Question Breakdown & Analysis</div>
        <div class="answers-table">
            <div class="table-row header">
                <div class="col col-question">📌 Question</div>
                <div class="col">🧑‍🎓 Your Answer</div>
                <div class="col">✅ Correct Answer</div>
                <div class="col col-status">📊 Status</div>
            </div>
            
            <?php foreach ($detailedResults as $qno => $detail): ?>
            <div class="table-row" style="background: <?php echo ($detail['is_correct'] ? '#fefef9' : '#fffaf5'); ?>;">
                <div class="col col-question">
                    <strong style="color:#1f4e6e;">Q<?php echo $qno; ?>.</strong> 
                    <?php echo htmlspecialchars($detail['question'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="col">
                    <?php if ($detail['has_answer']): ?>
                        <span class="user-answer"><?php echo htmlspecialchars($detail['user_answer'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php else: ?>
                        <span style="color: #b45309; font-style: italic;">⚠️ Not answered</span>
                    <?php endif; ?>
                </div>
                <div class="col correct-answer-highlight">
                    <?php echo htmlspecialchars($detail['correct_answer'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="col col-status">
                    <?php if ($detail['is_correct']): ?>
                        <span class="correct-badge">✓ CORRECT</span>
                    <?php elseif (!$detail['has_answer']): ?>
                        <span class="missing-badge">✗ MISSING</span>
                    <?php else: ?>
                        <span class="wrong-badge">✗ INCORRECT</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- HELPFUL INSIGHTS / TIPS SECTION based on performance -->
    <div class="details-section" style="padding-top: 0;">
        <div class="section-title">💡 Smart Insights</div>
        <div style="background: #eef3ff; border-radius: 1.2rem; padding: 1.2rem 1.8rem; margin-top: 0.2rem; border-left: 6px solid #2c6e9e;">
            <?php
            // Provide targeted learning suggestions based on wrong answers
            $wrongTopics = [];
            foreach ($detailedResults as $qno => $detail) {
                if (!$detail['is_correct']) {
                    if ($qno == 1) $wrongTopics[] = "PHP acronym & history";
                    if ($qno == 2) $wrongTopics[] = "PHP variable syntax (\$ symbol)";
                    if ($qno == 3) $wrongTopics[] = "output functions (echo vs print)";
                    if ($qno == 4) $wrongTopics[] = "PHP file extensions (.php)";
                    if ($qno == 5) $wrongTopics[] = "PHP loop structures (repeat is not valid)";
                }
            }
            
            if ($score == $total) {
                echo "<p style='font-weight: 500; color: #065f46;'>🌟 Flawless execution! You're ready for advanced PHP concepts like OOP, MVC, and database integration. Keep building amazing projects!</p>";
            } elseif (count($wrongTopics) > 0) {
                echo "<p style='font-weight: 600; margin-bottom: 8px;'>📚 Review these core areas to level up:</p><ul style='margin-left: 1.2rem; line-height: 1.6;'>";
                foreach (array_unique($wrongTopics) as $topic) {
                    echo "<li>🔹 " . htmlspecialchars($topic) . "</li>";
                }
                echo "</ul><p style='margin-top: 10px;'>🔄 Reattempt the quiz and solidify your PHP fundamentals!</p>";
            } else {
                echo "<p>✨ Great attempt! Understanding these basics builds a strong PHP foundation. Keep coding and exploring!</p>";
            }
            ?>
        </div>
    </div>

    <!-- ACTION BUTTONS: Try Again and Back to Quiz -->
    <div class="action-buttons">
        <a href="quiz.php" class="btn btn-primary">🔄 Try Again</a>
        <a href="quiz.php" class="btn btn-secondary">📝 Back to Quiz</a>
    </div>
    <footer>
        ProQuiz — detailed assessment • learn from mistakes • master PHP
    </footer>
</div>

<!-- optional small script to add smooth behavior for retry -->
<script>
    // Additional client-side: just to add micro-interaction
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // tiny ripple effect simulation (just for elegance)
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                if(this) this.style.transform = '';
            }, 120);
        });
    });
</script>
</body>
</html>