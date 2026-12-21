const LoginController = {
    async init() {
        $("#login-form").on("submit", async e => {
            e.preventDefault();
            try {
                Auth.start(await AuthService.login({
                    email: $("#login-email").val(), password: $("#login-password").val(), code: $("#login-code").val()
                }));
            } catch (error) { $("#loginError").text(error.message); }
        });
        try {
            const config = await AuthService.config();
            if (!config.google_client_id || !$("#googleLogin").length) return;
            if (!window.google?.accounts?.id) {
                await new Promise((resolve, reject) => {
                    const script = document.createElement("script");
                    script.src = "https://accounts.google.com/gsi/client";
                    script.onload = resolve;
                    script.onerror = () => reject(new Error("Google sign-in is unavailable. Email sign-in still works."));
                    document.head.appendChild(script);
                });
            }
            if (!$("#googleLogin").length) return;
            google.accounts.id.initialize({client_id: config.google_client_id, callback: async result => {
                try { Auth.start(await AuthService.google({id_token: result.credential, code: $("#login-code").val()})); }
                catch (error) { $("#loginError").text(error.message); }
            }});
            google.accounts.id.renderButton(document.getElementById("googleLogin"), {theme:"outline"});
        } catch (error) { $("#loginError").text(error.message); }
    }
};
