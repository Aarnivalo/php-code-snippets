# `textloader.php`

`textloader.php` provides localized database-backed text for PHP applications.

The `textloader` class reads content from the `texts` database table using the current session language. It also supports an optional administrator preview mode that displays text identifiers instead of database values.

## Database Structure

The `texts` table is expected to contain:

| Column | Purpose |
|---|---|
| `id` | Unique record identifier |
| `id_language` | Language code, such as `EN` or `JA` |
| `identifier` | Application-facing text key |
| `string` | Localized text or HTML content |

Example:

```sql
SELECT string
FROM texts
WHERE id_language = 'EN'
  AND identifier = 'service2';
```

## Usage

Create a text loader and call `loadText()` with a text identifier:

```php
$text = new textloader();

echo $text->loadText('index1');
```

The loader retrieves the matching string using:

```php
$_SESSION['languageID']
```

For example, setting `languageID` to `EN` loads English text. Setting it to `JA` loads Japanese text.

## Placeholder Support

Text strings can contain numbered placeholders:

```text
Hello, #1!
```

Pass replacement values to `loadText()`:

```php
echo $text->loadText('welcome_message', 'Sam');
```

The first placeholder is replaced with `Sam`:

```text
Hello, Sam!
```

Multiple placeholders are supported:

```php
echo $text->loadText('status_message', 'Sam', 'completed');
```

## Administrator Preview Mode

If the user is an administrator and `adminmode=true`, the loader returns the identifier instead of the database content:

```php
index.php?adminmode=true
```

This makes text locations easier to identify during development.

## Database and PHP Maintenance Prompts

Example prompts for an MCP database and coding tool:

```text
Update the database text with identifier "service2" for language "EN".
Replace the content with formatted HTML containing H2 subheadings and
paragraph elements.
```

```text
Read classes/textloader.php and improve its database error handling.
Do not expose internal PDO errors to normal users.
```

```text
Update loadText() so missing database records return an empty string
instead of triggering an undefined array-key error.
```

```text
Add a method to textloader.php that retrieves every text entry for
language "EN". Include a SQL query and PHP example.
```

```text
Modify classes/textloader.php to use the null-safe session access
patterns currently used in html/index.php.
```

```text
Add support for both identifier and language lookup while preserving
the existing loadText() signature.
```

## Security Recommendations

- Database content should be treated as trusted HTML only if it is controlled by administrators.
- Escape plain text with `htmlspecialchars()` before displaying it.
- Render trusted database HTML directly when formatting such as `<h2>`, `<p>`, or links must be preserved.
- Use parameterized queries to prevent SQL injection.
- Avoid displaying database or PDO error details to anonymous users.
- Initialize session variables such as `languageID`, `usertype`, `adminmode`, and `DEBUG` before calling `loadText()`.

## Dependencies

`textloader.php` requires:

- An active PDO database connection assigned to `$GLOBALS['dbh']`
- A `texts` table with the expected columns
- Session variables for language and optional administrator settings
