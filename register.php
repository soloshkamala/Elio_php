<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Реєстрація в ELIO</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Стилі для кастомного завантаження файлів */
        .file-upload-wrapper {
            background: #FFFFFF;
            border: 2px dashed #FF9EAA;
            border-radius: 18px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }

        .file-upload-wrapper:hover {
            background: #FFF0F2;
            transform: translateY(-2px);
        }

        .upload-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: #FF9EAA;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
        }

        #file-name-display {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .auth-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .register-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group input:not([type="checkbox"]) {
            width: 100%;
            padding: 15px;
            border-radius: 15px;
            border: 1px solid #F0F0F0;
            background-color: #F9F9F9;
            font-size: 1rem;
            outline: none;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            font-size: 0.95rem;
            color: #666;
            cursor: pointer;
        }
    </style>
</head>
<body class="welcome-bg">

<nav class="back-nav">
    <a href="welcome.php" class="btn-back">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Назад
    </a>
</nav>

<div class="auth-container">
    <div class="register-card">
        <img src="assets/img/ELIO_LOGO_WELCOME.png" alt="ELIO" style="width: 80px; margin-bottom: 10px;">
        <h2>Реєстрація</h2>
        <p style="color: #888; margin-bottom: 25px;">Приєднуйся до простору спокою</p>

        <form action="api/auth_handler.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="register">

            <div class="form-group">
                <input type="text" name="username" required placeholder="Логін (ім'я)">
            </div>

            <div class="form-group">
                <input type="email" name="email" required placeholder="Електронна пошта">
            </div>

            <div class="form-group">
                <input type="password" name="password" required placeholder="Пароль">
            </div>

            <label class="checkbox-group">
                <input type="checkbox" name="is_psychologist" id="psych-check" onchange="toggleDiploma()">
                Я психолог
            </label>

            <!-- Блок для завантаження диплома -->
            <div id="diploma-upload" style="display: none;">
                <p style="font-size: 0.85rem; margin-bottom: 12px; color: #D64E5F; font-weight: 500; text-align: left;">
                    Для реєстрації психолога необхідно надати диплом
                </p>

                <div class="file-upload-wrapper" onclick="document.getElementById('diploma-input').click();">
                    <div class="upload-content">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        <span id="file-name-display">Завантажити з галереї або файлів</span>
                    </div>
                    <input type="file" name="diploma" id="diploma-input" accept="image/*,.pdf" style="display: none;" onchange="updateFileName(this)">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; border: none; cursor: pointer; margin-top: 20px;">
                Зареєструватися
            </button>
        </form>

        <div class="login-link" style="margin-top: 20px; font-size: 0.9rem; color: #888;">
            Вже маєте акаунт? <a href="login.php" style="color: #FF9EAA; text-decoration: none; font-weight: 600;">Увійти</a>
        </div>
    </div>
</div>

<script>
    function toggleDiploma() {
        const isPsych = document.getElementById('psych-check').checked;
        const uploadBlock = document.getElementById('diploma-upload');
        const diplomaInput = document.getElementById('diploma-input');

        if (isPsych) {
            uploadBlock.style.display = 'block';
            diplomaInput.setAttribute('required', 'required');
        } else {
            uploadBlock.style.display = 'none';
            diplomaInput.removeAttribute('required');
        }
    }

    function updateFileName(input) {
        const display = document.getElementById('file-name-display');
        if (input.files && input.files[0]) {
            display.innerText = input.files[0].name;
            display.parentElement.style.color = "#333";
        } else {
            display.innerText = "Завантажити з галереї або файлів";
            display.parentElement.style.color = "#FF9EAA";
        }
    }
</script>

</body>
</html>