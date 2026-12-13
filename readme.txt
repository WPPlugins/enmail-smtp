=== EnMail SMTP ===
Contributors: dllister
Tags: smtp, email, email log, gmail smtp, transactional email
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Make WordPress emails arrive: send them through any SMTP server with one-click presets, a test tool that explains errors, and an email log.

== Description ==

Many servers send WordPress emails with PHP mail, so contact forms, orders and password resets end up in spam or never arrive. EnMail SMTP sends them through a real email server.

**SMTP with one-click presets**

Click your provider and the server, port and encryption are filled in, with a short tip about the username and password it needs: Gmail and Google Workspace, Microsoft 365, Outlook.com, Yahoo, iCloud, Zoho, Brevo, SendGrid, Mailgun, Amazon SES, Postmark, SparkPost, Mailjet, Resend, SMTP2GO, Elastic Email, Hostinger, GoDaddy, IONOS, your hosting (cPanel, Plesk) or any other SMTP server.

**Send a test that explains what is wrong**

The test shows the conversation with the server (passwords hidden) and, when something fails, a plain-language explanation: wrong app password, blocked port, wrong encryption, sender not allowed and more.

**Email log**

Every email with its recipients, subject, status and error, and which plugin or theme sent it. Search, filter by status and a dashboard widget with the delivery rate of the last 7 days. Old entries are removed automatically.

**And more**

* From email and name, optionally forced for every plugin, and Return-Path.
* The SMTP password is stored encrypted, or kept in wp-config.php with `ENMAIL_SMTP_PASS`.
* Stop all emails on test or staging copies (they are logged as blocked).
* Warning when another SMTP plugin is active.
* No external services: emails only go to the SMTP server you configure.

**Enwebs Suite Pro**

The optional Enwebs Suite Pro add-on adds sending through email APIs (Brevo, SendGrid, Mailgun, Amazon SES, Postmark and more), a backup connection, resending emails from the log, a CSV export of the log and failure alerts. EnMail SMTP is fully functional without it.

== Installation ==

1. Install and activate the plugin.
2. Go to EnMail SMTP › Settings, choose "SMTP server" and click your provider.
3. Enter the username and password, set the From email and save.
4. Open "Send a test".

== Frequently Asked Questions ==

= Gmail says my password is wrong =

Google needs an App password: turn on 2-Step Verification in your Google account and create one.

= The test times out =

Your hosting probably blocks that port. Try 587 with TLS, 465 with SSL or 2525.

= Can I use it together with another SMTP plugin? =

No, keep only one active: both replace the same WordPress mailer.

== External services ==

**Your SMTP server**
With the "SMTP server" mailer, every email WordPress sends (and the test email you send from Send a test) goes to the SMTP server you enter in the settings, to deliver it. What is sent: the SMTP username and password you entered, and the email itself (sender, recipients, subject, message, headers and attachments). It is sent only when WordPress sends an email; nothing is sent when the plugin is activated or when the admin screens load. With the "Default (PHP mail)" mailer the plugin connects to no server.

The plugin includes optional presets that only fill in the server name, port and encryption of well-known providers. Choosing one does not contact the provider; your emails go to that provider only after you save it with your own account. The preset providers and their policies:

