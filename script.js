function greetUser() {
    const greeting = document.getElementById("greeting");
    const hour = new Date().getHours();
    let message = "Welcome!";
    if (hour < 12) {
        message = "Good morning! Ready to play?";
    } else if (hour < 18) {
        message = "Good afternoon! Time for toys!";
    } else {
        message = "Good evening! Wind down with fun!";
    }
    greeting.innerText = message;
}
