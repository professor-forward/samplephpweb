# samplephpweb

A small PHP website in two steps. First, a page that says hello, to prove PHP works. Then, a page that reads from Postgres, to prove the database works too.

Want JSON instead of HTML? That's [samplephpapi](https://github.com/professor-forward/samplephpapi).

## What you need

- PHP 8.x (8.2 or newer, for PHPUnit 11) with the `pgsql` extension
- [PHPUnit](https://phpunit.de)
- PostgreSQL 14

On a Mac with [Homebrew](https://brew.sh):

```bash
brew install php phpunit postgresql@14
brew services start postgresql@14
```

On Ubuntu or Debian:

```bash
sudo apt install php-cli php-pgsql phpunit postgresql
```

Check:

```bash
php --version       # PHP 8.something
phpunit --version   # PHPUnit 11.something (10 works too)
php -m | grep pgsql # should print pgsql
psql --version      # psql (PostgreSQL) 14.something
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

[http://localhost:4000/info.php](http://localhost:4000/info.php) shows `phpinfo()`, so you can check which PHP version and extensions the server is really using. Handy for debugging, but never deploy it.

## Add the database

```bash
./bin/db/create
```

That creates a `samplephpweb` database, loads `db/schema.sql`, then `db/seed.sql`. It drops the database first, so run it whenever you want a fresh start.

Now open [http://localhost:4000/actions.php](http://localhost:4000/actions.php). You'll see a table with three actions, straight from Postgres.

Poke at it from `psql` and reload the page:

```bash
psql samplephpweb
```

```sql
INSERT INTO actions (name, entity_type, entity_id, data)
VALUES ('action_added', 'banana', 'yellow', '{"num": 6}');
```

Two more scripts, for when you care about your data:

```bash
./bin/db/backup     # saves db/backups/latest.sql
./bin/db/restore    # loads it back in
```

To use a database somewhere else, set `DATABASE_URL`:

```bash
DATABASE_URL="postgresql://me:secret@db.example.com:5432/mydb" ./bin/server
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
bin/db/create, backup, restore      manage the samplephpweb database
db/schema.sql                       the whole schema, as of the latest migration
db/migrations/                      each change to the schema, one file at a time
db/seed.sql                         a little sample data
public/index.php                    the homepage: reads the form, picks a view
public/actions.php                  reads the actions table, picks a view
public/info.php                     phpinfo(), for debugging
public/_config.php                  autoloading and small view helpers
app/models/Message.php              the "business logic", all one line of it
app/models/Db.php                   connects to Postgres and runs queries
app/views/homepage.html.php         the homepage body
app/views/actions.html.php          the actions table
app/views/layout/layout.html.php    the HTML around every page
tests/                              PHPUnit tests and their bootstrap
```

Pages in `public/` do the work and set a few values. Views in `app/views/` only print them. The helpers in `_config.php` connect the two:

- `g("h1")` reads a value the page set
- `require_view("homepage")` renders `app/views/homepage.html.php`
- `h($value)` escapes a value before it goes into HTML

`Db::all($sql, $params)` runs a query with `$1`, `$2` placeholders, so values never get glued into the SQL string. That's what stops SQL injection.

Always print through `h()`. Try typing `<b>Ada</b>` into the form. You'll see the tags as text instead of bold, which means nobody can inject HTML or JavaScript into your page.

andrew
