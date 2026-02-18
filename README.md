# ReferAll - Referral Tracking & Visibility for Elementor

ReferAll is a WordPress plugin that allows you to manage referral associates, track their visits, and dynamically change your website content (via Elementor or Shortcodes) based on which associate referred the visitor.

## ✨ Features

- **Associate Management**: Create and manage "Associates" as a Custom Post Type.
- **Dynamic Content**: Use tags like `%ref_name%` and `%ref_id%` in Elementor or shortcodes.
- **Elementor Visibility**: Completely hide or show any Elementor element based on the presence of a referral cookie.
- **Cache-Safe**: Automatically bypasses Elementor's internal element cache for dynamic elements.
- **Unique Statistics**: Tracks visits per associate, ensuring only 1 count per 30 days per unique visitor.
- **Contact Form 7 Integration**: Automatically detect the referral ID in form submissions.

## 🛠️ Usage

### 1. Creating Associates
Go to **ReferAll > Add New Associate**.
- **Title**: The legal or display name of the associate.
- **Slug**: This will be the referral code (e.g., `coca-cola`).
- **Meta Fields**: Add contact name, email, phone, and a logo.

### 2. Referral Links
Share links to your site with the `ref` parameter:
`https://your-site.com/?ref=associate-slug`

### 3. Elementor Integration

#### Widgets
We provide three custom widgets in the "ReferAll" category:
- **ReferAll Logo**: Displays the current associate's logo.
- **ReferAll Title**: A heading widget supporting `%ref_name%` and `%ref_id%` tags.
- **ReferAll Text**: A text editor widget supporting `%ref_name%` and `%ref_id%` tags.

#### Visibility Controls (Advanced Tab)
For **any** Elementor element (Container, Section, Widget):
1. Go to the **Advanced** tab.
2. Open the **ReferAll Visibility** section.
3. Choose a mode:
   - **Show Only If Referral Cookie Exists**: Use this for personalized "Welcome [Name]" sections.
   - **Hide If Referral Cookie Exists**: Use this for generic lead-capture forms or intro sections.

### 4. Shortcodes
Use these anywhere in WordPress (Shortcode widget, Gutenberg, etc.):
- `[referall_name]`: Outputs the current associate name.
- `[referall_id]`: Outputs the current associate slug.
- `[referall_status]`: (Admin Only) Displays a debug box with cookie and tracking information.

### 5. Tag Replacement
In ReferAll widgets, you can use these placeholders:
- `%ref_name%` -> Replaced with Associate Title.
- `%ref_id%` -> Replaced with Associate Slug.

## 📝 Contact Form 7 Integration
To record the referral ID in your form emails:
1. Add `[referall_id]` to your form template (can be a hidden field).
2. Add `Referral ID: [referall_id]` to the email body in CF7 settings.

## 🔍 Debugging
If visibility isn't working as expected:
1. Log in as Admin.
2. Add the `[referall_status]` shortcode to your page.
3. It will show if the cookie is set, the ID found, and any environment issues (like cookie path/domain).

---

## 🔒 Security Notes
- Content from the Title/Text widgets is automatically escaped for XSS protection.
- Referral IDs are validated against the database before being set as cookies.
- Statistics are protected against duplicate spamming via cookie-based uniqueness.
