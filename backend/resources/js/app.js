import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
import { Calendar } from "@fullcalendar/core";
import resourceTimelinePlugin from "@fullcalendar/resource-timeline";
import interactionPlugin from "@fullcalendar/interaction";

document.addEventListener("DOMContentLoaded", function () {
    const calendarEl = document.getElementById("calendar");

    const calendarEvents = window.workSchedules.map((schedule) => ({
        id: schedule.id,
        resourceId: schedule.employee_id,
        start: schedule.date,
        allDay: true,
        title: `${schedule.start_time.slice(0, 5)} -
        ${schedule.end_time.slice(0, 5)} ${schedule.total_hours}h`,
        color: "#79adfbff",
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
            const employeeIdInput =
                document.getElementById("employee_id_input");
            const dateInput = document.getElementById("date_input");

            employeeIdInput.value = info.resource.id;

            const dateOnly = info.dateStr.split("T")[0];
            dateInput.value = dateOnly;

            window.dispatchEvent(new CustomEvent("open-modal"));
        },
    });

    calendar.render();
});

Alpine.start();
