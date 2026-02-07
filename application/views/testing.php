<!DOCTYPE html>
<html>
<head>
    <title>JS Day 1</title>
</head>
<body>

<h2 id="text">Hello</h2>

<button id="btn">Click Me</button>

<script>
    const button = document.getElementById('btn');
    let heading = document.getElementById('text');

    button.addEventListener('click', function () {
        fetch('http://localhost/test/index.php/Test/getdata')
        .then(function(response){
            return response.json();
        })
        .then(function(data){
            heading.innerText = data.message;
        })
    });
</script>

</body>
</html>
