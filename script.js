// Navbar Toggler Activation 
$(document).ready(function(){
    $(".navbar-toggler").click(function(){
        $(".navbar-collapse").toggle();
    });
});

$(function() {
    $("#date-in").datepicker();
    $("#date-out").datepicker();
});

// Rating 
document.addEventListener("DOMContentLoaded", function() {
const stars = document.querySelectorAll('.your-rating i');
const ratingText = document.getElementById('selected-rating');

stars.forEach(star => {
        star.addEventListener('click', function() {
            stars.forEach(s => s.classList.remove('active'));
            star.classList.add('active');
            const ratingValue = parseInt(star.getAttribute('data-rating'));
            ratingText.textContent = `Your Rating: ${ratingValue}`;
        });
    });
});

//booking
document.getElementById('bookingForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const checkin = document.getElementById('checkin').value;
    const checkout = document.getElementById('checkout').value;
    const roomType = document.getElementById('roomType').value;
    const firstName = document.getElementById('firstName').value;
    const lastName = document.getElementById('lastName').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;

    // Display the form data for demonstration purposes
    alert(`
        Check-in Date: ${checkin}
        Check-out Date: ${checkout}
        Room Type: ${roomType}
        First Name: ${firstName}
        Last Name: ${lastName}
        Email: ${email}
        Phone: ${phone}
    `);

    // Here you can add your code to send the form data to the server
});

// check availability //
document.getElementById('bookingForm').addEventListener('submit', function(event) {
    event.preventDefault();
    
    var checkInDate = document.getElementById('checkInDate').value;
    var checkOutDate = document.getElementById('checkOutDate').value;
    var guests = document.getElementById('guests').value;
    var room = document.getElementById('room').value;
    
    // Contoh sederhana untuk menampilkan hasil cek ketersediaan
    // Pada implementasi nyata, ini harus digantikan dengan panggilan ke server atau API
    var available = Math.random() > 0.5; // Random untuk simulasi ketersediaan
    
    if (available) {
        alert('Kamar tersedia untuk ' + guests + ' dengan ' + room + ' dari ' + checkInDate + ' sampai ' + checkOutDate + '.');
    } else {
        alert('Kamar tidak tersedia untuk ' + guests + ' dengan ' + room + ' dari ' + checkInDate + ' sampai ' + checkOutDate + '.');
    }
});

//guest form//

document.getElementById('bookingForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission

    // Validate form fields
    const firstName = document.getElementById('FirstName').value;
    const lastName = document.getElementById('LastName').value;
    const email = document.getElementById('Email').value;
    const phone = document.getElementById('Phone').value;

    if (!firstName || !lastName || !email || !phone) {
        alert('Please fill out all fields.');
        return;
    }

    if (!validateEmail(email)) {
        alert('Please enter a valid email address.');
        return;
    }

    if (!validatePhone(phone)) {
        alert('Please enter a valid phone number.');
        return;
    }

    alert('Form submitted successfully!');

    // Here you can add code to actually submit the form data to a server

});

function validateEmail(email) {
    const re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    return re.test(String(email).toLowerCase());
}

function validatePhone(phone) {
    const re = /^\d{10,15}$/;
    return re.test(String(phone));
}


//review
document.querySelectorAll('.your-rating i').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.getAttribute('data-rating');
        document.getElementById('rating-input').value = rating;
        document.getElementById('selected-rating').innerText = `Rating: ${rating}`;
        // Highlight the selected rating
        document.querySelectorAll('.your-rating i').forEach(star => {
            star.classList.remove('selected');
        });
        for (let i = 0; i < rating; i++) {
            document.querySelectorAll('.your-rating i')[i].classList.add('selected');
        }
    });
});