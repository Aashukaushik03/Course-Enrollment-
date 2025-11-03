<?php include('../includes/auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Introduction to Programming</title>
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
  background: #eef7ff;
  padding: 15px;
  border-radius: 8px;
  margin: 15px 0;
  border: 1px solid #cce5ff;
}
.highlight {
  background: #fdf4e3;
  padding: 10px;
  border-left: 5px solid #ffc107;
  margin: 20px 0;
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

/* QUIZ STYLES */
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
  background: #218838;
}
</style>
</head>
<body>
<div class="course-container">
  <h1 class="course-title">Introduction to Programming</h1>
  <p style="text-align:center;">A beginner-friendly guide to understanding how computer programs work.</p>

  <div class="section">
    <h2>1️⃣ What is Programming?</h2>
    <p>Programming is the process of writing instructions that tell a computer how to perform a task. These instructions are written in programming languages like <strong>Python</strong>, <strong>C</strong>, or <strong>Java</strong>.</p>
    <div class="highlight">💡 <strong>Key Concept:</strong> Programs are step-by-step instructions for computers to execute.</div>
  </div>

  <div class="section">
    <h2>2️⃣ Variables & Data Types</h2>
    <p>Variables store data that can be used and changed during program execution. For example:</p>
    <div class="example-box">
      <pre><code>name = "Alice"
age = 20
print("Hello, " + name)</code></pre>
    </div>
    <p>Here, <code>name</code> and <code>age</code> are variables. They store text and numbers respectively.</p>
  </div>

  <div class="section">
    <h2>3️⃣ Loops and Conditions</h2>
    <p>Loops and conditions control the flow of the program. For instance, you can repeat actions or make decisions.</p>
    <div class="example-box">
      <pre><code>for i in range(3):
    print("Hello!")</code></pre>
    </div>
    <p>This will print "Hello!" three times.</p>
  </div>

  <div class="section">
    <h2>4️⃣ Functions</h2>
    <p>Functions are reusable blocks of code. They make your code cleaner and organized.</p>
    <div class="example-box">
      <pre><code>def greet(name):
    print("Welcome, " + name)

greet("Alice")</code></pre>
    </div>
  </div>

  <div class="highlight">
    🎯 <strong>Summary:</strong> You learned about variables, loops, and functions — the foundation of all programming.
  </div>

  <!-- ✅ QUIZ SECTION -->
  <div class="quiz-section">
    <h2>🧩 Quick Self-Check Quiz</h2>

    <div class="question">1. Which of these is a programming language?</div>
    <div class="option" data-correct="true">Python</div>
    <div class="option">HTML</div>
    <div class="option">CSS</div>
    <div class="option">Photoshop</div>

    <div class="question">2. What does a variable do?</div>
    <div class="option" data-correct="true">Stores data values</div>
    <div class="option">Displays output</div>
    <div class="option">Repeats code</div>
    <div class="option">Defines a loop</div>

    <div class="question">3. What is the output of: print(2 + 3)?</div>
    <div class="option" data-correct="true">5</div>
    <div class="option">23</div>
    <div class="option">2 + 3</div>
    <div class="option">Error</div>

    <div class="question">4. What keyword defines a function in Python?</div>
    <div class="option" data-correct="true">def</div>
    <div class="option">function</div>
    <div class="option">fun</div>
    <div class="option">define</div>

    <button id="submit-btn">Submit Quiz</button>
    <div id="quiz-result"></div>
  </div>

  <!-- 🌐 Learning Link -->
  <div style="text-align:center;">
    <a class="learning-link" href="https://www.w3schools.com/python/" target="_blank">
      📘 Continue Learning on W3Schools
    </a>
  </div>

  <div class="nav-buttons">
    <a href="courses.php">⬅ Back to Courses</a>
    <a href="cs301.php">Next ➡Database Systems</a>
  </div>
</div>

<script>
// Simple quiz logic
const options = document.querySelectorAll('.option');
const submitBtn = document.getElementById('submit-btn');
const result = document.getElementById('quiz-result');
let score = 0;
let answeredQuestions = new Set();

options.forEach(option => {
  option.addEventListener('click', () => {
    const questionBlock = option.previousElementSibling ? option.previousElementSibling.textContent : "";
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
