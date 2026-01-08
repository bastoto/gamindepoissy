# Vercel KV Setup Guide

This guide will help you set up Vercel KV (Redis) for persistent data storage in your production deployment.

## Prerequisites

- A Vercel account (you already have one since the site is deployed)
- The updated code deployed to Vercel
- Admin access to your Vercel project dashboard

---

## Step 1: Create Vercel KV Database

1. **Go to Vercel Dashboard**
   - Navigate to https://vercel.com/dashboard
   - Select your project (`GaminDePoissy`)

2. **Access Storage Tab**
   - Click on the **Storage** tab in your project navigation

3. **Create KV Database**
   - Click **Create Database**
   - Select **KV (Redis)** from the database options
   - Give it a name: `gamin-de-poissy-kv` (or any name you prefer)
   - Click **Create**

4. **Link to Project**
   - Vercel will automatically link the KV database to your project
   - Environment variables will be auto-configured:
     - `KV_REST_API_URL`
     - `KV_REST_API_TOKEN`
     - `KV_REST_API_READ_ONLY_TOKEN`

---

## Step 2: Deploy Updated Code

If you haven't already deployed the updated code:

```bash
git add .
git commit -m "Add Vercel KV integration with JSON fallback"
git push origin main
```

Vercel will automatically deploy the changes.

---

## Step 3: Verify Storage Backend

After deployment, you can verify which storage backend is being used:

1. **Login to Admin Panel**
   - Navigate to `https://your-domain.vercel.app/admin/`
   - Login with your Google account

2. **Check Storage Status** (Optional)
   - Open browser console
   - Make a request to check storage status:
   ```javascript
   fetch('/admin/api.php?action=storageStatus', {
     credentials: 'include'
   }).then(r => r.json()).then(console.log)
   ```
   - You should see:
   ```json
   {
     "success": true,
     "usingKV": true,
     "backend": "Vercel KV",
     "kvUrl": "configured",
     "kvToken": "configured"
   }
   ```

---

## Step 4: Migrate Data to Vercel KV

This is a **ONE-TIME** operation to copy your existing data from the deployed JSON files to Vercel KV.

### Option A: Using Browser Console (Easiest)

1. **Login to Admin Panel**
   - Navigate to `https://your-domain.vercel.app/admin/`
   - Ensure you're logged in

2. **Run Migration**
   - Open browser console (F12)
   - Run this command:
   ```javascript
   fetch('/admin/api.php?action=migrateToKV', {
     method: 'POST',
     credentials: 'include'
   }).then(r => r.json()).then(console.log)
   ```

3. **Verify Success**
   - You should see a response like:
   ```json
   {
     "success": true,
     "message": "Data successfully migrated to Vercel KV",
     "migrated": ["admin_config", "content_config"]
   }
   ```

### Option B: Using cURL (Alternative)

```bash
# Replace YOUR_DOMAIN with your actual domain
curl -X POST https://YOUR_DOMAIN.vercel.app/admin/api.php?action=migrateToKV \
  -H "Cookie: RESTAURANT_ADMIN=your_session_cookie_here"
```

---

## Step 5: Verify Everything Works

1. **Test Admin Panel**
   - Login to the admin panel
   - Make a change to content (e.g., edit menu item, change hours)
   - Save the changes
   - Verify changes appear on the public website

2. **Verify Data in Vercel KV Dashboard**
   - Go back to Vercel Dashboard → Storage → Your KV database
   - Click on **Data Browser**
   - You should see two keys:
     - `admin_config`
     - `content_config`
   - Click on each to view the stored data

3. **Test Website**
   - Visit your public website
   - Change language
   - Verify menu items load correctly
   - Test contact form (optional)

---

## Troubleshooting

### Migration Fails

**Error: "Vercel KV is not available"**
- Check that KV database is linked to your project
- Verify environment variables are set in Vercel project settings
- Redeploy your project

**Error: "Unauthorized"**
- Ensure you're logged into the admin panel
- Try logging out and back in

### Data Not Updating on Website

1. **Clear Browser Cache**
   - Hard refresh (Ctrl+Shift+R or Cmd+Shift+R)

2. **Check Storage Status**
   - Use the browser console command from Step 3 to verify KV is being used

3. **Verify in KV Dashboard**
   - Check that data in KV dashboard matches what you expect

### Local Development Still Works

- Your local environment continues to use JSON files
- No changes needed for local development
- KV is only used when environment variables are present (production)

---

## Important Notes

> [!IMPORTANT]
> - **Migration is one-time**: You only need to run the migration once after first enabling KV
> - **Local development unchanged**: Your local setup continues using JSON files
> - **No data loss**: Original JSON files remain untouched as backups
> - **Reversible**: If you remove KV from Vercel, the system automatically falls back to JSON files

> [!WARNING]
> - After migration, changes made in the admin panel will ONLY update Vercel KV
> - If you manually edit JSON files locally and push to Vercel, those changes won't appear (KV takes precedence)
> - To sync local changes to production after KV is enabled, make them through the admin panel

---

## Summary

✅ **What you've done:**
1. Created Vercel KV database
2. Deployed updated code with storage abstraction
3. Migrated existing data to Vercel KV
4. Verified everything works

🎉 **Your data is now persistent on Vercel!**

Any changes you make through the admin panel will be saved to Vercel KV and persist across deployments.
