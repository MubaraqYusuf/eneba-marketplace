# AWS hosting: App Runner in Frankfurt

The backend runs on AWS App Runner, region eu-central-1 (Frankfurt), as a
container image. Frankfurt is the same region as the Neon database, which
keeps the database round trips short. The frontend stays on Vercel and the
database stays on Neon. Railway stays live until the App Runner URL is
verified, then VITE_API_BASE_URL in Vercel switches to it.

## How deploys work

1. A push to main that touches `backend/` runs the GitHub Actions workflow
   `.github/workflows/deploy-backend-aws.yml`.
2. The workflow builds the image from `backend/Dockerfile` and pushes it to
   Amazon ECR, repo `eneba-marketplace-api`, tagged `latest` and the commit
   sha.
3. App Runner is set to deploy automatically on a new image push, so a new
   image becomes the live API with no manual step.

## App Runner service settings

- Source: container image from ECR repo `eneba-marketplace-api`
- Region: eu-central-1 (Frankfurt)
- Port: 8000 (the container listens on the PORT env var, default 8000)
- Health check path: `/api/health`
- Instance size: 0.25 vCPU / 0.5 GB, the smallest App Runner size
- Auto deploy on new image push: on

The Dockerfile needs nothing special for App Runner: it binds 0.0.0.0, it
reads the port from the PORT env var, it needs no volume, and it runs
migrations and seed on start against the direct Neon connection before it
serves, the same as it did on Railway.

## Environment variables (names only, never values)

Set these on the App Runner service, same list as on Railway. Values come
from the Neon console Connect panel, never from this repo.

- APP_ENV
- APP_DEBUG
- APP_KEY
- APP_URL
- DB_CONNECTION
- DATABASE_URL
- DATABASE_URL_UNPOOLED
- DB_HOST
- DB_PORT
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD
- FRONTEND_URL
- CORS_ALLOWED_ORIGINS

## One time console setup

Before the first workflow run, in the AWS console and in GitHub:

1. Create the ECR repo `eneba-marketplace-api` in eu-central-1.
2. Create an IAM user for the deploy, give it ECR push access and App Runner
   permissions, and create an access key for it.
3. In the GitHub repo Settings, Secrets and variables, Actions, add three
   secrets: AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_ACCOUNT_ID.
4. Create the App Runner service with the settings above, pointing at the
   ECR repo, and set the 14 environment variables.
5. When the service is running, check its `/api/health` endpoint, then
   switch VITE_API_BASE_URL in Vercel to the App Runner URL plus `/api` and
   redeploy the frontend.
