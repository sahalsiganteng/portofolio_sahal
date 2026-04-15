<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portofolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
}

/* NAVBAR */
.navbar-custom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #27c2cf;
    padding: 12px 40px;
}

.navbar-custom .menu a {
    margin-left: 20px;
    text-decoration: none;
    color: black;
    font-size: 13px;
}

/* HERO */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #dcdcdc;
    padding: 80px 100px;
}

.circle {
    width: 170px;
    height: 170px;
    border-radius: 50%;
    overflow: hidden;
}

.circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


/* TITLE */
section h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: bold;
}

/* SKILLS */
.skills {
    background: #d96b6b;
    padding: 60px 20px;
}

.skill-container {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.skill-card {
    background: #eee;
    padding: 20px;
    width: 220px;
    text-align: center;
}


/* EXPERIENCE */
.experience {
    background: #6f6bb0;
    padding: 80px 20px;
    text-align: center;
}

/* PROJECT */
.projects {
    background: #4ea37f;
    padding: 80px 0;
}

.project-container {
    max-width: 1100px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 kolom tetap */
    gap: 70px;
}

.project-card {
    width: 100%;
}

.img-box {
    width: 100%;
    height: 180px;
    background: #cfcfcf;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.project-card h6 {
    font-size: 18px;
    margin-bottom: 10px;
}

.project-card p {
    font-size: 12px;
    line-height: 1.6;
    text-align: left;
}

/* ABOUT */
.about {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #d4c84d;
    padding: 80px 100px;
}

.circle {
    width: 170px;
    height: 170px;
    border-radius: 50%;
    overflow: hidden;
}

.circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* CONTACT */
.contact {
    background: #7c3a7c;
    padding: 60px 100px;
}

.contact-container {
    display: flex;
    justify-content: space-between;
}

/* RESPONSIVE */
@media (max-width: 768px) {

    .project-container {
    grid-template-columns: 1fr; /* HP jadi 1 kolom */
    }
    
    .hero, .about {
        flex-direction: column;
        text-align: center;
    }

    .project-container {
        flex-direction: column;
        align-items: center;
    }

    .contact-container {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
}
    </style>
</head>

<body>

@yield('content')

</body>
</html>