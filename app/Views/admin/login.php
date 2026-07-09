<!DOCTYPE html>
<html>

<head>

    <title>U Turn Carwash Admin Login</title>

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

        .login-container {
            width: 100%;
            max-width: 1100px;
            background: #fff;
            border-radius: 35px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        .left-side {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            padding: 70px 50px;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }


        .left-side .logo {
            text-align: left;
            margin-bottom: 20px;
        }

        .left-side .logo img {
            width: 350px;
            height: auto;
            margin: 0 auto -50px;

        }

        .left-side h1 {
            font-size: 48px;
            margin-bottom: 20px;
            line-height: 1.3;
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

        .right-side .subtitle {
            color: #64748b;
            margin-bottom: 35px;
            font-size: 16px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group i {
            position: absolute;
            top: 18px;
            left: 18px;
            color: #64748b;
            font-size: 18px;
        }

        .input-group input {
            width: 100%;
            padding: 16px 18px 16px 50px;
            border: 1px solid #cbd5e1;
            border-radius: 15px;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .input-group input:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.12);
        }

        .login-btn {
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
            margin-top: 10px;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.25);
        }

        .forgot-link {
            display: inline-block;
            margin-top: 25px;
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .forgot-link:hover {
            color: #2563eb;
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

            .login-container {
                grid-template-columns: 1fr;
            }

            .left-side {
                padding: 50px 30px;
                text-align: center;
            }

            .left-side h1 {
                font-size: 38px;
            }

            .right-side {
                padding: 50px 30px;
            }

        }
    </style>

</head>

<body>

    <div class="login-container">

        <div class="left-side">

            <div class="logo">
                <img src="<?= base_url('uploads/carimage.png') ?>" alt="U Turn Carwash Logo">
            </div>

            <h1>
                Welcome to <br>
                U Turn Carwash
            </h1>

            <p>
                Manage customer reviews, monitor service quality,
                and improve customer satisfaction with the professional
                U Turn Carwash feedback management system.
            </p>

        </div>

        <div class="right-side">

            <h2>
                Admin Login
            </h2>

            <p class="subtitle">
                Sign in to continue to dashboard
            </p>

            <?php if (session()->getFlashdata('error')) { ?>

                <div class="error-message">

                    <?= session()->getFlashdata('error') ?>

                </div>

            <?php } ?>

            <form method="post" action="<?= site_url('admin/check-login') ?>">

                <div class="input-group">

                    <i class="bi bi-envelope"></i>

                    <input type="email" name="email" placeholder="Enter Email Address" required>

                </div>

                <div class="input-group">

                    <i class="bi bi-lock"></i>

                    <input type="password" name="password" placeholder="Enter Password" required>

                </div>

                <button type="submit" class="login-btn">

                    Login

                </button>

            </form>

            <a href="<?= base_url('forgot-password') ?>" class="forgot-link">

                Forgot Password?

            </a>

        </div>

    </div>

</body>

</html>