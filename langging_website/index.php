<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Grace | Professional Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
:root {
  --primary-color: #6366f1; 
  --accent-color: #4f46e5;
  --text-main: #1f2937;
  --glass-bg: rgba(255, 255, 255, 0.9);
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #f8fafc 0%, #efeef1 100%);
  color: var(--text-main);
  line-height: 1.6;
}

/* NAVIGATION */
nav {
  position: fixed;
  top: 0;
  width: 100%;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(15px);
  padding: 15px 0;
  text-align: center;
  z-index: 1000;
}

nav a {
  color: var(--text-main);
  margin: 0 20px;
  text-decoration: none;
  font-weight: 600;
}

nav a:hover { color: var(--primary-color); }

/* HERO */
header {
  padding: 160px 20px 60px;
  text-align: center;
}

.profile-img {
  width: 260px;
  height: 260px;
  border-radius: 50%;
  object-fit: cover;
  border: 8px solid white;
  box-shadow: 0 20px 50px rgba(99, 102, 241, 0.2);
  margin-bottom: 25px;
}

header h1 { font-size: 3rem; margin-bottom: 10px; }
.subtitle { font-size: 1.3rem; color: var(--primary-color); font-weight: 600; }

.bio-short {
  max-width: 600px;
  margin: 20px auto;
  color: #4b5563;
}

/* STATS */
.hero-stats {
  display: flex;
  justify-content: center;
  gap: 25px;
  margin: 30px 0;
  flex-wrap: wrap;
}

.stat-box {
  background: white;
  padding: 15px 25px;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.stat-box span {
  font-weight: 600;
  color: var(--primary-color);
  display: block;
}

/* BUTTON */
.btn-main {
  background: var(--primary-color);
  color: white;
  padding: 12px 30px;
  border-radius: 50px;
  text-decoration: none;
  font-weight: 600;
}

.btn-main:hover { background: var(--accent-color); }

/* SECTIONS */
.container {
  max-width: 850px;
  margin: 0 auto 100px;
  padding: 0 20px;
}

section {
  background: var(--glass-bg);
  padding: 50px;
  border-radius: 25px;
  margin-bottom: 40px;
}

h2 {
  margin-bottom: 20px;
  color: var(--primary-color);
}

ul {
  list-style: none;
  padding-left: 0;
}

ul li {
  margin-bottom: 10px;
}

/* EXERCISES */
#exercises a {
  display: inline-block;
  margin: 8px 10px 0 0;
  padding: 8px 15px;
  background: var(--primary-color);
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-size: 14px;
}

#exercises a:hover {
  background: var(--accent-color);
}

footer {
  text-align: center;
  padding: 30px;
  color: #94a3b8;
}

@media (max-width: 600px) {
  .profile-img { width: 200px; height: 200px; }
  header h1 { font-size: 2.2rem; }
}
</style>
</head>

<body id="home">

<nav>
  <a href="#home">Home</a>
  <a href="#about">About</a>
  <a href="#contact">Contact</a>
  <a href="#hobbies">Hobbies</a>
  <a href="#exercises">Exercises</a>
</nav>

<header>

  <img src="images/profile.png" alt="Grace - IT Student" class="profile-img">
  
<h1>I'm Grace.</h1>
  <p class="bio-short">
    Passionate about bridging design and technology. I enjoy building clean,
    user-friendly interfaces and continuously learning new tech skills.
  </p>

  <div class="hero-stats">
    <div class="stat-box">
      <span>1st Year</span>
      <small>BSIT Student</small>
    </div>
    <div class="stat-box">
      <span>Mati City</span>
      <small>Davao Oriental</small>
    </div>
    <div class="stat-box">
      <span>Open</span>
      <small>For Projects</small>
    </div>
  </div>

  <a href="#contact" class="btn-main">Work with me</a>
</header>

<div class="container">

<section id="about">
  <h2>About Me</h2>
  <p>
    My journey in IT started with curiosity about how websites work.
    Now, I focus on front-end development and UI/UX design while improving
    my skills in HTML, CSS, and JavaScript.
  </p>
</section>

<section id="contact">
  <h2>Contact</h2>
  <p>Email: gracegrenio@email.com</p>
  <p>Phone: 09757712081</p>
</section>

<section id="hobbies">
  <h2>My Hobbies</h2>
  <ul>
    <li>📚 <strong>Reading books</strong></li>
    <li>💻 <strong>Coding & learning new tech</strong></li>
    <li>✍️ <strong>Creative writing</strong></li>
    <li>🎵 <strong>Listening to music</strong></li>
    <li>🎮 <strong>Playing online games</strong></li>
    <li>🎬 <strong>Video editing</strong></li>
    <li>📷 <strong>Photography</strong></li>
  </ul>
</section>

<section id="exercises">
  <h2>Exercises</h2>
  <h3>Activities Bootstrap</h3>
  <a href="bootstrap_activties/activity1.php">Activity 1</a>
  <a href="bootstrap_activties/activity2.php">Activity 2</a>
  <a href="bootstrap_activties/activity3.php">Activity 3</a>
  <a href="bootstrap_activties/activity4.php">Activity 4</a>
  <a href="bootstrap_activties/activity5.php">Activity 5</a>
  <h3>Activities JavaScript</h3>
  <a href="Java_script_activities/activity1.php">Actity1</a>
<a href="Java_script_activities/activity2.php">Actity2</a>
<a href="Java_script_activities/activity3.php">Actity3</a>
<a href="Java_script_activities/activity4.php">Actity4</a>
<a href="Java_script_activities/activity5.php">Actity5</a>
<a href="Java_script_activities/activity6.php">Actity6</a>
<a href="Java_script_activities/activity7.php">Actity7</a>
<a href="Java_script_activities/activity8.php">Actity8</a>


</section>

</div>

<footer>
  © 2026 Grace | Built with passion
</footer>

</body>
</html>