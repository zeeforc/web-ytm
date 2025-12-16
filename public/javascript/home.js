function displayDate() {
    const dateElement = document.getElementById("currentDate");

    const today = new Date();

    const options = {
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
    };
    const formattedDate = today.toLocaleDateString("id-ID", options);

    dateElement.textContent = formattedDate;
}

window.onload = displayDate;
