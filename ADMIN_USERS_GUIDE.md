RijHub Admin — Simple step-by-step guide for non-technical users

This guide explains, in plain language, how to use the admin site to do common tasks. Follow the numbered steps — you don't need to be technical.

---

1) Sign in and get started
- Open the admin link in your browser (Chrome, Edge, or Firefox).
- Enter your admin username and password and sign in.
- Check the top-right corner to make sure you are signed in as an Admin. If you are not an Admin, ask a manager for access.

2) The screen layout (quick)
- Left column: menu with pages like Dashboard, Users, Artisans, Company, Bookings.
- Main area: shows lists or details for the page you picked.
- Buttons or icons on the right of a row let you view or act on an item.

3) Finding people (Users page)
- Click **Users** in the left menu.
- Use the search box to type a name, email, or phone number.
- Click the **View** button to see details about that person.

4) Looking at someone’s details
- When you click **View**, a window appears with that person’s information: name, contact, join date, and other notes.
- If you need to save a copy of what you see, select the text and copy it, or take a screenshot.

5) Deleting a user (only Admins do this)
- Only delete users if you are sure. Deleting a user removes their account and related information.
- To delete: click the **Delete** button next to the user, confirm the prompt, and wait for the success message.
- If something goes wrong, take a screenshot of the error and contact support.

6) Managing artisans (Artisans page)
- Click **Artisans** in the left menu.
- Use the filters at the top (Verified / Unverified) or the search box to find an artisan.
- Click the eye icon to open the artisan's profile.

7) Reviewing KYC (documents) and verifying an artisan
- In the artisan profile window you will see uploaded documents and notes.
- Check the ID images, business name, and any notes.
- If everything looks correct, click **Verify**. If not, click **Revoke** or leave it unverified.

8) Deleting an artisan
- To remove an artisan, click the trash icon next to the artisan and confirm the prompt. Only Admins should do this.

9) Company settings and fees
- Click **Company** in the left menu.
- To change the company fee, type a percentage into the fee box and click **Save**.
- To check company earnings, open the **Earnings** list and click **View** on any row to see full details.

10) Bookings and payments
- Open **Bookings** to see bookings. Click **View** to see the booking price, the service, and the booking status.

11) If something doesn't work — simple troubleshooting
- If a page is blank or a button doesn't work, try refreshing the page (press F5).
- If refresh doesn't help, take a screenshot and tell support which page and which item you were looking at.
- If you see an error message, copy the text of the message and include it when you contact support.

12) Safety tips
- Deleting accounts is permanent — always double-check before you confirm.
- If unsure what to do, ask a colleague or contact support.

13) Who to contact for help
- Provide screenshots, the person's name or ID, and what you attempted. Contact the support channel your organization uses.

---

Links: open these admin pages (after signing in)
Open the path after your site's domain. For example: `https://your-site.example.com/page/admin/dashboard.php`

- Dashboard: /page/admin/dashboard.php
- Users Management: /page/admin/usersmgmt.php
- User Details: /page/admin/userdetails.php
- Artisans Management: /page/admin/artisansmgmt.php
- Artisan Details: /page/admin/artisandetails.php
- Artisan KYC detail: /page/admin/artisankycdetail.php
- Company Management: /page/admin/companymanagement.php
- Bookings Overview: /page/admin/bookingsoverview.php
- Transactions: /page/admin/transactionmgmt.php
- Support / Tickets: /page/admin/support.php
- Quotes Overview: /page/admin/quotesoverview.php
- Jobs: /page/admin/jobmgmt.php
- Job Categories: /page/admin/jobcategorymgmt.php
- Job Subcategories: /page/admin/jobsubcategorymgmt.php
- Ads Manager: /page/admin/adsmanager.php
- Wallet Management: /page/admin/walletmanagement.php
- Admin Users: /page/admin/adminmanagement.php

Important scripts (where the pages get their behavior)
If a page isn't working, these script files run the UI logic. They live under `public/admin/api/`.

- `index.js` — main admin index
- `dashboard.js` — dashboard widgets
- `usersmgmt.js` and `userview.js` — users list and profile
- `artisanmgmt.js` and `artisankycdetail.js` — artisans list, profile, KYC
- `companymgmt.js` and `companymanagement.js` — company earnings, fee editor
- `bookingsoverview.js` — bookings list
- `transactionmgmt.js` — transactions UI
- `support.js` — support threads
- `quotesoverview.js` — quotes UI
- `jobmgmt.js`, `jobcategory.js`, `jobsubcategory.js` — job management
- `adsmanager.js` — ads management
- `walletmgmt.js` — wallet admin
- `adminmgmt.js` — admin users management

