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

    // Оновлення годин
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

    // Копіювання (copy)
    if (copyScheduleBtn) {
        copyScheduleBtn.addEventListener("click", () => {
            const schedulesToCopy = [];
            let hasSchedule = false;
            calendarRows.forEach((row) => {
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

                    const startTime = startInput?.value || null;
                    const endTime = endInput?.value || null;

                    if (date) {
                        employeeSchedules.push({
                            date: date,
                            start_time: startTime,
                            end_time: endTime,
                        });
                        rowHasSchedule = true;
                    }
                });

                if (employeeSchedules.length > 0) {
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
                alert("There are no valid employee rows to copy.");
            }
        });
    }

    // Вставлення (Paste)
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

                if (!employeeRow) {
                    continue;
                }

                for (const targetDate of currentWeekDates) {
                    const targetDay = new Date(targetDate).getDay();
                    const sourceSchedule = employeeSchedule.schedules.find(
                        (s) => new Date(s.date).getDay() === targetDay
                    );

                    if (!sourceSchedule) {
                        continue;
                    }

                    const startTime = sourceSchedule.start_time || null;
                    const endTime = sourceSchedule.end_time || null;

                    const data = {
                        employee_id: employeeId,
                        date: targetDate,
                        start_time: startTime,
                        end_time: endTime,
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
                        if (startInput) startInput.value = startTime;
                        if (endInput) endInput.value = endTime;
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
                        "X-Requested-With": "XMLHttpRequest",
                    },
                    body: JSON.stringify({ schedules: schedulesToSave }),
                })
                    .then((response) => {
                        if (response.status === 302 || response.redirected) {
                            alert(
                                "Session expired or Unauthorized. Please log in again."
                            );
                            window.location.href = "/login";
                            throw new Error(
                                "Unauthorized access (302/Redirect)"
                            );
                        }
                        if (response.status === 422) {
                            return response.json().then((data) => {
                                console.error(
                                    "Validation Errors (422):",
                                    data.errors
                                );
                                alert(
                                    "Validation failed. Check the console for details."
                                );
                                throw new Error("Validation failed (422)");
                            });
                        }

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
                        console.error("Error saving schedule (Catch):", error);
                    });
            }
        });
    }

    // Publish
    if (publishBtn) {
        publishBtn.addEventListener("click", function () {
            if (
                !confirm(
                    "Are you sure you want to publish the schedule? This action cannot be undone."
                )
            ) {
                return;
            }

            const currentDateStr = window.scheduleData.currentDate;
            fetch("/admin/calendar/publish", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({ date: currentDateStr }),
            })
                .then((response) => {
                    if (response.status === 302 || response.redirected) {
                        alert(
                            "Session expired or Unauthorized. Please log in again."
                        );
                        window.location.href = "/login";
                        throw new Error("Unauthorized access (302/Redirect)");
                    }

                    if (response.status === 422) {
                        return response.json().then((data) => {
                            console.error(
                                "Validation Errors (422):",
                                data.errors
                            );
                            alert(
                                "Validation failed. Check the console for details."
                            );
                            throw new Error("Validation failed (422)");
                        });
                    }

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

    // Хаголовок, оновлення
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

    // Автозберігання
    const workTimeInputs = document.querySelectorAll(".work-time-input");
    if (workTimeInputs.length > 0) {
        workTimeInputs.forEach((input) => {
            input.addEventListener("blur", function () {
                const employeeId = this.dataset.employeeId;
                const date = this.dataset.date;

                const startValue = document.querySelector(
                    `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="start"]`
                ).value;
                const endValue = document.querySelector(
                    `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="end"]`
                ).value;

                const data = {
                    employee_id: employeeId,
                    date: date,
                    start_time: startValue || null,
                    end_time: endValue || null,
                };

                fetch("/admin/calendar/save-schedule", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                    },
                    body: JSON.stringify(data),
                })
                    .then((response) => {
                        if (response.status === 302 || response.redirected) {
                            alert(
                                "Session expired or Unauthorized. Please log in again."
                            );
                            window.location.href = "/login";
                            throw new Error(
                                "Unauthorized access (302/Redirect)"
                            );
                        }

                        if (response.status === 422) {
                            return response.json().then((data) => {
                                console.error(
                                    "Validation Errors (422):",
                                    data.errors
                                );
                                alert("Validation failed.");
                                throw new Error("Validation failed (422)");
                            });
                        }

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
