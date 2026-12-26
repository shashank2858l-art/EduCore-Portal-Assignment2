<?php
// Shashank - EduCore Tech Student Registration Portal
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCore Portal — Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <span class="brand-dot"></span>
            <span>EduCore <strong>Portal</strong></span>
        </div>
        <span class="badge">Academic Year 2026–27</span>
    </header>

    <main class="split-layout">
        <section class="form-panel">
            <h1>Student Registration</h1>
            <p class="subtitle">Complete your profile to generate your digital Student ID card.</p>

            <form action="process.php" method="POST" id="eduForm" novalidate>
                <div class="row-2">
                    <div class="field">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" placeholder="e.g. Shashank S" required>
                        <small class="error" id="err-name"></small>
                    </div>
                    <div class="field">
                        <label for="usn">USN / Roll No *</label>
                        <input type="text" id="usn" name="usn" placeholder="e.g. 1MS23CS045" maxlength="12" required>
                        <small class="error" id="err-usn"></small>
                    </div>
                </div>

                <div class="row-2">
                    <div class="field">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" required>
                        <small class="error" id="err-dob"></small>
                    </div>
                    <div class="field">
                        <label>Gender *</label>
                        <div class="inline-options">
                            <label class="opt"><input type="radio" name="gender" value="Male" required> Male</label>
                            <label class="opt"><input type="radio" name="gender" value="Female"> Female</label>
                            <label class="opt"><input type="radio" name="gender" value="Other"> Other</label>
                        </div>
                        <small class="error" id="err-gender"></small>
                    </div>
                </div>

                <div class="row-2">
                    <div class="field">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="student@college.edu" required>
                        <small class="error" id="err-email"></small>
                    </div>
                    <div class="field">
                        <label for="mobile">Mobile Number *</label>
                        <input type="tel" id="mobile" name="mobile" placeholder="10-digit number" maxlength="10" required>
                        <small class="error" id="err-mobile"></small>
                    </div>
                </div>

                <div class="field">
                    <div class="label-row">
                        <label for="address">Residential Address *</label>
                        <span class="counter" id="addrCounter">0 / 150</span>
                    </div>
                    <textarea id="address" name="address" rows="2" maxlength="150" placeholder="House no, Street, City" required></textarea>
                    <small class="error" id="err-address"></small>
                </div>

                <div class="row-2">
                    <div class="field">
                        <label for="course">Branch / Course *</label>
                        <select id="course" name="course" required>
                            <option value="">Choose branch</option>
                            <option value="CSE">Computer Science (CSE)</option>
                            <option value="AIML">AI &amp; Machine Learning (AIML)</option>
                            <option value="ISE">Information Science (ISE)</option>
                            <option value="ECE">Electronics &amp; Comm. (ECE)</option>
                            <option value="DS">Data Science (DS)</option>
                        </select>
                        <small class="error" id="err-course"></small>
                    </div>
                    <div class="field">
                        <label for="semester">Semester *</label>
                        <select id="semester" name="semester" required>
                            <option value="">Choose semester</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <?php $suf = $i === 1 ? 'st' : ($i === 2 ? 'nd' : ($i === 3 ? 'rd' : 'th')); ?>
                                <option value="<?= $i . $suf ?>"><?= $i . $suf ?> Semester</option>
                            <?php endfor; ?>
                        </select>
                        <small class="error" id="err-semester"></small>
                    </div>
                </div>

                <div class="field">
                    <label>Technical Tracks (optional)</label>
                    <div class="skill-group">
                        <label class="skill"><input type="checkbox" name="skills[]" value="Web Dev"> Web Dev</label>
                        <label class="skill"><input type="checkbox" name="skills[]" value="AI / ML"> AI / ML</label>
                        <label class="skill"><input type="checkbox" name="skills[]" value="Cloud"> Cloud</label>
                        <label class="skill"><input type="checkbox" name="skills[]" value="Cybersecurity"> Cybersecurity</label>
                        <label class="skill"><input type="checkbox" name="skills[]" value="IoT"> IoT</label>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">Generate Student ID &rarr;</button>
                    <button type="reset" class="btn-ghost" id="resetBtn">Clear Form</button>
                </div>
            </form>
        </section>

        <aside class="preview-panel">
            <p class="preview-label">LIVE ID PREVIEW</p>
            <div class="id-card">
                <div class="id-card-head">
                    <span>EDUCORE INSTITUTE</span>
                    <span class="chip"></span>
                </div>
                <div class="id-card-body">
                    <div class="avatar" id="prevAvatar">ST</div>
                    <div class="id-meta">
                        <h2 id="prevName">Student Name</h2>
                        <p class="usn-line" id="prevUsn">USN: —</p>
                    </div>
                </div>
                <div class="id-grid">
                    <div><span>BRANCH</span><strong id="prevCourse">—</strong></div>
                    <div><span>SEMESTER</span><strong id="prevSem">—</strong></div>
                </div>
                <div class="id-skills" id="prevSkills">
                    <span class="tag muted">Select tracks</span>
                </div>
                <div class="id-foot">
                    <span>Status: Draft</span>
                    <span>Valid 2026–27</span>
                </div>
            </div>
            <p class="hint">Preview updates instantly as you type. Designed &amp; built by Shashank.</p>
        </aside>
    </main>
</body>
</html>
