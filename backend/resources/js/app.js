import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
import { Calendar } from "@fullcalendar/core";
import resourceTimelinePlugin from "@fullcalendar/resource-timeline";
import interactionPlugin from "@fullcalendar/interaction";

document.addEventListener("DOMContentLoaded", function () {
    const calendarEl = document.getElementById("calendar");

    const calendar = new Calendar(calendarEl, {
        plugins: [resourceTimelinePlugin, interactionPlugin],
        initialView: "resourceTimelineWeek",
        locale: "en",
        resourceAreaHeaderContent: "Employees",
        slotDuration: "24:00:00",
        slotLabelFormat: { weekday: "short", day: "numeric" },
        resources: window.calendarResources,
        events: [],
        headerToolbar: {
            right: "prev,next today",
            center: "title",
            left: "",
        },
        height: "auto",
    });

    calendar.render();
});

Alpine.start();
