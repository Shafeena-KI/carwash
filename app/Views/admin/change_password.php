<!DOCTYPE html>
<html>

<head>

    <title>Change Password</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #dbeafe, #f0f9ff, #e0f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .password-container {
            width: 100%;
            max-width: 1050px;
            background: #fff;
            border-radius: 35px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        .left-side {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #fff;
            padding: 70px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-side .logo {
            font-size: 90px;
            margin-bottom: 20px;
        }

        .left-side h1 {
            font-size: 46px;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .left-side p {
            font-size: 18px;
            line-height: 1.9;
            color: #e0f2fe;
        }

        .right-side {
            padding: 70px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-side h2 {
            font-size: 38px;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 35px;
            font-size: 16px;
            line-height: 1.8;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
            width: 100%;
        }

        .password-group {
            position: relative;
        }

        .input-group i.input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 18px;
            z-index: 2;
        }

        .input-group input {
            width: 100%;
            height: 58px;
            padding: 0 55px 0 52px;
            border: 1px solid #cbd5e1;
            border-radius: 15px;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
            background: #fff;
        }

        .input-group input:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.12);
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            font-size: 20px;
            z-index: 2;
            transition: 0.3s;
        }

        .toggle-password:hover {
            color: #0ea5e9;
        }

        .update-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #fff;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .update-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.25);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #2563eb;
        }

        .success-message {
            background: #dcfce7;
            color: #15803d;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        @media(max-width:900px) {

            .password-container {
                grid-template-columns: 1fr;
            }

            .left-side {
                padding: 50px 30px;
                text-align: center;
            }

            .left-side h1 {
                font-size: 36px;
            }

            .right-side {
                padding: 50px 30px;
            }

        }
    </style>

</head>

<body>

    <div class="password-container">

        <div class="left-side">

            <div class="logo">
                🔑
            </div>

            <h1>
                Create New Password
            </h1>

            <p>
                Verify your OTP and set a new secure password
                for your U Turn Carwash admin account.
                Keep your dashboard protected and secure.
            </p>

        </div>

        <div class="right-side">

            <h2>
                Change Password
            </h2>

            <p class="subtitle">
                Enter the OTP sent to your mobile number
                and create a new password.
            </p>

            <?php if (session()->getFlashdata('success')) { ?>

                <div class="success-message">

                    <?= session()->getFlashdata('success') ?>

                </div>

            <?php } ?>

            <?php if (session()->getFlashdata('error')) { ?>

                <div class="error-message">

                    <?= session()->getFlashdata('error') ?>

                </div>

            <?php } ?>

            <form method="post" action="<?= site_url('update-password') ?>">

                <div class="input-group">

                    <i class="bi bi-shield-lock input-icon"></i>

                    <input type="text" name="otp" placeholder="Enter OTP" required>

                </div>

                <div class="input-group password-group">

                    <i class="bi bi-lock input-icon"></i>

                    <input type="password" name="password" id="password" placeholder="Enter New Password" required>

                    <span class="toggle-password" onclick="togglePassword()">

                        <i class="bi bi-eye-slash" id="toggleIcon"></i>

                    </span>

                </div>

                <button type="submit" class="update-btn">

                    Update Password

                </button>

            </form>

            <a href="<?= site_url('admin') ?>" class="back-link">

                ← Back to Login

            </a>

        </div>

    </div>
    <script>

        function togglePassword() {
            let passwordField =
                document.getElementById('password');

            let toggleIcon =
                document.getElementById('toggleIcon');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';

                toggleIcon.classList.remove('bi-eye-slash');

                toggleIcon.classList.add('bi-eye');
            }
            else {
                passwordField.type = 'password';

                toggleIcon.classList.remove('bi-eye');

                toggleIcon.classList.add('bi-eye-slash');
            }
        }

    </script>

</body>

</html>