$(document).ready(function () {

    // Show or clear an error message under a field
    function setError(selector, message) {
        var $field = $(selector).closest(".field");
        $field.find(".error").text(message);
        $field.toggleClass("invalid", message !== "");
    }

    // Live character counter for the comments box
    $("#comments").on("input", function () {
        $("#count").text($(this).val().length);
    });

    // Allow only digits in the phone field
    $("#phone").on("input", function () {
        $(this).val($(this).val().replace(/[^0-9]/g, "").slice(0, 10));
    });

    // Clear a field's error as soon as the user edits it
    $("#regForm").on("input change", "input, select, textarea", function () {
        setError(this, "");
    });

    $("#regForm").on("submit", function (event) {
        var valid = true;

        var name = $("#fullname").val().trim();
        var email = $("#email").val().trim();
        var phone = $("#phone").val().trim();
        var dob = $("#dob").val();
        var college = $("#college").val().trim();

        if (name.length < 3) { setError("#fullname", "Enter your full name (min 3 letters)."); valid = false; }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { setError("#email", "Enter a valid email address."); valid = false; }
        if (!/^[0-9]{10}$/.test(phone)) { setError("#phone", "Enter a valid 10-digit phone number."); valid = false; }
        if (dob === "") { setError("#dob", "Select your date of birth."); valid = false; }
        else if (new Date(dob) > new Date()) { setError("#dob", "Date of birth cannot be in the future."); valid = false; }
        if ($("input[name='gender']:checked").length === 0) { setError("#gender", "Select a gender."); valid = false; }
        if (college === "") { setError("#college", "Enter your college or organisation."); valid = false; }
        if ($("#workshop").val() === "") { setError("#workshop", "Choose a workshop."); valid = false; }
        if ($("input[name='slot[]']:checked").length === 0) { setError("#slot", "Pick at least one slot."); valid = false; }

        if (!valid) {
            event.preventDefault();
            // Shake the card and scroll to the first error
            $(".card").addClass("shake");
            setTimeout(function () { $(".card").removeClass("shake"); }, 400);
            $("html, body").animate({ scrollTop: $(".invalid").first().offset().top - 20 }, 300);
        }
    });

    // Reset button also clears errors and the counter
    $("#regForm").on("reset", function () {
        $(".field").removeClass("invalid").find(".error").text("");
        $("#count").text("0");
    });
});
