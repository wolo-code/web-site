<?php ob_start(); ?>
<code class='launch-wcode'><span aria-hidden='true'>\</span> <span class='launch-word'>cat</span> <span class='launch-word'>apple</span> <span class='launch-word'>tomato</span> <span aria-hidden='true'>/</span></code>
<?php $launchExample = trim(ob_get_clean()); ?>
<div id='message' class='no-auto-cover'>
	<article class='launch-page'>
		<header class='launch-hero'>
			<img class='launch-art' src='/press_release/launch.svg' width='1600' height='900' alt='Rocket lifting off beside a phone displaying a map pin'>
			<div class='launch-intro'>
				<h2><?= htmlspecialchars($config['project_description'], ENT_QUOTES, 'UTF-8') ?></h2>
				<p>Navigate to a precise GPS location using three simple words. Available on Google Play and the web.</p>
				<?= $launchExample ?>
				<a class='content-link launch-app-link' href='/get'>Get the app <span aria-hidden='true'>→</span></a>
			</div>
		</header>
		<div class='launch-body'>

			<p>
				The “Wolo Code” app solves the address problem by combining GPS technology with linguistics. With just 3 simple words, Wolo Codes lets users pinpoint any address within a city, that they can navigate to using their preferred maps app on their smartphones.
			</p>
			<p>
				With the smartphone equipped with GPS technology and fast internet connection becoming ubiquitous - more and more users have started using maps applications on their smartphones to get to popular places directly.
				While businesses and popular points of interests often have a listing on the digital maps platform, an individual’s precise address often does not get to be listed on the maps app. Moreover generic and common names often cause confusion. Additionally there are businesses that are yet not listed on the maps. Or it may be so that the listed location may not be accurate or could be outdated. Additionally a large place could have multiple entrances which the Maps listing may not list. In such cases - even with the GPS technology available, users cannot make use of it to get to the exact addresses. The geo coordinates like 27. 4326N, 32. 4653E that could be used to specify an address are complicated numbers. They are next to impossible to remember and difficult to communicate, esp. verbally; therefore useless for the purpose, at least for the wide public.
			</p>
			<p>
				Wolo Code alleviates these issues by providing the same coordinate in a different format, i.e. using words that we are all familiar with - which makes it far easier to handle and communicate.
			</p>
			<p>
				Wolo Code transforms the exact coordinates into simple words e.g. <?= $launchExample ?>.
				The actual coordinates are obtained from the words directly. The goal of the app is to make users not have to repeat or worry about accuracy. Besides using only simple words the app ensures very high precision of just 2 meters. This is so accurate that two points on the opposite lanes of a road will have different Wolo codes. And that makes it ideal even for the smallest of the homes in underdeveloped and highly crowded areas, like the slums.
			</p>
			<p>
				Unlike most other competing solutions, that generate short codes for a provided address - Wolo Codes are already ready for ALL locations and thus do not need to be registered and synced to a central server. Therefore they are usable offline without any additional work.
			</p>
			<p>
				A user can either download the app from the Play Store for an Android Smartphone or go to the website: wolo.codes using their smartphone’s browser. The default screen in the app is straightforward and has a simple form. Entering a Wolo code opens the corresponding coordinate in the maps app or ride sharing app.
			</p>
			<p>
				In order for a Wolo Code to be easily distinguishable from the rest of the words - it is to be enclosed in a leading backslash: ‘ \ ’ and an ending forward slash: ‘ / ’, E.g. <?= $launchExample ?>
			</p>
			<p>
				The same app can also be used to find the Wolo code of any given place on the map, either by searching for its popular name or by pointing to it on the map.
			</p>
			<p>
				<a class="content-link XURL" href='/about_me' data-target='about_me' data-title='About me'>Ujjwal Singh</a> the creator of Wolo Code had first invented a generic system to communicate digital data with words from a set of just 1,024 words, naming it WCodes. And had presented a working prototype that would convert between coordinates and words back in early 2013 on a crowdfunding platform and his website wcodes.org.
			</p>
			<p>
				His plan is to popularize the system and to issue standard labels to businesses and individuals with Wolo Code for their addresses. The labels can be business card sized paper cards with the Name of the place and Wolo Code written on them. He is looking to raise funds for marketing and forging partnerships with various companies that rely on geolocation and could benefit from simple, hassle free, precise - unambiguous addressing.
			</p>
			<p>
				Since the app depends on a city - very remote places that have no city associated with them will first require a name to be associated with that area in order for Wolo Code to be usable in the area.
			</p>
			<p>
				The app is available for free on Play Store and as a web app.
			</p>
			<p>
				Website: <a href='/' class="content-link">wolo.codes</a><br>
				Details: <a href='/about' data-target='about' class="content-link XURL">wolo.codes\about</a><br>
				App: <a href='/get' class="content-link">wolo.codes\get</a><br>
				Play Store: <a href='/terms' data-target='terms' class="content-link XURL">Wolo Codes</a><br>
				Technology: <a href='//wcodes.org' data-target='terms' class="content-link XURL">wcodes.org</a><br>
			</p>
		</div>
	</article>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
