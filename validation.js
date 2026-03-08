function formCheck(){

var valid = true;

var name = document.getElementById("fullname").value;
var age = document.getElementById("age").value;
var religion = document.getElementById("religion").value;
var phone = document.getElementById("phone").value;

document.getElementById("nameError").style.display="none";
document.getElementById("ageError").style.display="none";
document.getElementById("religionError").style.display="none";
document.getElementById("phoneError").style.display="none";

if(name==""){
document.getElementById("nameError").style.display="block";
valid=false;
}

if(age<18 || age==""){
document.getElementById("ageError").style.display="block";
valid=false;
}

if(religion==""){
document.getElementById("religionError").style.display="block";
valid=false;
}

if(phone.length!=11){
document.getElementById("phoneError").style.display="block";
valid=false;
}

return valid;

}