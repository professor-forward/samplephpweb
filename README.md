# samplephp

A do-nothing PHP site. Its only job is to prove your PHP setup works: a page that says hello, a tiny JSON API, and a few unit tests.

There's no database, on purpose. When you want one, [samplephppsqlapp](https://github.com/professor-forward/samplephppsqlapp) is the next step.

## What you need

- PHP 8.x (8.2 or newer, for PHPUnit 11)
- [PHPUnit](https://phpunit.de)

On a Mac with [Homebrew](https://brew.sh):

```bash
brew install php phpunit
```

On Ubuntu or Debian:

```bash
sudo apt install php-cli phpunit
```

Check:

```bash
php --version       # PHP 8.something
phpunit --version   # PHPUnit 11.something (10 works too)
```

## Run it

```bash
./bin/server
```

```
[Wed Dec  9 14:00:00 2026] PHP 8.x Development Server (http://localhost:4000) started
```

Open [http://localhost:4000](http://localhost:4000). You'll see "Hello World" and a form. Type your name, press Go, and the page says hello to you.

Want another port? `PORT=8080 ./bin/server`.

Two more pages:

- [http://localhost:4000/api.php?name=Ada](http://localhost:4000/api.php?name=Ada) returns `{"message":"Hello Ada"}`. The same greeting, as JSON.
- [http://localhost:4000/info.php](http://localhost:4000/info.php) shows `phpinfo()`, so you can check which PHP version and extensions the server is really using. Handy for debugging, but never deploy it.

From the command line:

```bash
curl "http://localhost:4000/api.php?name=Ada"
curl -d "myName=Ada" http://localhost:4000/
```

## Run the tests

```bash
./bin/test
```

```
PHPUnit 11.x by Sebastian Bergmann and contributors.

.....                                                               5 / 5 (100%)

OK (5 tests, 5 assertions)
```

The tests live in `tests/models/MessageTest.php`. Break `Message::hello` on purpose and watch them fail. That's how you know they're testing something.

## How it's put together

```
bin/server                          starts PHP's built-in web server on public/
bin/test                            runs the tests
public/index.php                    the homepage: reads the form, picks a view
public/api.php                      the JSON version
public/info.php                     phpinfo(), for debugging
public/_config.php                  autoloading and small view helpers
app/models/Message.php              the "business logic", all one line of it
app/views/homepage.html.php         the page body
app/views/layout/layout.html.php    the HTML around every page
tests/                              PHPUnit tests and their bootstrap
```

Pages in `public/` do the work and set a few values. Views in `app/views/` only print them. The helpers in `_config.php` connect the two:

- `g("h1")` reads a value the page set
- `require_view("homepage")` renders `app/views/homepage.html.php`
- `h($value)` escapes a value before it goes into HTML

Always print through `h()`. Try typing `<b>Ada</b>` into the form. You'll see the tags as text instead of bold, which means nobody can inject HTML or JavaScript into your page.

andrew
