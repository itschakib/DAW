let formu = document.getElementById("tecla-pulsada");

document.addEventListener("keydown",function(e){

    
formu.innerText=
 "Key: " + e.key + "\n" +
        "Code: " + e.code + "\n" +
        "Repeat: " + e.repeat + "\n" +
        "IsComposing: " + e.isComposing + "\n" +
        "Target: " + e.target.tagName;
});