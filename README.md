# Nippon / SpareCom

## Contributor setup (Linux)

Requirements: Git, Docker, PHP 8.3 with PDO MySQL, GD, BCMath, cURL,
mbstring, XML and ZIP extensions. Dependencies are bundled in `Files/core/vendor`;
do not run Composer update over the reviewed security changes.

```bash
git clone git@github.com:nalakaviraj/nippon.git
cd nippon
php scripts/setup-local.php
docker run -d --name sparecom-db --env-file .local/mysql.env \
  -p 127.0.0.1:3311:3306 -v sparecom-db-data:/var/lib/mysql mysql:8.0
```

Wait until this succeeds (MySQL initialization may take a minute):

```bash
docker exec sparecom-db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysqladmin ping -u sparecom --silent'
```

Import into the **new, empty local database only**; this replaces tables:

```bash
docker exec -i sparecom-db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u sparecom sparecom' < database/local-setup.sql
php scripts/create-local-admin.php
bash start-local.sh
```

Site: http://127.0.0.1:8091
Admin: http://127.0.0.1:8091/admin
Read the randomly generated credentials in `.local/admin-login.txt`.
On later starts, run only `bash start-local.sh`; do not reimport the SQL.
Ports 8091 and 3311 and container name `sparecom-db` must be available.

`database/local-setup.sql` contains the complete schema and sanitized starter
settings, page content, languages and notification templates. It has no live
users, orders, API keys, admin passwords or inventory. Add local test products
through admin. Payment and external service configuration starts empty.

Production database data and credentials are never stored in Git. GitHub
push deployment does not import this SQL or modify the live database.
See [DEPLOYMENT.txt](DEPLOYMENT.txt) for deployment behavior.
