$(document).ready(function () {
    $(".date-input-field").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        yearRange: "1950:2050",
    });
});
