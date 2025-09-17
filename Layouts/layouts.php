<?php

class layouts {
    public function heading($conf) {
        echo "Welcome to our Library!";
    }
    public function welcome($conf) {
        echo "<p>Sign up to borrow books</p>";
    }
    public function footer($conf) {
        echo "<footer>
        Copyright &copy; " . date("Y") . " Barcelona
        <br>Contact us at <a href='mailto:info@visca.com'>info@visca.com</a></footer>";
    }
}