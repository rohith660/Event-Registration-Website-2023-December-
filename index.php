<?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        // Get the selected year from the form
        $selectedYear = $_GET["year"];

        // Validate the selected year (you can add more validation as needed)
        $allowedYears = ["first Year", "second Year", "third Year", "fourth Year"];
            $servername = "localhost";
            $username = "your_username";
            $password = "your_password";
            $database = "mydb";

            $conn = new mysqli($servername, $username, $password, $mydb);

            // Check the connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // SQL query to select technical events based on the year
            $sql = "SELECT event_name, entry_fee, dress_code FROM technical_events WHERE allowed_year = '$selectedYear'";

            // Execute the query
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<h2>Allowed Technical Events for $selectedYear Year</h2>";
                echo "<table border='1'><tr><th>Event Name</th><th>Entry Fee</th><th>Dress Code</th></tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . $row["event_name"] . "</td><td>" . $row["entry_fee"] . "</td><td>" . $row["dress_code"] . "</td></tr>";
                }

                echo "</table>";
            } else {
                echo "<p>No technical events found for $selectedYear Year.</p>";
            }

            // Close the connection
            $conn->close();
        } else {
            echo "<p>Please select a valid college year.</p>";
        }
    ?>