# Hugging Face Space deploy notes

The Laravel API runs on a Hugging Face Space, Docker SDK, free CPU tier,
no card. A Space is its own git repo, and its root must hold the
Dockerfile and the app files. Our app files live in backend/ in the main
GitHub repo, so we sync them into the Space repo. The GitHub repo stays
the source of truth.

## Steps

1. Clone the Space repo:

   ```bash
   git clone https://huggingface.co/spaces/mubaraqyusuf/eneba-marketplace-api
   ```

2. From the root of the eneba-marketplace repo, run the sync script with
   the path of the cloned Space folder:

   ```bash
   bash deploy/hf/sync.sh ../eneba-marketplace-api
   ```

   The script copies the contents of backend/ into the Space root,
   skips vendor, removes any .env file from the copy, and puts the Space
   README (with the Hugging Face frontmatter) in place.

3. Set the secrets and variables in the Space settings, by name only
   here. Values come from the Neon details in Vercel, never from git:
   APP_ENV, APP_DEBUG, APP_KEY, APP_URL, DB_CONNECTION, DATABASE_URL,
   DATABASE_URL_UNPOOLED, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME,
   DB_PASSWORD, FRONTEND_URL, CORS_ALLOWED_ORIGINS.

4. Commit and push the Space repo:

   ```bash
   cd ../eneba-marketplace-api
   git add .
   git commit -m "Sync backend from eneba-marketplace repo"
   git push
   ```

5. Wait for the Space build to finish, then check the health endpoint:

   ```bash
   curl https://mubaraqyusuf-eneba-marketplace-api.hf.space/api/health
   ```

   The start command in the Dockerfile runs config cache, migrations
   and the idempotent seed against Neon first, then serves on the PORT
   the host sets, which is 7860 on Hugging Face Spaces.

## Notes

- Free Spaces sleep after about 48 hours idle and wake on request. The
  first request after a sleep can be slow.
- If code changes in backend/, run the sync again and push the Space
  repo again. Do not edit code inside the Space repo.
