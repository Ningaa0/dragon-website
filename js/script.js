var countDownDate = new Date("Apr 5, 2026 18:19:25").getTime();

var x = setInterval(function() {
  var counter = document.querySelector("#countdown"); 
  var now = new Date().getTime();
  var distance = countDownDate - now;

  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  counter.innerHTML = days + " day " + hours + " hour " + minutes + " minute " + seconds + " s";

  if (distance < 0) {
    clearInterval(x);
    counter.innerHTML = "EXPIRED";
  }
}, 1000);



// program select winner
const win = document.querySelector("#winner");
// const cards = document.querySelector("#cards");


const myModal = new bootstrap.Modal(document.getElementById('Modal'), {
    keyboard:false 
})

win.addEventListener('click', function(){
setTimeout(function(){
 }, 1000);
});

