<?php include('../includes/auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Database Systems</title>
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
  background: #e8f7ee;
  padding: 15px;
  border-radius: 8px;
  margin: 15px 0;
  border: 1px solid #c1eac5;
}
.highlight {
  background: #fff8e6;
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
  background: #1e7e34;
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
  color: #218838;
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
  <h1 class="course-title">Database Systems</h1>
  <p style="text-align:center;">Understand how data is stored, organized, and managed in computer systems.</p>

  <div class="section">
    <h2>1️⃣ Introduction to Databases</h2>
    <p>A <strong>database</strong> is a structured collection of data that allows efficient storage, retrieval, and management. It is widely used in websites, applications, and organizations.</p>
    <div class="highlight">💡 <strong>Example:</strong> A hospital database stores patient information, doctor details, and appointment records.</div>
  </div>

  <div class="section">
    <h2>2️⃣ Database Management Systems (DBMS)</h2>
    <p>A <strong>DBMS</strong> is software that helps manage and manipulate databases. Examples include <strong>MySQL</strong>, <strong>PostgreSQL</strong>, and <strong>MongoDB</strong>.</p>
    <div class="example-box">
      <pre><code>CREATE DATABASE school_db;
USE school_db;
CREATE TABLE students (
  id INT PRIMARY KEY,
  name VARCHAR(50),
  age INT
);</code></pre>
    </div>
  </div>

  <div class="section">
    <h2>3️⃣ SQL Basics</h2>
    <p><strong>SQL (Structured Query Language)</strong> is used to interact with relational databases.</p>
    <div class="example-box">
      <pre><code>-- Insert data
INSERT INTO students (id, name, age)
VALUES (1, 'Aarav', 20);

-- Retrieve data
SELECT * FROM students;</code></pre>
    </div>
  </div>

  <div class="section">
    <h2>4️⃣ Normalization</h2>
    <p><strong>Normalization</strong> organizes data to reduce redundancy and improve data consistency. It divides large tables into smaller related tables.</p>
    <div class="highlight">🧩 <strong>Example:</strong> Separate “students” and “courses” tables linked with a foreign key instead of combining all data in one table.</div>
  </div>

  <div class="section">
    <h2>5️⃣ Relationships</h2>
    <p>Databases use relationships to connect tables:</p>
    <ul>
      <li><strong>One-to-One</strong></li>
      <li><strong>One-to-Many</strong></li>
      <li><strong>Many-to-Many</strong></li>
    </ul>
    <div class="example-box">
      <pre><code>-- Example of a One-to-Many relationship
CREATE TABLE courses (
  course_id INT PRIMARY KEY,
  course_name VARCHAR(50)
);

ALTER TABLE students
ADD COLUMN course_id INT,
ADD FOREIGN KEY (course_id) REFERENCES courses(course_id);</code></pre>
    </div>
  </div>

  <div class="highlight">
    🎯 <strong>Summary:</strong> You explored databases, DBMS, SQL, normalization, and relationships — essential for backend data management.
  </div>

  <!-- ✅ QUIZ SECTION -->
  <div class="quiz-section">
    <h2>🧩 Quick Self-Check Quiz</h2>

    <div class="question">1. What does DBMS stand for?</div>
    <div class="option" data-correct="true">Database Management System</div>
    <div class="option">Data Backup Memory Software</div>
    <div class="option">Data Block Management Service</div>

    <div class="question">2. Which SQL statement retrieves data?</div>
    <div class="option" data-correct="true">SELECT</div>
    <div class="option">GET</div>
    <div class="option">FETCH</div>

    <div class="question">3. What is the main purpose of normalization?</div>
    <div class="option" data-correct="true">To reduce redundancy and improve integrity</div>
    <div class="option">To duplicate data</div>
    <div class="option">To delete tables</div>

    <button id="submit-btn">Submit Quiz</button>
    <div id="quiz-result"></div>
  </div>

  <!-- 🌐 Learning Link -->
  <div style="text-align:center;">
    <a class="learning-link" href="https://www.coursera.org/specializations/database-systems" target="_blank">
      📘 Continue Learning on Coursera
    </a>
  </div>

  <div class="nav-buttons">
    <a href="cs101.php">⬅ Back to Intro to Programming</a>
    <a href="eng202.php">Next ➡ Data Structures & Algorithms</a>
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
  result.innerText = `✅ You scored ${score}/3!`;
});
</script>
</body>
</html>
