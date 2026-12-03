
<!DOCTYPE html>
<html>
<head>
    <title>Career Restart Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Career Restart Hub</h1>
        <p>Your journey to a new beginning starts here!</p>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="#about">About</a>
        <a href="#contact">Connect</a>
    </nav>

    <section id="about">
        <h2>Ready to Restart Your Career?</h2>

        <p>
            Whether you are looking for a new job,
            exploring a different career, or starting
            something of your own, we are here to help.
        </p>

        <p>
            Take your first step by sharing your interests
            with us!
        </p>
    </section>

    <section id="contact">
        <h2>Let's Connect!</h2>

        <p>Tell us a little about yourself.</p>

        <form action="submit.php" method="POST">

            <label>Your Name:</label>
            <input type="text" name="name" required>

            <label>Email Address:</label>
            <input type="email" name="email" required>

            <label>Career Interest:</label>
            <select name="interest" required>
                <option value="">Select your interest</option>
                <option value="Technology">Technology</option>
                <option value="Business">Business</option>
                <option value="Returning to Work">Returning to Work</option>
                <option value="Exploring Careers">Exploring Careers</option>
            </select>

            <button type="submit">Submit</button>

        </form>
    </section>

    <footer>
        <p>© 2026 Career Restart Hub</p>
    </footer>

</body>
</html>