-
## More admin features — plain steps for every area
Below are short, non-technical instructions for the remaining admin pages so operators can perform common tasks across the whole application.

### Wallet Management
- Where: /page/admin/walletmanagement.php
- Use this page to view user wallet balances, pending payouts, and transaction history.
- Quick steps:
  1. Search or open a user and click to view their wallet details.
  2. Review balance, pending credits, and recent transactions.
  3. To approve a payout, click the payout entry and choose Approve or Reject.
  4. To add or adjust balance (if allowed), use the Adjust/Credit action and enter amount and reason.

### Job Management (create jobs, categories, subcategories)
- Pages: /page/admin/jobmgmt.php, /page/admin/jobcategorymgmt.php, /page/admin/jobsubcategorymgmt.php
- Purpose: create jobs, organize categories, and manage job listings.
- Create a job (simple steps):
  1. Open **Jobs** and click **Create New Job**.
  2. Enter Title, Description, Category, Subcategory, Location, and Price.
  3. Add any attachments or images if required.
  4. Click **Save** or **Publish**.
- Manage categories and subcategories:
  - Open **Job Categories** or **Subcategories**.
  - Click **Add Category** to create a new category and **Save**.
  - Edit or delete categories using the action buttons; be cautious deleting categories used by active jobs.

### Services Management
- Pages: /page/admin/servicesmgmt.php, /page/admin/serviceslist.php
- Purpose: manage services that artisans offer (titles, descriptions, pricing templates).
- Quick steps:
  1. Open **Services** and click **Add Service**.
  2. Fill title, description, and pricing rules.
  3. Click **Save**.

### Quotes & Direct Hire Monitoring
- Pages: /page/admin/quotesoverview.php, /page/admin/directhiremonitoring.php
- Purpose: review quotes submitted by artisans and monitor direct-hire activity.
- Quick steps:
  1. Open **Quotes** to see incoming quotes.
  2. Click a quote to view details and messages; Accept or Reject as appropriate.
  3. For direct-hire monitoring, review flagged entries and escalate or message as needed.

### Ads Manager
- Page: /page/admin/adsmanager.php
- Purpose: manage promotional banners and ad placements.
- Quick steps:
  1. Click **Add Ad**, upload creative, enter the destination URL, and set a schedule.
  2. Save and verify the ad appears in the site preview (if available).

### Transactions & Payments
- Page: /page/admin/transactionmgmt.php
- Purpose: inspect payments, refunds, and transaction details.
- Quick steps:
  1. Search transactions by ID, user, or date range.
  2. Open an entry to view payment details and refund options (if supported).

### Bookings Overview
- Page: /page/admin/bookingsoverview.php
- Purpose: view bookings, their statuses, and booking details.
- Quick steps:
  1. Use filters to find bookings (status, date range).
  2. Click **View** on a booking to see Price, Service, User, Artisan, and Status.
  3. Copy raw details if you need to share with support.

### Support / Tickets
- Page: /page/admin/support.php
- Purpose: respond to user support requests and messages.
- Quick steps:
  1. Open a support thread and read the user message.
  2. Reply with helpful instructions or escalate to the technical team.
  3. Close the ticket when the issue is resolved.

### Admin Users (manage admin accounts)
- Page: /page/admin/adminmanagement.php
- Purpose: add or manage admin accounts and their roles.
- Quick steps:
  1. Click **Add Admin**, enter name and email, assign a role, and save.
  2. To reset a password or disable an admin, use actions next to their account.

### Exporting and reports
- Many pages include an **Export** button to download CSV/Excel reports. Use Export for audits, reconciliations, or backups.

Why the earlier guide seemed short
* The first version focused on the most common tasks. This expanded guide now includes direct links to every admin page and points to the script files so operators can find the right page quickly.
- The first version focused on the most common tasks. This expanded guide now includes direct links to every admin page and points to the script files so operators can find the right page quickly.

Want a printable quick-reference or training slides?
- I can generate:
  - A one-page printable quick-reference PDF with the page links and one-line instructions, or
  - A short slide deck (PDF or PPTX) that walks through Users, Artisans, and Company workflows with suggested screenshots.
- Tell me which format you prefer and I will make it.

---

Document history
- Feb 2026 — Expanded guide with page links and plain-language steps.
