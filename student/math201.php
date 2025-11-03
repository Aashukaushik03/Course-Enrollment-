<?php include('../includes/auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Calculus I</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body {
  background: #f4f6f9;
  font-family: 'Poppins', sans-serif;
  margin: 0;
  padding: 0;
}
.course-container {
  width: 80%;
  margin: 40px auto;
  background: #fff;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.course-title {
  text-align: center;
  font-size: 2.2rem;
  color: #333;
}
.section {
  margin-top: 30px;
  border-left: 5px solid #28a745;
  padding-left: 15px;
}
.section h2 {
  color: #28a745;
}
.example-box {
  background: #e8f9ee;
  padding: 15px;
  border-radius: 8px;
  margin: 15px 0;
  border: 1px solid #c1e6cf;
}
.highlight {
  background: #fffbe7;
  padding: 10px;
  border-left: 5px solid #ffc107;
  margin: 20px 0;
}
.quiz-section {
  margin-top: 40px;
  padding: 25px;
  border-radius: 12px;
  background: #f8f9fa;
  border: 1px solid #ddd;
}
.quiz-section h2 {
  color: #333;
  margin-bottom: 20px;
}
.question {
  margin: 15px 0 10px;
  font-weight: 600;
}
.option {
  background: #fff;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 10px;
  margin: 6px 0;
  cursor: pointer;
  transition: all 0.3s ease;
}
.option:hover {
  background: #e9f3ff;
}
.option.correct {
  border-color: #28a745;
  background: #d4edda;
}
.option.wrong {
  border-color: #dc3545;
  background: #f8d7da;
}
#quiz-result {
  margin-top: 20px;
  font-weight: bold;
  text-align: center;
  color: #28a745;
}
.learning-link {
  display: inline-block;
  margin-top: 25px;
  text-align: center;
  background: #28a745;
  color: white;
  padding: 12px 25px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}
.learning-link:hover {
  background: #1e7e34;
}
#submit-btn {
  display: block;
  margin: 25px auto;
  background: #28a745;
  color: white;
  border: none;
  padding: 12px 25px;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}
#submit-btn:hover {
  background: #28a745;
}
.nav-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 30px;
}
.nav-buttons a {
  background: #28a745;
  color: white;
  text-decoration: none;
  padding: 10px 20px;
  border-radius: 5px;
  transition: 0.3s;
}
.nav-buttons a:hover {
  background: #218838;
}
</style>
</head>
<body>
<div class="course-container">
  <h1 class="course-title">Calculus I</h1>
  <p style="text-align:center;">Understand the foundations of calculus including limits, derivatives, and integrals — the building blocks of modern mathematics and physics.</p>

  <div class="section">
    <h2>1️⃣ Introduction to Calculus</h2>
    <p>Calculus is the branch of mathematics that studies how things change. It has two major parts: <strong>Differential Calculus</strong> (rates of change) and <strong>Integral Calculus</strong> (accumulation of quantities).</p>
    <div class="highlight">💡 <strong>In essence:</strong> Derivatives measure change; integrals measure total accumulation.</div>
  </div>

  <div class="section">
    <h2>2️⃣ Limits</h2>
    <p>Limits describe the behavior of a function as its input approaches a certain value.</p>
    <div class="example-box">
      <strong>Example:</strong>  
      <p>Find <code>lim(x→0) sin(x)/x</code></p>
      <p>✅ Result: <strong>1</strong></p>
    </div>
    <div class="highlight">
      🧠 <strong>Concept:</strong> Limits are the foundation of derivatives — they allow us to find instantaneous rates of change.
    </div>
  </div>

  <div class="section">
    <h2>3️⃣ Derivatives</h2>
    <p>A derivative represents the <strong>rate of change</strong> or the <strong>slope of a function</strong> at a given point.</p>
    <ul>
      <li>Derivative of x² = 2x</li>
      <li>Derivative of sin(x) = cos(x)</li>
      <li>Derivative of eˣ = eˣ</li>
    </ul>
    <div class="example-box">
      <strong>Example:</strong>  
      <p>Find derivative of <code>f(x) = 3x² + 2x + 1</code></p>
      <p>✅ Result: <strong>f'(x) = 6x + 2</strong></p>
    </div>
  </div>

  <div class="section">
    <h2>4️⃣ Integrals</h2>
    <p>Integration is the reverse process of differentiation. It represents the total accumulation or area under a curve.</p>
    <ul>
      <li>∫ x dx = x²/2 + C</li>
      <li>∫ 1/x dx = ln|x| + C</li>
      <li>∫ eˣ dx = eˣ + C</li>
    </ul>
    <div class="example-box">
      <strong>Example:</strong>  
      <p>Find ∫ (2x) dx</p>
      <p>✅ Result: <strong>x² + C</strong></p>
    </div>
  </div>

  <!-- ✅ QUIZ SECTION -->
  <div class="quiz-section">
    <h2>🧩 Quick Self-Check Quiz</h2>

    <div class="question">1. What does a derivative represent?</div>
    <div class="option" data-correct="true">Rate of change</div>
    <div class="option">Total accumulation</div>
    <div class="option">Area under a curve</div>
    <div class="option">A constant</div>

    <div class="question">2. What is ∫x dx?</div>
    <div class="option" data-correct="true">x²/2 + C</div>
    <div class="option">2x</div>
    <div class="option">ln(x)</div>
    <div class="option">x³</div>

    <div class="question">3. What is the derivative of sin(x)?</div>
    <div class="option" data-correct="true">cos(x)</div>
    <div class="option">tan(x)</div>
    <div class="option">-sin(x)</div>
    <div class="option">sec(x)</div>

    <div class="question">4. What is the value of lim(x→0) sin(x)/x?</div>
    <div class="option" data-correct="true">1</div>
    <div class="option">0</div>
    <div class="option">Infinity</div>
    <div class="option">Does not exist</div>

    <button id="submit-btn">Submit Quiz</button>
    <div id="quiz-result"></div>
  </div>

  <!-- 🌐 Learning Links (AFTER QUIZ) -->
  <div style="text-align:center;">
    <a class="learning-link" href="https://www.khanacademy.org/math/calculus-1" target="_blank">
      📘 Continue Learning on Khan Academy
    </a><br><br>
    <a class="learning-link" href="https://www.coursera.org/learn/calculus1" target="_blank">
      🎓 Learn More on Coursera
    </a>
  </div>

  <div class="nav-buttons">
    <a href="eng202.php">⬅ Previous (Data Structures & Algorithms)</a>
    <a href="phy101.php">Next ➡ General Physics</a>
  </div>
</div>

<script>
const options = document.querySelectorAll('.option');
const submitBtn = document.getElementById('submit-btn');
const result = document.getElementById('quiz-result');
let score = 0;
let answeredQuestions = new Set();

options.forEach(option => {
  option.addEventListener('click', () => {
    const question = option.previousElementSibling ? option.previousElementSibling.textContent : "";
    const parent = option.parentElement;
    const correctOption = parent.querySelector('[data-correct="true"]');
    const questionText = parent.querySelector('.question')?.textContent;

    if (answeredQuestions.has(questionText)) return;
    answeredQuestions.add(questionText);

    if (option.dataset.correct === "true") {
      option.classList.add('correct');
      score++;
    } else {
      option.classList.add('wrong');
      correctOption.classList.add('correct');
    }
  });
});

submitBtn.addEventListener('click', () => {
  result.innerText = `✅ You scored ${score}/4!`;
});
</script>
</body>
</html>
