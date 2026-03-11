document.addEventListener("DOMContentLoaded", function() {
    var bars = document.querySelectorAll(".notify-notification-bar");
    bars.forEach(function(bar) {
        var id = (bar.id && bar.id.replace("notify-notification-bar-", "")) || "";
        if (!id) return;
        if (!getCookie("notifyDismissed_" + id)) {
            bar.style.display = "block";
        }
    });

    document.addEventListener("click", function(e) {
        if (!e.target.classList.contains("notify-dismiss")) return;
        var btn = e.target;
        var id = btn.getAttribute("data-id");
        if (!id) return;
        setCookie("notifyDismissed_" + id, "true", 30);
        var bar = btn.closest(".notify-notification-bar");
        if (bar) bar.style.display = "none";
    });
});

function setCookie(name, value, days) {
    var expires = "";
    if (days) {
        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (value || "") + expires + "; path=/";
}

function getCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(";");
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) === " ") c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}
