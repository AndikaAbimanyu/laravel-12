
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Card</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e5e7eb;
            font-family: Arial, sans-serif;
            padding: 30px 15px;
        }

        .member-card {
            width: 350px;
            min-height: 490px;
            padding: 32px 28px;
            background: #17191d;
            color: white;
            border-radius: 18px;
            border: 1px solid #34383e;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }

        .top-line {
            width: 45px;
            height: 4px;
            background: #b5b8bd;
            border-radius: 5px;
            margin-bottom: 35px;
        }

        .brand {
            color: #aeb3bb;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 30px;
            margin: 0;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .subtitle {
            color: #858b94;
            font-size: 12px;
            margin-top: 10px;
        }

        .divider {
            border: none;
            border-top: 1px solid #383c42;
            margin: 35px 0;
        }

        .info-label {
            color: #858b94;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .info-value {
            color: #f4f4f5;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 27px;
            overflow-wrap: anywhere;
        }

        .member-since {
            margin-top: 8px;
        }

        .footer {
            position: absolute;
            bottom: 25px;
            left: 28px;
            right: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #383c42;
            padding-top: 17px;
        }

        .footer span {
            color: #858b94;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .year {
            color: #d5d7da !important;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="member-card">

        <div class="top-line"></div>

        <div class="brand">MEMBERSHIP / 2026</div>

        <h1>Member Card</h1>

        <p class="subtitle">
            OFFICIAL MEMBER IDENTIFICATION
        </p>

        <hr class="divider">

        <div class="info-label">Member Name</div>
        <div class="info-value">
            {{ $user->name }}
        </div>

        <div class="info-label">Email Address</div>
        <div class="info-value">
            {{ $user->email }}
        </div>

        <div class="info-label member-since">Member Since</div>
        <div class="info-value">
            {{ $user->created_at->format('d M Y') }}
        </div>

        <div class="footer">
            <span>MEMBER IDENTITY</span>
            <span class="year">EST. 2026</span>
        </div>

    </div>

</body>
</html>
