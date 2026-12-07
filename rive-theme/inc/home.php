<?php
/**
 * Home page copy that repeats or feeds structured data. From "Rive website - V1 copy.md", page 1.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rive_home_faq() {
	return array(
		array( 'How much does a video cost?', "It depends on the length, the crew, the locations and how many versions you need. [placeholder: Q2 \"Most projects start at $...\" or budget bands]. On a strategy call we'll give you a clear range before anything is signed." ),
		array( 'How long does a project take?', "[placeholder: typical timeline, e.g. \"Most films take ... weeks from first call to final cut\"]. If you have a launch date, tell us on the first call and we'll plan backwards from it." ),
		array( 'What do you need from us?', "A clear goal, one person who can make decisions, and access to the people and places we'll film. We handle the rest: script, crew, gear, editing and delivery. [confirm]" ),
		array( 'Where do you film?', "We're based just south of Dallas and film across the Dallas–Fort Worth area. [placeholder: Q5 service area and whether Rive travels]" ),
		array( 'Who owns the finished video?', '[placeholder: Ryan\'s usage and ownership terms, e.g. "You own the final video and can use it anywhere."]' ),
		array( 'How many revisions do we get?', '[placeholder: number of revision rounds included]. We share cuts as we go, so there are no surprises at the end.' ),
	);
}

function rive_home_services() {
	return array(
		array( 'Brand films', 'The film that tells people who you are, what you do and why they should trust you.', array( 'A discovery session to find the story only your company can tell', 'Concept, script and shot plan', 'Edit, colour grade and sound mix', 'Files sized for your website, social channels and ads' ) ),
		array( 'Commercials', 'Concept to screen. Ads built on strategy first, then craft.', array( 'Creative concept and script, built around one message', 'Casting, locations and crew', 'Versions sized for TV, streaming, YouTube and social' ) ),
		array( 'Social video', 'Short videos that stop the scroll and earn the next view.', array( 'A content plan built around your goal and your audience', 'Captions, hooks and on-screen text for each platform', 'Vertical, square and horizontal versions' ) ),
		array( 'Everything else', 'Documentaries, product videos, corporate and non-profit films, political campaigns, music videos and short films.', array( 'Documentaries', 'Product videos', 'Corporate and non-profit films', 'Political campaigns, music videos and short films' ) ),
	);
}

function rive_home_clients() {
	return array( 'Oncor', 'Sempra', 'KDC', 'Your New Door', 'The Salvation Army', 'TCG', 'Retina Foundation', 'UpSmith', 'Medley' );
}
