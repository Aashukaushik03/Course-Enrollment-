<?php include('../includes/auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Data Structures & Algorithms</title>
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
  background: #e3f7fa;
  padding: 15px;
  border-radius: 8px;
  margin: 15px 0;
  border: 1px solid #b8e2e9;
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
  background: #117a8b;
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
  background: #d1ecf1;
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
</style>
</head>
<body>
<div class="course-container">
  <h1 class="course-title">Data Structures & Algorithms</h1>
  <p style="text-align:center;">Learn how to organize and process data efficiently using powerful techniques.</p>

  <div class="section">
    <h2>1️⃣ Introduction</h2>
    <p>Data Structures define how data is stored and organized. Algorithms are step-by-step procedures to perform tasks efficiently.</p>
    <div class="highlight">💡 <strong>Example:</strong> Searching for a contact in your phone is like using an algorithm to find data in a structure.</div>
  </div>

  <div class="section">
    <h2>2️⃣ Arrays and Linked Lists</h2>
    <p><strong>Arrays</strong> store data in contiguous memory, while <strong>Linked Lists</strong> connect nodes dynamically using pointers.</p>
    <div class="example-box">
      <pre><code># Python Example: Array
numbers = [10, 20, 30, 40]
for n in numbers:
    print(n)</code></pre>
    </div>
  </div>

  <div class="section">
    <h2>3️⃣ Stacks and Queues</h2>
    <p>Stacks follow <strong>LIFO (Last In, First Out)</strong>, while Queues follow <strong>FIFO (First In, First Out)</strong>.</p>
    <div class="example-box">
      <pre><code># Stack Example
stack = []
stack.append(10)
stack.append(20)
print(stack.pop())  # Removes last element</code></pre>
    </div>
  </div>

  <div class="section">
    <h2>4️⃣ Trees and Graphs</h2>
    <p><strong>Trees</strong> represent hierarchical structures (like folders), while <strong>Graphs</strong> represent interconnected nodes (like social networks).</p>
    <div class="highlight">🌳 <strong>Example:</strong> A file directory or friend connections are practical examples of trees and graphs.</div>
  </div>

  <div class="section">
    <h2>5️⃣ Sorting & Searching</h2>
    <p>Sorting algorithms organize data (e.g., Quick Sort, Merge Sort), and searching algorithms (like Binary Search) help find elements faster.</p>
    <div class="example-box">
      <pre><code># Binary Search Example
def binary_search(arr, target):
    left, right = 0, len(arr)-1
    while left <= right:
        mid = (left + right)//2
        if arr[mid] == target:
            return mid
        elif arr[mid] < target:
            left = mid + 1
        else:
            right = mid - 1
    return -1</code></pre>
    </div>
  </div>

  <div class="highlight">
    🎯 <strong>Summary:</strong> You explored arrays, linked lists, stacks, queues, trees, and graphs—fundamentals of algorithmic problem-solving.
  </div>

  <!-- ✅ QUIZ SECTION -->
  <div class="quiz-section">
    <h2>🧩 Quick Self-Check Quiz</h2>

    <div class="question">1. What does FIFO stand for?</div>
    <div class="option" data-correct="true">First In First Out</div>
    <div class="option">Final In First Out</div>
    <div class="option">Fast Input Fast Output</div>
    <div class="option">File In File Out</div>

    <div class="question">2. Which structure uses nodes connected by pointers?</div>
    <div class="option" data-correct="true">Linked List</div>
    <div class="option">Array</div>
    <div class="option">Queue</div>
    <div class="option">Stack</div>

    <div class="question">3. Binary search requires what kind of data?</div>
    <div class="option" data-correct="true">Sorted data</div>
    <div class="option">Unsorted data</div>
    <div class="option">Randomized data</div>
    <div class="option">None of these</div>

    <div class="question">4. Which structure follows LIFO?</div>
    <div class="option" data-correct="true">Stack</div>
    <div class="option">Queue</div>
    <div class="option">Tree</div>
    <div class="option">Graph</div>

    <button id="submit-btn">Submit Quiz</button>
    <div id="quiz-result"></div>
  </div>

  <!-- 🌐 Learning Link (After Quiz) -->
  <div style="text-align:center;">
    <a class="learning-link" href="https://www.udemy.com/course/data-structures-and-algorithms-the-complete-guide/" target="_blank">
      📘 Continue Learning: DSA on Udemy
    </a>
  </div>

  <div class="nav-buttons">
    <a href="cs301.php">⬅ Previous (Database Systems)</a>
    <a href="math201.php">Next ➡ Calculus I</a>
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
