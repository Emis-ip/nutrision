<?php
session_start();
 
$exercises = ['Bench press', 'Squat', 'Deadlift', 'Overhead press', 'Barbell row', 'Weighted pull-up'];
$recordsFile = __DIR__ . '/../records.json';
 
function load_records($file) {
    return is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
}
 
// Heaviest entry for each exercise
function best_lifts($entries) {
    $best = [];
    foreach ($entries as $e) {
        $x = $e['exercise'];
        if (!isset($best[$x]) || $e['weight'] > $best[$x]['weight']) {
            $best[$x] = $e;
        }
    }
    return $best;
}
 
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
$user = $_SESSION['user'] ?? null;
$error = '';
 
if ($user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        exit('Your session expired. Go back and refresh the page.');
    }
    $delete = $_POST['delete'] ?? '';
    $exercise = $_POST['exercise'] ?? '';
    $weight = filter_var($_POST['weight'] ?? '', FILTER_VALIDATE_FLOAT);
    $reps = filter_var($_POST['reps'] ?? '', FILTER_VALIDATE_INT);
    $date = $_POST['date'] ?? '';
 
    if ($delete === '' && (!in_array($exercise, $exercises, true) || $weight === false || $weight <= 0 || $weight > 600
        || $reps === false || $reps < 1 || $reps > 100 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))) {
        $error = 'Check the exercise, weight, reps and date.';
    } else {
        $handle = fopen($recordsFile, 'c+');
        if (!$handle) {
            exit('Could not open the records file. Check folder permissions.');
        }
        flock($handle, LOCK_EX);
        $all = json_decode(stream_get_contents($handle), true) ?: [];
 
        if ($delete === '') {
            $all[$user][] = compact('exercise', 'weight', 'reps', 'date');
        } else {
            foreach ($all[$user] ?? [] as $i => $e) {
                if (md5(json_encode($e)) === $delete) {
                    array_splice($all[$user], $i, 1);
                    break;
                }
            }
        }
        rewind($handle);
        ftruncate($handle, 0);
        fwrite($handle, json_encode($all));
        fclose($handle);
        header('Location: records.php');
        exit;
    }
}
$mine = $user ? (load_records($recordsFile)[$user] ?? []) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Records</title>
    <link rel="stylesheet" href="style.css?v=6">
</head>
<body>
    <div class="main1">
        <?php include "sidebar.php"; ?>
        <div class="container3">
            <div class="setting"><a class="btn" href="settings.php">Settings</a></div>
            <h1>Records</h1>
            <?php if (!$user): ?>
                <div class="water"><p><a href="profile.php">Log in</a> to save your personal records.</p></div>
            <?php else: ?>
                <?php if ($error): ?><p class="error" role="alert"><?php echo $error; ?></p><?php endif; ?>
                <form class="water" method="post">
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                    <label>Exercise
                        <select name="exercise">
                            <?php foreach ($exercises as $x): ?><option><?php echo $x; ?></option><?php endforeach; ?>
                        </select>
                    </label>
                    <label>Weight (kg) <input type="number" name="weight" min="0.5" max="600" step="0.5" required></label>
                    <label>Reps <input type="number" name="reps" min="1" max="100" value="1" required></label>
                    <label>Date <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required></label>
                    <button>Add record</button>
                </form>
                <div class="water">
                    <h2>History</h2>
                    <?php if (!$mine): ?><p>No records yet.</p><?php endif; ?>
                    <?php foreach (array_reverse($mine) as $e): ?>
                        <form class="row" method="post">
                            <span><?php echo htmlspecialchars("{$e['date']}: {$e['exercise']}, {$e['weight']} kg x {$e['reps']}"); ?></span>
                            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                            <button name="delete" value="<?php echo md5(json_encode($e)); ?>">Delete</button>
                        </form>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="data.js"></script>
</body>
</html>
 

