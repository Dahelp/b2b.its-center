<!DOCTYPE html>
<html lang="ru">
<head>
	<meta name="csrf-token" content="<?= htmlspecialchars(\app\helpers\RequestGuard::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
	<base href="<?=PATH?>/">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>ИТС-Центр B2B продажи</title>
	<meta name="description" content="" />
	<meta name="keywords" content="" />
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
	<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
	<link rel="icon" href="images/favicon.svg" type="image/svg" />
    <link rel="shortcut icon" href="images/favicon.svg" type="image/svg" />
	<link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/login.css" type="text/css" media="all" />	
	<meta name="geo.placename" content="ул. Комунальная, 26, стр. 2, Климовск, Московская область, Россия, 142184" />
	<meta name="geo.position" content="55.360413;37.562371" />
	<meta name="geo.region" content="RU-Московская область" />
	<meta name="ICBM" content="55.360413, 37.562371" />
	<?php $options = \R::getAll("SELECT znachenie, alt_name FROM options WHERE tip = 'Оформление'");
		foreach($options as $option){
			$znachenie = $option["znachenie"];
			$alt_name = $option["alt_name"];
			eval('$$alt_name = "$znachenie";');
		}

	?>
		<style type="text/css">	
			:root {
				--body: <?php if(!empty($body_background)) { echo "".$body_background.""; }else{ echo "#fff"; } ?>;
				--category: <?php if(!empty($font_background)) { echo "".$font_background.""; }else{ echo "#f2f3f8"; } ?>;
				--footer: <?php if(!empty($main_background)) { echo "".$main_background.""; }else{ echo "#2d2d39"; } ?>;
				--a: <?php if(!empty($a_background)) { echo "".$a_background.""; }else{ echo "#000"; } ?>;
				--blue: #007bff;
				--indigo: #6610f2;
				--purple: #6f42c1;
				--pink: #e83e8c;
				--red: #dc3545;
				--orange: #fd7e14;
				--yellow: #ffc107;
				--green: #28a745;
				--teal: #20c997;
				--cyan: #17a2b8;
				--white: #fff;
				--gray: #6c757d;
				--gray-dark: #343a40;
				--primary: #C0392B;
				--hov-primary: #C0392B;
				--soft-primary: rgba(230,46,4,0.15);
				--secondary: #8f97ab;
				--soft-secondary: rgba(143, 151, 171, 0.15);
				--success: #198754;
				--soft-success: rgba(10, 187, 117, 0.15);
				--info: #25bcf1;
				--soft-info: rgba(37, 188, 241, 0.15);
				--warning: #ffc519;
				--soft-warning: rgba(255, 197, 25, 0.15);
				--danger: <?php if(!empty($knp_background)) { echo "".$knp_background.""; }else{ echo "#ef486a"; } ?>;
				--soft-danger: rgba(239, 72, 106, 0.15);
				--light: #f2f3f8;
				--dark: #111723;
				--soft-dark: rgba(42, 50, 66, 0.15);
				--breakpoint-xs: 0;
				--breakpoint-sm: 576px;
				--breakpoint-md: 768px;
				--breakpoint-lg: 992px;
				--breakpoint-xl: 1200px;
				--font-family-sans-serif: -apple-system, BlinkMacSystemFont, "Segoe UI",
					Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif,
					"Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol",
					"Noto Color Emoji";
				--font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas,
					"Liberation Mono", "Courier New", monospace;
			}
		</style>

</head>
<body class="hold-transition login-page">
	<?php if (!empty($error)): ?>
		<div class="alert alert-danger">
			<?php echo $error; ?>
		</div>
	<?php endif; ?>
