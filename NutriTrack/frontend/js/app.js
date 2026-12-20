const CONTROLLERS = {
    "food-search": FoodSearchController,
    "dashboard": DashboardController,
    "history": HistoryController,
    "profile": ProfileController,
    "diary": DiaryController,
    "login": LoginController,
    "register": RegisterController,
    "records": RecordsController,
};

async function start() {
    if (Auth.token) {
        try { Auth.user = await AuthService.me(); }
        catch (error) { Auth.logout(); }
    }
    const router = $.spapp({
        defaultView: "dashboard", templateDir: "./views/",
        guard(id) {
            $("#notice").empty();
            const signedIn = !!Auth.user;
            $(".sidebar,.profile-button").toggle(signedIn);
            $(".app-layout").toggleClass("signed-out", !signedIn);
            $(".nav-link-custom").removeClass("active").filter('[data-page="'+id+'"]').addClass("active");
            const guest = ["login","register"].includes(id);
            if (!guest && !signedIn) return "login";
            return guest && signedIn ? "dashboard" : id;
        }
    });
    Object.entries(CONTROLLERS).forEach(([id,controller]) => router.route(id,controller));
    $(document).on("click","[data-page]",function(e) {
        e.preventDefault();
        location.hash = this.dataset.page;
    });
    $("#logout").on("click",()=>Auth.logout());
    router.run();
}
if (location.protocol !== "file:") start();
