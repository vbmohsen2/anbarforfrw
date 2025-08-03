



var x = window.matchMedia("(min-width: 700px)")
var offcanvasstatus=false;

function openNav() {
    offcanvasstatus=true;
    if(window.innerWidth<850){
        document.getElementById("mySidenav").style.width = "200px";
        document.getElementById("mySidenav").style.top = "50px";
        document.getElementById("content").style.filter="blur(5px)";


    }
    else {
        document.getElementById("mySidenav").style.top = "0px";
        document.getElementById("mySidenav").style.width = "200px";
        document.getElementById("main").style.paddingRight = "200px";

    }
    }

function closeNav() {
    document.getElementById("mySidenav").style.top = "0px";
    document.getElementById("mySidenav").style.width = "0";
    document.getElementById("main").style.paddingRight= "0";
    document.getElementById("slidebtn").style.paddingRight = "0";
    if(window.innerWidth<850) {
        document.getElementById("content").style.filter = "";
    }
    // document.getElementById("content").style.height = "100%";
    // document.getElementById("footer").style.bottom = "0";
    offcanvasstatus=false;
}
window.onload=function () {
    document.getElementById('content').addEventListener('click',function () {
        closeNav();
    })
}

function formatNumber(input) {
    // Remove non-numeric characters except for dots
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}




// document.body.addEventListener('click', fn{
//
// alert("clock on bodd");
//     if (offcanvasstatus) {
//         closeNav();
//     }
// },true);
