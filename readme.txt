=== EU/UK VAT Validation Manager for WooCommerce ===
Contributors: wpcodefactory, omardabbas, karzin, anbinder, kousikmukherjeeli, aegkr
Tags: EU VAT, UK VAT, tax, vat validation, VAT
Tested up to: 7.2
Stable tag: 4.8.4
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Manage EU/ UK VAT in WooCommerce, validate VAT numbers real time with VIES, exempt or preserve VAT with various settings & cases.

== Description ==

> “Great Support: The plugin does exactly what it says and it have worked really well so far. I had a small issue but the developer released a new update the day after which fixed it. Can highly recommend!” – ⭐⭐⭐⭐⭐  [soccing](https://wordpress.org/support/topic/great-support-2527/)

[Main Page](https://wpfactory.com/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Main Page**") | [Support Forum](https://wpfactory.com/support/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Support Forum**") | [Documentation & How to](https://wpfactory.com/docs/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Documentation & How to**") | [Demo](https://euvatvalidation.instawp.xyz/)

---

**Unlock Seamless B2B Transactions with the UK/EU VAT Manager**

In the rapidly evolving eCommerce landscape, the ability to cater to both B2C and B2B customers has become essential for growth and scalability.

For store owners selling across the UK and EU, navigating the complexities of Value Added Tax (VAT) can be challenging.

B2B transactions within this region often need validation of VAT numbers to ensure legitimate business purchases, allowing sellers to exempt these buyers from VAT charges, where they report it to their local tax authorities.

With our **EU/UK VAT Validation Manager for WooCommerce** plugin, you can effortlessly validate UK/EU VAT numbers using [VIES (VAT Information Exchange System) services](https://ec.europa.eu/taxation_customs/vies/#/vat-validation "VIES (VAT Information Exchange System) services"), enabling you to sell to businesses in the EU without the additional tax burden.

This not only streamlines your checkout process but ensures compliance, boosting trust and confidence among your B2B clientele.

In a nutshell, here is what this plugin does:

* **Collect & Validate VAT numbers:** Adds EU VAT field to checkout page to collect VAT numbers and validate in real time

* **Collect VAT on Signup:** Add the EU VAT field to your WooCommerce signup form, entries will be automatically saved in customer data fields

* **Preserve (keep) or Exempt VAT:** Based on tax laws, select to remove VAT for valid VAT numbers or keep it, per country

* **Custom Progress Messages:** Customize & show messages during validation so customers are informed what's happening behind while communicating with VIES

* **Set Field Requirement:** Go beyond optional & required, the plugin allows you to make the field customization based on different cases (more details below)

* **Checkout Block-based Compatible:** The plugin works seamlessly with the new block-based Checkout page

* **Add VAT Number to PDF Invoices:** Compatibility with the renowned [PDF Invoice & Packing Slips](https://wordpress.org/plugins/woocommerce-pdf-invoices-packing-slips/ "PDF Invoice & Packing Slips") plugin, or any other plugin manually using field_id `_billing_eu_vat_number`

**Important Note: Throughout this description, we use "EU VAT or VAT" to refer to both EU and UK VAT for simplicity and flow. All options and rules specified for the EU also apply to the UK.**

___
## 🤝 Recommended By##

* [CrocoBlock: 3 Best WooCommerce Tax Plugins to Make Managing Tax Quicker and Easier](https://crocoblock.com/blog/best-woocommerce-tax-plugins/ "CrocoBlock: 3 Best WooCommerce Tax Plugins to Make Managing Tax Quicker and Easier")

* [Common Ninja: Handle EU VAT on WooCommerce](https://www.commoninja.com/discover/wordpress/plugin/eu-vat-for-woocommerce "Common Ninja: Handle EU VAT on WooCommerce")

* [Better Studio: 6 Best WooCommerce Tax Exempt Plugins 🥇](https://betterstudio.com/wordpress-plugins/best-woocommerce-tax-exempt-plugins/ "Better Studio: 6 Best WooCommerce Tax Exempt Plugins 🥇")

* [WPLift: 10 Best WooCommerce Tax Plugins](https://wplift.com/best-woocommerce-tax-plugins/ "WPLift: 10 Best WooCommerce Tax Plugins")

* [LearnWoo: 9 Best WooCommerce Tax Exempt Plugins](https://learnwoo.com/woocommerce-tax-exempt-plugins/ "LearnWoo: 9 Best WooCommerce Tax Exempt Plugins")

___

## 🚀 Main Features: FREE Version##

### 🚀 Collect & Validate EU & UK VAT Numbers ###

* Add VAT field to checkout and/or signup forms to allow customers to enter their VAT numbers

* In real time, check VAT numbers on VIES services to verify if they are valid

* Validate VAT numbers using SOAP web service, with fallback methods like cURL & Simple

### 🚀 Decide to Deduct or Keep VAT For Valid Numbers ###

Once results return if VAT number is valid, you can select what VAT charges to apply:

* Remove VAT completely (generally when selling for businesses outside store base country)

* Preserve VAT for store base country

* Preserve VAT in selected countries of your choice

* Preserve VAT if shipping country is different from billing country

### 🚀 Checkout Block-based Compatible ###

With the recent updates to WooCommerce block-based checkout page, our plugin is now compatible with it, to ensure a seamless integration without the need to use classic editor or workarounds.

### 🚀 Control Field Visibility & Appearance ###

* Customize field name to reflect the common name for VAT for your audience (like USt, TVA, IVA)

* Customize field placeholder (text appearing inside the field)

* Add description to the field so customers are informed on what to do

* Control field position in checkout page in accordance to other fields

* Customize & label field class for CSS

* Compatible with checkout pages built using page builders by manually adding EU VAT through field_id `_billing_eu_vat_number`

### 🚀 Set Field To Multiple Required/Optional Cases ###

* Select to make the field always required (if only selling B2B for example)

* Make field completely optional for all customers

* Make field required in selected countries only (and optional in the rest)

* Likewise, make field optional in some countries (and required in the rest)

* Select the field to be required ONLY if customer filled "Company" field

* Warn users when field is set to optional by showing customized notification text message

* For Belgium TVA Compatibility: Allow customer to select if they are individual or business, making the option required or optional based on selection

### 🚀 More Options to Validate/Invalidate VAT by Countries & User Roles ###

* Always exempt VAT for selected user roles only

* Always charge VAT for selected user roles only

* Skip VAT validation for selected countries

* Invalidate VAT checking and reserve VAT if country code in VAT number isn't matching billing country code

### 🚀 Keep Customers Informed with Progress Messages ###

* Enhance checkout experience by showing custom messages related to VAT validation

* Select to show messages on different cases:

1. Validating: While communicating with VIES services
2. Valid: When results return **Valid**
3. Invalid: When results return **Invalid**
4. Validation failed: When communicating with VIES failed for technical reasons
5. When customer select different billing & shipping countries (if that option is enabled)
6. When customer uses a wrong company name (if that option is enabled "Pro option")

* Control all messages with CSS: All messages have their own CSS classes to customize them along with your brand colors & guidelines

### 🚀 EU VAT Management for Admin ###

* Add an EU VAT number summary meta box to admin order edit page

* Add an EU VAT number column to admin orders list

* Debug & logging options to monitor all validation events

### 🚀 VAT Reporting ###

With this feature, you can view a detailed breakdown of sales by each EU country, clearly highlighting total tax amount and transactions where zero tax was applied due to valid VAT number validation, offering clarity on your B2B transactions, ensuring transparency and aiding in compliance.

### 🚀 More Advanced Options ###

* Import all standard EU Tax rates with a 1-click importer using our tool, accessible on WordPress Tools >> EU Country VAT Rates

* If your customers are used to provide their VAT numbers without preceding country code, you can tolerate this and treat both numbers the same with a seamless experience for your customers.

* **PDF Invoice & Packing Slips** compatibility:  VAT number will be inserted to PDF invoices generated by [PDF Invoices & Packing Slips](https://wordpress.org/plugins/woocommerce-pdf-invoices-packing-slips/ "PDF Invoices & Packing Slips") for WooCommerce plugin

* For other invoicing plugins, you can also add VAT number to invoice by field_id `_billing_eu_vat_number`

* Multi-Language Support: Plugin is WPML & Polylang compatible, you can use shortcodes to show different languages messages

* Seamless validation & update Checkout page in real time using AJAX (without refreshing the page)

___
> “Best plugin for EU VAT: I was using another plugin that is not supported anymore. Then I found EU/UK VAT Manager for WooCommerce, and really, I’m very happy the other plugin is not supported anymore, not because it was not a good plugin, on the contrary, it was. But in another case probably I didn’t find this amazing plugin, that is even a lot better. EU/UK VAT Manager for WooCommerce is the best plugin to manage the EU VAT. I love the VAT check that is made via Ajax in the background when you are in the checkout. Really kudos for this amazing plugin!” – ⭐⭐⭐⭐⭐ [Jose](https://wordpress.org/support/topic/best-plugin-for-eu-vat/)

> “Perfect PLUGIN & Service: I was looking for a plugin for a european based b2b shop which will deduct the VAT from other eu countries. Found this plugin, installed it and it worked perfectly! The VAT was deducted on point and i was very happy. But then i noticed that orders from the same country will also deduct the VAT which I thought was not possible. I contacted Omar and he replied that this new feature will be released soon. Today he messaged me to update the plugin and i did! And guess what, now it works exactly as i needed it! Thanks a lot for this plugin and service!” – ⭐⭐⭐⭐⭐ [khang1985](https://wordpress.org/support/topic/perfect-plugin-service-2/)
___

## 🏆 Do More: PRO Version ##

All the features mentioned above, and many more, are available in the free version. But if you're looking to take things up a notch, consider our enhanced [EU/UK VAT Validation Manager for WooCommerce Pro](https://wpfactory.com/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme) plugin.

Upgrade to the Pro version and unlock additional more features, including:

### 🏆 Show Specific Payment Method Only for Valid VAT  ###

If you're selling to businesses and wish to offer them specific payment gateways (such as cheques), you can hide that payment option unless a valid VAT number is provided at checkout.

### 🏆 Show/Hide EU VAT Field by Country & User Role  ###

* Choose the countries where the VAT field should be displayed (Use case example: Hide it for sales within the store's base country, as VAT will always be charged to these customers)

* Show field for selected user roles only

### 🏆 More Advanced Pro Options ###

* **Country Match:** Check if customer's country (located by customer's IP) matches the country used in VAT number

* **Company Name Matching:** Check if company name matches the VAT number, and show custom message if not

* **Local VAT numbers Handling:** Allow checkout in countries with local VAT numbers which can't be validated (not part of VIES)

* Premium Support

And more...

___
## 💯 Why WPFactory?##

* **Experience You Can Trust:** Over a decade in the business
* **Wide Plugin Selection:** Offering 65+ unique and powerful plugins
* **Highly-Rated Support:** Backed by hundreds of 5-star reviews
* **Expert Team:** Dedicated developers and technical support at your service

___

## What's Next? Discover More Plugins by WPFactory ##

WPFactory has a diverse range of plugins tailored to enhance your experience, some of our top-selling plugins are:

* [**Min Max Step Quantity**](https://wpfactory.com/item/product-quantity-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Min Max Step Quantity**"): Set minimum, maximum, step, and default product quantities, including dropdowns and decimal options on WooCommerce (**[Free version](https://wordpress.org/plugins/product-quantity-for-woocommerce/ "Free version")**)

* [**Cost of Goods for WooCommerce**](https://wpfactory.com/item/cost-of-goods-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Cost of Goods WooCommerce**"): Enhance profit maximization and financial management by accurately calculating your WooCommerce store's COGS (**[Free version](https://wordpress.org/plugins/cost-of-goods-for-woocommerce/ "Free version")**)

* [**Maximum Products per User**](https://wpfactory.com/item/maximum-products-per-user-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Maximum Products per User**"): Impose personalized purchase limits based on user roles and date ranges to manage customer buying behavior (**[Free version](https://wordpress.org/plugins/maximum-products-per-user-for-woocommerce/ "Free version")**)

* [**Order Minimum/Maximum Amount**](https://wpfactory.com/item/order-minimum-maximum-amount-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Order Minimum/Maximum Amount**"): Customize order limits by amount, quantity, weight, or volume, including user role, category, and more (**[Free version](https://wordpress.org/plugins/order-minimum-amount-for-woocommerce/ "Free version")**)

* [**EU/UK VAT Validation Manager for WooCommerce**](https://wpfactory.com/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**EU/UK VAT Validation Manager for WooCommerce**"): Automate VAT compliance for your WooCommerce store, including settings and VIES validation for a seamless experience (**[Free version](https://wordpress.org/plugins/eu-vat-for-woocommerce/ "Free version")**)

* [**Email Verification for WooCommerce**](https://wpfactory.com/item/email-verification-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Email Verification for WooCommerce**"): Boost security and credibility by verifying customer emails, reducing spam, and improving email marketing (**[Free version](https://wordpress.org/plugins/maximum-products-per-user-for-woocommerce/ "Free version")**)

* [**Free Shipping Over Amount for WooCommerce**](https://wpfactory.com/item/amount-left-free-shipping-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Free Shipping Over Amount for WooCommerce**"): Encourage higher spending by offering free shipping based on amount, with a progress bar for customers (**[Free version](https://wordpress.org/plugins/amount-left-free-shipping-woocommerce/ "Free version")**)

* [**Dynamic Pricing & Bulk Quantity Discounts**](https://wpfactory.com/item/product-price-by-quantity-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "**Dynamic Pricing & Bulk Quantity Discounts**"): Advanced dynamic pricing and discount rules for WooCommerce, encouraging bulk purchases and driving more sales (**[Free version](https://wordpress.org/plugins/wholesale-pricing-woocommerce/ "Free version")**)

## ❤️ User Testimonials: See What Others Are Saying!##

> “Great plugin. We had a small problem and after contact we received the solution very fast. It works 100% now, thanks!” – ⭐⭐⭐⭐⭐ [niek rijt](https://wpfactory.com/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme)

> “The plugin works great, and does everything I need for selling to other countries in Europe! Support is great and they help develop new features to make the plugin even more compliant with the laws.” – ⭐⭐⭐⭐⭐ [Vincent Bus](https://wpfactory.com/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme)

> “It is great! And support is very helpful even with free version. 5 stars!” – ⭐⭐⭐⭐⭐ [Vera](https://wpfactory.com/item/eu-vat-for-woocommerce/?utm_source=wporg&utm_medium=organic&utm_campaign=readme)

> “Great support!: The plugin works great, and does everything I need for selling to other countries in Europe! Support is great and they help develop new features to make the plugin even more compliant with the laws.” – ⭐⭐⭐⭐⭐ [kingwebshops](https://wordpress.org/support/topic/great-support-4410/)

= Feedback =

* We are open to your suggestions and feedback. Thank you for using or trying out one of our plugins!
* [Visit plugin site](https://wpfactory.com/item/eu-vat-for-woocommerce/).

== Frequently Asked Questions ==

= Source Code =

The complete source code and build tools for this plugin are available at:

[https://github.com/wpcodefactory/eu-vat-for-woocommerce](https://github.com/wpcodefactory/eu-vat-for-woocommerce)

The source files used to generate the compiled assets are located in:

* JavaScript source files: `assets/js/`
* CSS source files: `assets/css/`
* Checkout block source files: `includes/blocks/src/`

Compiled production assets are located in:

* `assets/build/`
* `includes/blocks/build/`

= Build & Development =

The JavaScript and CSS files in the `assets/build/` directory are generated from the source files in `assets/js/` and `assets/css/` using WordPress Scripts and Webpack.

The Checkout block assets in `includes/blocks/build/` are generated from `includes/blocks/src/` using WordPress Scripts and Webpack.

**Build Tools:**

* Node.js and npm
* @wordpress/scripts
* Webpack

**Building the plugin from source:**

1. Install dependencies:

`npm install`

2. Build production assets:

`npm run build`

3. Watch for development changes:

`npm start`

4. Build checkout block assets (from `includes/blocks/`):

`cd includes/blocks && npm install && npm run build`

= External Services =

This plugin connects to external services to validate VAT numbers. Validation requests are only made when a VAT number is checked through the plugin's features, for example during checkout, signup/account validation, admin order validation, or manual validation actions.

**European Commission VIES (VAT Information Exchange System)**

This service is used to validate EU VAT numbers. Depending on your plugin settings and server capabilities, the plugin may connect to the VIES REST API and/or the VIES SOAP service.

API domain and endpoints used by the plugin:

* `ec.europa.eu`
* REST API: `https://ec.europa.eu/taxation_customs/vies/rest-api/ms/{country_code}/vat/{vat_number}`
* SOAP WSDL: `https://ec.europa.eu/taxation_customs/vies/checkVatService.wsdl`

Data sent to VIES:

* The VAT country code and VAT number being validated.
* If the optional "Request identifier" feature is enabled, the requester country code and requester VAT number configured in the plugin settings.

When data is sent:

* When a customer enters a VAT number and the plugin validates it;
* When an admin validates a VAT number from the WooCommerce admin;
* When the plugin re-validates a VAT number after relevant checkout data changes.

Service provider: European Commission

* Service information: https://ec.europa.eu/taxation_customs/vies/
* Legal notice / terms: https://commission.europa.eu/legal-notice_en
* Privacy policy: https://commission.europa.eu/privacy-policy-websites-managed-european-commission_en

**VATSense**

This service is used to validate supported VAT/tax numbers outside the EU and can also be used as an optional fallback validator when enabled in the plugin settings.

API domain and endpoint used by the plugin:

* `api.vatsense.com`
* API endpoint: `https://api.vatsense.com/1.0/validate?vat_number={country_code}{vat_number}`

Data sent to VATSense:

* The VAT number being validated, including its country code;
* The site administrator configured VATSense API key, sent in the request authorization header.

When data is sent:

* When the plugin validates a supported non-EU VAT/tax number;
* When the optional VATSense fallback is enabled and the plugin falls back to VATSense for validation.

Service provider: VATSense

* Documentation: https://vatsense.com/documentation
* Terms of service: https://vatsense.com/terms
* Privacy policy: https://vatsense.com/privacy

The plugin only sends VAT-related information required to perform validation requests. It does not send unrelated customer information.

== Installation ==

**Follow these simplified steps to get your plugin up and running:**

**From the WordPress Admin Panel:**
1. Navigate to “Plugins” > “Add New”.
2. Use the search bar and find the plugin using the exact name.
3. Click “Install Now” for the desired plugin.
4. Once the installation is finished, click “Activate”.

**Manual Installation Using FTP:**
1. Download the desired plugin from WordPress.org.
2. Using your preferred FTP client, upload the entire plugin folder to the /wp-content/plugins/ directory of your WordPress installation.
3. Go to “Plugins” > “Installed Plugins” in your dashboard and click “Activate”.

**Manual download & upload from the WordPress Admin Panel:**
1. Download the desired plugin in a ZIP format.
2. On your site, navigate to “Plugins” > “Add New” and click the “Upload Plugin” button.
3. Choose the downloaded plugin file and click “Install Now”.
4. After the installation is complete, click “Activate”.

**Post-Activation:**
Once activated, access the plugin's settings by navigating to the “WPFactory” menu and look for the relevant tab.

== Screenshots ==

1. Main Page - General
2. Validation & Progress
3. Admin settings & Advanced options

== Installation ==

1. Upload the entire plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Start by visiting plugin settings at "WPFactory > EU VAT".

== Changelog ==

= 4.8.4 - 23/12/2026 =
* Fix - Validation - Keep shipping VAT - Fixed shipping VAT not matching between the cart and the order totals.
* Fix - Fixed VAT numbers being marked as invalid when VIES/VAT Sense is temporarily unavailable. Failed attempts are no longer cached.
* Dev - Added the `wpfactory_wc_eu_vat_vat_api_connection_timeout` filter.
* Dev - Plugin icon retrieval method updated.
* Dev - WPFactory Cross-Selling - Library updated (to v1.2.4).
* Tested up to: 7.2.
* WC tested up to: 11.4.
* Requires PHP: 7.4.

= 4.8.3 - 23/11/2026 =
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.7).
* WC tested up to: 11.3.

= 4.8.2 - 04/10/2026 =
* Fix - General - Payment Methods - Mollie payment gateway titles not displaying correctly.
* Fix - Prevent checkout before VAT validation completes.
* Fix - VAT validation when placing an order without `post_data`.
* Fix - VAT validation when the same country is selected in "Skip VAT validation for selected countries" and "Keep VAT in selected countries".
* Fix - Block-based Checkout - Fixed Zero Rate tax calculation during order placement.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.6).

= 4.8.1 - 14/09/2026 =
* Fix - Fixed VAT removal when shipping country is not posted.
* Dev - Improved VAT meta box compatibility with legacy orders and HPOS.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.5).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* Tested up to: 7.1.
* WC tested up to: 11.1.

= 4.8.0 - 18/08/2026 =
* Fix - Fixed "Remove VAT for validated numbers" validation.
* Fix - Fixed conditional required VAT field validation.
* Dev - Added a 10s connection timeout to the SOAP client (and `wpfactory_wc_eu_vat_soap_connection_timeout` filter).
* WC tested up to: 11.0.

= 4.7.9 - 03/08/2026 =
* Fix - Fixed VAT validation on WooCommerce signup and edit billing forms.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.2).

= 4.7.8 - 29/07/2026 =
* Fix - Fixed validation for `0` VAT numbers during checkout.
* Fix - Improved VAT validation logic for country matching and VIES fallback.

= 4.7.7 - 26/07/2026 =
* Fix - Fixed validation for optional VAT numbers when left empty.
* Fix - Fixed a PHP warning during VAT validation.

= 4.7.6 - 24/07/2026 =
* Fix - Prevent checkout with invalid VAT number `0`.

= 4.7.5 - 23/07/2026 =
* Fix - Validation - Fixed `alg_wc_eu_vat_is_valid_vat_at_checkout` to use the final validation result.
* Dev - Advanced - Checkout block field - Default value set to `yes`.
* Dev - Allow checkout on unregistered VAT numbers - Data added to the log.
* Dev - Added `alg_wc_eu_vat_validation_message` filter for validation messages.
* Dev - Admin settings descriptions updated.
* Dev - WPFactory Key Manager - Library updated (to v1.0.9).

= 4.7.4 - 19/07/2026 =
* Fix - Block-based Checkout - Fixed required VAT field handling when "Let customer decide" is enabled.
* Fix - Block-based Checkout - Fixed VAT field validation to avoid required errors when customer-decide option is selected.
* Fix - Block-based Checkout - Improved company autofill logic to run only for valid VAT results.
* Fix - Block-based Checkout - Fixed zero VAT display global object reference (`wpfactory_wc_eu_vat_ajax_object`).
* Fix - Validation - Moved `alg_wc_eu_vat_is_valid_vat_at_checkout` filter to the unified validation result.
* Dev - Session start improved.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.3).

= 4.7.3 - 13/07/2026 =
* Dev - Added a capability check before validating VAT and removing order taxes in the admin.
* Dev - Added a capability check before updating order VAT details in the admin.

= 4.7.2 - 12/07/2026 =
* readme.txt improved.

= 4.7.1 - 10/07/2026 =
* Dev - Added plugin prefix to JavaScript object, AJAX action names, etc.

= 4.7.0 - 01/07/2026 =
* Dev - Prefixes updated (from `alg` to `wpfactory`).
* Dev - Removed PHP sessions and used WooCommerce sessions only.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.2).
* Dev - WPFactory Admin Menu - Library updated (to v1.1.1).
* WC tested up to: 10.9.

= 4.6.7 - 05/06/2026 =
* Dev - Security - Improved output escaping.
* Dev - Security - Improved input sanitization.
* Dev - Security - Added nonce verification.
* Dev - Coding standards improved.

= 4.6.6 - 28/05/2026 =
* Fix - Fixed force VAT validation on cart/checkout page load and VAT recheck on checkout.
* Dev - Validation - Advanced - VATSense.com API key - "Enable VATSense fallback" option added (defaults to "no").
* Dev - Code refactoring and cleanup.
* WC tested up to: 10.8.

= 4.6.5 - 22/05/2026 =
* Tested up to: 7.0.

= 4.6.4 - 15/05/2026 =
* Fix - Fixed company name autofill.
* Dev - Moved JS/CSS files to assets directory.
* Dev - Improved JS/CSS structure.

= 4.6.3 - 12/05/2026 =
* Fix - Block-based Checkout - Validate EU VAT number only when the field is present.
* Dev - Improved VAT validation for checkout and related functions.
* Dev - Code refactoring and cleanup.

= 4.6.2 - 30/04/2026 =
* Dev - Block-based Checkout - Added "Let customer decide" feature.
* Dev - Block-based Checkout - Added "Confirmation notice" feature.
* Dev - Block-based Checkout - Added "Valid VAT but still paying" feature.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.0).
* Dev - WPFactory Admin Menu - Library updated (to v1.1.0).
* Dev - WPFactory Key Manager - Library updated (to v1.0.8).

= 4.6.1 - 20/04/2026 =
* Fix - Fixed visibility for the "Valid VAT but still paying" field based on visibility options.
* WC tested up to: 10.7.

= 4.6.0 - 08/04/2026 =
* Fix - Block-based Checkout - Fixed VAT recalculation when the VAT number is removed.
* Fix - Block-based Checkout - Fixed VAT validation for manually pre-saved number.
* Fix - Block-based Checkout - Fixed VAT validation when postal code or state values change.
* Dev - General - Confirmation notice - "Add CSS selector(s) for extra payment buttons..." option added (defaults to empty).
* Deploy script updated.

= 4.5.9 - 27/03/2026 =
* Fix - Block-based Checkout - Resolved issue with "Keep VAT for this product".
* Dev - Improvement Block-based VAT validation.
* WC tested up to: 10.6.

= 4.5.8 - 24/02/2026 =
* Fix - Fixed initial show/hide behavior of the VAT field when the company name is checked.
* Fix - Corrected the "Country preserved" message.
* Fix - Block-based Checkout - Resolved VAT number field visibility issues.
* Fix - Block-based Checkout - Fixed VAT number required-field handling.
* Fix - Block-based Checkout - Corrected VAT number validation.
* WC tested up to: 10.5.

= 4.5.7 - 28/01/2026 =
* Fix - Resolved VAT calculation issues in Block Checkout during only VAT number updates.
* Fix - Corrected payment method visibility to appear only for valid VAT numbers.

= 4.5.6 - 19/01/2026 =
* Fix - Fixed VAT validation on country change in block-based checkout.
* Dev - Checkout block field - Code refactoring, cleanup, and removing unused files.
* Dev - Added `alg_wc_eu_vat_field_position_block_checkout` filter for VAT field positioning.

= 4.5.5 - 04/01/2026 =
* Fix - Fixed checkout country selection when "Keep VAT in selected/base country" is set to "Base (i.e., store) country".
* Fix - Fixed PHP memory error in "woocommerce_get_country_locale" by removing an unnecessary "billing_company" check.
* Dev - Added VAT validation when the "Ship to a different address" checkbox is toggled.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Tested up to: 6.9.
* WC tested up to: 10.4.

= 4.5.4 - 20/11/2025 =
* Fix - Resolved infinite loading issue on Cart block when "Add script dependency" option is enabled.
* Fix - Ensured VAT field remains hidden on initial load when Company field is empty.

= 4.5.3 - 11/11/2025 =
* Fix - "On input" validates only the VAT field.
* Fix - Removed required asterisk from VAT field when it changes to optional.
* WC tested up to: 10.3.

= 4.5.2 - 14/10/2025 =
* Fix - Manual VAT number validation.

= 4.5.1 - 24/09/2025 =
* Dev - WPFactory Admin Menu - Library updated.
* Dev - WPFactory Recommendations - Library updated.
* WC tested up to: 10.2.

= 4.5.0 - 21/09/2025 =
* Fix - Prevent VAT exemption if VAT number is removed via browser tools after validation.
* Fix - Prevent order submission before VAT number validation completes to avoid incorrect VAT charges.
* Fix - Corrected checkout behavior for "Keep VAT if shipping country is different from billing country" option.
* Fix - Re-trigger VAT validation when "Ship to a different address?" checkbox is toggled.
* Fix - Company VAT validation check improved for cURL and Simple methods.
* Dev - Validation - VAT Exemption - Keep VAT in selected countries - "Country type" option added (defaults to "Customer billing country").
* Dev - Validation - VAT Exemption - "Keep VAT if shipping country matches store base country" option added (defaults to `no`).
* Dev - Messages - "Shipping country matches store base country" option added.
* Dev - Code refactoring.
* WC tested up to: 10.1.

= 4.4.9 - 13/06/2025 =
* Dev - WPFactory Admin Menu - Plugin icon added.
* Dev - WPFactory Admin Menu - Library updated.

= 4.4.8 - 11/06/2025 =
* Fix - Block Cart - "alg_wc_eu_vat_ajax_object is not defined" JS error fixed.
* Fix - Block Checkout - "Validation > Validate action trigger" option fixed.
* WC tested up to: 9.9.

= 4.4.7 - 04/06/2025 =
* Fix - Block Checkout - Default value - Using session value.
* Fix - VAT details - Clearing the details session variable on an empty VAT field.

= 4.4.6 - 30/05/2025 =
* Dev - General - Visibility Options - "Show/hide by billing company" option added (defaults to `no`).

= 4.4.5 - 27/05/2025 =
* Fix - Block Checkout - Checkout error notice fixed.
* Fix - Translation loading for domain was triggered too early.

= 4.4.4 - 28/04/2025 =
* Dev - Exempt VAT from Admin - User capability check updated (to `manage_woocommerce`, i.e., Shop Manager role).
* Dev - Admin settings - Descriptions updated.

= 4.4.3 - 26/04/2025 =
* Dev - Security - Shortcodes - `[alg_wc_eu_vat_translate]` - Escape output.

= 4.4.2 - 22/04/2025 =
* Fix - Translation loading for domain was triggered too early.
* Tested up to: 6.8.

= 4.4.1 - 15/04/2025 =
* Dev - User profile - Validation link added.
* Dev - Code refactoring.
* WC tested up to: 9.8.

= 4.4.0 - 09/04/2025 =
* Dev - General - Display Options - "Display template" option added (defaults to `EU VAT Number: %eu_vat_number%`).
* Dev - EU country VAT Rates Tool - Updated the standard VAT rate for EU countries.
* Dev - Admin settings - Descriptions updated.
* Dev - Key Manager - Library updated.
* Dev - Code refactoring.

= 4.3.9 - 07/04/2025 =
* Dev - Validation - VAT Exemption - "Keep shipping VAT" option added (defaults to `no`).

= 4.3.8 - 06/04/2025 =
* Dev - Validation - Australia, Norway, and Switzerland support added (via VATSense.com API).
* Dev - Validation - "Allow VAT number input with non-alphanumeric symbols" option added (defaults to `no`).
* Dev - Validation - Code refactoring.

= 4.3.7 - 02/04/2025 =
* Fix - Block Checkout - `VIES_UNAVAILABLE` - `%vies_error%` placeholder fixed.
* Dev - Validation - Check company name - "Accept empty responses" option added (defaults to `no`).

= 4.3.6 - 27/03/2025 =
* Fix - Display - In billing address - "Is checkout" check reversed for the block-based checkout.
* Dev - "Compatibility" section added.
* Dev - Compatibility - PDF Invoices & Packing Slips for WooCommerce - "Prefix" option added (defaults to an empty string).

= 4.3.5 - 25/03/2025 =
* Fix - Checkout block field - Reverse updated script dependencies. Instead add "Advanced > Checkout block field > Add script dependency" option (defaults to `no`).

= 4.3.4 - 23/03/2025 =
* Fix - Display - In billing address - "Is checkout" check removed.
* Dev - Checkout block field - Update script dependencies.

= 4.3.3 - 21/03/2025 =
* Fix - Admin - Fix the EU VAT field doubling on the admin order edit page when the "Display" option is set to "In billing address".
* Dev - Developers - `alg_wc_eu_vat_get_field_data` filter added.
* WC tested up to: 9.7.

= 4.3.2 - 27/02/2025 =
* Fix - Switch the UK VAT validation to VATSense.com API.

= 4.3.1 - 25/02/2025 =
* Dev - Checkout block field - Code refactoring.
* Dev - Validation - Minor code refactoring.
* Dev - Admin settings - Descriptions updated.
* Dev - Developers - Validation - `alg_wc_eu_vat_validation_no_soap_api_url` filter added.
* Dev - Developers - Validation - `alg_wc_eu_vat_validation_curl_disable_ssl` - Apply everywhere.
* Dev - Developers - Validation - `alg_wc_eu_vat_validation_response` - More arguments added.

= 4.3.0 - 20/02/2025 =
* Dev - Admin - "Admin new order email" option added (defaults to `no`).

= 4.2.9 - 18/02/2025 =
* Fix - VAT parsing - Possible "PHP Warning: Trying to access array offset on false" fixed.
* Fix - Compatibility - "PDF Invoices & Packing Slips for WooCommerce" by "WP Overnight" - EU VAT doubling when the "Display" option is set to "In billing address" fixed.
* Dev - Admin settings - Descriptions updated.

= 4.2.8 - 13/02/2025 =
* Fix - Block-based checkout compatibility - "Show zero VAT" option fixed.
* Dev - Admin settings - General - Descriptions updated; settings rearranged; subsections added.
* Dev - Code refactoring.

= 4.2.7 - 11/02/2025 =
* Fix - Admin - Validate VAT and remove taxes - "Request Identifier" fixed.
* Fix - SOAP - "Get VAT details" + "Request Identifier" fixed.
* Fix - EU VAT report fixed.
* Dev - Advanced - "Force price display including tax" option added (defaults to `no`).
* Dev - Admin settings - General - Descriptions updated.
* Dev - Developers - EU VAT report - `alg_wc_eu_vat_report_order_statuses` filter added.
* Dev - Code refactoring.

= 4.2.6 - 08/02/2025 =
* Dev - Messages - "Wrong billing country" option added.
* Dev - Admin settings - Messages - Section renamed (was "Progress"); descriptions updated.

= 4.2.5 - 05/02/2025 =
* Fix - Checkout block field - "Keep VAT if shipping country is different from billing country" option fixed.
* Fix - Do not use session in the "Get VAT details" in admin.
* Fix - Do not use transients in the "Get VAT details" admin notices.
* Dev - VIES error - "cURL" and "Simple" validation methods included.
* Dev - Admin settings - Validation - Descriptions updated.
* Dev - Developers - Validation - `alg_wc_eu_vat_validation_methods` filter added.
* Dev - Developers - `alg_wc_eu_vat_is_checkout` filter added.
* Dev - Code refactoring.
* Readme - Changelog cleanup.

= 4.2.4 - 03/02/2025 =
* Fix - Hide EU VAT field from checkout - Fixed.
* Dev - Security - Output escaped.
* Dev - Languages - POT file regenerated with WP-CLI.
* Dev - Code refactoring.

= 4.2.3 - 31/01/2025 =
* Dev - Request identifier - "cURL" and "Simple" validation methods included.
* Dev - Compatibility - "Fluid Checkout for WooCommerce" plugin option added (defaults to `no`).
* Dev - Admin settings sections rearranged ("Validation & Progress" and "Admin & Advanced" split).
* Dev - Code refactoring.
* Dev - Developers - Validation - `alg_wc_eu_vat_validation_curl_disable_ssl` filter added.
* Dev - Developers - Validation - `alg_wc_eu_vat_validation_response` filter added.

= 4.2.2 - 28/01/2025 =
* Dev - Admin - Validate VAT and remove taxes - Update the `is_vat_exempt` meta.
* Dev - Admin - Validate VAT and remove taxes - Update the "Request Identifier" meta.
* Dev - PHP notices fixed.
* Dev - Admin settings descriptions updated.
* Dev - Code refactoring.
* Dev - Coding standards improved.

= 4.2.1 - 26/01/2025 =
* Fix - Empty EU VAT field - Do not validate when optional; correct message when required ("Progress Messages > Is required" option added).
* Dev - Admin settings descriptions updated.
* Dev - Code refactoring and cleanup.

= 4.2.0 - 25/01/2025 =
* Dev - Security - Output escaped.
* Dev - Admin & Advanced - "Request identifier" options added (disabled by default).
* Dev - Code refactoring.

= 4.1.0 - 23/01/2025 =
* Fix - Keep VAT in selected countries - Fixed.
* Dev - Security - Output escaped.
* Dev - Security - Input sanitized.
* Dev - Admin settings descriptions updated.
* Dev - Code refactoring and cleanup.
* Dev - Coding standards improved.
* WC tested up to: 9.6.

= 4.0.0 - 19/01/2025 =
* Fix - Sessions - Session status check added.
* Fix - Keep VAT for specific products - "get_cart was called incorrectly" PHP notice fixed (`did_action( 'wp_loaded' )` check added).
* Fix - Exempt VAT - Fixed.
* Fix - Required / Optional in countries - Fixed.
* Fix - Checkout block field - "Keep VAT in selected countries" option fixed.
* Fix - Checkout block field - User meta copied (on `woocommerce_customer_save_address` and `woocommerce_created_customer`).
* Fix - Checkout block field - The duplicated EU VAT field removed from the admin order edit page.
* Fix - Checkout block field - The EU VAT field removed from the "My account > Account details".
* Dev - Security - Output escaped.
* Dev - Validation Options - 'Validate in "My account"' option added (defaults to `no`).
* Dev - General - "Show VAT details in checkout" option added (defaults to `no`).
* Dev - "Get VAT details" link added in order for retrieving VAT details.
* Dev - VAT IDs with non-alphanumeric symbols are not allowed now.
* Dev - Checkout block field - Block-related JavaScript code moved to a dedicated block file.
* Dev - Admin settings descriptions updated.
* Dev - Major code refactoring and cleanup.
* Dev - Coding standards improved.

[See changelog for all versions](https://plugins.svn.wordpress.org/eu-vat-for-woocommerce/trunk/changelog.txt).

== Upgrade Notice ==

= 1.0.0 =
This is the first release of the plugin.
