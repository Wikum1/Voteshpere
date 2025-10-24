<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        body {
            background-color: aliceblue;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }
        header, footer {
            text-align: center;
            padding: 10px;
            background-color: rgba(0, 0, 0, 0.741);
            color: #f9f9f9;
        }
        nav a {
            text-decoration: none;
            padding: 10px 15px;
            color: #130707;
        }
        main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto auto auto;
            gap: 5px;
            padding: 10px;
            flex: 1;
            overflow: auto;
            
        }
        section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: left;
            
            
        }
        h1, h2, h3, h4 {
            margin-left: 15px;
        }
        #dropdown1, #dropdown2, #dropdown3, #dropdown4, #dropdown5 {
            position: relative;
        }
        #dropdown1 #content1, #dropdown5 #content5 {
            display: none;
            position: absolute;
        }
        #dropdown1 #content1, #dropdown5:hover #content5 {
            display: block;
            position: relative;
            margin-left: 15px;
            padding:10px 15px;
        }
        #content2, #content4 {
            margin-left: 15px;
            padding:10px 15px;

        }
        button {
            margin-left: 15px;
            padding: 5px 10px;
            font-weight: bold;
            border-radius: 5px;
            border: none;
            background-color: rgba(212, 201, 201, 0.945);
            margin: 5px;
        }
        footer p {
            color:white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #dropdown1 a {
            text-decoration: none;
            padding: 10px 15px;
            color: black;
            font-weight: bold;

        }
        #dropdown2 a {
            text-decoration: none;
            padding: 10px 15px;
            color: black;
            font-weight: bold;
        }
        #dropdown4 a {
            text-decoration: none;
        }
        #dropdown5 a {
            text-decoration: none;
        }
        #shutdowns a {
            text-decoration: none;
        }
        #voterlist {
            max-height: 200px; /* Adjust the height as needed */
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .progress-stats {
            display: flex;
            justify-content: space-around;
            padding: 10px;
            margin: 10px 0;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .progress-stats div {
            flex: 1;
            text-align: center;
        }
        #dropdown3 label{
            color: black;
            font-weight: bold;
        }
        #dropdown4 a{
            color: black;
            font-weight: bold;
        }
        #viewvoter a{
            color: black;
            font-weight: bold;
        }
        .progress-stats{
            color: black;
            font-weight: bold;
            font-size: small;
        }
        #nav1 a{
            color: white;
            font-weight: lighter;
            font-size: large;
        }
        #shutdowns a{
            color: black;
        }

        #dropdown5 a{
            color: black;
        }
        button {
            border-radius: 5px;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            background-color: rgba(61, 53, 53, 0.486);
            color: rgb(1, 9, 15);
            margin: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <nav id="nav1">
            <a href="admin.php">Home</a>
            <a href="vote.php">Voting</a>
            <a href="read_help.php">Support</a>
            <a href="candidate.php">Candidates</a>
        </nav>
    </header>
    <main>
    <section id="electionmanagement">
            <h2>Election Management</h2>
            <form method="post" action="database/election.php">
                <div>
                    <label class="labelmain">Select Ballot Type</label><br>
                    <label><input type="checkbox" name="ballotType[]" value="singlechoice"> Single Choice</label><br>
                    <label><input type="checkbox" name="ballotType[]" value="multichoice"> Multi Choice</label><br>
                    <label><input type="checkbox" name="ballotType[]" value="uncontested"> Uncontested</label><br>
                    <label><input type="checkbox" name="ballotType[]" value="executive"> Executive</label><br>
                </div>
                <div>
                    <label class="labelmain">Select the Candidate</label><br>
                    <label><input type="checkbox" name="candidates[]" value="candidate1"> Candidate 1</label><br>
                    <label><input type="checkbox" name="candidates[]" value="candidate2"> Candidate 2</label><br>
                    <label><input type="checkbox" name="candidates[]" value="candidate3"> Candidate 3</label><br>
                    <label><input type="checkbox" name="candidates[]" value="candidate4"> Candidate 4</label><br>
                </div>
                <div>
                    <label class="labelmain">Select Date</label>
                    <input id="date" name="date" type="date"><br>
                </div>
                <div>
                    <label class="labelmain">Select Duration</label><br>
                    <label><input type="checkbox" name="duration[]" value="1"> 1 Day</label><br>
                    <label><input type="checkbox" name="duration[]" value="2"> 2 Days</label><br>
                    <label><input type="checkbox" name="duration[]" value="7"> 1 Week</label><br>
                    <label><input type="checkbox" name="duration[]" value="30"> 1 Month</label><br>
                </div>
                <button type="submit" name="action" value="create_election">Confirm</button>
                <button type="reset">Reset</button>
            </form>
        </section>
        <section id="votermanagement">
            <h2>Voter Management</h2>
            <form method="post" action="database/add_voter.php">
                <input type="text" name="voterName" placeholder="Enter voter name">
                <input type="email" name="voterEmail" placeholder="Enter voter email">
                <button type="submit" name="action" value="add">Add New Voter</button>
            </form>
            <form method="post" action="database/remove_voter.php">
                <input type="text" name="voterName" placeholder="Enter voter name">
                <button type="submit" name="action" value="remove">Remove Voter</button>
            </form>
            <form method="post" action="database/update_voter.php">
                <input type="text" name="oldVoterName" placeholder="Enter old voter name">
                <input type="text" name="newVoterName" placeholder="Enter new voter name">
                <button type="submit" name="action" value="update">Update Voter Name</button>
            </form>
        </section>
        <section id="progress">
            <h2>Progress</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ballot Type</th>
                        <th>Candidates</th>
                        <th>Election Date</th>
                        <th>Duration</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'database/config.php'; // Adjust this to the correct path

                    // Fetch all elections data
                    $result = $conn->query("SELECT * FROM elections");

                    // Check if there are any rows to display
                    if ($result->num_rows > 0) {
                        // Loop through each row and display the data in the table
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>" . $row["id"] . "</td>
                                <td>" . $row["ballot_type"] . "</td>
                                <td>" . $row["candidates"] . "</td>
                                <td>" . $row["election_date"] . "</td>
                                <td>" . $row["duration"] . "</td>
                                <td>" . $row["created_at"] . "</td>
                            </tr>";
                        }
                    } else {
                        // Display a message when no data is available
                        echo "<tr><td colspan='6'>No data available</td></tr>";
                    }

                    // Close the database connection
                    $conn->close();
                    ?>
                </tbody>
            </table>

        </section>
        <section id="voterlist">
            <h2>Voter List</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Voter Name</th>
                        <th>Voter Email</th>
                        <th>Register Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'database/config.php';

                    $result = $conn->query("SELECT * FROM voterlist");
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>" . $row["ID"] . "</td>
                                <td>" . $row["votername"] . "</td>
                                <td>" . $row["voteremail"] . "</td>
                                <td>" . $row["registertime"] . "</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No data available</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>
        </section>

    </main>
    <footer>
        <p>&copy; Copyright Reserved</p>
    </footer>
    <script src=""></script>
</body>
</html>
