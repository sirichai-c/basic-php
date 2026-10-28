# Basic PHP Form that writes to SQLite 3

> **Status: archived.** A small tutorial from 2022, kept as a reference. It is a learning example: it has no login,
> no spam protection and no way to read the comments back, so do not put it on a public site as it is.

A form with a name, an email and a comment. When you send it, [HandleForm.php](./HandleForm.php) saves it to a
SQLite 3 database. It needs PHP 8 with the SQLite3 extension (`php -m | grep -i sqlite3`) and the `sqlite3` command.

## Run it

Create the database file and the table (the table is described in [responses.sql](./responses.sql)):

```sh
sqlite3 form_log.db < responses.sql
```

Start PHP's built-in server:

```sh
php -S localhost:8000
```

Open http://localhost:8000, send the form, and look at what was saved:

```sh
sqlite3 form_log.db "SELECT * FROM responses;"
```

## How it works

| File | Does |
|---|---|
| [index.php](./index.php) | the HTML form, which posts to `HandleForm.php` |
| [HandleForm.php](./HandleForm.php) | checks the three fields are filled, inserts them with a prepared statement, thanks you |
| [config.php](./config.php) | opens the database file (`form_log.db`) and names the table |
| [responses.sql](./responses.sql) | the table: `id`, `name`, `email`, `comment` |

## Live Coding 📷

[![Live Coding](./live_coding.png)](https://youtu.be/tjFvfxaQd_k)

[Link](https://youtu.be/tjFvfxaQd_k)

## Security notes

The first version of this tutorial built the SQL by pasting the form values into the query (a *SQL injection* hole)
and printed the name back as raw HTML (a *cross-site scripting* hole). Both are fixed: the query is now a prepared
statement and the output is escaped with `htmlspecialchars`. If you copy this, keep those two.

## License

MIT, see [LICENSE](./LICENSE).
