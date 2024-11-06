<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Oops! Bad Request</title>
        <style>
            body {
                font-family: 'Roboto', sans-serif;
                background-color: #f4f4f9;
                color: #333;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                margin: 0;
            }

            .container {
                text-align: center;
                max-width: 500px;
                padding: 20px;
                box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
                background-color: #ffffff;
            }

            h1 {
                font-size: 2.5rem;
                color: #ff595e;
                margin: 0;
            }

            p {
                font-size: 1.1rem;
                color: #666;
                margin: 10px 0 20px;
            }

            .btn {
                display: inline-block;
                padding: 10px 20px;
                font-size: 1rem;
                color: #fff;
                background-color: #1982c4;
                text-decoration: none;
                border-radius: 5px;
                transition: background-color 0.3s;
            }

            .btn:hover {
                background-color: #1273b6;
            }

            .hint {
                font-size: 0.9rem;
                color: #999;
                margin-top: 15px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>400 - Invalid Kod</h1>
            <p>Oops! It looks like the Kod you entered isn't quite right.</p>
            <a href="/" class="btn">Go Back to Home</a>
            <p class="hint">Make sure your Kod is accurate, or reach out if you need help!</p>
        </div>
    </body>
</html>
