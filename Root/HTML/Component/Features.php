<div id='message'>
	<ol>
		<li>
			<h3>Encode</h3>
			<p>
				Any geo location is converted to a bunch of words.<br>
				The name of the city along with those three words is sufficient to get back to that precise point.
			</p>
			<p>
				e.g. The cafe - front entrance : 12&deg;58'19.6"N 77&deg;35'38.1"E : Bengaluru cat apple tomato
			</p>
		</li>
		<li>
			<h3>Decode</h3>
			<p>
				The words from the encode process when decoded return the precise geo location, with accuracy of 2 meters
			</p>
			<p>
				e.g. Bengaluru cat apple tomato : 12&deg;58'19.6"N 77&deg;35'38.1"E : The cafe - front entrance
			</p>
		</li>
		<li>
			<h3>Works offline</h3>
			<p>
				All codes already exist, so they do not need to be generated and synced to a central database.
				After one online visit, the web app encodes and decodes without a network: shell, word list, cached cities, last map area tiles, and queued saves.
				Sign-in and unseen map areas still need a connection.
			</p>
		</li>
		<li>
			<h3>Labels</h3>
			<p>
				Standard Wolo Code labels can be generated that can be printed and placed at points of interests.
			</p>
			<p>
				<?php $img_title='location_label'; $ext='svg'; $extern='true'; $alt=''; $center='true'; require('Fragment/Component_image.php') ?>
			</p>
		</li>
		<li>
			<h3>Scan Wolo Code</h3>
			<p>
				Think of a Wolo Code as a human-readable QR code for a location. It uses a city name and three everyday words in place of a pattern of dots or lines. You can read it aloud, type it, or scan it with the app.
			</p>
			<p>
				Use your camera to scan a printed Wolo Code label or choose an existing photo. The app reads the city and words, along with any available address details. Review the result, then open the precise spot on the map or save it to your address book
			</p>
		</li>
		<li>
			<h3>Address book</h3>
			<p>
				Addresses can be saved to the cloud - so that they can be recalled directly.
			</p>
		</li>
		<li>
			<h3>Change city</h3>
			<p>
				The city with respect to which the code is generated for a given location can be manually changed.
			</p>
			<p>
				e.g. <em>&lt;City A&gt; cat apple tomato</em> :: <em>12&deg;58'19.6"N 77&deg;35'38.1"E</em> :: <em>&lt;City B&gt; mango cheese grape</em>
			</p>
		</li>
		<li>
			<h3>Add city</h3>
			<p>
				In case if a city is not available in the database, a user can request the city to be added to the database.
			</p>
		</li>
	</ol>
</div>
<?php require('../HTML/Fragment/Component_bottom_nav.php') ?>
