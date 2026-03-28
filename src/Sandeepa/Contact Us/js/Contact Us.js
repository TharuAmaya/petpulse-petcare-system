let popup = document.getElementById("popup");

function showpopup(){
    popup.style.visibility = "visible";
    popup.style.transform = "translate( -50%, -50% ) scale(1) ";
}

function closepopup(){
    popup.style.visibility = "hidden";
    popup.style.transform = "translate( -50%, -50% ) scale(0) ";
}