var element = document.getElementsByClassName("B")[0].innerHTML="Batch: 242";
console.log(element);
document.getElementById("D").href="https://cse.green.edu.bd/";
document.body.bgColor="lightgreen";

function clickable(){
    document.write("Welcome to our class");
}
function MouseOver(){
    document.write("Course Over");
}
function my_submit(){
    document.write("The file submit successfully");
}

function validation(){
    var name = document.forms["f"]["fname"].value;
    if(name==""){
        alert("Must fill up the form");
    }
}

function validation_check(){
    var name = document.forms["f"]["fname"].value;
    var pass = document.forms["f"]["fpass"].value;
    if(name=="" || pass==""){
        alert("Please Fillup The Form");
        return false;
    }
    if(pass.length<4){
        alert("Please give a password atleast 4 characters");
        return false;
    }
    alert("Login Successfull");
    return true;
}