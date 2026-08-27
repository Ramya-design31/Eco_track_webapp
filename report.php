<?php

session_start();

include "db.php";

$message = "";
$messageType = "";


/* CHECK LOGIN */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION["user_id"];


/* HANDLE REPORT FORM */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $report_type = trim($_POST["report_type"] ?? "");
    $priority = trim($_POST["priority"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");


    /* INSERT INTO DATABASE */

    $stmt = $conn->prepare(
        "INSERT INTO garbage_reports
        (user_id, name, phone, report_type, priority, location, description, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')"
    );


    if (!$stmt) {

        $message = "Database error: " . $conn->error;
        $messageType = "error";

    } else {

        $stmt->bind_param(
            "issssss",
            $user_id,
            $name,
            $phone,
            $report_type,
            $priority,
            $location,
            $description
        );


        if ($stmt->execute()) {

            $message = "Report submitted successfully!";
            $messageType = "success";

        } else {

            $message = "Unable to submit report: " . $stmt->error;
            $messageType = "error";

        }


        $stmt->close();

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Report Garbage - EcoTrack</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>


<!-- NAVIGATION -->

<nav class="navbar">

    <div class="logo">
        🌱 EcoTrack
    </div>

    <ul class="nav-links">

        <li>
            <a href="index.php">Home</a>
        </li>

        <li>
            <a href="about.php">About</a>
        </li>

        <li>
            <a href="waste.php">Waste Identifier</a>
        </li>

        <li>
            <a href="segregation.php">Segregation</a>
        </li>

        <li>
            <a href="pickup.php">Pickup</a>
        </li>

        <li>
            <a href="report.php">Report</a>
        </li>

        <li>
            <a href="rewards.php">Rewards</a>
        </li>

        <li>
            <a href="login.php" class="login-btn">
                Login
            </a>
        </li>

    </ul>

</nav>


<!-- HEADER -->

<section class="report-header">

    <p>HELP KEEP YOUR COMMUNITY CLEAN</p>

    <h1>
        Report a
        <span>Waste Problem</span>
    </h1>

    <p>
        Spotted an overflowing bin or illegal dumping?
        Let EcoTrack know.
    </p>

</section>


<!-- REPORT SECTION -->

<section class="report-section">


    <!-- INFORMATION -->

    <div class="report-info">

        <h2>
            See Something?
            Report It.
        </h2>

        <p>
            Your report can help make your neighbourhood
            cleaner and healthier. Tell us about the
            waste problem and our team can review it.
        </p>


        <div class="report-feature">

            <div class="report-feature-icon">
                🗑️
            </div>

            <div>

                <h3>
                    Overflowing Bins
                </h3>

                <p>
                    Report bins that are full or overflowing.
                </p>

            </div>

        </div>


        <div class="report-feature">

            <div class="report-feature-icon">
                🚯
            </div>

            <div>

                <h3>
                    Illegal Dumping
                </h3>

                <p>
                    Report waste dumped in unauthorized places.
                </p>

            </div>

        </div>


        <div class="report-feature">

            <div class="report-feature-icon">
                ♻️
            </div>

            <div>

                <h3>
                    Poor Segregation
                </h3>

                <p>
                    Report areas where waste is not being
                    properly segregated.
                </p>

            </div>

        </div>


        <div class="report-points">

            🌱

            <div>

                <strong>
                    Earn Eco Points
                </strong>

                <p>
                    Valid reports can earn you
                    +10 Eco Points.
                </p>

            </div>

        </div>

    </div>


    <!-- REPORT FORM -->

    <div class="report-form-container">

        <h2>
            Report Waste
        </h2>

        <p class="form-subtitle">
            Please provide accurate information.
        </p>


        <form method="POST" action="report.php">


            <!-- NAME -->

            <div class="form-group">

                <label>
                    Full Name
                </label>

                <input
                    type="text"
                    id="reportName"
                    name="name"
                    placeholder="Enter your name"
                    required
                >

            </div>


            <!-- PHONE -->

            <div class="form-group">

                <label>
                    Phone Number
                </label>

                <input
                    type="tel"
                    id="reportPhone"
                    name="phone"
                    placeholder="10-digit phone number"
                    pattern="[0-9]{10}"
                    required
                >

            </div>


            <!-- ISSUE -->

            <div class="form-group">

                <label>
                    Type of Problem
                </label>

                <select
                    id="reportType"
                    name="report type"
                    required
                >

                    <option value="">
                        Select problem
                    </option>

                    <option>
                        Overflowing Garbage Bin
                    </option>

                    <option>
                        Illegal Waste Dumping
                    </option>

                    <option>
                        Unsegregated Waste
                    </option>

                    <option>
                        Garbage on Road
                    </option>

                    <option>
                        Garbage Near Public Area
                    </option>

                    <option>
                        Other
                    </option>

                </select>

            </div>


            <!-- PRIORITY -->

            <div class="form-group">

                <label>
                    Priority
                </label>

                <select
                    id="priority"
                    name="priority"
                    required
                >

                    <option value="">
                        Select priority
                    </option>

                    <option>
                        Low
                    </option>

                    <option>
                        Medium
                    </option>

                    <option>
                        High
                    </option>

                </select>

            </div>


            <!-- LOCATION -->

            <div class="form-group">

                <label>
                    Location
                </label>

                <input
                    type="text"
                    id="reportLocation"
                    name="location"
                    placeholder="Enter location"
                    required
                >

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label>
                    Description
                </label>

                <textarea
                    id="reportDescription"
                    name="description"
                    rows="5"
                    placeholder="Describe the problem..."
                    required
                ></textarea>

            </div>


            <!-- SUBMIT -->

            <button
                type="submit"
                class="report-submit"
            >
                Submit Report 🚨
            </button>


        </form>


        <!-- SUCCESS -->

        <div
            id="reportSuccess"
            class="report-success"
        >

            <div class="success-icon">
                ✅
            </div>

            <h3>
                Report Submitted!
            </h3>

            <p>
                Thank you for helping keep the community clean.
                Your report has been received and will be reviewed.
            </p>

            <strong>
                🌱 +10 Eco Points
            </strong>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <h3>
        🌱 EcoTrack
    </h3>

    <p>
        Smart choices. Cleaner communities. Greener future.
    </p>

    <p class="copyright">
        © 2026 EcoTrack. All Rights Reserved.
    </p>

</footer>

</body>

</html>