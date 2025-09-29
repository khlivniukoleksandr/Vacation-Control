document.addEventListener("DOMContentLoaded", function () {
    const copyScheduleBtn = document.getElementById("copyScheduleBtn");
    const pasteScheduleBtn = document.getElementById("pasteScheduleBtn");

    const publishToggle = document.getElementById("publishToggle");

    const draftLabel = document.getElementById("draftLabel");

    const calendarRows = document.querySelectorAll(
        ".calendar-row:not(:first-child)"
    );
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    const currentDate = new Date(window.scheduleData.currentDate);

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

    if (publishToggle) {
        publishToggle.addEventListener("change", function () {
            const dateToToggle = this.getAttribute("data-date");
            const isPublished = this.checked;

            const actionName = isPublished ? "publish" : "unpublish";

            if (
                !confirm(
                    `Are you sure you want to publish the schedule for this week?`
                )
            ) {
                this.checked = !isPublished;
                return;
            }

            fetch("/admin/calendar/publish", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({
                    date: dateToToggle,
                    is_published: isPublished,
                }),
            })
                .then((response) => {
                    if (!response.ok) {
                        const contentType =
                            response.headers.get("content-type");

                        if (
                            contentType &&
                            contentType.indexOf("application/json") !== -1
                        ) {
                            return response.json().then((errorData) => {
                                throw new Error(
                                    errorData.message ||
                                        "Error processing the request (JSON)"
                                );
                            });
                        } else {
                            throw new Error(
                                `Server Error: ${response.status} ${response.statusText}`
                            );
                        }
                    }
                    return response.json();
                })
                .then((data) => {
                    alert(data.message);

                    window.location.reload();
                })
                .catch((error) => {
                    console.error("Error toggling schedule:", error);
                    alert(`Error with change status: ${error.message}`);

                    this.checked = !isPublished;
                });
        });
    }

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

                const startInput = document.querySelector(
                    `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="start"]`
                );
                const endInput = document.querySelector(
                    `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="end"]`
                );

                const startValue = startInput.value;
                const endValue = endInput.value;

                const data = {
                    employee_id: employeeId,
                    date: date,
                    start_time: startValue || null,
                    end_time: endValue || null,
                };
                if (!startValue || !endValue) {
                    console.warn("Неповні дані", {
                        startValue,
                        endValue,
                    });
                }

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
                            updateHoursDisplay(startInput, endInput);
                            updateWeeklyTotal(employeeRow);

                            if (draftLabel) {
                                if (!publishToggle.checked) {
                                    draftLabel.classList.remove("hidden");
                                } else {
                                    draftLabel.classList.add("hidden");
                                }
                            }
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
document.querySelectorAll(".toggle-colleagues").forEach((btn) => {
    btn.addEventListener("click", () => {
        const svg = btn.querySelector("svg");
        const row = btn.closest(".calendar-row");

        const lists = row.querySelectorAll(".colleagues-list");

        let targetList = null;
        lists.forEach((list) => {
            if (
                btn.compareDocumentPosition(list) &
                Node.DOCUMENT_POSITION_FOLLOWING
            ) {
                if (!targetList) targetList = list;
            }
        });

        if (targetList) {
            targetList.classList.toggle("hidden");
            svg.classList.toggle("rotate-180");
        }
    });
});
