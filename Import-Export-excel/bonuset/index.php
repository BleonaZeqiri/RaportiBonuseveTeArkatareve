<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$posResult = $conn->query("SELECT id, pos_vfs FROM arkataret_pos ORDER BY CAST(pos_vfs AS UNSIGNED) ASC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Assign Bonus</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2f3640;
        }

        form {
            max-width: 500px;
            margin: 20px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #353b48;
        }

        select,
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #dcdde1;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background-color: #0d4058;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background-color: #0d4058;
        }

        #current_bonus {
            margin-top: 20px;
            font-weight: bold;
            text-align: center;
            font-size: 18px;
            color: #243c65ff;
        }
    </style>
</head>

<body>
    <h2>Bonusi për Arkatare</h2>

    <form id="bonusForm">
        <label for="pos_id">Zgjidhe Piken:</label>
        <select id="pos_id" name="pos_id" required>
            <option value="">-- Zgjidh Piken --</option>
            <?php while ($row = $posResult->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['pos_vfs'] ?></option>
            <?php endwhile; ?>
        </select>

        <label for="arkatare_id">Zgjidhe Arkataren:</label>
        <select id="arkatare_id" name="arkatare_id" required>
            <option value="">-- Zgjidh Arkatare --</option>
        </select>

        <label for="bonus_code">Shkruaj kodin:</label>
        <input type="text" name="bonus_code" id="bonus_code" required>

        <button type="submit">Kliko</button>
    </form>

    <div id="current_bonus"></div>

    <script>
        $(document).ready(function () {
            $('#pos_id').change(function () {
                let posId = $(this).val();
                $('#arkatare_id').html('<option value="">-- Zgjidh Arkatare --</option>');
                $('#current_bonus').html('');
                if (posId) {
                    $.post('fetch_arkatare.php', { pos_id: posId }, function (data) {
                        $('#arkatare_id').html(data);
                    });
                }
            });

            $('#arkatare_id').change(function () {
                $('#current_bonus').html('');
            });

            $('#bonusForm').submit(function (e) {
                e.preventDefault();
                let code = $('#bonus_code').val().trim();
                if (code === '') {
                    alert('Ju duhet të shkruani kodin për të parë bonusin.');
                    return;
                }
                $.post('process_bonus.php', $(this).serialize(), function (data) {
                    $('#current_bonus').html(data);
                });
            });
        });
    </script>
</body>

</html>