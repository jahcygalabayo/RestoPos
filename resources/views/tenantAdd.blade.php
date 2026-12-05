<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestoPOS | Add New Client</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fa;
            color: #253047;
        }

        .topbar {
            background: #17243a;
            color: #fff;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
        }

        .brand span {
            color: #62d6b2;
        }

        .topbar-label {
            color: #c4ccda;
            font-size: 13px;
        }

        .container {
            width: 90%;
            max-width: 850px;
            margin: 40px auto;
        }

        .back-link {
            display: inline-block;
            color: #087f6a;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .back-link:hover {
            color: #066653;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 28px;
            color: #17243a;
        }

        .page-heading p {
            margin: 0;
            color: #778197;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-card {
            background: #fff;
            border: 1px solid #e8ecf2;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
        }

        .section-title {
            font-size: 17px;
            color: #17243a;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .section-description {
            color: #8992a3;
            font-size: 13px;
            margin: 0 0 24px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #46536a;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .required {
            color: #d14d4d;
        }

        input {
            width: 100%;
            min-height: 45px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            padding: 11px 13px;
            font-size: 14px;
            color: #253047;
            background: #fff;
            outline: none;
        }

        input:focus {
            border-color: #087f6a;
            box-shadow: 0 0 0 3px rgba(8, 127, 106, .10);
        }

        input::placeholder {
            color: #a0a8b6;
        }

        .help-text {
            display: block;
            color: #8992a3;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .error-box {
            background: #fff2f2;
            border: 1px solid #f2caca;
            color: #a83232;
            border-radius: 8px;
            padding: 15px 18px;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .error-box strong {
            display: block;
            margin-bottom: 8px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-top: 1px solid #edf0f5;
            padding-top: 23px;
            margin-top: 10px;
        }

        .cancel-button,
        .submit-button {
            display: inline-block;
            text-decoration: none;
            border: 0;
            border-radius: 7px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .cancel-button {
            color: #596579;
            background: #edf0f5;
        }

        .cancel-button:hover {
            background: #e1e6ee;
        }

        .submit-button {
            color: #fff;
            background: #087f6a;
        }

        .submit-button:hover {
            background: #066653;
        }

        .footer {
            text-align: center;
            color: #9aa3b2;
            font-size: 12px;
            padding: 25px 10px;
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 18px 5%;
            }

            .container {
                width: 92%;
                margin: 28px auto;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .form-card {
                padding: 21px;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .cancel-button,
            .submit-button {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header class="topbar">
        <div class="brand">Resto<span>POS</span></div>
        <div class="topbar-label">Central Administration</div>
    </header>

    <main class="container">

        <a href="/dashboard" class="back-link">&larr; Back to Tenant Management</a>

        <section class="page-heading">
            <h1>Add New Client</h1>
            <p>Register a restaurant business and create its administrator account.</p>
        </section>

        <section class="form-card">

            @if ($errors->any())
                <div class="error-box">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h2 class="section-title">Business Information</h2>
            <p class="section-description">
                Enter the restaurant business details and its tenant domain.
            </p>

            <form method="post" action="/tenant-add">
                @csrf

                <div class="form-group">
                    <label for="name">Business Name <span class="required">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        maxlength="255"
                        required
                        placeholder="Enter business name"
                    >
                </div>

                <div class="form-group">
                    <label for="date">Creation Date</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ old('date') }}"
                    >
                    <span class="help-text">Optional. Leave blank to use the current date.</span>
                </div>

                <div class="form-group">
                    <label for="domains">Tenant Domain <span class="required">*</span></label>
                    <input
                        type="text"
                        id="domains"
                        name="domains"
                        value="{{ old('domains') }}"
                        maxlength="255"
                        required
                        placeholder="Example: shop.example.com"
                    >
                    <span class="help-text">Enter the domain assigned to this restaurant tenant.</span>
                </div>

                <div style="height: 1px; background: #edf0f5; margin: 28px 0;"></div>

                <h2 class="section-title">Administrator Account</h2>
                <p class="section-description">
                    Create the account details for the restaurant administrator.
                </p>

                <div class="form-group">
                    <label for="admin_name">Admin Name <span class="required">*</span></label>
                    <input
                        type="text"
                        id="admin_name"
                        name="admin_name"
                        value="{{ old('admin_name') }}"
                        maxlength="255"
                        required
                        placeholder="Enter administrator name"
                    >
                </div>

                <div class="form-group">
                    <label for="admin_email">Admin Email <span class="required">*</span></label>
                    <input
                        type="email"
                        id="admin_email"
                        name="admin_email"
                        value="{{ old('admin_email') }}"
                        maxlength="255"
                        autocomplete="email"
                        required
                        placeholder="admin@example.com"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="12"
                        autocomplete="new-password"
                        required
                        placeholder="Enter a secure password"
                    >
                    <span class="help-text">Password must contain at least 12 characters.</span>
                </div>

                <div class="form-actions">
                    <a href="/dashboard" class="cancel-button">Cancel</a>
                    <button type="submit" class="submit-button">Create Client</button>
                </div>
            </form>

        </section>

        <footer class="footer">
            RestoPOS Central Administration
        </footer>

    </main>

</body>
</html>
