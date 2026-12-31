BookNest (PHP + AJAX + Session/Cookie + JSON + XML, MVC, no database)

RUN IN XAMPP
1. Copy the "booknest" folder into C:\xampp\htdocs
2. Start Apache (MySQL is not needed)
3. Open http://localhost/booknest/controller.php
Do not open the files by double-clicking them; PHP needs a server.

TRY IT
Register -> you are logged in and sent to My Profile
-> Logout -> Login again (tick "Remember my email").

FILES
model.php       the data array, saving, validation, XML
view.php        all HTML
controller.php  requests, session, cookies, JSON/XML replies
assets/         your CSS and JavaScript (AJAX)
data/           users.json is created here on the first registration

WHERE EACH TOPIC IS
AJAX     assets/register.js, login.js, profile.js (XMLHttpRequest)
Session  controller.php: $_SESSION keeps the user logged in
Cookie   remember_email (controller.php), theme (theme.js + controller.php)
JSON     users.json (model.php) and the AJAX replies (controller.php)
XML      profileToXml() in model.php; My Profile loads it with responseXML (profile.js)

NOTE
For localhost practice with made-up data. data/.htaccess blocks users.json on
Apache. PHP's built-in server (php -S) ignores .htaccess.
