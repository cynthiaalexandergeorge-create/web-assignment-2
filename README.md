# Tech Workshop Registration (HTML + CSS + JavaScript + jQuery + PHP)

An online registration form. On a successful submission (button click), the details are shown in the browser as a formatted confirmation page.

## Files
| File | Purpose |
|------|---------|
| `index.php`  | Registration form (HTML) |
| `style.css`  | Styling (gradient background, card, table, responsive, print) |
| `script.js`  | jQuery: client-side validation, inline errors, phone digit filter, character counter, shake animation |
| `submit.php` | PHP: server-side validation, output escaping, formatted result page with Registration ID |
| `Dockerfile` | Needed only if you host on Render |

## Run locally
```
php -S localhost:8000
```
Open http://localhost:8000 (or copy the folder into `xampp/htdocs/` and open http://localhost/workshop-registration).

## Host on a cloud platform

### Option A: InfinityFree (free PHP hosting, easiest)
1. Sign up at https://infinityfree.com and create an account (pick a free subdomain).
2. Open **Control Panel → Online File Manager** → go into `htdocs`.
3. Delete the default `index2.html`, then upload `index.php`, `submit.php`, `script.js`, `style.css`.
4. Visit `https://yourname.infinityfreeapp.com`.

### Option B: Render (Docker)
1. Push this folder to a GitHub repository.
2. On https://render.com: **New → Web Service** → connect the repo.
3. Runtime: **Docker** (it uses the included `Dockerfile`), instance type: Free → **Create**.
4. Render gives you a URL like `https://workshop-registration.onrender.com`.
