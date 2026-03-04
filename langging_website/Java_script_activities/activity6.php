<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity 6</title>
</head>
<body>
    <h1>Activity 6: Interaction</h1>
    
    <p id="message">This text will change.</p>
    <button onclick="changeMessage()">Click Me</button>

    <script>
        function changeMessage() {
            document.getElementById("message").textContent = "You clicked the button!";
        }
    </script>
</body>
</html>