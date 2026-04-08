<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>ProQuiz | PHP Mastery Assessment</title>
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

        /* Modern glassmorphic container */
        .quiz-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(2px);
            border-radius: 2.5rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.35), 0 1px 2px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* header area with brand */
        .quiz-header {
            background: linear-gradient(135deg, #1e2b3c, #0f1a24);
            padding: 1.8rem 2.2rem;
            border-bottom: 4px solid #f5b042;
        }

        .quiz-header h2 {
            color: #ffffff;
            font-size: 1.9rem;
            font-weight: 600;
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .quiz-header h2:before {
            content: "⚡";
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

        .badge-info {
            background: #2c4c6e;
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #f5e7c8;
            margin-top: 10px;
        }

        /* main quiz area */
        .quiz-questions {
            padding: 2rem 2.2rem 1.5rem;
        }

        /* individual question card */
        .question-card {
            background: #ffffff;
            border-radius: 1.75rem;
            margin-bottom: 2rem;
            padding: 1.4rem 1.8rem 1.8rem 1.8rem;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .question-card:hover {
            box-shadow: 0 18px 30px -12px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .q-title {
            font-size: 1.45rem;
            font-weight: 600;
            color: #1a2c3e;
            margin-bottom: 1.2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px dashed #cbdbe6;
            display: inline-block;
            letter-spacing: -0.2px;
        }

        .options-list {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
            padding-left: 0.5rem;
        }

        /* custom radio styling */
        .radio-option {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #f9fafd;
            padding: 0.7rem 1.2rem;
            border-radius: 60px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
            cursor: pointer;
            font-weight: 500;
            color: #1f2f3e;
        }

        .radio-option:hover {
            background: #eef3ff;
            border-color: #98b1e0;
            transform: scale(0.99);
        }

        input[type="radio"] {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #94a3b8;
            border-radius: 50%;
            margin: 0;
            position: relative;
            cursor: pointer;
            transition: 0.1s linear;
            background-color: white;
        }

        input[type="radio"]:checked {
            border: 6px solid #2c6e9e;
            background-color: white;
        }

        input[type="radio"]:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(44, 110, 158, 0.3);
        }

        /* submit area */
        .submit-area {
            background: #f8fafc;
            padding: 1.6rem 2.2rem 2rem;
            text-align: center;
            border-top: 1px solid #dce5f0;
        }

        .submit-btn {
            background: linear-gradient(100deg, #1f3e53, #0f2c3f);
            border: none;
            padding: 1rem 2.2rem;
            font-size: 1.25rem;
            font-weight: 600;
            color: white;
            border-radius: 60px;
            cursor: pointer;
            transition: all 0.25s;
            box-shadow: 0 6px 14px rgba(0, 20, 30, 0.25);
            width: 260px;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .submit-btn:hover {
            background: linear-gradient(100deg, #2a4b66, #143a51);
            transform: scale(1.02);
            box-shadow: 0 12px 22px -8px rgba(0, 0, 0, 0.3);
        }

        .submit-btn:active {
            transform: scale(0.98);
        }

        /* validation / warning message */
        .warning-message {
            background: #fff3e0;
            border-left: 6px solid #f5b042;
            padding: 0.8rem 1.2rem;
            border-radius: 1rem;
            margin-top: 1rem;
            font-size: 0.85rem;
            color: #a55800;
            display: inline-block;
            font-weight: 500;
        }

        /* responsive touches */
        @media (max-width: 700px) {
            body {
                padding: 1rem;
            }
            .quiz-questions {
                padding: 1.2rem;
            }
            .question-card {
                padding: 1rem 1.2rem;
            }
            .q-title {
                font-size: 1.2rem;
            }
            .radio-option {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
            .quiz-header h2 {
                font-size: 1.4rem;
            }
            .submit-btn {
                width: 100%;
                max-width: 280px;
            }
        }

        /* small decorative elements */
        .question-number {
            background: #eef2fa;
            display: inline-block;
            width: 34px;
            height: 34px;
            text-align: center;
            line-height: 34px;
            border-radius: 30px;
            font-weight: 700;
            color: #1f4e6e;
            margin-right: 12px;
            font-size: 1rem;
        }

        footer {
            text-align: center;
            font-size: 0.75rem;
            color: #4a627a;
            margin-top: 1rem;
            opacity: 0.7;
        }
    </style>
</head>
<body>

<div class="quiz-wrapper">
    <div class="quiz-header">
        <h2>📘 PHP Mastery Quiz</h2>
        <div class="badge-info">✨ 5 essential questions • test your core knowledge ✨</div>
    </div>

    <form method="post" action="result.php" id="quizForm">
        <div class="quiz-questions">
            <?php
            // ---------- PROFESSIONAL QUIZ DATA (enhanced with helpful notes) ----------
            $questions = [
                1 => [
                    "question" => "What does PHP stand for?",
                    "options" => [
                        "Personal Home Page",
                        "Private Home Page",
                        "Preprocessor Hypertext",
                        "Programming Home Page"
                    ]
                ],
                2 => [
                    "question" => "Which symbol is used for variables in PHP?",
                    "options" => ["#", "$", "&", "%"]
                ],
                3 => [
                    "question" => "Which function is used to print in PHP?",
                    "options" => ["echo()", "print()", "write()", "Both A and B"]
                ],
                4 => [
                    "question" => "PHP files have extension?",
                    "options" => [".html", ".xml", ".php", ".js"]
                ],
                5 => [
                    "question" => "Which loop is NOT in PHP?",
                    "options" => ["for", "while", "foreach", "repeat"]
                ]
            ];

            // LOOP to display each question with enhanced UI, required attributes, and accessible design
            foreach ($questions as $qno => $qdata) {
                // sanitize output for safety (prevent XSS)
                $questionText = htmlspecialchars($qdata["question"], ENT_QUOTES, 'UTF-8');
                echo '<div class="question-card">';
                echo '<div class="q-title">';
                echo '<span class="question-number">' . $qno . '</span>';
                echo $questionText;
                echo '</div>';
                echo '<div class="options-list">';

                // iterate options
                foreach ($qdata["options"] as $option) {
                    $safeOption = htmlspecialchars($option, ENT_QUOTES, 'UTF-8');
                    // unique ID for each radio to improve UX and label click
                    $radioId = "q{$qno}_opt_" . md5($safeOption);
                    echo '<label class="radio-option" for="' . $radioId . '">';
                    echo '<input type="radio" name="answers[' . $qno . ']" value="' . $safeOption . '" id="' . $radioId . '" required>';
                    echo '<span>' . $safeOption . '</span>';
                    echo '</label>';
                }

                echo '</div>'; // .options-list
                echo '</div>'; // .question-card
            }
            ?>
        </div> <!-- quiz-questions -->

        <div class="submit-area">
            <button type="submit" class="submit-btn">
                🧠 SUBMIT QUIZ 🧠
            </button>
            <div class="warning-message" id="liveWarning" style="display: none;">
                ⚠️ Please answer all questions before submitting.
            </div>
            <p style="font-size: 0.7rem; margin-top: 12px; color: #5e6f8d;">✓ Your answers will be sent to result.php securely</p>
        </div>
    </form>
</div>
<footer>
    PHP knowledge challenge — designed with modern UI & responsiveness
</footer>

<!-- 
    Additional client-side validation to ensure all questions are answered.
    This improves user experience without bypassing PHP backend validation.
    It also visually highlights missing answers without aggressive alerts.
-->
<script>
    (function() {
        const form = document.getElementById('quizForm');
        const warningDiv = document.getElementById('liveWarning');
        const questionCards = document.querySelectorAll('.question-card');

        // helper to check if all radio groups inside form have at least one selected
        function isAllQuestionsAnswered() {
            // get all radio groups by question index (name pattern answers[number])
            const allRadios = document.querySelectorAll('input[type="radio"][name^="answers["]');
            const groups = new Map(); // key: question number, value: boolean selected

            allRadios.forEach(radio => {
                // extract question number from name="answers[1]" pattern
                const match = radio.name.match(/answers\[(\d+)\]/);
                if (match && match[1]) {
                    const qNum = match[1];
                    if (!groups.has(qNum)) {
                        groups.set(qNum, false);
                    }
                    if (radio.checked) {
                        groups.set(qNum, true);
                    }
                }
            });

            // also verify total expected questions count (5)
            const expectedCount = 5; // from our $questions array
            let allSelected = true;
            for (let i = 1; i <= expectedCount; i++) {
                const isAnswered = groups.get(i.toString()) === true;
                if (!isAnswered) {
                    allSelected = false;
                    break;
                }
            }
            return { allSelected, groups };
        }

        // highlight unanswered questions by gentle border effect
        function highlightUnanswered() {
            // reset all cards border style
            questionCards.forEach(card => {
                card.style.border = "1px solid rgba(0, 0, 0, 0.03)";
                card.style.boxShadow = "0 8px 18px rgba(0, 0, 0, 0.05)";
            });

            const { allSelected, groups } = isAllQuestionsAnswered();
            if (!allSelected) {
                // iterate through question cards (index +1)
                questionCards.forEach((card, idx) => {
                    const qNumber = idx + 1;
                    const isAnswered = groups.get(qNumber.toString()) === true;
                    if (!isAnswered) {
                        card.style.border = "2px solid #f5b042";
                        card.style.boxShadow = "0 6px 14px rgba(245, 176, 66, 0.2)";
                        card.style.backgroundColor = "#fffef7";
                        // smooth scroll only on first missing? not intrusive
                    } else {
                        card.style.border = "1px solid #e9edf2";
                        card.style.backgroundColor = "#ffffff";
                    }
                });
            } else {
                // remove all highlights
                questionCards.forEach(card => {
                    card.style.border = "1px solid rgba(0, 0, 0, 0.03)";
                    card.style.backgroundColor = "#ffffff";
                    card.style.boxShadow = "0 8px 18px rgba(0, 0, 0, 0.05)";
                });
            }
            return allSelected;
        }

        // realtime highlight on any radio click
        const allRadiosDynamic = document.querySelectorAll('input[type="radio"]');
        function refreshHighlights() {
            const allAnswered = highlightUnanswered();
            if (warningDiv) {
                if (!allAnswered) {
                    warningDiv.style.display = "flex";
                    warningDiv.style.alignItems = "center";
                    warningDiv.style.justifyContent = "center";
                } else {
                    warningDiv.style.display = "none";
                }
            }
        }

        // add event listeners to all radios for live feedback
        allRadiosDynamic.forEach(radio => {
            radio.addEventListener('change', refreshHighlights);
        });

        // also run on load to set initial state (no answers selected = warning shown)
        window.addEventListener('DOMContentLoaded', () => {
            refreshHighlights();
        });

        // additional submit interception: block submission if any question missing
        // but also provide friendly, non-aggressive user feedback before native required validation
        // because modern browsers also enforce 'required' but sometimes user experience is better with custom message.
        // We'll let the browser required validation work, but also prevent if required fails in edge.
        // The "required" attribute is already on each radio group, so the browser will block submit and show tooltip.
        // But we also add extra smooth scroll to first unanswered question.
        form.addEventListener('submit', function(event) {
            const allAnswered = isAllQuestionsAnswered().allSelected;
            if (!allAnswered) {
                event.preventDefault();
                // show warning clearly
                if (warningDiv) {
                    warningDiv.style.display = "flex";
                    warningDiv.style.backgroundColor = "#ffede3";
                    warningDiv.style.borderLeft = "6px solid #e67e22";
                    warningDiv.innerHTML = "⚠️ Oops! You haven't answered all questions. Please check highlighted cards and complete the quiz. ⚠️";
                }
                // scroll to first unanswered card smoothly
                const cards = document.querySelectorAll('.question-card');
                for (let i = 0; i < cards.length; i++) {
                    const qNum = i + 1;
                    const radioGroup = document.querySelector(`input[name="answers[${qNum}]"]:checked`);
                    if (!radioGroup) {
                        cards[i].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        break;
                    }
                }
                // also apply aggressive highlight
                highlightUnanswered();
                return false;
            }
            // if all answered, remove warning and allow submit
            if (warningDiv) warningDiv.style.display = "none";
            return true;
        });

        // additionally, listen to changes for real-time warning update on manual selection
        refreshHighlights();
    })();
</script>
</body>
</html>