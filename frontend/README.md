# ClipStream frontend

Vue 3 + Vite frontend with Axios API integration, separate pages, signup, and a vertically scrollable short-video feed.

## 1. Install and run

```bash
npm install
cp .env.example .env
npm run dev
```

Open the local URL printed by Vite.

## 2. Configure your backend URL

Edit `.env`:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000
VITE_API_PREFIX=/api/v1
```

For example, if your Laravel API is hosted at `https://api.example.com` and routes are prefixed with `/api/v1`, use:

```env
VITE_API_BASE_URL=https://api.example.com
VITE_API_PREFIX=/api/v1
```

If your backend routes are at the root (for example `/register`, `/videos`), set `VITE_API_PREFIX=`. Restart Vite after changing `.env`.

**Important:** the frontend assumes the API paths and JSON shapes listed below. Changing only the base URL works when your backend implements this contract. If your backend uses different paths, field names, authentication or response envelopes, update the corresponding service file or map the response.

## 3. API endpoint files

Every endpoint is implemented with Axios in `src/api/`. The shared Axios instance is `src/api/http.js`; it adds the bearer token from `localStorage` and handles 401 responses.

| File | Endpoints |
|---|---|
| `auth.js` | POST `/register`, POST `/login`, POST `/logout`, GET `/user`, POST `/forgot-password`, POST `/reset-password` |
| `videos.js` | GET `/videos`, GET `/videos/{id}`, POST `/videos`, PUT `/videos/{id}`, DELETE `/videos/{id}`, GET `/videos/trending`, GET `/videos/following`, GET `/videos/search`, POST `/videos/{id}/view`, POST `/videos/{id}/process`, GET `/videos/{id}/processing-status`, GET `/videos/{id}/stream`, GET `/videos/{id}/thumbnail` |
| `likes.js` | POST `/videos/{id}/like`, DELETE `/videos/{id}/like`, GET `/videos/{id}/likes` |
| `comments.js` | GET `/videos/{id}/comments`, POST `/videos/{id}/comments`, PUT `/comments/{id}`, DELETE `/comments/{id}` |
| `users.js` | GET `/users/{id}`, PUT `/users/profile`, GET `/users/{id}/videos`, GET `/users/{id}/followers`, GET `/users/{id}/following` |
| `follows.js` | POST `/users/{id}/follow`, DELETE `/users/{id}/follow` |
| `saved.js` | POST `/videos/{id}/save`, DELETE `/videos/{id}/save`, GET `/user/saved-videos` |

`src/api/index.js` re-exports all service functions.

## 4. Pages

- `/` — For You feed
- `/discover` — trending/search
- `/following` — followed creators' feed
- `/saved` — saved videos
- `/upload` — upload a video
- `/profile` and `/profile/:id` — own/public profile
- `/signup` — account registration

There is intentionally **no login page or login button**. The login endpoint wrapper is included for API completeness. A successful signup response is expected to include an access token (`token` or `access_token`) and optionally a `user` object. The token is stored in localStorage and sent as `Authorization: Bearer <token>`.

Like and comment controls are hidden when there is no authenticated session. If a signed-out visitor tries to save a video, the signup page is opened. Signup is the only authentication UI in this frontend.

## 5. Expected backend contract

### Signup
`POST /register`
```json
{
  "name": "Example User",
  "username": "example",
  "email": "example@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Expected response (one supported shape):
```json
{
  "token": "your-access-token",
  "user": { "id": 1, "name": "Example User", "username": "example" }
}
```

### Video list
`GET /videos` should return either an array or an object containing `data`, `videos`, or `data.data`. Video fields used by the UI:
```json
{
  "id": 1,
  "caption": "A short clip",
  "description": "A little description",
  "video_url": "https://...",
  "thumbnail_url": "https://...",
  "category": "Travel",
  "views_count": 100,
  "likes_count": 12,
  "comments_count": 3,
  "is_liked": false,
  "is_saved": false,
  "user": { "id": 2, "name": "Creator", "username": "creator" }
}
```

### Upload
`POST /videos` uses `multipart/form-data` with fields `video`, `caption`, `description`, and `category`. Adjust these keys if your Laravel validation rules use different names.

### Comments
Comment create sends both `body` and `comment` with the entered text to ease compatibility. The API should return a created comment or a comment object with `id`, `body` (or `comment`), and optional `user`.

## 6. Keyboard and scrolling

The feed uses vertical scroll snapping. Scroll with the mouse wheel, trackpad, or touch. `ArrowDown` advances one clip and `ArrowUp` goes back one clip. Small on-screen arrows remain as optional controls.

## 7. Build

```bash
npm run build
npm run preview
```

## 8. Backend/CORS notes

- Enable CORS for your frontend origin.
- Configure bearer-token authentication (for example Laravel Sanctum or Passport) to match your backend.
- Return absolute, browser-accessible `video_url` and `thumbnail_url` values, or configure your backend/CDN to serve media.
- If you use cookie-based Sanctum instead of bearer tokens, the Axios setup must be changed to use `withCredentials` and CSRF initialization.
- This project is an API-connected frontend scaffold. It cannot work against a backend until those routes, payloads, CORS rules, and response formats exist and match this contract.
