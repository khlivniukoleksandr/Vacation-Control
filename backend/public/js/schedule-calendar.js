document.addEventListener("DOMContentLoaded", function () {
    const copyScheduleBtn = document.getElementById("copyScheduleBtn");
    const pasteScheduleBtn = document.getElementById("pasteScheduleBtn");
    const publishBtn = document.getElementById("publishBtn");
    const draftLabel = document.getElementById("draftLabel");

    const calendarRows = document.querySelectorAll(
        ".calendar-row:not(:first-child)"
    );
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    const currentDate = new Date(window.scheduleData.currentDate);

    // Функції для оновлення годин
    function updateHoursDisplay(startInput, endInput) {
        if (!startInput || !endInput) return;

        const cell = startInput.closest(".flex-col");
        let totalHoursElement = cell.querySelector(".total-hours-display");

        if (!totalHoursElement) {
            totalHoursElement = document.createElement("div");
            totalHoursElement.classList.add("total-hours-display");
            cell.appendChild(totalHoursElement);
        }

        const startTimeValue = startInput.value;
        const endTimeValue = endInput.value;

        if (startTimeValue && endTimeValue) {
            const startTime = new Date(`2000-01-01T${startTimeValue}`);
            const endTime = new Date(`2000-01-01T${endTimeValue}`);
            let diffInHours = (endTime - startTime) / (1000 * 60 * 60);
            if (diffInHours < 0) {
                diffInHours += 24;
            }
            totalHoursElement.textContent = `${diffInHours.toFixed(1)}h`;
        } else {
            totalHoursElement.textContent = "";
        }
    }

    function updateWeeklyTotal(employeeRow) {
        if (!employeeRow) return;

        let totalHours = 0;
        employeeRow
            .querySelectorAll(".total-hours-display")
            .forEach((display) => {
                const hoursText = display.textContent;
                if (hoursText) {
                    totalHours += parseFloat(hoursText.replace("h", ""));
                }
            });
        const totalCell = employeeRow.querySelector(".total-weekly-hours");
        if (totalCell) {
            totalCell.textContent = `${totalHours.toFixed(1)}h`;
        }
    }

    function updateTotalHoursAll() {
        let totalWeeklyHoursAllEmployees = 0;
        document.querySelectorAll(".total-weekly-hours").forEach((cell) => {
            const hoursText = cell.textContent;
            if (hoursText) {
                totalWeeklyHoursAllEmployees += parseFloat(
                    hoursText.replace("h", "")
                );
            }
        });
        const totalHoursAllElement = document.getElementById(
            "totalWeeklyHoursAll"
        );
        if (totalHoursAllElement) {
            totalHoursAllElement.innerHTML = `<strong>${totalWeeklyHoursAllEmployees.toFixed(
                1
            )}h</strong>`;
        }
    }

    function updatePublishButton(hasUnpublished) {
        if (!publishBtn) return;

        if (hasUnpublished) {
            publishBtn.classList.remove(
                "bg-gray-400",
                "text-gray-200",
                "cursor-not-allowed"
            );
            publishBtn.classList.add("button-publish");
            publishBtn.disabled = false;
            publishBtn.textContent = "Publish";
            if (draftLabel) {
                draftLabel.style.display = "block";
            }
        } else {
            publishBtn.classList.remove("button-publish");
            publishBtn.classList.add(
                "bg-gray-400",
                "text-gray-200",
                "cursor-not-allowed"
            );
            publishBtn.disabled = true;
            publishBtn.textContent = "Published";
            if (draftLabel) {
                draftLabel.style.display = "none";
            }
        }
    }

    // копіювання, вставлення та публікація.
    if (copyScheduleBtn) {
        copyScheduleBtn.addEventListener("click", () => {
            const schedulesToCopy = [];
            let hasSchedule = false;
            calendarRows.forEach((row) => {
                const isVacationRow =
                    row.querySelector(".vacation-confirmed") ||
                    row.querySelector(".bg-red-500");
                if (isVacationRow) {
                    return;
                }
                const employeeId = row.dataset.employeeId;
                if (!employeeId) return;
                const employeeSchedules = [];
                let rowHasSchedule = false;
                row.querySelectorAll(".flex-col").forEach((cell) => {
                    const date =
                        cell.querySelector(".work-time-input")?.dataset.date;
                    const startInput = cell.querySelector(
                        '[data-time-type="start"]'
                    );
                    const endInput = cell.querySelector(
                        '[data-time-type="end"]'
                    );
                    const startTime = startInput?.value;
                    const endTime = endInput?.value;
                    if (date) {
                        if (startTime || endTime) {
                            rowHasSchedule = true;
                        }
                        employeeSchedules.push({
                            date: date,
                            start_time: startTime || null,
                            end_time: endTime || null,
                        });
                    }
                });
                if (rowHasSchedule) {
                    schedulesToCopy.push({
                        employee_id: employeeId,
                        schedules: employeeSchedules,
                    });
                    hasSchedule = true;
                }
            });
            if (hasSchedule) {
                sessionStorage.setItem(
                    "copiedSchedules",
                    JSON.stringify(schedulesToCopy)
                );
                alert("Schedule copied!");
            } else {
                alert("There is no schedule to copy this week.");
            }
        });
    }

    if (pasteScheduleBtn) {
        pasteScheduleBtn.addEventListener("click", async () => {
            const copiedSchedulesStr =
                sessionStorage.getItem("copiedSchedules");
            if (!copiedSchedulesStr) {
                alert("There is no copied schedule to paste.");
                return;
            }
            if (
                !confirm(
                    "Are you sure you want to insert a chart? This will overwrite the current data for this week."
                )
            ) {
                return;
            }
            const copiedSchedules = JSON.parse(copiedSchedulesStr);
            const schedulesToSave = [];
            const currentWeekDates = [];
            const firstDay = new Date(currentDate);
            for (let i = 0; i < 7; i++) {
                const d = new Date(firstDay);
                d.setDate(firstDay.getDate() + i);
                currentWeekDates.push(d.toISOString().split("T")[0]);
            }
            const employeeRowMap = new Map();
            document
                .querySelectorAll(".calendar-row[data-employee-id]")
                .forEach((row) => {
                    employeeRowMap.set(row.dataset.employeeId, row);
                });
            for (const employeeSchedule of copiedSchedules) {
                const employeeId = employeeSchedule.employee_id;
                const employeeRow = employeeRowMap.get(employeeId);
                if (
                    !employeeRow ||
                    employeeRow.querySelector(".vacation-confirmed")
                ) {
                    continue;
                }
                for (let i = 0; i < employeeSchedule.schedules.length; i++) {
                    const sourceSchedule = employeeSchedule.schedules[i];
                    const targetDate = currentWeekDates[i];
                    if (
                        !sourceSchedule.start_time &&
                        !sourceSchedule.end_time
                    ) {
                        continue;
                    }
                    const data = {
                        employee_id: employeeId,
                        date: targetDate,
                        start_time: sourceSchedule.start_time,
                        end_time: sourceSchedule.end_time,
                    };
                    schedulesToSave.push(data);
                    const targetCell = employeeRow.querySelector(
                        `[data-date="${targetDate}"]`
                    );
                    if (targetCell) {
                        const startInput = targetCell.querySelector(
                            '[data-time-type="start"]'
                        );
                        const endInput = targetCell.querySelector(
                            '[data-time-type="end"]'
                        );
                        if (startInput) startInput.value = data.start_time;
                        if (endInput) endInput.value = data.end_time;
                        updateHoursDisplay(startInput, endInput);
                    }
                }
            }
            if (schedulesToSave.length > 0) {
                fetch("/admin/calendar/save-multiple-schedules", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ schedules: schedulesToSave }),
                })
                    .then((response) => {
                        if (!response.ok) {
                            return response.text().then((text) => {
                                throw new Error(text);
                            });
                        }
                        return response.json();
                    })
                    .then((data) => {
                        if (data.success) {
                            alert(
                                "The schedule has been successfully inserted and saved!"
                            );
                            updatePublishButton(true);
                            updateTotalHoursAll();
                            window.location.reload();
                        } else {
                            alert("Error saving schedule.");
                        }
                    })
                    .catch((error) => {
                        alert("Error saving schedule.");
                    });
            }
        });
    }

    if (publishBtn) {
        publishBtn.addEventListener("click", function () {
            const currentDateStr = window.scheduleData.currentDate;
            fetch("/admin/calendar/publish", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({ date: currentDateStr }),
            })
                .then((response) => {
                    if (!response.ok) {
                        return response.text().then((text) => {
                            throw new Error(text);
                        });
                    }
                    return response.json();
                })
                .then((data) => {
                    alert("The schedule has been successfully published!");
                    updatePublishButton(false);
                })
                .catch((error) =>
                    console.error("Error with publishing schedules:", error)
                );
        });
    }

    // Логіка оновлення заголовка та навігації
    const calendarTitle = document.getElementById("calendarTitle");
    const todayBtn = document.getElementById("todayBtn");
    const prevWeekBtn = document.getElementById("prevWeekBtn");
    const nextWeekBtn = document.getElementById("nextWeekBtn");

    const updateTitle = (date) => {
        const startOfWeek = new Date(date);
        const endOfWeek = new Date(date);
        endOfWeek.setDate(endOfWeek.getDate() + 6);
        const startStr = startOfWeek.toLocaleDateString("en", {
            day: "numeric",
            month: "long",
        });
        const endStr = endOfWeek.toLocaleDateString("en", {
            day: "numeric",
            month: "long",
        });
        const year = startOfWeek.getFullYear();
        if (calendarTitle) {
            calendarTitle.textContent = `${startStr} - ${endStr}, ${year}`;
        }
    };
    updateTitle(currentDate);

    if (todayBtn) {
        todayBtn.addEventListener("click", () => {
            window.location.href = window.location.pathname;
        });
    }
    if (prevWeekBtn) {
        prevWeekBtn.addEventListener("click", () => {
            const newDate = new Date(currentDate);
            newDate.setDate(newDate.getDate() - 7);
            window.location.href = `?date=${
                newDate.toISOString().split("T")[0]
            }`;
        });
    }
    if (nextWeekBtn) {
        nextWeekBtn.addEventListener("click", () => {
            const newDate = new Date(currentDate);
            newDate.setDate(newDate.getDate() + 7);
            window.location.href = `?date=${
                newDate.toISOString().split("T")[0]
            }`;
        });
    }

    // Логіка збереження розкладу при зміні інпутів (для адміна)
    const workTimeInputs = document.querySelectorAll(".work-time-input");
    if (workTimeInputs.length > 0) {
        workTimeInputs.forEach((input) => {
            input.addEventListener("blur", function () {
                const employeeId = this.dataset.employeeId;
                const date = this.dataset.date;
                const timeType = this.dataset.timeType;

                const data = {
                    employee_id: employeeId,
                    date: date,
                    start_time: document.querySelector(
                        `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="start"]`
                    ).value,
                    end_time: document.querySelector(
                        `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="end"]`
                    ).value,
                };

                fetch("/admin/calendar/save-schedule", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify(data),
                })
                    .then((response) => {
                        if (!response.ok) {
                            return response.text().then((text) => {
                                throw new Error(text);
                            });
                        }
                        return response.json();
                    })
                    .then((data) => {
                        const cell = input.closest(".flex-col");
                        const employeeRow = input.closest(".calendar-row");

                        if (data.schedule) {
                            updateHoursDisplay(
                                cell.querySelector('[data-time-type="start"]'),
                                cell.querySelector('[data-time-type="end"]')
                            );
                            updateWeeklyTotal(employeeRow);
                            updatePublishButton(true);
                            updateTotalHoursAll();
                        } else {
                            const totalHoursElement = cell.querySelector(
                                ".total-hours-display"
                            );
                            if (totalHoursElement)
                                totalHoursElement.textContent = "";
                            updateWeeklyTotal(employeeRow);
                            updateTotalHoursAll();
                        }
                    })
                    .catch((error) =>
                        console.error("Error with saving data:", error)
                    );
            });
        });
    }
});
