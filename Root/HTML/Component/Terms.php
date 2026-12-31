<div id='message'>

	<p>
		Wolo Code operates https://wolo.codes (the "Site") and the Wolo Code apps and tools.
		The following Terms of Use govern your use of Wolo Code and the other products, features, apps, services, technologies and software that we offer (the "Products"), except where we expressly state that separate terms apply.
	</p>

	<h3>
		1. Terms
	</h3>
	<p>
		By accessing this Site at wolo.codes, you agree to be bound by these Terms of Use and to comply with any applicable local laws.
		If you disagree with any of these terms, please do not use this Site or the Products.
		The original materials contained on this Site are protected by applicable copyright and trademark law.
	</p>

	<h3>
		2. Use License
	</h3>
	<p>
		You may use the public Wolo Code tools, pages, and downloadable reference materials for their intended purpose.
		Unless expressly permitted by an applicable open-source license, the <a href='/license' data-target='license' class='content-link XURL'>License page</a>, or written permission from Wolo Code, you may not:
	</p>

	<ul>
		<li>modify or redistribute proprietary site materials as your own;</li>
		<li>use proprietary branding or assets in a way that implies endorsement by Wolo Code;</li>
		<li>attempt to disrupt, abuse, or circumvent security controls of the Site or its services;</li>
		<li>remove copyright or other proprietary notices from downloaded materials; or</li>
		<li>mirror or republish the Site on another server for deceptive purposes.</li>
	</ul>

	<p>
		We may suspend or terminate access if these restrictions are violated.
		Upon termination of a limited download permission, please stop using and destroy any copies obtained under that permission.
	</p>

	<h3>
		3. Disclaimer
	</h3>
	<p>
		Wolo Code and all materials on the Site are provided "as is", without warranties of any kind, whether express or implied.
		We do not warrant that the Site or location results will always be uninterrupted, error-free, or suitable for safety-critical or emergency-only reliance without independent verification.
		GPS accuracy varies by device and environment.
	</p>

	<h3>
		4. Limitations
	</h3>
	<p>
		To the fullest extent permitted by law, Wolo Code and its contributors will not be held liable for any damages arising from the use or inability to use the Site or Products, even if notified orally or in writing of the possibility of such damage.
		Some jurisdictions do not allow limitations on implied warranties or liability for incidental damages, so these limitations may not apply to you.
	</p>

	<h3>
		5. Revisions and Errata
	</h3>
	<p>
		The materials appearing on the Site may include technical, typographical, or photographic errors.
		We do not promise that all materials on the Site are always accurate, complete, or current, and we may update them at any time without notice.
	</p>

	<h3>
		6. Links
	</h3>
	<p>
		Wolo Code has not reviewed all external sites linked from the Site and is not responsible for their content.
		The presence of any link does not imply endorsement. Use of any linked third-party website is at your own risk.
	</p>

	<h3>
		7. Site Terms of Use Modifications
	</h3>
	<p>
		We may revise these Terms of Use at any time without prior notice.
		By continuing to use the Site after changes are posted, you agree to be bound by the current version of these Terms of Use.
	</p>

	<h3>
		8. Your Privacy
	</h3>
	<p>
		Please read the <a href='/policy' data-target='policy' class='content-link XURL'>Wolo Code Privacy Policy</a> and, for account or data removal, the <a href='/data_deletion' data-target='data_deletion' class='content-link XURL'>User data deletion</a> page.
	</p>

	<h3>
		9. Governing Law
	</h3>
	<p>
		Any claim related to the Site or Products shall be governed by the laws of India, without regard to its conflict of law provisions.
	</p>

	<h3>
		10. Contact Us
	</h3>
	<p>
		If you have any questions about these Terms of Use, please contact us:
		<br><?php
			require_once __DIR__ . '/../Fragment/Mail_link.php';
			echo renderMailLink('hello', 'wolo.codes', array('id' => 'mail-link', 'class' => 'content-link', 'subject' => 'Wolo Code - Terms'));
		?>
	</p>

	<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
</div>
