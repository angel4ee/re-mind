FULL UPLOAD (no .env, no vendor, no storage)

1. In WinSCP, open the SERVER's project root (the folder that contains app, config, lang, public, artisan) in the right panel.
2. In the left panel open this uploadFull folder.
3. Select EVERYTHING inside uploadFull (app, bootstrap, config, database, lang, public, resources, routes) - NOT the uploadFull folder itself - and drag to the right. Choose "Yes to all" when asked to overwrite.
4. Do NOT upload into storage/.
5. Afterwards run (or ask hosting to run): php artisan optimize:clear
   (without SSH: delete the files in bootstrap/cache, except .gitignore, then reload the site)
