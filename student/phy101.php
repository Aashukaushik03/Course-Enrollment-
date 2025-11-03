<?php include('../includes/auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>General Physics</title>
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
  background: #eaf3ff;
  padding: 15px;
  border-radius: 8px;
  margin: 15px 0;
  border: 1px solid #c7dbf9;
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
  background: #28a745;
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
  background: #28a745;
}
</style>
</head>
<body>
<div class="course-container">
  <h1 class="course-title">General Physics</h1>
  <p style="text-align:center;">Explore the principles of motion, energy, electricity, and thermodynamics — the science behind how the universe works.</p>

  <div class="section">
    <h2>1️⃣ Motion and Kinematics</h2>
    <p>Kinematics studies how objects move — focusing on displacement, velocity, acceleration, and time.</p>
    <div class="example-box">
      <strong>Example:</strong> If a car moves 80 m in 4 seconds, its velocity = 80 ÷ 4 = <strong>20 m/s</strong>.
    </div>
  </div>

  <div class="section">
    <h2>2️⃣ Newton’s Laws of Motion</h2>
    <ul>
      <li><strong>1st Law (Inertia):</strong> Objects remain at rest or move uniformly unless acted upon by a force.</li>
      <li><strong>2nd Law:</strong> F = ma (Force = mass × acceleration)</li>
      <li><strong>3rd Law:</strong> Every action has an equal and opposite reaction.</li>
    </ul>
  </div>

  <div class="section">
    <h2>3️⃣ Work, Energy, and Power</h2>
    <p>Work is done when a force causes motion. Energy measures the ability to perform work.</p>
    <ul>
      <li>Work: W = F × d</li>
      <li>Kinetic Energy: KE = ½mv²</li>
      <li>Power: P = W / t</li>
    </ul>
  </div>

  <div class="section">
    <h2>4️⃣ Electricity and Magnetism</h2>
    <p>Electricity studies electric charge movement; magnetism arises from these moving charges.</p>
    <ul>
      <li>Ohm’s Law: V = I × R</li>
      <li>Power: P = V × I</li>
    </ul>
  </div>

  <div class="section">
    <h2>5️⃣ Thermodynamics</h2>
    <p>Thermodynamics deals with energy transfer and heat. It forms the basis of engines and energy systems.</p>
    <ul>
      <li>1st Law: Energy is conserved.</li>
      <li>2nd Law: Heat moves naturally from hot to cold regions.</li>
    </ul>
  </div>

  <div class="highlight">
    🌍 <strong>Real-world connection:</strong> Physics helps explain satellites, electricity, machinery, and even mobile sensors.
  </div>

  <!-- ✅ QUIZ SECTION -->
  <div class="quiz-section">
    <h2>🧠 Quick Self-Check Quiz</h2>

    <div class="question">1. What is the SI unit of force?</div>
    <div class="option" data-correct="true">Newton</div>
    <div class="option">Joule</div>
    <div class="option">Watt</div>
    <div class="option">Pascal</div>

    <div class="question">2. Which law defines F = ma?</div>
    <div class="option" data-correct="true">Newton’s Second Law</div>
    <div class="option">First Law</div>
    <div class="option">Third Law</div>
    <div class="option">Law of Thermodynamics</div>

    <div class="question">3. What is the formula for Power?</div>
    <div class="option" data-correct="true">P = W / t</div>
    <div class="option">P = V × R</div>
    <div class="option">P = m × g</div>
    <div class="option">P = F × a</div>

    <div class="question">4. What does Ohm’s Law state?</div>
    <div class="option" data-correct="true">V = I × R</div>
    <div class="option">F = m × a</div>
    <div class="option">E = mc²</div>
    <div class="option">P = W / t</div>

    <div class="question">5. Thermodynamics mainly studies?</div>
    <div class="option" data-correct="true">Heat and energy transfer</div>
    <div class="option">Motion of planets</div>
    <div class="option">Optics</div>
    <div class="option">Electric charge</div>

    <button id="submit-btn">Submit Quiz</button>
    <div id="quiz-result"></div>
  </div>

  <!-- 🌐 LEARNING LINKS (AFTER QUIZ) -->
  <div style="text-align:center;">
    <a class="learning-link" href="https://www.khanacademy.org/science/physics" target="_blank">
      📘 Continue Learning on Khan Academy
    </a><br><br>
    <a class="learning-link" href="https://www.coursera.org/learn/physics-101" target="_blank">
      🎓 Learn More on Coursera
    </a><br><br>
    <a class="learning-link" href="https://www.edx.org/learn/physics" target="_blank">
      🧩 Explore Advanced Physics on edX
    </a>
  </div>

  <div class="nav-buttons">
    <a href="math201.php">⬅ Previous (Calculus I)</a>
    <a href="cs101.php">Next ➡ Introduction to Programming</a>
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
  result.innerText = `✅ You scored ${score}/5!`;
});
</script>
</body>
</html>
