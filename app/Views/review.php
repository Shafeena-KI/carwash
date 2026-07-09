<!DOCTYPE html>
<html>

<head>

    <title>U Turn Carwash Review</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc, #dbeafe, #e0f2fe);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* padding: 40px 20px; */
            overflow-y: auto;
        }

        .main-container {
            width: 100%;
            max-width: 1400px;
            text-align: center;
            padding: 20px;
        }

        .logo img {
            width: 500px;
            height: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto -65px;
            /* negative bottom margin removes gap */
        }

        h1 {
            color: #0f172a;
            font-size: 60px;
            font-weight: 630;
            margin-top: 0;
            margin-bottom: 10px;
            line-height: 1;
        }

        .subtitle {
            color: #475569;
            font-size: 28px;
            margin-top: 0;
            margin-bottom: 50px;
        }

        .emoji-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .emoji-card {
            width: 190px;
            transition: 0.3s;
            cursor: pointer;
        }

        .emoji-face {
            width: 190px;
            height: 190px;
            margin: auto;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 115px;
            border: 8px solid #ffffff;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
            transition: 0.3s;
        }

        .emoji-card:hover {
            transform: translateY(-15px) scale(1.08);
        }

        .emoji-card:hover .emoji-face {
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.45);
        }

        .excellent {
            background: #22c55e;
        }

        .verygood {
            background: #84cc16;
        }

        .good {
            background: #facc15;
        }

        .poor {
            background: #fb923c;
        }

        .bad {
            background: #ef4444;
        }

        .rating-text {
            color: #0f172a;
            font-size: 24px;
            font-weight: 600;
            margin-top: 20px;
        }

        .stars {
            color: #facc15;
            font-size: 35px;
            margin-top: 12px;
            letter-spacing: 5px;
        }

        #reviewForm {
            display: none;
            width: 100%;
            max-width: 550px;
            margin: 20px auto 0;
            animation: fadeIn 0.5s ease;
        }

        input,
        textarea {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 18px;
            margin-top: 18px;
            font-size: 18px;
            font-family: 'Poppins', sans-serif;
            outline: none;
        }

        textarea {
            height: 150px;
            resize: none;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: #0ea5e9;
            color: #fff;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }

        button:hover {
            background: #0284c7;
            transform: scale(1.03);
        }

        .selected-rating {
            color: #38bdf8;
            font-size: 23px;
            font-weight: 600;
            margin-top: 20px;
        }

        .thank-you {
            display: none;
            width: 100%;
            height: 100vh;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            animation: fadeIn 0.5s ease;
            padding: 20px;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: #22c55e;
            color: #fff;
            border-radius: 50%;
            font-size: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.3);
        }

        .thank-you h2 {
            color: #0f172a;
            font-size: 58px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .thank-you p {
            color: #475569;
            font-size: 30px;
            margin: 8px 0;
        }

        .sub-text {
            font-size: 26px;
        }

        .visit-again {
            margin-top: 25px;
            font-size: 28px;
            font-weight: 600;
            color: #0f172a;
        }

        @keyframes fadeIn {

            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        @media(max-width:768px) {

            body {
                overflow: auto;
            }

            h1 {
                font-size: 40px;
            }

            .subtitle {
                font-size: 18px;
                margin-bottom: 40px;
            }

            .emoji-container {
                gap: 20px;
            }

            .emoji-card {
                width: 140px;
            }

            .emoji-face {
                width: 120px;
                height: 120px;
                font-size: 70px;
            }

            .rating-text {
                font-size: 18px;
            }

            .stars {
                font-size: 22px;
            }

            .thank-you h2 {
                font-size: 50px;
            }

            .thank-you p {
                font-size: 22px;
            }

        }
    </style>

</head>

<body>

    <div class="main-container" id="reviewSection">

        <div class="logo">
            <img src="<?= base_url('uploads/carimage.png') ?>">


            <h1>U Turn Carwash</h1>

            <p class="subtitle">
                How Was Your Service Experience?
            </p>
        </div>

        <div class="emoji-container">

            <div class="emoji-card" onclick="selectRating('Excellent')">

                <div class="emoji-face excellent">
                    🤩
                </div>

                <div class="rating-text">
                    Excellent
                </div>

                <div class="stars">
                    ★★★★★
                </div>

            </div>

            <div class="emoji-card" onclick="selectRating('Very Good')">

                <div class="emoji-face verygood">
                    😀
                </div>

                <div class="rating-text">
                    Very Good
                </div>

                <div class="stars">
                    ★★★★☆
                </div>

            </div>

            <div class="emoji-card" onclick="selectRating('Good')">

                <div class="emoji-face good">
                    🙂
                </div>

                <div class="rating-text">
                    Good
                </div>

                <div class="stars">
                    ★★★☆☆
                </div>

            </div>

            <div class="emoji-card" onclick="selectRating('Poor')">

                <div class="emoji-face poor">
                    😕
                </div>

                <div class="rating-text">
                    Poor
                </div>

                <div class="stars">
                    ★★☆☆☆
                </div>

            </div>

            <div class="emoji-card" onclick="selectRating('Bad')">

                <div class="emoji-face bad">
                    😡
                </div>

                <div class="rating-text">
                    Very Bad
                </div>

                <div class="stars">
                    ★☆☆☆☆
                </div>

            </div>

        </div>

        <div class="selected-rating" id="selectedText">
        </div>

        

        <form id="reviewForm">

            <input type="hidden" name="rating" id="rating">

            <input type="text" name="mobile" placeholder="Enter Mobile Number" required>

            <textarea name="comment" placeholder="Tell us why you selected this review..." required></textarea>

            <button type="submit">
                Submit Review
            </button>

        </form>

    </div>

    <div class="thank-you" id="thankYouSection">

        <div class="success-icon">✓</div>

        <h2>Thank You!</h2>

        <p>Your feedback has been submitted successfully.</p>

        <p class="sub-text">
            We appreciate your visit to U Turn Carwash.
        </p>

        <p class="visit-again">
            We look forward to serving you again 🚘
        </p>

    </div>

    <script>

        function selectRating(rating) {
            document.getElementById('reviewForm').style.display = 'block';

            document.getElementById('rating').value = rating;

            document.getElementById('selectedText').innerHTML =
                "Selected Review : " + rating;

            document.getElementById('reviewForm')
                .scrollIntoView({
                    behavior: 'smooth'
                });
        }

        document.getElementById('reviewForm')
            .addEventListener('submit', function (e) {

                e.preventDefault();

                let formData = new FormData(this);

                fetch("<?= base_url('save-review') ?>", {

                    method: 'POST',

                    body: formData

                })

                    .then(data => {

                        let rating = document.getElementById('rating').value;

                        document.getElementById('reviewSection').style.display = 'none';

                        document.getElementById('thankYouSection').style.display = 'flex';

                        // Change message for Poor & Very Bad
                        if (rating === 'Poor' || rating === 'Bad') {

                            document.querySelector('#thankYouSection h2').innerHTML =
                                "Thank You!";

                            document.querySelector('#thankYouSection p').innerHTML =
                                "We are sorry your experience did not meet expectations.";

                            document.querySelector('.sub-text').innerHTML =
                                "Our team will review your feedback and work to improve our service.";

                            document.querySelector('.visit-again').innerHTML =
                                "Our support team may contact you shortly.";

                            document.querySelector('.success-icon').innerHTML = "⚠️";
                            document.querySelector('.success-icon').style.background = "#f59e0b";
                        }

                        // setTimeout(function () {
                        //     window.location.reload();
                        // }, 4000);

                    });

            });

    </script>

</body>

</html>