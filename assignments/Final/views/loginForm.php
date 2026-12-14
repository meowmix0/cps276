<?php
function init() {
    return '<h1>Login</h1><p id="error" class="text-danger"></p><form id="loginForm"><div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="text" id="email"></div><div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password"></div><input type="submit" class="btn btn-primary" value="Login"></form><script src="js/loginForm.js"></script>';
}
