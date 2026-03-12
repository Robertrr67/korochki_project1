error_reporting(E_ALL);
ini_set('display_errors',1);
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест подключения к БД</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        h1 {
            color: #333;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>Тест подключения к базе данных "Корочки.есть"</h1>

    <?php
    // Проверяем, установлено ли соединение (переменная определена в config.php)
    if (!isset($db_conn) || !$db_conn) {
        echo '<div class="error">';
        echo '<strong>Ошибка:</strong> Подключение к базе данных отсутствует. Проверьте config.php и параметры соединения.';
        echo '</div>';
    } else {
        echo '<div class="success">';
        echo '<strong>Успех:</strong> Подключение к базе данных установлено!';
        echo '</div>';

        // --- 1. Выполняем запрос к таблице users ---
        $query = "SELECT id, login, full_name, phone, email, role, created_at FROM users ORDER BY id";
        $result = pg_query($db_conn, $query);

        if (!$result) {
            echo '<div class="error">';
            echo '<strong>Ошибка запроса к users:</strong> ' . pg_last_error($db_conn);
            echo '</div>';
        } else {
            $rows_count = pg_num_rows($result);
            echo "<p>Найдено пользователей: <strong>$rows_count</strong></p>";

            if ($rows_count > 0) {
                // Выводим данные в таблицу
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Логин</th>';
                echo '<th>ФИО</th>';
                echo '<th>Телефон</th>';
                echo '<th>Email</th>';
                echo '<th>Роль</th>';
                echo '<th>Дата регистрации</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($row = pg_fetch_assoc($result)) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['login']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['role']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<p>Таблица users пуста. Добавьте тестовые данные.</p>';
            }
            // Освобождаем ресурсы
            pg_free_result($result);
        }

        // --- 2. Дополнительная проверка связанных таблиц ---
        echo '<h2>Проверка связанных таблиц</h2>';

        // Проверяем таблицу payment_methods
        $query_pm = "SELECT * FROM payment_methods ORDER BY id";
        $result_pm = pg_query($db_conn, $query_pm);

        if ($result_pm && pg_num_rows($result_pm) > 0) {
            echo '<h3>Способы оплаты:</h3>';
            echo '<ul>';
            while ($row = pg_fetch_assoc($result_pm)) {
                echo '<li>' . htmlspecialchars($row['id']) . '. ' . htmlspecialchars($row['name']) . '</li>';
            }
            echo '</ul>';
            pg_free_result($result_pm);
        } else {
            echo '<p>Таблица payment_methods пуста или отсутствует.</p>';
        }

        // Проверяем количество заявок
        $query_app = "SELECT COUNT(*) as count FROM applications";
        $result_app = pg_query($db_conn, $query_app);

        if ($result_app) {
            $app_count_row = pg_fetch_assoc($result_app);
            $app_count = $app_count_row['count'] ?? 0;
            echo "<p>Количество заявок в базе: <strong>" . htmlspecialchars($app_count) . "</strong></p>";
            pg_free_result($result_app);
        } else {
            echo '<div class="error">';
            echo '<strong>Ошибка запроса к applications:</strong> ' . pg_last_error($db_conn);
            echo '</div>';
        }

        // Закрываем соединение
        pg_close($db_conn);
    }
    ?>

    <hr>
    <p><strong>Информация о подключении:</strong></p>
    <ul>
        <li>Хост: localhost</li>
        <li>Порт: 5432</li>
        <li>База данных: korochki_portal</li>
        <li>Пользователь: postgres (проверьте пароль в config.php)</li>
    </ul>
</body>
</html>