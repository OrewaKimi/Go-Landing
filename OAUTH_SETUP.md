# Setup Google & Facebook OAuth

## Steps to Complete OAuth Integration

### 1. Install Laravel Socialite
Run this command in your project root:
```bash
composer require laravel/socialite
```

### 2. Run Database Migration
Run the migration to add OAuth fields to users table:
```bash
php artisan migrate
```

### 3. Get Google OAuth Credentials
1. Go to [Google Cloud Console](https://console.cloud.google.com)
2. Create a new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials (Web Application)
5. Add authorized redirect URI: `http://yourdomain.com/auth/google/callback`
6. Copy Client ID and Client Secret

### 4. Get Facebook OAuth Credentials
1. Go to [Facebook Developers](https://developers.facebook.com)
2. Create a new app
3. Add Facebook Login product
4. In Settings > Basic, copy App ID and App Secret
5. In Settings > Basic, set App Domains
6. In Facebook Login > Settings, add Valid OAuth Redirect URIs: `http://yourdomain.com/auth/facebook/callback`

### 5. Update .env File
Add these credentials to your `.env` file:

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://yourdomain.com/auth/google/callback

FACEBOOK_CLIENT_ID=your_facebook_app_id
FACEBOOK_CLIENT_SECRET=your_facebook_app_secret
FACEBOOK_REDIRECT_URI=http://yourdomain.com/auth/facebook/callback
```

### 6. Configure Facebook Scopes (Optional)
If you need to customize Facebook permissions, edit the OAuthController.php and add scopes:

```php
Socialite::driver('facebook')->scopes(['email', 'public_profile'])->redirect();
```

## Features Implemented

✅ Google OAuth Login
✅ Facebook OAuth Login  
✅ Auto-create user account on first login
✅ Link OAuth account to existing email
✅ User profile picture from OAuth provider
✅ Login buttons on both Login & Register pages
✅ Automatic email verification for OAuth users

## Files Modified/Created

- **Controller**: `app/Http/Controllers/OAuthController.php`
- **Migration**: `database/migrations/2025_11_29_150000_add_oauth_fields_to_users.php`
- **Model**: `app/Models/User.php` (updated)
- **Routes**: `routes/web.php` (updated)
- **Config**: `config/services.php` (created)
- **Views**: 
  - `resources/views/auth/login.blade.php` (updated)
  - `resources/views/auth/register.blade.php` (updated)
- **Package**: `composer.json` (updated)

## Testing

1. After migration, go to login page
2. Click "Google" or "Facebook" button
3. Follow OAuth provider's authentication flow
4. You should be redirected back and logged in

## Troubleshooting

**"Redirect URI mismatch"**: Make sure your redirect URIs in OAuth provider settings exactly match those in .env

**"User creation failed"**: Check that migration ran successfully with `php artisan migrate:status`

**"Social login not working"**: Clear config cache with `php artisan config:clear`

## Security Notes

- Never commit credentials to version control
- Always use HTTPS in production
- Keep client secrets private in .env
- Validate user data from OAuth providers
