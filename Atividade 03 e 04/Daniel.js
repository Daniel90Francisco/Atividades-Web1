document.addEventListener("DOMContentLoaded", function() {

  const cap1 = document.querySelector(".cap1");
  const cap2 = document.querySelector(".cap2");
  const cap3 = document.querySelector(".cap3");
  const cap4 = document.querySelector(".cap4");

  const folhas1 = document.querySelector(".folhas1");
  const folhas2 = document.querySelector(".folhas2");
  const folhas3 = document.querySelector(".folhas3");
  const folhas4 = document.querySelector(".folhas4");

  const sol = document.querySelector(".sol");
  const fundo = document.querySelector(".fundo");
   
  //Pula pula
  function pular(cap) {
    cap.style.transition = "transform 0.3s ease";
    cap.style.transform = "translateY(-80px)";

    setTimeout(() => {
      cap.style.transform = "translateY(0px)";
    }, 300);
  }

  folhas1.addEventListener("click", function() {
    pular(cap1);
  });

  folhas2.addEventListener("click", function() {
    pular(cap2);
  });

  folhas3.addEventListener("click", function() {
    pular(cap3);
  });

  folhas4.addEventListener("click", function() {
    pular(cap4);
  });

  document.addEventListener("keydown", function(event) {
    if (event.code === "Space") {

      // céu escuro
      fundo.style.background = "linear-gradient(to top, #001a33, #003366)";

      // sol branco
      sol.style.backgroundColor = "white";

    }
  });

});