<div id="root">
	<div class="app ant-layout">		
		<div class="ant-layout-content">
			<div class="Login ant-layout">
				<div class="Login__form">
					<div class="Login__logo">
						<img src="../images/logo.png" alt="ИТС-Центр">
					</div>
					<div class="ant-spin-nested-loading">
						<div class="ant-spin-container">
							
							<!-- Форма авторизации -->
							<div id="loginForm">
								<form action="/user/login" method="post">
									<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\app\helpers\RequestGuard::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
									<div class="ant-row Login__form-row">
										<span class="ant-input-affix-wrapper">
											<span class="ant-input-prefix"><i class="anticon anticon-user"></i></span>
											<input placeholder="E-mail пользователя" type="text" name="email" class="ant-input" id="loginEmail">
										</span>
									</div>
									<div class="ant-row Login__form-row">
										<span class="ant-input-affix-wrapper">
											<span class="ant-input-prefix"><i class="anticon anticon-lock"></i></span>
											<input placeholder="Пароль" type="password" name="password" class="ant-input" id="loginPassword" autocomplete="current-password" style="padding-right:40px">
                                            <button type="button" class="reset-eye" id="loginPasswordEye" aria-label="Показать пароль" aria-pressed="false"></button>
										</span>
									</div>
									<div class="ant-row Login__form-row">
										<button disabled type="submit" class="ant-btn Login__form-button ant-btn-primary" id="loginButton">
											<span>Войти</span>
										</button>
									</div>
								</form>
								<div class="ant-divider ant-divider-horizontal ant-divider-with-text">
									<span class="ant-divider-inner-text">Забыли пароль?</span>
								</div>
								<div style="text-align: center;">
									<a href="#" id="showRecoverForm">Восстановление пароля</a>
								</div>
							</div>

							<!-- Форма восстановления пароля (скрыта по умолчанию) -->
							<div id="recoverForm" style="display: none;">
								<form action="/user/recover" method="post">
									<input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\app\helpers\RequestGuard::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
									<div class="ant-row Login__form-row">
										<input type="email" name="email" placeholder="E-mail пользователя" class="ant-input" id="recoverEmail">
									</div>
									<br>
									<div class="ant-row Login__form-row">
										<button disabled type="submit" class="ant-btn Login__form-button ant-btn-primary" id="recoverButton">
											<span>Восстановить пароль</span>
										</button>
									</div>
								</form>
								<div class="ant-divider ant-divider-horizontal"></div>
								<div style="text-align: center;">
									<a href="#" id="showLoginForm">Вернуться к авторизации</a>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function() {
		const loginForm = document.getElementById('loginForm');
		const recoverForm = document.getElementById('recoverForm');
		const showRecoverForm = document.getElementById('showRecoverForm');
		const showLoginForm = document.getElementById('showLoginForm');

		const loginEmail = document.getElementById('loginEmail');
		const loginPassword = document.getElementById('loginPassword');
		const loginButton = document.getElementById('loginButton');

		const recoverEmail = document.getElementById('recoverEmail');
		const recoverButton = document.getElementById('recoverButton');

		// Функция проверки ввода для включения кнопки "Войти"
		function checkLoginInputs() {
			if (loginEmail.value.trim() !== '' && loginPassword.value.trim() !== '') {
				loginButton.removeAttribute('disabled');
			} else {
				loginButton.setAttribute('disabled', 'disabled');
			}
		}

		// Функция проверки ввода для включения кнопки "Восстановить пароль"
		function checkRecoverInputs() {
			if (recoverEmail.value.trim() !== '') {
				recoverButton.removeAttribute('disabled');
			} else {
				recoverButton.setAttribute('disabled', 'disabled');
			}
		}

		// Слушатели событий для авторизации
		loginEmail.addEventListener('input', checkLoginInputs);
		loginPassword.addEventListener('input', checkLoginInputs);

		// Слушатели событий для восстановления пароля
		recoverEmail.addEventListener('input', checkRecoverInputs);

		// Переключение на форму восстановления пароля
		showRecoverForm.addEventListener('click', function(event) {
			event.preventDefault();
			loginForm.style.display = 'none';
			recoverForm.style.display = 'block';
		});

		// Переключение обратно на форму авторизации
		showLoginForm.addEventListener('click', function(event) {
			event.preventDefault();
			recoverForm.style.display = 'none';
			loginForm.style.display = 'block';
		});
	});
