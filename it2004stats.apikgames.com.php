<?php
include 'config.php';

$match = $_GET['match'] ?? '';
$result = null;

if (!empty($match)) {
    $sql = "SELECT * FROM matches WHERE match_name = '$match'";

    // === VERSI AMAN ===
    // $stmt = $conn->prepare("SELECT * FROM matches WHERE match_name = ?");
    // $stmt->bind_param("s", $match);
    // $stmt->execute();
    // $result = $stmt->get_result();

    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>it2004stats.apikgames.com</title>
    <link rel="stylesheet" href="styles/style-it2004stats.css">
</head>

<body>
    <header class="stats-header">
        <div class="container">
            <a href="it2004stats.apikgames.com.php" class="stats-logo">
                <img src="assets/it-logo.png">
                <span>IT2004STATS</span>
            </a>
        </div>
    </header>
    <div class="container">
        <h2>Match Statistics</h2>
        <div class="stats-search">
            <form method="GET">
                <label for="match">Search</label>
                <input type="text" id="match" name="match" value="<?php echo $match; ?>">
                
                <!-- === VERSI AMAN === -->
                <!-- <input type="text" id="match" name="match" value="siku tanya php echo htmlspecialchars($match, ENT_QUOTES, 'UTF-8'); tanya siku"> -->
                
                <button type="submit">Search</button>
            </form>
        </div>
        <?php if (!empty($match)): ?>
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Match Name</th>
                                <th>Team 1</th>
                                <th>Team 2</th>
                                <th>Team 1 Score</th>
                                <th>Team 2 Score</th>
                                <th>Match Date</th>
                                <th>Status</th>
                                <th>Winner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['match_name']; ?></td>
                                    <td><?php echo $row['team1_name']; ?></td>
                                    <td><?php echo $row['team2_name']; ?></td>
                                    <td><?php echo $row['team1_score']; ?></td>
                                    <td><?php echo $row['team2_score']; ?></td>
                                    <td><?php echo $row['match_date']; ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                    <td><?php echo $row['winner']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert">
                    No matches found matching your search. Try a different name.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <footer>
        <p>&copy; 2004 IT2004STATS</p>
    </footer>
</body>

</html>