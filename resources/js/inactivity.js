(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]');
    if (!csrf) return;

    const logoutForm = document.getElementById('logout-form');
    if (!logoutForm) return;

    const warningTime = 1000 * 60 * 14; // 14 minutes
    const logoutTime  = 1000 * 60 * 15; // 15 minutes

    let warningTimer, logoutTimer, warningBanner, forceLogoutTimer;

    function resetTimer() {
        clearTimeout(warningTimer);
        clearTimeout(logoutTimer);
        clearTimeout(forceLogoutTimer);

        removeWarning();

        warningTimer = setTimeout(showWarning, warningTime);
        logoutTimer = setTimeout(logoutUser, logoutTime);
    }

    function showWarning() {
        if (warningBanner) return; // don't duplicate
        warningBanner = document.createElement("div");
        warningBanner.id = "inactivity-warning";
        warningBanner.innerHTML = `
            <div style="position:fixed;top:0;left:0;width:100%;background:#ffcc00;
                padding:15px;text-align:center;z-index:9999;">
                ⚠️ You’ve been inactive. You will be logged out in 1 minute.
            </div>`;
        document.body.appendChild(warningBanner);

        // if user still does nothing → force logout after 1 minute
        forceLogoutTimer = setTimeout(logoutUser, 60000);
    }

    function removeWarning() {
        if (warningBanner) {
            warningBanner.remove();
            warningBanner = null;
        }
    }

    // function logoutUser() {
    //     fetch("/logout", {
    //         method: "POST",
    //         headers: {
    //             "X-CSRF-TOKEN": csrf.content,
    //             "Content-Type": "application/json"
    //         }
    //     }).then(() => {
    //         window.location.replace("{{ route('login') }}");
    //     }).catch(() => {
    //         // fallback if fetch fails
    //         window.location.replace("{{ route('login') }}");
    //     });
    // }
    function logoutUser() {
    window.location.href = "/force-logout";
}

    // Reset on activity
    ["mousemove", "keypress", "scroll", "click"].forEach(evt =>
        document.addEventListener(evt, resetTimer)
    );

    resetTimer();
})();
