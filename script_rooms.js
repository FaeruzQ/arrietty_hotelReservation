// Luxury Rooms
$(document).ready(function() {
    $.ajax({
        url: 'available/Luxury_Rooms.php',
        method: 'GET',
        success: function(data) {
            $('#availability_Lux').html('<h5>Available Rooms: ' + data + '</h5>');
            
            // Ambil nilai availability
            var availableRooms = parseInt(data);

            // Nonaktifkan tombol jika availableRooms = 0
            if (availableRooms === 0) {
                $('#bookBtnLux').prop('disabled', true);
            }
        },
        error: function(error) {
            console.log("Error: ", error);
        }
    });
});

// Modern Rooms
$(document).ready(function() {
    $.ajax({
        url: 'available/Modern_Rooms.php',
        method: 'GET',
        success: function(data) {
            $('#availability_Mod').html('<h5>Available Rooms: ' + data + '</h5>');
            
            // Ambil nilai availability
            var availableRooms = parseInt(data);

            // Nonaktifkan tombol jika availableRooms = 0
            if (availableRooms === 0) {
                $('#bookBtnMod').prop('disabled', true);
            }
        },
        error: function(error) {
            console.log("Error: ", error);
        }
    });
});

// Compact Size Rooms
$(document).ready(function() {
    $.ajax({
        url: 'available/Compact_Size_Rooms.php',
        method: 'GET',
        success: function(data) {
            $('#availability_CSR').html('<h5>Available Rooms: ' + data + '</h5>');
            
            // Ambil nilai availability
            var availableRooms = parseInt(data);

            // Nonaktifkan tombol jika availableRooms = 0
            if (availableRooms === 0) {
                $('#bookBtnCSR').prop('disabled', true);
            }
        },
        error: function(error) {
            console.log("Error: ", error);
        }
    });
});

// Family Rooms
$(document).ready(function() {
    $.ajax({
        url: 'available/Family_Rooms.php',
        method: 'GET',
        success: function(data) {
            $('#availability_Fam').html('<h5>Available Rooms: ' + data + '</h5>');
            
            // Ambil nilai availability
            var availableRooms = parseInt(data);

            // Nonaktifkan tombol jika availableRooms = 0
            if (availableRooms === 0) {
                $('#bookBtnFam').prop('disabled', true);
            }
        },
        error: function(error) {
            console.log("Error: ", error);
        }
    });
});

// Minimal Design Room
$(document).ready(function() {
    $.ajax({
        url: 'available/Minimal_Design_Room.php',
        method: 'GET',
        success: function(data) {
            $('#availability_MD').html('<h5>Available Rooms: ' + data + '</h5>');
            
            // Ambil nilai availability
            var availableRooms = parseInt(data);

            // Nonaktifkan tombol jika availableRooms = 0
            if (availableRooms === 0) {
                $('#bookBtnMD').prop('disabled', true);
            }
        },
        error: function(error) {
            console.log("Error: ", error);
        }
    });
});