</script>
<?php if (!empty($_GET['token'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            window.resetToken = <?= json_encode((string)$_GET['token'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            try { sessionStorage.setItem("reset_token", window.resetToken); } catch (e) { /* Ссылка работает и без хранилища браузера. */ }
            window.history.replaceState({}, document.title, window.location.pathname);
            showResetPasswordForm();
        });
    </script>
<?php endif; ?>
<style>
    #loginForm .ant-input-affix-wrapper { position: relative; }
    #loginForm .reset-eye { position: absolute; z-index: 3; right: 4px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; justify-content: center; width: 32px; height: 30px; padding: 0; border: 0; background: #fff; color: #64748b; cursor: pointer; }
    .reset-eye:focus-visible { outline: 2px solid #4078c0; outline-offset: -2px; }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('loginPasswordEye');
        if (!button) return;
        button.innerHTML = resetEyeIcon();
        button.addEventListener('click', function () {
            const input = document.getElementById('loginPassword');
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            button.setAttribute('aria-label', reveal ? 'Скрыть пароль' : 'Показать пароль');
        });
    });
	function showResetPasswordForm() {
    const loginForm = document.getElementById("loginForm");
    if (!loginForm) return; 

    loginForm.innerHTML = `
        <form id="resetPasswordForm" novalidate>
            <h2 style="font-size:20px;margin:0 0 16px">Новый пароль</h2>
            <div class="ant-row Login__form-row">
                <span class="ant-input-affix-wrapper">
                    <span class="ant-input-prefix"><i class="anticon anticon-lock"></i></span>
                    <input aria-label="Новый пароль" aria-describedby="passwordRequirements" placeholder="Новый пароль" type="password" name="password" class="ant-input" id="resetPassword" autocomplete="new-password" style="padding-right:40px">
                    <button type="button" class="reset-eye" data-target="resetPassword" aria-label="Показать новый пароль" aria-pressed="false">${resetEyeIcon()}</button>
                </span>
            </div>
            <ul id="passwordRequirements" style="padding-left:20px;font-size:13px;margin:0 0 16px;line-height:1.6">
                <li data-rule="length">От 8 символов (не более 72 байт)</li>
                <li data-rule="upper">Заглавная латинская буква A–Z</li>
                <li data-rule="lower">Строчная латинская буква a–z</li>
                <li data-rule="digit">Цифра 0–9</li>
                <li data-rule="special">Спецсимвол, например ! @ # $ % &amp; *</li>
            </ul>
            <div class="ant-row Login__form-row">
                <span class="ant-input-affix-wrapper">
                    <input aria-label="Повторите пароль" placeholder="Повторите пароль" type="password" class="ant-input" id="resetPasswordConfirm" autocomplete="new-password" style="padding-right:40px">
                    <button type="button" class="reset-eye" data-target="resetPasswordConfirm" aria-label="Показать повтор пароля" aria-pressed="false">${resetEyeIcon()}</button>
                </span>
            </div>
            <p id="resetPasswordMatch" aria-live="polite" style="font-size:13px"></p>
            <p id="resetPasswordMessage" role="status" aria-live="polite" style="color:#b42318;white-space:normal"></p>
            <div class="ant-row Login__form-row">
                <button disabled type="submit" class="ant-btn Login__form-button ant-btn-primary" id="resetPasswordButton">
                    <span>Сохранить пароль</span>
                </button>
            </div>
        </form>
        <div id="resetPasswordFooter">
        <div class="ant-divider ant-divider-horizontal"></div>
        <div style="text-align: center;">
            <a href="/">Вернуться ко входу</a>
        </div>
        </div>
    `;

    // Добавляем обработчик ввода для активации кнопки
    document.getElementById("resetPassword").addEventListener("input", checkResetPasswordInput);
    document.getElementById("resetPasswordConfirm").addEventListener("input", checkResetPasswordInput);
    document.querySelectorAll('.reset-eye').forEach(button => button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.target);
        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(reveal));
        button.setAttribute('aria-label', reveal ? 'Скрыть пароль' : 'Показать пароль');
    }));
    
    // Добавляем обработчик отправки формы
    document.getElementById("resetPasswordForm").addEventListener("submit", function(e) {
        e.preventDefault();
        submitNewPassword();
    });
}

