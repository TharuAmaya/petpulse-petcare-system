var date = new Date();
var time = date.getHours();

function greeting()
{

    if (time<10)
        {
            document.getElementById("time").innerHTML = "Good morning!";
        }
        else if (time>=10 && time<16)
        {
            document.getElementById("time").innerHTML = "Good afternoon!";
        }
        else
        {
            document.getElementById("time").innerHTML = "Good day!";
        }
}


