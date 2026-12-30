$(document).ready(function () {
    $("#year").text(new Date().getFullYear());

    // Live applicant preview in sidebar
    $("#full_name").on("input", function () {
        $("#preview-name").text($(this).val().trim() || "Applicant Name");
    });
    $("#course").on("change", function () {
        $("#preview-course").text($(this).val() || "Select your preferred program");
    });

    // Restrict mobile input to 10 numeric digits
    $("#mobile").on("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });

    // Client-side file check
    $("#document").on("change", function () {
        const file = this.files[0];
        const allowed = ["application/pdf", "image/jpeg", "image/png"];
        if (!file) {
            $("#file-status").text("No file selected.").css("color", "");
            return;
        }
        if (!allowed.includes(file.type) || file.size > 2 * 1024 * 1024) {
            this.value = "";
            $("#file-status").text("Invalid file. Choose PDF/JPG/PNG under 2 MB.").css("color", "#b42318");
            return;
        }
        $("#file-status").text("Attached: " + file.name).css("color", "#1f6e52");
    });

    // Highlight empty required fields on submit
    $("#regForm").on("submit", function () {
        $(this).find("[required]").each(function () {
            if (this.type !== "checkbox") {
                $(this).css("border-color", $(this).val().trim() ? "#d5cab9" : "#b42318");
            }
        });
    });

    $("#regForm").on("reset", function () {
        setTimeout(function () {
            $("#preview-name").text("Applicant Name");
            $("#preview-course").text("Select your preferred program");
            $("#file-status").text("No file selected.").css("color", "");
        }, 10);
    });
});