// Функция активации кнопки при вводе пароля
function resetEyeIcon() {
    return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
}
function resetPasswordRules(password) {
    return {
        length: Array.from(password).length >= 8 && new TextEncoder().encode(password).length <= 72,
        upper: /[A-Z]/.test(password), lower: /[a-z]/.test(password),
        digit: /[0-9]/.test(password), special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
    };
}
function checkResetPasswordInput() {
    const resetPassword = document.getElementById("resetPassword").value;
    const resetPasswordButton = document.getElementById("resetPasswordButton");

    const confirm = document.getElementById('resetPasswordConfirm');
    const rules = resetPasswordRules(resetPassword);
    Object.entries(rules).forEach(([rule, valid]) => {
        const item = document.querySelector(`[data-rule="${rule}"]`);
        item.style.color = valid ? '#167044' : '#666';
        item.style.listStyleType = valid ? '"✓  "' : 'disc';
    });
    const match = confirm.value === resetPassword;
    const feedback = document.getElementById('resetPasswordMatch');
    feedback.textContent = confirm.value ? (match ? 'Пароли совпадают' : 'Пароли не совпадают') : '';
    feedback.style.color = match ? '#167044' : '#b42318';
    confirm.setAttribute('aria-invalid', String(Boolean(confirm.value) && !match));
    resetPasswordButton.disabled = resetPasswordButton.dataset.busy === 'true' || !Object.values(rules).every(Boolean) || !confirm.value || !match;
}

async function submitNewPassword() {
    const password = document.getElementById("resetPassword").value;
    let token = window.resetToken;
    try { token = token || sessionStorage.getItem('reset_token'); } catch (e) {}
    const button = document.getElementById('resetPasswordButton');
    const message = document.getElementById('resetPasswordMessage');
    if (button.dataset.busy === 'true') return;
    message.textContent = '';

    if (!password.trim()) {
        message.textContent = 'Введите пароль!';
        return;
    }

    if (!Object.values(resetPasswordRules(password)).every(Boolean) || password !== document.getElementById('resetPasswordConfirm').value) {
        message.textContent = 'Выполните требования к паролю и повторите его без изменений.';
        return;
    }
    if (!token || !/^[a-f0-9]{100}$/.test(token)) {
        message.textContent = 'Ссылка восстановления отсутствует. Откройте ссылку из письма или запросите новую.';
        return;
    }
    button.dataset.busy = 'true';
    button.disabled = true;
    button.querySelector('span').textContent = 'Сохраняем…';
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 20000);
    try {
    const response = await fetch('/user/recover-pass', {
        method: "POST",
        signal: controller.signal,
        headers: { "Content-Type": "application/x-www-form-urlencoded", "Accept": "application/json" },
        body: new URLSearchParams({password, password_confirm: document.getElementById('resetPasswordConfirm').value, token}).toString()
    });
    let data;
    try { data = await response.json(); } catch (e) {
        throw new Error(`Сервер вернул некорректный ответ (HTTP ${response.status}). Попробуйте войти с новым паролем; если не получится — повторите восстановление.`);
    }
    if (!response.ok || data.success !== true) throw new Error(data.error || `Не удалось сохранить пароль (HTTP ${response.status}).`);
    try { sessionStorage.removeItem('reset_token'); } catch (e) {}
    window.resetToken = null;
    document.getElementById('resetPasswordFooter').hidden = true;
    document.getElementById('resetPasswordForm').innerHTML = '<p role="status" style="color:#167044">Пароль успешно изменён. Теперь войдите с новым паролем.</p><a class="ant-btn ant-btn-primary" href="/">Перейти ко входу</a>';
    } catch (error) {
        message.textContent = error.name === 'AbortError' ? 'Сервер не ответил вовремя. Попробуйте войти с новым паролем; если не получится — повторите восстановление.' : error.message;
    } finally {
        clearTimeout(timeout);
        button.dataset.busy = 'false';
        button.querySelector('span').textContent = 'Сохранить пароль';
        if (document.getElementById('resetPasswordConfirm')) checkResetPasswordInput();
    }
}

</script>
<script src="js/main-b2b.js"></script>
</body>
</html>