* Gmail and Google Workspace (smtp.gmail.com), by Google - Terms: https://policies.google.com/terms - Privacy: https://policies.google.com/privacy
* Microsoft 365, Exchange Online and Outlook.com (smtp.office365.com, smtp-mail.outlook.com), by Microsoft - Terms: https://www.microsoft.com/en-us/servicesagreement - Privacy: https://www.microsoft.com/en-us/privacy/privacystatement
* Yahoo Mail (smtp.mail.yahoo.com) - Terms: https://legal.yahoo.com/us/en/yahoo/terms/otos/index.html - Privacy: https://legal.yahoo.com/us/en/yahoo/privacy/index.html
* iCloud Mail (smtp.mail.me.com), by Apple - Terms: https://www.apple.com/legal/internet-services/icloud/ - Privacy: https://www.apple.com/legal/privacy/
* Zoho Mail (smtp.zoho.com) - Terms: https://www.zoho.com/terms.html - Privacy: https://www.zoho.com/privacy.html
* Brevo (smtp-relay.brevo.com) - Terms: https://www.brevo.com/legal/termsofuse/ - Privacy: https://www.brevo.com/legal/privacypolicy/
* SendGrid (smtp.sendgrid.net), by Twilio - Terms: https://www.twilio.com/en-us/legal/tos - Privacy: https://www.twilio.com/en-us/legal/privacy
* Mailgun (smtp.mailgun.org) - Terms: https://www.mailgun.com/legal/terms/ - Privacy: https://www.mailgun.com/legal/privacy-policy/
* Amazon SES (email-smtp.us-east-1.amazonaws.com and the other AWS regions), by Amazon Web Services - Terms: https://aws.amazon.com/service-terms/ - Privacy: https://aws.amazon.com/privacy/
* Postmark (smtp.postmarkapp.com), by ActiveCampaign - Terms: https://postmarkapp.com/terms-of-service - Privacy: https://www.activecampaign.com/legal/privacy-policy
* SparkPost (smtp.sparkpostmail.com), by Bird - Terms: https://bird.com/legal/terms - Privacy: https://bird.com/legal/privacy
* Mailjet (in-v3.mailjet.com) - Terms: https://www.mailjet.com/legal/terms/ - Privacy: https://www.mailjet.com/legal/privacy-policy/
* Resend (smtp.resend.com) - Terms: https://resend.com/legal/terms-of-service - Privacy: https://resend.com/legal/privacy-policy
* SMTP2GO (mail.smtp2go.com) - Terms: https://www.smtp2go.com/terms/ - Privacy: https://www.smtp2go.com/privacy/
* Elastic Email (smtp.elasticemail.com) - Terms: https://elasticemail.com/resources/usage-policies/terms-of-use - Privacy: https://elasticemail.com/resources/usage-policies/privacy-policy
* Hostinger (smtp.hostinger.com) - Terms: https://www.hostinger.com/legal/universal-terms-of-service-agreement - Privacy: https://www.hostinger.com/legal/privacy-policy
* GoDaddy (smtpout.secureserver.net) - Terms: https://www.godaddy.com/legal/agreements/universal-terms-of-service-agreement - Privacy: https://www.godaddy.com/legal/agreements/privacy-policy
* IONOS (smtp.ionos.com) - Terms: https://www.ionos.com/terms-gtc/general-terms-and-conditions/ - Privacy: https://www.ionos.com/terms-gtc/privacy-policy

For your own hosting or any other server you type in, the terms and privacy policy of that provider apply.

**Links to the developer's websites**
The admin screens show links to enwebs.net (the plugin website and the other free Enwebs plugins), docs.xcodevs.com (the user guide) and dev.xcodevs.com (support and the optional Enwebs Suite Pro add-on). Nothing is sent when these screens load; a website opens only when you click its link.

* enwebs.net - Terms of service: https://enwebs.net/legal/terms-of-service - Privacy policy: https://enwebs.net/legal/privacy-policy
* docs.xcodevs.com and dev.xcodevs.com - Terms of use: https://dev.xcodevs.com/p/terms-of-use - Privacy policy: https://dev.xcodevs.com/p/privacy-policy

== Screenshots ==

1. Settings with provider presets.
2. Test email with diagnosis.
3. Email log.

== Changelog ==

= 1.0.6 =
* The email log shows saved emails as plain text. Their HTML is never rendered and no iframe is used, so opening an email in the log loads nothing from outside servers.

= 1.0.5 =
* New setting "Keep the content of each email": the log can save the sender, Cc, Bcc, attachment names and message of each email, and shows them in the email details.
* Readme: the "External services" section lists every preset provider with its terms and privacy policy.

= 1.0.4 =
* Tested with WordPress 7.2.
* Scheduled tasks are set up once WordPress can load translations, so a fresh activation with WP_DEBUG shows no "translation loading was triggered too early" notice.

= 1.0.3 =
* Submitted values are sanitized as soon as they are read; fields that accept HTML keep only the allowed tags.
* The SMTP password is sent encoded so it is saved exactly as typed, with any symbol.
* JavaScript data now uses names with the plugin prefix.
* Readme: new "External services" section listing every outside link and service with its terms and privacy policy.

= 1.0.2 =
* Output is escaped where it is printed, following the WordPress.org guidelines.

= 1.0.1 =
* The test email now tells you when another plugin catches emails before EnMail SMTP can send them, and names it.
* With an empty From email, emails are sent from the SMTP account when it is an email address, so Gmail and others accept them.

= 1.0.0 =
* First version: SMTP with 20 provider presets, test with diagnosis, email log with the sending plugin, dashboard widget, encrypted password, stop all emails.

== Upgrade Notice ==

= 1.0.6 =
Saved emails are shown as plain text in the log; nothing is loaded from outside servers.

= 1.0.5 =
The email log can now keep the content of each email (new setting, off by default).

= 1.0.4 =
Compatibility with WordPress 7.2.

= 1.0.3 =
Security hardening: submitted values are sanitized as soon as they are read.

= 1.0.2 =
Output is escaped where it is printed, following the WordPress.org guidelines.

= 1.0.0 =
First version.
