import "./bootstrap";
import Alpine from "alpinejs";
import "./fullcalendar.js";

window.Alpine = Alpine;

document.addEventListener("DOMContentLoaded", function () {
    const publishBtn = document.getElementById("publish-schedule-btn");

    if (publishBtn) {
        publishBtn.addEventListener("click", function (event) {
            event.preventDefault();

            if (
                confirm(
                    "Are you sure you want to publish and send the schedules to all employees?"
                )
            ) {
                fetch(window.publishSchedule, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute("content"),
                        "Content-Type": "application/json",
                    },
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error("Error.");
                        }
                        return response.json();
                    })
                    .then((data) => {
                        alert(data.message);
                    })
                    .catch((error) => {
                        console.error("Error:", error);
                        alert("An error occurred when publishing graphs.");
                    });
            }
        });
    }

    // Прибираю миготіння кнопки Publish
    document.getElementById("publish-schedule-btn").classList.remove("hidden");
});

Alpine.start();
