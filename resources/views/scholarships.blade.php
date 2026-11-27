<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scholarships - ScholarHub</title>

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
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        nav a:hover {
            color: #2563eb;
        }

        /* HEADER */

        .page-header {
            background: #2563eb;
            color: white;
            text-align: center;
            padding: 60px 20px;
        }

        .page-header h1 {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .page-header p {
            font-size: 18px;
        }

        /* FILTER */

        .filter-section {
            background: white;
            margin: 40px 8%;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .filter-section h2 {
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 15px;
        }

        .filters input,
        .filters select {
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        .search-btn {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        /* SCHOLARSHIPS */

        .scholarship-section {
            padding: 20px 8% 60px;
        }

        .scholarship-section h2 {
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #2563eb;
            margin-bottom: 15px;
        }

        .card p {
            color: #666;
            margin: 8px 0;
        }

        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .details-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        /* FOOTER */

        footer {
            background: #111827;
            color: white;
            text-align: center;
            padding: 30px;
        }

        @media(max-width: 900px) {

            .cards {
                grid-template-columns: 1fr 1fr;
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 600px) {

            nav ul {
                display: none;
            }

            .cards,
            .filters {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 32px;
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
        </ul>

    </nav>


    <!-- PAGE HEADER -->

    <section class="page-header">

        <h1>Scholarships</h1>

        <p>
            Discover scholarships and fully funded opportunities
            from around the world.
        </p>

    </section>


    <!-- FILTER -->

    <section class="filter-section">

        <h2>Find Scholarships</h2>

        <div class="filters">

            <input
                type="text"
                placeholder="Search scholarships..."
            >

            <select>
                <option>All Levels</option>
                <option>Bachelor</option>
                <option>Master</option>
                <option>PhD</option>
            </select>

            <select>
                <option>All Countries</option>
                <option>Japan</option>
                <option>Australia</option>
                <option>Canada</option>
                <option>United Kingdom</option>
                <option>USA</option>
            </select>

            <button class="search-btn">
                Search
            </button>

        </div>

    </section>


    <!-- SCHOLARSHIP CARDS -->

    <section class="scholarship-section">

        <h2>Latest Scholarships</h2>

        <div class="cards">


            <!-- CARD 1 -->

            <div class="card">

                <span class="badge">
                    Fully Funded
                </span>

                <h3>Japanese Government Scholarship</h3>

                <p><strong>Country:</strong> Japan</p>

                <p><strong>Level:</strong> Bachelor / Master / PhD</p>

                <p><strong>Benefits:</strong> Tuition + Stipend</p>

                <p><strong>Deadline:</strong> Check official announcement</p>

                <a href="#" class="details-btn">
                    View Details
                </a>

            </div>


            <!-- CARD 2 -->

            <div class="card">

                <span class="badge">
                    Fully Funded
                </span>

                <h3>Australia Awards Scholarship</h3>

                <p><strong>Country:</strong> Australia</p>

                <p><strong>Level:</strong> Master</p>

                <p><strong>Benefits:</strong> Tuition + Living Expenses</p>

                <p><strong>Deadline:</strong> Check official announcement</p>

                <a href="#" class="details-btn">
                    View Details
                </a>

            </div>


            <!-- CARD 3 -->

            <div class="card">

                <span class="badge">
                    Fully Funded
                </span>

                <h3>University Scholarship Program</h3>

                <p><strong>Country:</strong> Canada</p>

                <p><strong>Level:</strong> Master / PhD</p>

                <p><strong>Benefits:</strong> Tuition + Stipend</p>

                <p><strong>Deadline:</strong> Check official announcement</p>

                <a href="#" class="details-btn">
                    View Details
                </a>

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