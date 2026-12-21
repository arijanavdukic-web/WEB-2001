const RegisterController = {
    init() {
        $("#register-form").on("submit",async e => {
            e.preventDefault();
            const password = $("#register-password").val();
            if (password !== $("#confirm-password").val()) return $("#registerError").text("Passwords must match.");
            try {
                await AuthService.register({name:$("#register-name").val(),email:$("#register-email").val(),password});
                location.hash = "login";
            } catch (error) { $("#registerError").text(error.message); }
        });
    }
};
