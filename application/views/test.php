<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Page</title>
</head>
<body><input type="text" id="name" placeholder="Enter your name">

<button id="btn">Insert</button>
<p id="result"></p>

<script>
    //method 1 to fetch data from controller
    const result=document.getElementById('result');
    const btn=document.getElementById('btn');
    btn.addEventListener('click',function(){
        const name= document.getElementById('name').value;
        fetch('http://localhost/test/index.php/Test/getdata',{
            method:'POST',
            headers:{
                'content-type':'application/json'
            },
            body:JSON.stringify({name:name})
        })
        .then(function(response){
            return response.json();
        })
        .then(function(data){
        result.innerText=data.message;
        })
    })
//method 2 easy to get data from controller
    const result=document.getElementById('result');
    const btn=document.getElementById('btn');
    btn.addEventListener('click', async function(){
        const response=await fetch('http://localhost/test/index.php/Test/getdata')
        const data = await response.json(); 
        result.innerText=data.message;
})
//method3
function outer(){
    let click=0;
    return function inner(){
        click++;
        console.log("button clicked"+click+"times");
    }
}
const btnclick=createCounter();
document.getElementById('btn').addEventListener('click',btnclick);

//method 4
document.getElementById('list').addEventListener('click',function(e){
    if(e.target.tagName=='LI'){
        alert(e.target.innerText);
    }

})
</script>
</body>

</html>