import { Calendar } from "@fullcalendar/core";
import resourceTimelinePlugin from "@fullcalendar/resource-timeline";
import interactionPlugin from "@fullcalendar/interaction";

let calendar;

const calculateHours = (startTime, endTime) => {
    if (!startTime || !endTime) {
        return null;
    }
    const [startH, startM] = startTime.split(":").map(Number);
    const [endH, endM] = endTime.split(":").map(Number);

    const startMinutes = startH * 60 + startM;
    const endMinutes = endH * 60 + endM;

    let totalMinutes = endMinutes - startMinutes;
    if (totalMinutes < 0) {
        totalMinutes += 24 * 60;
    }

    const hours = Math.floor(totalMinutes / 60);

    return `${hours}h`;
};

document.addEventListener("DOMContentLoaded", function () {
    const calendarEl = document.getElementById("calendar");
    if (!calendarEl) {
        console.error("Calendar element not found!");
        return;
    }

    if (!window.user) {
        console.error(
            "User data (window.user) is not available. Calendar cannot be initialized."
        );
        return;
    }

    const isAdmin = window.user.role === "admin";
    let eventsToDisplay;
    let resourcesToDisplay;
    let headerToolbarOptions = {
        left: "prev today next",
        center: "title",
        right: "",
    };

    if (isAdmin) {
        eventsToDisplay = [
            ...(window.workSchedules || []),
            ...(window.vacations || []),
        ];
        resourcesToDisplay = window.calendarResources || [];
        headerToolbarOptions.left += " copyWeek pasteWeek";
    } else {
        const employeeId = window.user.employee.id;
        eventsToDisplay = [
            ...(window.workSchedules || []),
            ...(window.vacations || []),
        ].filter(
            (event) =>
                event.employee_id === employeeId ||
                event.resourceId === employeeId
        );
        resourcesToDisplay = (window.calendarResources || []).filter(
            (resource) => resource.id === employeeId
        );
    }

    const calendarEvents = eventsToDisplay
        .map((schedule) => {
            const employeeId = schedule.employee_id || schedule.resourceId;

            if (schedule.date) {
                return {
                    id: schedule.id,
                    resourceId: employeeId,
                    start: schedule.date,
                    allDay: true,
                    title: `${schedule.start_time.slice(
                        0,
                        5
                    )} - ${schedule.end_time.slice(0, 5)}`,
                    color: "transparent",
                    extendedProps: {
                        start_time: schedule.start_time.slice(0, 5),
                        end_time: schedule.end_time.slice(0, 5),
                        isNew: false,
                        isEditable: false,
                    },
                };
            } else if (schedule.start_date) {
                const end = new Date(schedule.end_date);
                end.setDate(end.getDate() + 1);
                return {
                    id: `vacation-${schedule.id}`,
                    resourceId: employeeId,
                    start: schedule.start_date,
                    end: end,
                    allDay: true,
                    title: `Vacation (${schedule.status})`,
                    color:
                        schedule.status === "confirmed" ? "#76fcb5" : "#fef9c3",
                };
            }
            return null;
        })
        .filter(Boolean);

    calendar = new Calendar(calendarEl, {
        plugins: [resourceTimelinePlugin, interactionPlugin],
        initialView: "resourceTimelineWeek",
        locale: "en",
        firstDay: 1,
        resourceAreaHeaderContent: "Name",
        resourceAreaWidth: "15%",
        slotDuration: "24:00:00",
        slotLabelFormat: { weekday: "short", day: "numeric" },
        resources: resourcesToDisplay,
        events: calendarEvents,
        headerToolbar: headerToolbarOptions,
        buttonText: { today: "Today" },
        height: "auto",
        editable: isAdmin,
        selectable: isAdmin,
        eventOverlap: false,

        eventContent: function (arg) {
            const { start_time, end_time, isNew, isEditable } =
                arg.event.extendedProps;
            const start = start_time?.slice(0, 5) || "";
            const end = end_time?.slice(0, 5) || "";
            // ✅ Обчислюємо тривалість
            const duration = calculateHours(start, end);

            const makeWrapper = (alignCenter = true) => {
                const el = document.createElement("div");
                el.style.height = "100%";
                el.style.width = "100%";
                el.style.display = "flex";
                el.style.flexDirection = "column";
                el.style.justifyContent = "center";
                if (alignCenter) {
                    el.style.alignItems = "center";
                    el.style.textAlign = "center";
                }
                return el;
            };

            if (arg.event.id.startsWith("vacation-")) {
                return {
                    html: '<div class="flex items-center justify-center h-full w-full font-bold">Vacation</div>',
                };
            }

            if (isNew || (isEditable && isAdmin)) {
                const contentEl = makeWrapper(false);
                contentEl.innerHTML = `
                    <div class="flex flex-col p-1 text-sm h-full w-full justify-center">
                        <div class="calendar-input-wrapper">
                            <input type="time" value="${start}" class="inline-time mb-1" data-id="${arg.event.id}" data-field="start_time">
                            <input type="time" value="${end}" class="inline-time" data-id="${arg.event.id}" data-field="end_time">
                        </div>
                        <button class="save-time-btn text-green px-2 py-1 mt-1 rounded" data-id="${arg.event.id}">Save</button>
                    </div>
                `;
                return { domNodes: [contentEl] };
            }

            const wrapper = makeWrapper(true);
            const timeEl = document.createElement("div");
            timeEl.textContent = `${start} - ${end}`;
            timeEl.style.fontWeight = "normal";

            const hoursEl = document.createElement("div");
            hoursEl.textContent = duration || "";
            hoursEl.style.fontSize = "1rem";
            hoursEl.style.color = "black";

            wrapper.appendChild(timeEl);
            wrapper.appendChild(hoursEl);
            return { domNodes: [wrapper] };
        },

        dateClick: function (info) {
            if (!isAdmin) return;
            const eventsOnThisDay = calendar
                .getEvents()
                .filter(
                    (event) =>
                        event.extendedProps.resourceId === info.resource.id &&
                        event.startStr === info.dateStr
                );

            if (eventsOnThisDay.length > 0) {
                return;
            }

            const newEvent = {
                id: `temp-${info.resource.id}-${info.dateStr}`,
                resourceId: info.resource.id,
                start: info.dateStr,
                allDay: true,
                editable: true,
                extendedProps: {
                    isNew: true,
                    isEditable: true,
                    start_time: "",
                    end_time: "",
                    resourceId: info.resource.id,
                },
            };
            calendar.addEvent(newEvent);
        },

        eventClick: function (info) {
            if (!isAdmin) return;
            const clickedEvent = info.event;

            if (
                clickedEvent.id.startsWith("vacation-") ||
                clickedEvent.extendedProps.isEditable
            ) {
                return;
            }

            clickedEvent.setExtendedProp("isEditable", true);
            calendar.render();

            setTimeout(() => {
                const firstInput = calendar.el.querySelector(
                    `input[data-id="${clickedEvent.id}"][data-field="start_time"]`
                );
                if (firstInput) {
                    firstInput.focus();
                }
            }, 0);
        },

        eventDidMount: function (info) {
            if (!isAdmin) return;
            const inputs = info.el.querySelectorAll('input[type="time"]');
            if (inputs.length >= 2) {
                const [startInput] = inputs;

                startInput.addEventListener("input", () => {
                    if (startInput.value.length === 5) {
                        setTimeout(() => {
                            const freshInputs =
                                info.el.querySelectorAll('input[type="time"]');
                            if (freshInputs.length >= 2) {
                                freshInputs[1].focus();
                            }
                        }, 0);
                    }
                });

                inputs.forEach((input) => {
                    input.addEventListener("mousedown", (e) => {
                        if (e.button === 0) {
                            e.stopPropagation();
                        }
                    });
                });
            }
        },
        customButtons: {
            copyWeek: {
                text: "Copy Week",
                click: function () {
                    if (!isAdmin) return;
                    const startOfWeek = new Date(calendar.view.currentStart);
                    const endOfWeek = new Date(calendar.view.currentEnd);

                    window.copiedStartOfWeek = startOfWeek;

                    window.copiedEvents = calendar
                        .getEvents()
                        .filter(
                            (ev) =>
                                ev.start >= startOfWeek &&
                                ev.start < endOfWeek &&
                                !ev.id.startsWith("vacation-")
                        )
                        .map((ev) => ({
                            resourceId:
                                ev.getResources()[0]?.id ||
                                ev.extendedProps.resourceId,
                            date: ev.startStr.split("T")[0],
                            start_time: ev.extendedProps.start_time,
                            end_time: ev.extendedProps.end_time,
                        }));

                    alert(`Copied ${window.copiedEvents.length} graphs`);
                },
            },

            pasteWeek: {
                text: "Paste Week",
                click: function () {
                    if (!isAdmin) return;
                    if (
                        !window.copiedEvents ||
                        window.copiedEvents.length === 0
                    ) {
                        alert("No copied schedules");
                        return;
                    }

                    const startOfTargetWeek = new Date(
                        calendar.view.currentStart
                    );

                    window.copiedEvents.forEach((ev) => {
                        const newDate = new Date(ev.date);
                        const diffDays = Math.floor(
                            (newDate - window.copiedStartOfWeek) /
                                (1000 * 60 * 60 * 24)
                        );

                        const targetDate = new Date(startOfTargetWeek);
                        targetDate.setDate(targetDate.getDate() + diffDays + 1);

                        const targetDateStr = targetDate
                            .toISOString()
                            .split("T")[0];

                        calendar.addEvent({
                            id: `temp-${ev.resourceId}-${targetDateStr}`,
                            resourceId: ev.resourceId,
                            start: targetDateStr,
                            allDay: true,
                            editable: true,
                            extendedProps: {
                                resourceId: ev.resourceId,
                                isNew: true,
                                isEditable: true,
                                start_time: ev.start_time,
                                end_time: ev.end_time,
                            },
                        });
                    });

                    alert(`Pasted ${window.copiedEvents.length} graphs`);
                },
            },
        },
    });

    calendar.render();
});

