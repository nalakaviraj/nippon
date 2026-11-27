#!/usr/bin/env python3
"""Build the Hostinger layout without local secrets or runtime files."""
from pathlib import Path
import shutil
import sys

root = Path(__file__).resolve().parents[1]
target = Path(sys.argv[1]).resolve()
if target.exists():
    raise SystemExit(f"Build directory must not already exist: {target}")
target.mkdir(parents=True)


def ignore(directory, names):
    relative = Path(directory).relative_to(root / 'Files/core')
    excluded = {name for name in names if name == '.env' or name.startswith('.env.')}
    if str(relative) in ('storage', 'bootstrap/cache', 'temp'):
        excluded.update(names)
    return excluded


shutil.copytree(root / 'Files/core', target / 'core', ignore=ignore)
for directory in ['storage/app', 'storage/logs', 'storage/framework/cache/data',
                  'storage/framework/sessions', 'storage/framework/views', 'bootstrap/cache']:
    (target / 'core' / directory).mkdir(parents=True, exist_ok=True)
public = target / 'public'
public.mkdir()
shutil.copytree(root / 'Files/assets', public / 'assets')
index = (root / 'Files/index.php').read_text()
index = index.replace("__DIR__.'/../storage/framework/maintenance.php'",
                      "__DIR__.'/../sparecom-release/core/storage/framework/maintenance.php'")
index = index.replace("__DIR__.'/core/", "__DIR__.'/../sparecom-release/core/")
(public / 'index.php').write_text(index)
bootstrap = target / 'core/bootstrap/app.php'
content = bootstrap.read_text()
content = content.replace('})->create();',
    "})->create()->usePublicPath(env('PUBLIC_PATH', dirname(__DIR__, 2)));")
bootstrap.write_text(content)
htaccess = (root / 'Files/.htaccess').read_text()
htaccess = 'DirectoryIndex index.php\nOptions -Indexes\n' + htaccess
htaccess = htaccess.replace('    RewriteEngine On', r'''    RewriteEngine On

    RewriteCond %{HTTPS} !=on
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]

    RewriteCond %{REQUEST_URI} !^/assets/templates/basic/css/color\.php$
    RewriteRule ^assets/.*\.(?:php[0-9]*|phtml|phar)(?:/|$) - [F,L,NC]''')
(public / '.htaccess').write_text(htaccess)
print(f'Deployment prepared: {target}')
