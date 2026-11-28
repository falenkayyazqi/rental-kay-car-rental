function showNextSection() {
    var email = document.getElementById('email').value;
    var username = document.getElementById('username').value;
    var password = document.getElementById('password').value;
    
    var notification = document.getElementById('notification');
    
    if (email === "" || username === "" || password === "") {
        notification.innerHTML = "Please fill out all fields.";
        notification.style.display = "block";
    } else {
        notification.style.display = "none";
        document.getElementById('section1').style.display = 'none';
        document.getElementById('section2').style.display = 'block';
    }
}

function showPreviousSection() {
    document.getElementById('section1').style.display = 'block';
    document.getElementById('section2').style.display = 'none';
}
