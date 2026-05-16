<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Website</title>
    <link rel="stylesheet" href="assets/style.css?v=1">
</head>
<body>
    <header>
        <div class="logo">
        <h4>&lt;/sirkrenz&gt;</h4>
        </div>
        <nav class="nav-links">
                <a href="#profile">Profile</a>
                <a href="#about">About Me</a>
                <a href="#project">Project</a>
                <a href="#contact">Contact</a>
        </nav>
    </header>
    <section id="profile">
        <h1 class="profile-title"> Hello I'm Lawrence E. Elago </h1>
    </section>
    <section id="about">
        <?php include 'include/about.php'; ?>
        <h1>About Me!</h1>
        <img src="pic.png.png" width="100" height="500">
    </section>
    <section id="project">
        <?php include 'include/project.php'; ?>
        <h1>Project</h1>
    </section>
    <section id="contact">
        <?php include 'include/contact.php'; ?>
        <h1>Contact</h1>
        <img src="pic.png.png" width="100" height="500">
    </section>
    <main>
        <p></p>
    </main>
    <script src="assets/script.js">
    </script>
</body>
</html>