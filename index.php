<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop Registration</title>
    <link rel="stylesheet" href="style.css">
    <!-- jQuery library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>

<div class="card">
    <h1>Tech Workshop Registration</h1>
    <p class="subtitle">Fill in your details to reserve a seat.</p>

    <form action="submit.php" method="POST" id="regForm" novalidate>

        <div class="field">
            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname" placeholder="e.g. Priya Sharma">
            <small class="error"></small>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="you@example.com">
            <small class="error"></small>
        </div>

        <div class="field">
            <label for="phone">Phone Number</label>
            <input type="tel" name="phone" id="phone" inputmode="numeric" placeholder="10-digit number">
            <small class="error"></small>
        </div>

        <div class="row">
            <div class="field">
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob">
                <small class="error"></small>
            </div>

            <div class="field">
                <label>Gender</label>
                <div class="options" id="gender">
                    <label><input type="radio" name="gender" value="Male"> Male</label>
                    <label><input type="radio" name="gender" value="Female"> Female</label>
                    <label><input type="radio" name="gender" value="Other"> Other</label>
                </div>
                <small class="error"></small>
            </div>
        </div>

        <div class="field">
            <label for="college">College / Organisation</label>
            <input type="text" name="college" id="college">
            <small class="error"></small>
        </div>

        <div class="field">
            <label for="workshop">Workshop</label>
            <select name="workshop" id="workshop">
                <option value="">-- Select a workshop --</option>
                <option value="Web Development">Web Development</option>
                <option value="Cloud Computing">Cloud Computing</option>
                <option value="Cyber Security">Cyber Security</option>
                <option value="Machine Learning">Machine Learning</option>
            </select>
            <small class="error"></small>
        </div>

        <div class="field">
            <label>Preferred Slot</label>
            <div class="options" id="slot">
                <label><input type="checkbox" name="slot[]" value="Morning"> Morning</label>
                <label><input type="checkbox" name="slot[]" value="Afternoon"> Afternoon</label>
                <label><input type="checkbox" name="slot[]" value="Evening"> Evening</label>
            </div>
            <small class="error"></small>
        </div>

        <div class="field">
            <label for="comments">Comments (optional)</label>
            <textarea name="comments" id="comments" rows="3" maxlength="300"></textarea>
            <small class="hint"><span id="count">0</span>/300 characters</small>
        </div>

        <div class="buttons">
            <button type="submit">Register</button>
            <button type="reset" class="secondary">Clear</button>
        </div>
    </form>
</div>

</body>
</html>
