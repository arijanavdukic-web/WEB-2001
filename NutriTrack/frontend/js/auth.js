const Auth = {
    get token() { return localStorage.getItem("nutritrack.jwt"); },
    user: null,
    start(session) {
        localStorage.setItem("nutritrack.jwt", session.token);
        this.user = session.user;
        location.hash = "dashboard";
    },
    logout() {
        localStorage.removeItem("nutritrack.jwt");
        this.user = null;
        location.hash = "login";
    }
};
