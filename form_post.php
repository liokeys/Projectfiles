<html><head>
<script>
function check(){
if(document.getElementByName("pass")[0].value.length>6){
return true;
}
else{
document.getElementById("passmsg").innerHTML="Enter % length pass";
document.getElementById("passmsg").style.color="red";
return false;
}
}
</script>
</head><body>
<h1>example for Post method</h2>
<form action="showlogin.php" method="post" onsubmit="return check()"><br>
Username:<input type="text" name="user"><br>
Password:<input type="password" name="pass"> <span id='passmsg'></span><br>
<input type="submit">
</form></body></html>
