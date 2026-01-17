<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        /* General Body Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            padding-top: 50px;
            margin: 0;
        }

        /* The Main White Box */
        .container {
            background-color: white;
            width: 500px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2, h3 {
            text-align: center;
            color: #333;
            margin-top: 0;
        }

        hr {
            border: 0;
            height: 1px;
            background: #eee;
            margin: 20px 0;
        }

        /* Form Elements */
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Ensures padding doesn't widen the input */
        }

        /* Buttons */
        button {
            width: 100%;
            background-color: #4CAF50; /* Green */
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        /* Links */
        a {
            color: #2196F3;
            text-decoration: none;
            font-weight: bold;
        }
        
        a:hover {
            text-decoration: underline;
        }

        /* The "Add New" Button style */
        .btn-add {
            display: block;
            text-align: center;
            background-color: #008CBA;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn-add:hover {
            background-color: #007bb5;
            text-decoration: none;
        }

        /* List Styling */
        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            background: #f9f9f9;
            border-bottom: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .actions {
            margin-top: 10px;
            font-size: 0.9em;
            text-align: right;
        }
        
        .delete-link {
            color: #f44336;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Employee Manager</h2>
        <hr>
        @yield('content')
    </div>
</body>
</html>