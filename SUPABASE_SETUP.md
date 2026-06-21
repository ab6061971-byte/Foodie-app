# Supabase Setup Instructions

## Getting Your Correct Supabase API Key

The API key format `sb_publishable_...` is unusual. Supabase anon keys are typically JWT tokens starting with `eyJ...`.

### Steps to Get Your Correct API Key:

1. Go to your Supabase Dashboard: https://cgqpppfxcavmqyjlrvhs.supabase.co
2. Navigate to **Settings** → **API**
3. Look for **Project API keys**
4. Copy the **anon/public** key (it should start with `eyJ...`)
5. Replace the key in:
   - `laravel-app/resources/views/login.blade.php`
   - `laravel-app/resources/views/signup.blade.php`
   - `laravel-app/public/app.js`

### Important Settings to Check:

1. **Authentication → Settings**:
   - **Enable email confirmations**: DISABLE this if you want users to sign up without email verification
   - **Site URL**: Should be set to your application URL (e.g., `http://127.0.0.1:8000`)

2. **Authentication → Providers**:
   - Make sure **Email** provider is enabled

### Current Configuration:
- Supabase URL: `https://cgqpppfxcavmqyjlrvhs.supabase.co`
- Current API Key: `sb_publishable_8g2Ojjl2-80D5MUBVjlvDw_g3HE2TUx` (⚠️ This format is unusual - please verify)

### Testing:
After updating the API key, check the browser console (F12) for any errors when signing up or logging in.