document.addEventListener("input", function (e) {
    if (
        !e.target.classList.contains("inline-time") ||
        !window.user ||
        !window.user.role ||
        window.user.role !== "admin"
    ) {
        return;
    }
    const id = e.target.dataset.id;
    const event = calendar.getEventById(id);
    if (!event) return;

    const field = e.target.dataset.field;
    const value = e.target.value;
    event.setExtendedProp(field, value);

    // ✅ Оновлюємо відображення годин після зміни часу
    const startTime = event.extendedProps.start_time;
    const endTime = event.extendedProps.end_time;
    const newTitle = `${startTime} - ${endTime} (${calculateHours(
        startTime,
        endTime
    )})`;
    event.setProp("title", newTitle);
});

document.addEventListener("click", function (e) {
    if (
        !e.target.classList.contains("save-time-btn") ||
        !window.user ||
        !window.user.role ||
        window.user.role !== "admin"
    ) {
        return;
    }

    const id = e.target.dataset.id;
    const event = calendar.getEventById(id);
    if (!event) return;

    const startTime = event.extendedProps.start_time;
    const endTime = event.extendedProps.end_time;
    const employeeId = event.extendedProps.resourceId;

    if (endTime < startTime) {
        console.error("End time cannot be before start time. Please correct.");
        alert("End time cannot be before start time.");
        return;
    }

    const data = {
        employee_id: employeeId,
        date: event.startStr.split("T")[0],
        start_time: startTime,
        end_time: endTime,
    };

    const method = event.extendedProps.isNew ? "POST" : "PUT";
    const url = event.extendedProps.isNew
        ? window.storeUrl
        : `${window.updateUrlBase}${id}`;

    fetch(url, {
        method: method,
        headers: {
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
            "Content-Type": "application/json",
        },
        body: JSON.stringify(data),
    })
        .then((response) => {
            if (!response.ok) {
                return response.text().then((errorText) => {
                    console.error("Server returned an error:", errorText);
                    throw new Error("Network response was not ok.");
                });
            }
            return response.json();
        })
        .then((responseData) => {
            const calculatedHours = calculateHours(startTime, endTime);
            if (method === "PUT") {
                event.setExtendedProp("isEditable", false);
                event.setProp(
                    "title",
                    `${startTime} - ${endTime} (${calculatedHours})`
                );
            } else if (method === "POST") {
                const newEvent = {
                    id: responseData.schedule_id,
                    resourceId: employeeId,
                    start: event.startStr.split("T")[0],
                    allDay: true,
                    title: `${startTime} - ${endTime} (${calculatedHours})`,
                    color: "transparent",
                    extendedProps: {
                        start_time: startTime,
                        end_time: endTime,
                        isNew: false,
                        isEditable: false,
                    },
                };
                event.remove();
                calendar.addEvent(newEvent);
            }
            calendar.render();
        })
        .catch((error) => console.error("Error saving schedule:", error));
});

document.addEventListener("DOMContentLoaded", function () {
    const lanes = document.querySelectorAll(".fc-timeline-lane");
    lanes.forEach((lane, index) => {
        lane.style.backgroundColor = index % 2 === 0 ? "#fff" : "#e6e6e6";
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const frames = document.querySelectorAll(".fc-datagrid-cell-frame");
    frames.forEach((frame, index) => {
        frame.style.backgroundColor = index % 2 === 0 ? "#e6e6e6" : "#fff";
        frame.style.color = "white";
    });
});
