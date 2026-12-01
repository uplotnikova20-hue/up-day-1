<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>анкета абитуриента</title>
</head>
<body>
    <form method="POST" action="">
        <label for="fullname">ФИО:</label>
            <input type="text" name="fullname" id="fullname" value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="age">возраст:</label>
            <input type="number" name="age" id="age" value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="lang">любимый язык программирования:</label>
            <select name="lang" id="lang">
                <option value="">выберите язык</option>
                <?php
                $languages = ['PHP', 'Python', 'JavaScript', 'C++'];
                $selectedLang = $_POST['lang'] ?? '';
                foreach ($languages as $lang) {
                    $selected = ($selectedLang === $lang) ? 'selected' : '';
                    echo "<option value=\"{$lang}\" {$selected}>{$lang}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <input type="checkbox" name="agree" id="agree" <?= isset($_POST['agree']) ? 'checked' : '' ?>>
            <label for="agree" class="inline-label">согласен на обработку данных</label>
        </div>

        <button type="submit">отправить анкету</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname = trim($_POST['fullname'] ?? '');
        $age = (int)($_POST['age'] ?? 0);
        $lang = $_POST['lang'] ?? '';
        $isAgreed = isset($_POST['agree']);

        $errors = [];

        if ($fullname === '' || $lang === '') {
            $errors[] = 'пожалуйста, заполните все поля анкеты (ФИО и язык программирования)';
        }

        if ($age < 14) {
            $errors[] = 'возраст не указан или меньше 14 лет';
        }

        if (!$isAgreed) {
            $errors[] = 'без согласия анкета не принимается';
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<p style=\"color:red\">{$error}</p>";
            }
        } else {
            $safeName = htmlspecialchars($fullname);
            $safeAge = htmlspecialchars((string)$age);
            $safeLang = htmlspecialchars($lang);

            echo '<div class="card">';
            echo '<h3>анкета принята</h3>';
            echo "<p>имя: {$safeName}</p>";
            echo "<p>возраст:> {$safeAge}</p>";
            echo "<p>любимый язык: {$safeLang}</p>";

            if ($lang === 'PHP') {
                echo '<p>хороший выбор</p>';
            }

            echo '</div>';
        }
    }
    ?>
</body>
</html>
