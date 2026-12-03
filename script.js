function showOrderMessage() {
  alert("You’re being redirected to the Order Page!");
  } //Anusaree clickEvent #1

function confirmOrder(event) {
      event.preventDefault(); // stop page reload
      let name = document.getElementById("fullname").value;
      alert("Thank you " + name + "! Your order has been placed.");
    } //Anusaree confirmOrder event#2

  

window.onload = function() {
  
  let heading = document.querySelector(".display-5");
  heading.textContent = "Welcome to Sweet Delights 🍰 – Taste Happiness!";
}; //Hasindu DOM #1



const partyDelightRow = document.querySelector('.table.table-striped.table-hover tbody tr:nth-child(2)');

if (partyDelightRow) {

    partyDelightRow.classList.add('table-danger', 'fw-bold');

    const priceCell = partyDelightRow.querySelector('td:nth-child(3)');
    if (priceCell) {
        priceCell.style.textDecoration = 'underline';
        priceCell.style.color = '#B00000';
    }
    
    const nameCell = partyDelightRow.querySelector('td:nth-child(1)');
    if (nameCell) {
        nameCell.textContent = '⭐⭐⭐ Ultimate Party Delight';
    }
} //Hasindu DOM#2

const contactInfoContainer = document.querySelector('.text-center.mt-5'); 
if (contactInfoContainer) {
    // Select all paragraph tags inside that container
    const infoParagraphs = contactInfoContainer.querySelectorAll('p');
    infoParagraphs.forEach(p => {
      
        p.style.backgroundColor = '#fff3cd';
        p.style.padding = '10px';
        p.style.border = '2px solid #ffc107';
        p.style.marginBottom = '15px'; // spacing
    });
} //Hasindu DOM#3

   window.addEventListener("load", function() {
  let form = document.getElementById("orderFormContainer");
  form.style.transform = "translateY(0)";
  form.style.opacity = "1"; //Tharindu JS#1
});

  // 1️⃣ Fade-in homepage title when page loads
window.addEventListener("load", function() {
  let h1 = document.querySelector(".display-5");
  h1.style.opacity = 0;
  h1.style.transition = "opacity -0.5s";
  setTimeout(() => { h1.style.opacity = 1; }, 300);
}); //Tharindu JS #2 (index page)

window.addEventListener("load", function() {
  const paragraph = document.querySelector(".lead.text-muted");

  // Set initial styles (off-screen left and hidden)
  paragraph.style.transform = "translateX(-100%)";
  paragraph.style.opacity = "0";
  paragraph.style.transition = "transform 1s ease, opacity 1s ease";

  // Trigger the slide-in after a short delay
  setTimeout(() => {
    paragraph.style.transform = "translateX(0)";
    paragraph.style.opacity = "1";
  }, 100); // slight delay for smooth effect
}); //Tharindu JS#3 (index page)

window.addEventListener("load", function() {
  const menuButton = document.querySelector(".btn.btn-success");
  // Change the link dynamically
  menuButton.setAttribute("href", "products.html"); 
  // Add a tooltip when hovering
  menuButton.setAttribute("title", "Click to see all desserts"); 
}); //Hasheni DOM Attr #1

window.addEventListener("load", function() {
  // Select the Classic Chocolate Cake image
  const cakeImage = document.querySelector("img[alt='Classic chocolate layer cake with ganache and chocolate shards']");
  // Add a red border
  cakeImage.style.border = "3px solid red";
  cakeImage.style.borderRadius = "10px"; // optional: rounded corners
}); //Hasheni DOM Atrr #2

// add border to all images 
window.addEventListener("load", function() {
  // Select all three images by their alt attributes
  const cakeImage = document.querySelector("img[alt='Classic chocolate layer cake with ganache and chocolate shards']");
  const tartImage = document.querySelector("img[alt='Fresh strawberry tart on a rustic plate']");
  const macaronsImage = document.querySelector("img[alt='Colorful assorted macarons in a box']");

  // Apply borders and styles to each image
  if (cakeImage) {
    cakeImage.style.border = "3px solid red";
    cakeImage.style.borderRadius = "10px";
  }

  if (tartImage) {
    tartImage.style.border = "3px solid pink";
    tartImage.style.borderRadius = "50%"; // keep round look
  }

  if (macaronsImage) {
    macaronsImage.style.border = "3px solid orange";
    macaronsImage.style.borderRadius = "10px";
  }
});


window.addEventListener("load", function() {
  // Select the Classic Chocolate Cake image
  const cakeImage = document.querySelector("img[alt='Classic chocolate layer cake with ganache and chocolate shards']");

  // Change the alt attribute dynamically
  cakeImage.setAttribute("alt", "Rich classic chocolate cake with silky ganache");

  // Add a title tooltip for hover
  cakeImage.setAttribute("title", "Click to explore our Classic Chocolate Cake!");
}); //Hasheni DOM attr #3










