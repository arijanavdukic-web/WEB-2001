const AuthService = {
    login: data => RestClient.request("POST", "/auth/login", data),
    register: data => RestClient.request("POST", "/auth/register", data),
    me: () => RestClient.request("GET", "/auth/me"),
    update: data => RestClient.request("PUT", "/auth/me", data),
    config: () => RestClient.request("GET", ""),
    google: data => RestClient.request("POST", "/auth/google", data),
    factor: (action, code) => RestClient.request("POST", "/auth/2fa/" + action, {code})
};
