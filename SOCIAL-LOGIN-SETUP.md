# Social Login — API Keys Setup Guide

This guide explains exactly how to obtain the Client ID and Secret for each
provider and where to paste them inside WordPress.

---

## Where to enter the keys in WordPress

1. Log in to your WordPress admin.
2. Go to **Settings → Social Login**.
3. Paste the credentials into the relevant fields.
4. The callback URLs you need to register with each provider are shown at the
   bottom of that settings page.  They follow this pattern:

   | Provider | Callback / Redirect URI |
   |----------|-------------------------|
   | Google   | `https://yoursite.com/cau-oauth/google` |
   | Facebook | `https://yoursite.com/cau-oauth/facebook` |
   | GitHub   | `https://yoursite.com/cau-oauth/github` |

   Replace `https://yoursite.com` with your actual domain.

---

## Google

### What you need
- A Google account
- A Google Cloud project (free)

### Steps

1. **Open Google Cloud Console**
   Go to <https://console.cloud.google.com/>.

2. **Create (or select) a project**
   Click the project dropdown at the top → **New Project** → give it a name →
   **Create**.

3. **Enable the Google+ / People API** *(required for profile data)*
   - In the left menu: **APIs & Services → Library**
   - Search for **"Google People API"** → click it → **Enable**.

4. **Configure the OAuth consent screen**
   - **APIs & Services → OAuth consent screen**
   - Choose **External** (unless all users are inside your Google Workspace).
   - Fill in **App name**, **User support email**, and **Developer contact**.
   - Under **Scopes** add: `openid`, `email`, `profile`.
   - Add your domain to **Authorised domains**.
   - Save and continue through all steps.
   - While in testing, add your own Google account as a **Test user**. Switch
     the app to **Production** once you are ready for real users.

5. **Create OAuth credentials**
   - **APIs & Services → Credentials → + Create Credentials → OAuth client ID**
   - Application type: **Web application**
   - Name: anything (e.g. "WordPress Login")
   - Under **Authorised redirect URIs** click **+ Add URI** and paste:
     `https://yoursite.com/cau-oauth/google`
   - Click **Create**.

6. **Copy the credentials**
   A dialog shows your **Client ID** and **Client Secret**.
   Paste both into the plugin settings page.

> **Tip:** The consent screen must be in "Production" mode (or the user must
> be a Test User) for the sign-in to work for accounts other than your own.

---

## Facebook

### What you need
- A Facebook account
- A Facebook Developer account (free, same login)

### Steps

1. **Open Meta for Developers**
   Go to <https://developers.facebook.com/> → **My Apps → Create App**.

2. **Choose app type**
   Select **"Consumer"** or **"Business"** → **Next**.
   Give it a name and enter a contact email.

3. **Add the Facebook Login product**
   On the app dashboard, find **"Facebook Login"** and click **Set up**.
   Choose **Web** → enter your site URL → **Save**.

4. **Configure Valid OAuth Redirect URIs**
   - In the left menu: **Facebook Login → Settings**
   - Under **Valid OAuth Redirect URIs** paste:
     `https://yoursite.com/cau-oauth/facebook`
   - Save changes.

5. **Get your App ID and App Secret**
   - In the left menu: **Settings → Basic**
   - **App ID** is shown at the top.
   - Click **Show** next to **App Secret** and copy it.
   - Paste both into the plugin settings page.

6. **Go Live**
   While the app is in **Development** mode, only you and listed testers can
   sign in.  When ready, toggle the app to **Live** at the top of the
   dashboard.  Facebook will ask you to verify a privacy policy URL.

> **Note on emails:** Facebook only returns a user's email if they have a
> verified email on their account AND have granted the `email` permission.
> A small number of Facebook accounts have no email — the plugin will show
> a friendly error in that case.

---

## GitHub

### What you need
- A GitHub account

### Steps

1. **Open GitHub Developer Settings**
   Go to <https://github.com/settings/developers> (or
   **Profile → Settings → Developer settings → OAuth Apps**).

2. **Register a new OAuth App**
   Click **New OAuth App**.

3. **Fill in the form**

   | Field | Value |
   |-------|-------|
   | Application name | Anything (e.g. "My WordPress Site") |
   | Homepage URL | `https://yoursite.com` |
   | Authorization callback URL | `https://yoursite.com/cau-oauth/github` |

   Click **Register application**.

4. **Copy the credentials**
   - **Client ID** is shown immediately.
   - Click **Generate a new client secret** → copy it right away (GitHub
     only shows it once).
   - Paste both into the plugin settings page.

> **Emails:** The plugin requests the `user:email` scope, which lets it read
> all email addresses on the account.  It only uses the one marked as
> **primary** and **verified**.  GitHub users who have set their email to
> private on their profile still have their real email returned through this
> API scope.

---

## After saving the keys

1. In WordPress admin: **Settings → Permalinks → Save Changes** (this flushes
   rewrite rules so the `/cau-oauth/*` URLs start working).
2. Visit your `/login` page — the social buttons will appear automatically for
   every provider you have configured.
3. Test with a real account before going live.

---

## Security checklist

- [ ] Always use **HTTPS** — OAuth providers reject plain HTTP redirect URIs.
- [ ] Never commit your Client Secrets to a Git repository.
- [ ] Rotate secrets immediately if they are accidentally exposed.
- [ ] Keep Facebook apps in Development mode until you have a privacy policy.
- [ ] For Google, switch the consent screen to Production only after reviewing
      Google's verification requirements for sensitive scopes.
