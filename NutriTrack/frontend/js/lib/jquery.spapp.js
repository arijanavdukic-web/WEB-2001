// Adapted from IBU Web Programming 2026, week 11, jquery.spapp.js.
// Reload a fresh template on navigation so handlers never accumulate.
(function ($) {
    $.spapp = function ({defaultView, templateDir, guard}) {
        const routes = new Map();
        let revision = 0;
        function change() {
            const current = ++revision;
            const id = location.hash.slice(1);
            const target = guard(routes.has(id) ? id : defaultView);
            $("main#spapp > section").hide().empty();
            if (target !== id) {
                location.hash = target;
                return;
            }
            const section = $("#" + id).show().text("Loading…");
            $("<div>").load(templateDir + id + ".html", function (_, status) {
                if (current !== revision) return;
                if (status === "error") return section.text("Could not load this page.");
                section.empty().append($(this).contents());
                routes.get(id).init();
            });
        }
        return {
            route: (id, controller) => routes.set(id, controller),
            run() { $(window).on("hashchange", change); change(); }
        };
    };
})(jQuery);
