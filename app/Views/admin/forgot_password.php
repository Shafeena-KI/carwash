<!DOCTYPE html>
<html>
<head>

    <title>Forgot Password</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#dbeafe,#f0f9ff,#e0f2fe);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .forgot-container{
            width:100%;
            max-width:1000px;
            background:#fff;
            border-radius:35px;
            overflow:hidden;
            display:grid;
            grid-template-columns:1fr 1fr;
            box-shadow:0 20px 60px rgba(0,0,0,0.12);
        }

        .left-side{
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            color:#fff;
            padding:70px 50px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .left-side .logo{
            font-size:85px;
            margin-bottom:20px;
        }

        .left-side h1{
            font-size:45px;
            margin-bottom:20px;
            line-height:1.4;
        }

        .left-side p{
            font-size:18px;
            line-height:1.9;
            color:#e0f2fe;
        }

        .right-side{
            padding:70px 50px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .right-side h2{
            font-size:38px;
            color:#0f172a;
            margin-bottom:10px;
        }

        .subtitle{
            color:#64748b;
            margin-bottom:35px;
            font-size:16px;
            line-height:1.7;
        }

        .input-group{
            position:relative;
            margin-bottom:25px;
        }

        .input-group i{
            position:absolute;
            left:18px;
            top:18px;
            color:#64748b;
            font-size:18px;
        }

        .input-group input{
            width:100%;
            padding:16px 18px 16px 50px;
            border:1px solid #cbd5e1;
            border-radius:15px;
            font-size:16px;
            outline:none;
            transition:0.3s;
            font-family:'Poppins',sans-serif;
        }

        .input-group input:focus{
            border-color:#0ea5e9;
            box-shadow:0 0 0 4px rgba(14,165,233,0.12);
        }

        .send-btn{
            width:100%;
            padding:16px;
            border:none;
            border-radius:15px;
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            color:#fff;
            font-size:18px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
        }

        .send-btn:hover{
            transform:translateY(-3px);
            box-shadow:0 12px 25px rgba(37,99,235,0.25);
        }

        .back-link{
            display:inline-block;
            margin-top:25px;
            color:#0ea5e9;
            text-decoration:none;
            font-weight:500;
            transition:0.3s;
        }

        .back-link:hover{
            color:#2563eb;
        }

        @media(max-width:900px){

            .forgot-container{
                grid-template-columns:1fr;
            }

            .left-side{
                padding:50px 30px;
                text-align:center;
            }

            .left-side h1{
                font-size:36px;
            }

            .right-side{
                padding:50px 30px;
            }

        }

    </style>

</head>

<body>

<div class="forgot-container">

    <div class="left-side">

        <div class="logo">
            🔐
        </div>

        <h1>
            Reset Your Password
        </h1>

        <p>
            Enter your registered mobile number to receive
            an OTP verification code and securely reset
            your admin account password.
        </p>

    </div>

    <div class="right-side">

        <h2>
            Forgot Password
        </h2>

        <p class="subtitle">
            We will send a One-Time Password (OTP)
            to your registered mobile number.
        </p>

        <form method="post"
              action="<?= site_url('send-otp') ?>">

            <div class="input-group">

                <i class="bi bi-phone"></i>

                <input type="text"
                       name="mobile"
                       placeholder="Enter Mobile Number"
                       required>

            </div>

            <button type="submit"
                    class="send-btn">

                Send OTP

            </button>

        </form>

        <a href="<?= site_url('admin') ?>"
           class="back-link">

            ← Back to Login

        </a>

    </div>

</div>

</body>
</html>