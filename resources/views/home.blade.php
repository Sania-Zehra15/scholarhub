<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ScholarHub - Find Scholarships</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #222;
        }

        /* NAVBAR */
        nav {
            background: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        nav ul li a:hover {
            color: #2563eb;
        }

        .login-btn {
            background: #2563eb;
            color: white !important;
            padding: 10px 20px;
            border-radius: 6px;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            text-align: center;
            padding: 90px 20px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 19px;
            margin-bottom: 35px;
        }

        .search-box {
            background: white;
            max-width: 700px;
            margin: auto;
            padding: 8px;
            border-radius: 8px;
            display: flex;
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 15px;
            font-size: 16px;
            outline: none;
        }

        .search-box button {
            border: none;
            background: #2563eb;
            color: white;
            padding: 0 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* CATEGORIES */
        .section {
            padding: 60px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .category {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .category h3 {
            margin-bottom: 10px;
            color: #2563eb;
        }

        .category p {
            color: #666;
        }

        /* FOOTER */
        footer {
            background: #111827;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 30px;
        }

        @media(max-width: 768px) {

            nav ul {
                display: none;
            }

            .hero h1 {
                font-size: 35px;
            }

            .categories {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>

        <div class="logo">
            ScholarHub
        </div>

        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/scholarships">Scholarships</a></li>
            <li><a href="#">Universities</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#" class="login-btn">Login</a></li>
        </ul>

    </nav>


    <!-- HERO SECTION -->

    <section class="hero">

        <h1>Find Your Dream Scholarship</h1>

        <p>
            Discover fully funded scholarships and study opportunities
            from universities around the world.
        </p>

        <div class="search-box">

            <input
                type="text"
                placeholder="Search scholarships, countries or universities..."
            >

            <button>
                Search
            </button>

        </div>

    </section>


    <!-- CATEGORIES -->

    <section class="section">

        <div class="section-title">

            <h2>Explore Scholarships</h2>

            <p>
                Find opportunities according to your degree level.
            </p>

        </div>


        <div class="categories">

            <div class="category">

                <h3>Bachelor</h3>

                <p>
                    Scholarships for undergraduate students.
                </p>

            </div>


            <div class="category">

                <h3>Master</h3>

                <p>
                    Find scholarships for master's degrees.
                </p>

            </div>


            <div class="category">

                <h3>PhD</h3>

                <p>
                    Explore doctoral scholarships worldwide.
                </p>

            </div>


            <div class="category">

                <h3>Fully Funded</h3>

                <p>
                    Discover scholarships covering major expenses.
                </p>

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            © 2026 ScholarHub. All Rights Reserved.
        </p>

    </footer>

</body>
</html>