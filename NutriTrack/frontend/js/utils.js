function escapeFoodText(value) {
    const element = document.createElement("div");
    element.textContent = String(value);
    return element.innerHTML;
}
function todayLocal() {
    const date = new Date();
    return new Date(date - date.getTimezoneOffset()*60000).toISOString().slice(0,10);
}
