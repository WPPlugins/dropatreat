=== DropATreat ===
Contributors: dropatreat
Tags: tip jar, donations, stripe, creator support, memberships
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight trilingual tip jar and reader support widget. Flat 3% fee, payouts to your own Stripe account, no supporter account needed.

== Description ==

DropATreat is a lightweight support widget for creators and publishers. Readers can drop a one-time treat or become monthly supporters from your site, through secure Stripe checkout, without creating an account.

**Why creators switch:**

* Flat 3% platform fee, with the Founder's rate locked in for life for creators who join now
* Monthly support included, with no paid tier to unlock it
* Asynchronous Shadow DOM widget, designed to avoid theme clashes
* English, French, and Spanish throughout: widget, checkout, dashboard, emails, and receipts

**Lightweight by design:** no heavy libraries, no database tables, and no page-builder bloat. Add the widget in minutes and keep your site fast. The widget script loads asynchronously from DropATreat, so updates are automatic.

Payments go straight to your own Stripe account. DropATreat never holds your money, and your supporter list is yours to export at any time.

Features:

* One-time and monthly support in one widget
* Fully trilingual: widget, checkout, dashboard, emails, and receipts in English, French, and Spanish
* Flat 3% platform fee, no monthly subscription. Standard Stripe processing applies, as everywhere
* Founder's rate: creators who join now lock in the flat 3% platform fee for life
* Creator mode with treats, or a calm Professional mode for journalism and publishing
* Your own Stripe account, direct payouts, exportable supporter list
* No supporter account required, no trackers, small Shadow DOM widget that will not clash with your theme

You need a free DropATreat account and your handle from [dropatreat.com](https://dropatreat.com). This plugin loads the widget script from dropatreat.com, which fetches your public widget settings (name, mode, colour, amounts) and sends supporters to Stripe checkout when they choose to support you. No data is sent until a supporter interacts with the widget, apart from the settings request that renders it. See our [Terms of Service](https://dropatreat.com/terms/) and [Privacy Policy](https://dropatreat.com/privacy/) for details.

== Installation ==

1. Create your free account at [dropatreat.com](https://dropatreat.com) and connect Stripe.
2. Install and activate this plugin.
3. Go to Settings, then DropATreat, and enter your handle.
4. Choose your mode, language, colour, and placement, then save.

The widget appears after each post by default. You can also place it anywhere with the [dropatreat] shortcode.

== Frequently Asked Questions ==

= How much does DropATreat cost? =

A flat 3% platform fee, only when a supporter pays you, plus standard Stripe processing. No monthly subscription and no setup fee. Creators who join now lock in the 3% Founder's rate for life.

= Do supporters need an account? =

No. Supporters pick an amount, pay through Stripe checkout, and are done. Monthly supporters can cancel anytime in one click.

= Which languages are supported? =

English, French, and Spanish throughout: widget, checkout, dashboard, emails, and receipts.

= Where does the money go? =

Straight to your own Stripe account. DropATreat never holds supporter money.

= What about receipts and payout records? =

Stripe provides payment and payout records in your own Stripe account. Receipt settings depend on your Stripe account configuration, so check your Stripe receipt settings if you need supporter receipts turned on or customized.

== Screenshots ==

1. The live DropATreat widget on a clean blog post, ready for one-time or monthly support.
2. Dead-simple settings: enter your handle, choose mode, language, colour, and placement, then save.
3. The supporter treat flow: pick treats, choose one-time or monthly, and pay securely through Stripe with no supporter account.
4. Fully trilingual from day one: Creator and Professional modes in English, French, and Spanish.

== Changelog ==

= 0.1.0 =
* First release.
