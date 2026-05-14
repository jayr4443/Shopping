<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CBK E-Shopping - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url('https://www.transparenttextures.com/patterns/cartographer.png');
            background-color: #fff8f0;
            background-size: cover;
            background-repeat: repeat;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-box {
            background-color: #ffffffcc;
            backdrop-filter: blur(8px);
            border-radius: 1.5rem;
            box-shadow: 0 0 30px rgba(183, 28, 28, 0.2);
            padding: 2.5rem 3rem;
            max-width: 480px;
            width: 100%;
            text-align: center;
            border: 2px solid #b71c1c;
        }

        .icon-box {
            font-size: 3rem;
            color: #b71c1c;
            margin-bottom: 1rem;
        }

        .brand-name {
            font-size: 2rem;
            font-weight: 900;
            color: #b71c1c;
            text-shadow: 1px 1px 0 #ffd700;
        }

        .subtitle {
            color: #7c0a02;
            font-size: 0.95rem;
            margin-bottom: 1.8rem;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #b71c1c;
        }

        .btn-shop {
            background-color: #b71c1c;
            color: #ffd700;
            font-weight: 600;
            border: 2px solid #ffd700;
            transition: all 0.3s ease;
        }

        .btn-shop:hover {
            background-color: #9a0007;
            color: white;
        }

        .footer {
            font-size: 0.9rem;
            margin-top: 1.5rem;
            color: #6c757d;
        }

        .footer a {
            color: #b71c1c;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            color: #d32f2f;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Login Form -->
    <div class="login-container" id="login-container">
        <div class="login-box">
            <div class="icon-box">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="brand-name">CBK E-Shopping</div>
            <p class="subtitle">Welcome back! Let’s get shopping ??</p>

            <form id="loginForm">
                <div class="mb-3 text-start">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="un" required placeholder="e.g. jbatac" />
                </div>

                <div class="mb-3 text-start">
                    <label for="password" class="form-label d-flex justify-content-between">
                        Password
                        <a href="#" class="text-muted small">Forgot?</a>
                    </label>
                    <input type="password" class="form-control" id="password" name="up" required placeholder="••••••••" />
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-shop btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                </div>
            </form>

            <div id="alert-box" class="alert d-none mt-4 text-center" role="alert"></div>

            <div class="footer mt-4">
                <!-- New to CBK? <a href="#" id="show-register">Create an account</a> -->
            </div>
        </div>
    </div>

 

    <script src="assets/plugins/jquery.min.js" type="text/javascript"></script>
    <!-- <script src="assets/plugins/jquery-migrate.min.js" type="text/javascript"></script>
  <script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
  <script src="assets/corporate/scripts/back-to-top.js" type="text/javascript"></script>
  <script src="assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script> -->
    <!-- END CORE PLUGINS -->
    <!-- <script src="assets/todo/js_login.js"></script> -->
    <!-- <script src="js/js_login.js"></script> -->
<script src="theme/assets/corporate/scripts/todo/js_login.js" type="text/javascript"></script>


    <script>
        // $.ajax({
        //     url: "includes/query/q_item_list.php",
        //     type: "POST",
        //     data: formData,
        //     processData: false,
        //     contentType: false,
        //     beforeSend: function() {
        //         $("#upload-btn").prop("disabled", true).text("Uploading...");
        //     },
        //     success: function(response) {
        //         console.log(response);
        //         $("#upload-btn").prop("disabled", false).text("Upload");
        //         $("#bulk-upload-modal").modal("hide");

        //         // Show a success alert (toastr or alert)
        //         alert("Bulk upload successful!");

        //         // Optionally refresh the list
        //         // $('#your-list-id').load('your_list.php');
        //     },
        //     error: function() {
        //         $("#upload-btn").prop("disabled", false).text("Upload");
        //         alert("Error uploading file. Please try again.");
        //     },
        // });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>