import "./bootstrap";
import Alpine from "alpinejs";
import { Calendar } from "@fullcalendar/core";
import resourceTimelinePlugin from "@fullcalendar/resource-timeline";
import interactionPlugin from "@fullcalendar/interaction";

window.Alpine = Alpine;

document.addEventListener("DOMContentLoaded", function () {
    const calendarEl = document.getElementById("calendar");

    const form = document.getElementById("schedule-form");
    const formTitle = document.getElementById("form-title");
    const methodInput = document.getElementById("method_input");
    const submitButton = document.getElementById("submit-button");
    const deleteButton = document.getElementById("delete-button");
    const scheduleIdInput = document.getElementById("schedule_id_input");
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

    const calendarEvents = window.workSchedules.map((schedule) => ({
        id: schedule.id,
        resourceId: schedule.employee_id,
        start: schedule.date,
        allDay: true,
        title: `${schedule.start_time.slice(0, 5)} -
        ${schedule.end_time.slice(0, 5)} ${schedule.total_hours}h`,
        color: "#79adfbff",
        extendedProps: {
            start_time: schedule.start_time.slice(0, 5),
            end_time: schedule.end_time.slice(0, 5),
        },
    }));
    const vacationEvents = window.vacations.map((vacation) => {
        const end = new Date(vacation.end_date);
        end.setDate(end.getDate() + 1);

        return {
            id: `${vacation.id}`,
            resourceId: vacation.employee_id,
            start: vacation.start_date,
            end: end,
            allDay: true,
            title: `Vacation (${vacation.status})`,
            color:
                vacation.status === "confirmed"
                    ? "#76fcb5ff"
                    : vacation.status === "requested"
                    ? "#fef9c3"
                    : "#ff9f9fff",
        };
    });

    const calendar = new Calendar(calendarEl, {
        plugins: [resourceTimelinePlugin, interactionPlugin],
        initialView: "resourceTimelineWeek",
        locale: "en",
        resourceAreaHeaderContent: "Employees",
        resourceAreaWidth: "15%",
        slotDuration: "24:00:00",
        slotLabelFormat: { weekday: "short", day: "numeric" },
        resources: window.calendarResources,
        events: [...calendarEvents, ...vacationEvents],
        headerToolbar: {
            right: "prev,next today",
            center: "title",
            left: "",
        },
        height: "auto",

        dateClick: function (info) {
            form.reset();
            formTitle.textContent = "Add working hours";
            submitButton.textContent = "Add";
            deleteButton.style.display = "none";

            form.action = window.storeUrl;
            methodInput.value = "POST";

            document.getElementById("employee_id_input").value =
                info.resource.id;
            document.getElementById("date_input").value =
                info.dateStr.split("T")[0];

            window.dispatchEvent(new CustomEvent("open-modal"));
        },

        eventClick: function (info) {
            const clickedEvent = info.event;

            const originalEventData = window.workSchedules.find(
                (schedule) => schedule.id == clickedEvent.id
            );

            if (originalEventData) {
                formTitle.textContent = "Edit working hours";
                submitButton.textContent = "Save";
                deleteButton.style.display = "inline-block";

                form.action = `${window.updateUrlBase}/${originalEventData.id}`;
                methodInput.value = "PUT";

                document.getElementById("employee_id_input").value =
                    originalEventData.employee_id;
                document.getElementById("date_input").value =
                    originalEventData.date;
                document.getElementById("start_time").value =
                    originalEventData.start_time.slice(0, 5);
                document.getElementById("end_time").value =
                    originalEventData.end_time.slice(0, 5);
                scheduleIdInput.value = originalEventData.id;

                window.dispatchEvent(new CustomEvent("open-modal"));
            }
        },
    });

    deleteButton.addEventListener("click", function () {
        if (confirm("Are you sure you want to delete this entry?")) {
            form.action = `${window.updateUrlBase}/${scheduleIdInput.value}`;
            methodInput.value = "DELETE";
            form.submit();
        }
    });

    calendar.render();
});

Alpine.start();
