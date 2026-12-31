<div id='message'>

	<p>
		Wolo Code operates https://wolo.codes (the "Site") and the Wolo Code web and mobile apps.
		This page explains what information is collected, how it is used, and how it is protected when you use Wolo Code.
	</p>

	<h3>
		1. No Account Required for Public Tools
	</h3>
	<p>
		You can search, encode, decode, view maps, and share Wolo Codes without signing in.
		Wolo Code does not require an account to use its core location tools.
	</p>

	<h3>
		2. Optional Sign-In &amp; Personal Information
	</h3>
	<p>
		Signing in with Google or Facebook is optional and is used only for account features such as viewing your profile in the app or saving and opening your saved Wolo Code addresses.
		When you sign in, Wolo Code requests only basic profile information (your name and email address) to identify your account and associate saved addresses with you.
	</p>
	<p>
		Wolo Code does <strong>not</strong> request access to read your Gmail, contacts, calendar, Drive files, Facebook posts, friends list, messages, or other unrelated Google or Facebook data.
	</p>

	<h3>
		3. On-Device Storage &amp; Offline Support
	</h3>
	<p>
		To support offline use and site preferences, your browser or device may store data locally, including the app shell, public word list, cached city data, recent map tiles, queued address saves made while offline, and your selected theme (Light, Dark, or System).
		Queued saves are uploaded only when you are signed in and back online.
	</p>

	<h3>
		4. Log Data &amp; Analytics
	</h3>
	<p>
		When you visit the Site, standard log information sent by your browser (such as IP address, browser type and version, pages visited, timestamps, and diagnostic error reports) may be recorded.
		We may use third-party services such as Google Analytics and Sentry to monitor reliability, understand aggregate usage, and improve Wolo Code.
	</p>

	<h3>
		5. Cookies
	</h3>
	<p>
		The Site and its service providers may use cookies or similar browser storage to maintain preferences, support optional sign-in sessions, and collect aggregate analytics.
		You can instruct your browser to refuse cookies or alert you when cookies are sent, though some features such as sign-in may not work without them.
	</p>

	<h3>
		6. Security
	</h3>
	<p>
		Protecting your information is important to us. We use commercially reasonable measures to protect data in transit and at rest, though no method of transmission over the Internet or electronic storage is 100% secure.
	</p>

	<h3>
		7. Data Deletion
	</h3>
	<p>
		You can request deletion of your account and associated saved data at any time.
		See the <a href='/data_deletion' data-target='data_deletion' class='content-link XURL'>User data deletion</a> page for instructions and our 7-day deletion timeline.
	</p>

	<h3>
		8. Changes To This Privacy Policy
	</h3>
	<p>
		This Privacy Policy is effective as of December 31, 2026 and remains in effect except with respect to any future changes, which take effect when posted on this page.
		If we make material changes, we will post a notice on the Site or notify signed-in users using their provided email address.
	</p>

	<h3>
		9. Contact Us
	</h3>
	<p>
		If you have any questions about this Privacy Policy, please contact us:
		<br><?php
			require_once __DIR__ . '/../Fragment/Mail_link.php';
			echo renderMailLink('hello', 'wolo.codes', array('id' => 'mail-link', 'class' => 'content-link', 'subject' => 'Wolo Code - Privacy'));
		?>
	</p>

	<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
</div>
