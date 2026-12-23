<?php
/**
 * "Finding what fits" (Nov 2026, SEO plan item 3; named after the client's
 * campaign on 10 Dec 2026, first called "Which care is right for us?").
 *
 * A few questions a worried relative can answer without knowing any care
 * terms, ending in the services that fit and the free consultation. It is
 * its own page under Resources, not part of the services hub: a finder on
 * the hub was tried and dropped (see page-templates/template-services.php),
 * so the hub stays a plain grid and this page is a separate route for
 * people who do not know where to start.
 *
 * No script: the form posts back to the page, which works out the answer,
 * so it works on any phone. POST, not GET: a typed condition is health
 * information and must not end up in a URL, where browser history, server
 * logs and analytics would keep it. Nothing is stored.
 * Answers that name several things say "or", not "and" (client, 7 Dec
 * 2026): someone who needs only medication should not read the answer as
 * meant for people who need all three.
 *
 * Every answer maps only to services the site already offers.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug of the page, under Resources.
 */
const CCS_CARE_FINDER_SLUG = 'which-care';

/**
 * The questions (rebuilt 7 Dec 2026 around the interview tree the client
 * supplied: who, what prompted this, a normal week, nights, then a
 * clinical layer and the condition search).
 *
 * It is a tree: 'when' says which earlier answers a question follows, so a
 * family is asked two to six questions, not all of them. The stepping
 * script (inner-pages.js) follows 'when'; without it every question is
 * shown, and the result is built from whatever is answered.
 *
 * Where the tree ends in something we do not provide (live-in care,
 * reablement, housing options, mental health crisis teams), it is either
 * left out or the result says where to ask: see ccs_care_finder_notes().
 * Every answer maps only to services the site already offers, and no
 * answer mentions sight or hearing loss, which no service page covers.
 *
 * Answers that name several things say "or", not "and" (client, 7 Dec
 * 2026): someone who needs only medication should not read the answer as
 * meant for people who need all three. Each choice question offers a way
 * to say "not sure", because with the script it must be answered.
 *
 * name => legend, legend_me (the wording when the care is for the person
 * answering), optional hint, multi and when, and
 * value => [label, service slug(s) or '']. 'stage' names which of the four
 * fixed stages a question belongs to, for the progress line.
 *
 * @return array<string, array<string, mixed>>
 */
function ccs_care_finder_questions() {
	// Options are a few words each, to read at a glance (client, 22 Dec 2026:
	// "easier to digest"). A word that decides the service stays: "Getting
	// to work or college" is Younger Adults, so it can't just say "out".
	// The answers that carry on into the questions about care itself. The
	// others end early, in a result of their own (the template): a
	// professional, someone switching provider, an emergency and end of
	// life (client's plan, 7 Dec 2026). Planning ahead ended early too,
	// with three links and no care suggested (client, 9 Dec 2026: "why
	// does planning ahead not output anything"). Someone planning wants to
	// know what may fit as much as anyone, so they now answer the same
	// questions, all but "How soon is care needed?", which they have
	// already answered.
	$carry_on = array( 'why' => array( 'ongoing', 'hospital', 'carer', 'planning' ) );
	// After "Where is the care needed?", only for somewhere we reach: an
	// answer of "Somewhere else" ends the questions there and then (client,
	// 7 Dec 2026: it "still makes them fill the whole thing out").
	$in_reach = $carry_on + array( 'where' => array( 'in', 'unsure' ) );
	return array(
		'who'    => array(
			'stage'   => __( 'Who', 'ccs-wp-theme' ),
			'legend'  => __( 'Who is the care for?', 'ccs-wp-theme' ),
			'options' => array(
				'other' => array( __( 'A parent, partner or friend', 'ccs-wp-theme' ), '' ),
				'me'    => array( __( 'Me', 'ccs-wp-theme' ), '' ),
				'two'   => array( __( 'Two people together', 'ccs-wp-theme' ), '' ),
				'child' => array( __( 'A child or young person', 'ccs-wp-theme' ), '' ),
				'pro'   => array( __( 'I’m a health or care professional', 'ccs-wp-theme' ), '' ),
			),
		),
		'why'    => array(
			'stage'   => __( 'What’s happened', 'ccs-wp-theme' ),
			'legend'  => __( 'What is happening at the moment?', 'ccs-wp-theme' ),
			'when'    => array( 'who' => array( 'other', 'me', 'two', 'child' ) ),
			// Shown at once when its answer is chosen, not after a button: an
			// emergency cannot wait for the result (inner-pages.js).
			'alerts'  => array(
				'urgent' => __( 'If someone’s life is at risk, call 999 now. For urgent medical or mental health help that is not life-threatening, call NHS 111.', 'ccs-wp-theme' ),
			),
			'options' => array(
				'ongoing'  => array( __( 'Everyday life is getting harder', 'ccs-wp-theme' ), '' ),
				'hospital' => array( __( 'Recovering from hospital or a fall', 'ccs-wp-theme' ), '' ),
				'carer'    => array( __( 'A family carer needs a break', 'ccs-wp-theme' ), 'respite-care' ),
				'end'      => array( __( 'End of life care', 'ccs-wp-theme' ), '' ),
				'switch'   => array( __( 'Changing care provider', 'ccs-wp-theme' ), '' ),
				'planning' => array( __( 'Planning ahead', 'ccs-wp-theme' ), '' ),
				'urgent'   => array( __( 'It’s an emergency', 'ccs-wp-theme' ), '' ),
			),
		),
		// Asked before the questions about care, so someone we cannot reach
		// finds out first. Kent or Medway, not a list of towns or postcodes:
		// the site says "across Kent", and a wrong "we don't cover you"
		// would turn away a family we can help.
		'where'  => array(
			'stage'   => __( 'What’s happened', 'ccs-wp-theme' ),
			'legend'  => __( 'Where is the care needed?', 'ccs-wp-theme' ),
			'when'    => $carry_on,
			'options' => array(
				'in'     => array( __( 'In Kent or Medway', 'ccs-wp-theme' ), '' ),
				'out'    => array( __( 'Somewhere else', 'ccs-wp-theme' ), '' ),
				'unsure' => array( __( 'Not sure', 'ccs-wp-theme' ), '' ),
			),
		),
		'soon'   => array(
			'stage'   => __( 'What’s happened', 'ccs-wp-theme' ),
			'legend'  => __( 'How soon is care needed?', 'ccs-wp-theme' ),
			'when'    => array(
				'why'   => array( 'ongoing', 'hospital', 'carer' ),
				'where' => array( 'in', 'unsure' ),
			),
			'options' => array(
				'days'   => array( __( 'Within days', 'ccs-wp-theme' ), '' ),
				'weeks'  => array( __( 'In a few weeks', 'ccs-wp-theme' ), '' ),
				'months' => array( __( 'Not for a few months', 'ccs-wp-theme' ), '' ),
			),
		),
		'week'   => array(
			'stage'     => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'    => __( 'In a normal week, what are they struggling with?', 'ccs-wp-theme' ),
			'legend_me' => __( 'In a normal week, what takes the most out of you?', 'ccs-wp-theme' ),
			'hint'      => __( 'Choose as many as apply.', 'ccs-wp-theme' ),
			'multi'     => true,
			'when'      => $in_reach + array( 'who' => array( 'other', 'me', 'two' ) ),
			'options'   => array(
				'company'  => array( __( 'Feeling lonely or stuck at home', 'ccs-wp-theme' ), 'companionship-care' ),
				'everyday' => array( __( 'Housework, shopping or cooking', 'ccs-wp-theme' ), 'domiciliary-care' ),
				'personal' => array( __( 'Washing, dressing or tablets', 'ccs-wp-theme' ), 'personal-care' ),
				'out'      => array( __( 'Getting to work or college', 'ccs-wp-theme' ), 'younger-adults-care' ),
				'nearby'   => array( __( 'Falls, or needing someone nearby', 'ccs-wp-theme' ), 'continuous-care' ),
				'night'    => array( __( 'Nights are the hard part', 'ccs-wp-theme' ), 'overnight-care' ),
				// We do not offer live-in care; the result says so plainly and
				// offers what we do instead (ccs_care_finder_notes()).
				'livein'   => array( __( '24/7 care, day and night', 'ccs-wp-theme' ), array( 'continuous-care' ) ),
				'unsure'   => array( __( 'Not sure yet', 'ccs-wp-theme' ), '' ),
			),
		),
		// A child's own starting points, in place of the adult week.
		'child'  => array(
			'stage'   => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'  => __( 'What kind of support does your child need?', 'ccs-wp-theme' ),
			'hint'    => __( 'Choose as many as apply.', 'ccs-wp-theme' ),
			'multi'   => true,
			'when'    => $in_reach + array( 'who' => array( 'child' ) ),
			'options' => array(
				'routine' => array( __( 'Everyday routines or school', 'ccs-wp-theme' ), '' ),
				'complex' => array( __( 'Complex health needs', 'ccs-wp-theme' ), 'complex-care' ),
				'breaks'  => array( __( 'Breaks for family carers', 'ccs-wp-theme' ), 'respite-care' ),
				'unsure'  => array( __( 'Not sure yet', 'ccs-wp-theme' ), '' ),
			),
		),
		'nights' => array(
			'stage'   => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'  => __( 'What happens between bedtime and morning?', 'ccs-wp-theme' ),
			'when'    => array( 'week' => array( 'nearby', 'night' ) ),
			'options' => array(
				// No service of their own: the week's answer has already named
				// Continuous Care or Overnight Care. These shape the note only.
				'sleep'  => array( __( 'Mostly sleeping through', 'ccs-wp-theme' ), '' ),
				'wake'   => array( __( 'Up often in the night', 'ccs-wp-theme' ), '' ),
				'unsure' => array( __( 'Not sure yet', 'ccs-wp-theme' ), '' ),
			),
		),
		/*
		 * How much care, for the weekly estimate (client, 10 Dec 2026: the
		 * result should give "results, guide and est. cost", as in her
		 * Finding what fits campaign). No service of their own: they only
		 * shape the estimate in ccs_care_finder_estimate().
		 */
		'visits' => array(
			'stage'   => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'  => __( 'How many days a week might visits help?', 'ccs-wp-theme' ),
			'when'    => $in_reach + array( 'who' => array( 'other', 'me', 'two' ), 'week' => array( 'company', 'everyday', 'personal', 'out', 'nearby' ) ),
			'options' => array(
				'd12' => array( __( '1 or 2 days', 'ccs-wp-theme' ), '' ),
				'd34' => array( __( '3 or 4 days', 'ccs-wp-theme' ), '' ),
				'd56' => array( __( '5 or 6 days', 'ccs-wp-theme' ), '' ),
				'd7'  => array( __( 'Every day', 'ccs-wp-theme' ), '' ),
			),
		),
		'hours'  => array(
			'stage'   => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'  => __( 'How long might each visit be?', 'ccs-wp-theme' ),
			'when'    => $in_reach + array( 'who' => array( 'other', 'me', 'two' ), 'week' => array( 'company', 'everyday', 'personal', 'out', 'nearby' ) ),
			'options' => array(
				'h1'    => array( __( 'About an hour', 'ccs-wp-theme' ), '' ),
				'h3'    => array( __( 'A few hours', 'ccs-wp-theme' ), '' ),
				'h8'    => array( __( 'Most of the day', 'ccs-wp-theme' ), '' ),
			),
		),
		'nightsweek' => array(
			'stage'   => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'  => __( 'How many nights a week?', 'ccs-wp-theme' ),
			'when'    => $in_reach + array( 'week' => array( 'night' ) ),
			'options' => array(
				'n12' => array( __( '1 or 2 nights', 'ccs-wp-theme' ), '' ),
				'n34' => array( __( '3 or 4 nights', 'ccs-wp-theme' ), '' ),
				'n57' => array( __( 'Most nights', 'ccs-wp-theme' ), '' ),
			),
		),
		'brk'    => array(
			'stage'     => __( 'A normal week', 'ccs-wp-theme' ),
			'legend'    => __( 'What sort of break would help?', 'ccs-wp-theme' ),
			// array_merge, not +: + would keep $in_reach's own 'why' and drop 'carer'.
			'when'      => array_merge( $in_reach, array( 'who' => array( 'other', 'me', 'two' ), 'why' => array( 'carer' ) ) ),
			'options'   => array(
				'hours' => array( __( 'A few hours at a time', 'ccs-wp-theme' ), '' ),
				'days'  => array( __( 'A day or two a week', 'ccs-wp-theme' ), '' ),
				'week'  => array( __( 'A week or more', 'ccs-wp-theme' ), '' ),
			),
		),
		'extra'  => array(
			'stage'   => __( 'Health', 'ccs-wp-theme' ),
			'legend'  => __( 'Does any of this apply?', 'ccs-wp-theme' ),
			'hint'    => __( 'Choose as many as apply.', 'ccs-wp-theme' ),
			'multi'   => true,
			'when'    => $in_reach,
			'options' => array(
				'equip'    => array( __( 'Feeding tube or breathing support', 'ccs-wp-theme' ), 'complex-care' ),
				'nurse'    => array( __( 'Wounds, catheter, stoma or injections', 'ccs-wp-theme' ), 'nursing-care' ),
				'end'      => array( __( 'A life-limiting illness', 'ccs-wp-theme' ), 'palliative-care' ),
				'dementia' => array( __( 'Dementia or memory loss', 'ccs-wp-theme' ), 'dementia-care' ),
				'moving'   => array( __( 'Help to move, or a hoist', 'ccs-wp-theme' ), 'disability-care' ),
				'unsure'   => array( __( 'None of these', 'ccs-wp-theme' ), '' ),
			),
		),
	);
}

/**
 * The questions the condition search follows: the same ones as the
 * clinical list. Used by the template for the search's own data-when.
 *
 * @return array<string, string[]>
 */
function ccs_care_finder_search_when() {
	$questions = ccs_care_finder_questions();
	return $questions['extra']['when'];
}

/**
 * Postcode districts and place names in Kent and Medway, for the check
 * under "Where is the care needed?" (client, 7 Dec 2026, who supplied the
 * Kent lists). assets/data/kent-areas.json holds Kent's 66 postcode
 * districts and its built-up areas and parishes, as listed at
 * postcode-info.co.uk on 7 Dec 2026 (wards are left out: nobody says they
 * live in "Park" or "Town"). Medway is a separate council and was not in
 * those lists; its seven districts (ME1 to ME5, ME7, ME8) and main towns
 * were added by hand and should be checked.
 *
 * @return array{postcodes:string[], places:string[]}
 */
function ccs_care_finder_areas() {
	$file = get_template_directory() . '/assets/data/kent-areas.json';
	$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a file in the theme.
	return array(
		'postcodes' => isset( $data['postcodes'] ) && is_array( $data['postcodes'] ) ? $data['postcodes'] : array(),
		'places'    => isset( $data['places'] ) && is_array( $data['places'] ) ? $data['places'] : array(),
	);
}

/**
 * Whether these answers end the questions early, and how. One rule for the
 * result (the template) and the map in wp-admin (inc/admin/).
 *
 * @param array<string, string|string[]> $answers From ccs_care_finder_answers().
 * @return string 'pro', 'urgent', 'switch', 'end', 'out', or '' for the usual result.
 */
function ccs_care_finder_exit( array $answers ) {
	$who = isset( $answers['who'] ) ? $answers['who'] : '';
	if ( 'pro' === $who ) {
		return 'pro';
	}
	$why = isset( $answers['why'] ) ? $answers['why'] : '';
	if ( in_array( $why, array( 'urgent', 'switch', 'end' ), true ) ) {
		return $why;
	}
	$questions = ccs_care_finder_questions();
	if ( isset( $answers['where'] ) && 'out' === $answers['where'] && ccs_care_finder_applies( $questions['where'], $answers ) ) {
		return 'out';
	}
	return '';
}

/**
 * Whether a question follows from the answers given: its 'when' names
 * earlier questions and the answers that lead to it.
 *
 * @param array<string, mixed>           $question One of ccs_care_finder_questions().
 * @param array<string, string|string[]> $answers  From ccs_care_finder_answers().
 * @return bool
 */
function ccs_care_finder_applies( array $question, array $answers ) {
	if ( empty( $question['when'] ) ) {
		return true;
	}
	foreach ( $question['when'] as $name => $values ) {
		if ( ! isset( $answers[ $name ] ) || ! array_intersect( (array) $answers[ $name ], $values ) ) {
			return false;
		}
	}
	return true;
}

/**
 * The question as it should be worded for these answers.
 *
 * @param array<string, mixed>           $question One of ccs_care_finder_questions().
 * @param array<string, string|string[]> $answers  From ccs_care_finder_answers().
 * @return string
 */
function ccs_care_finder_legend( array $question, array $answers ) {
	$me = isset( $answers['who'] ) && 'me' === $answers['who'];
	return $me && ! empty( $question['legend_me'] ) ? $question['legend_me'] : $question['legend'];
}

/**
 * Short notes for the result: things worth knowing that are not a service
 * of ours. Suggestions and where to ask, never what someone is entitled to
 * (client, 22 Dec 2026). Each was read at nhs.uk on 7 Dec 2026 ("Care to support
 * recovery after leaving hospital", "Getting a care needs assessment",
 * "Carer's assessments"); re-check them if the wording is changed.
 *
 * @param array<string, string|string[]> $answers From ccs_care_finder_answers().
 * @return string[]
 */
function ccs_care_finder_notes( array $answers ) {
	$notes = array();
	$why   = isset( $answers['why'] ) ? $answers['why'] : '';
	$me    = isset( $answers['who'] ) && 'me' === $answers['who'];
	if ( isset( $answers['week'] ) && in_array( 'livein', (array) $answers['week'], true ) ) {
		$notes[] = __( 'Our 24/7 care comes from a small team of carers working in shifts, so someone is there day and night. We don’t offer live-in care, where one carer moves into the home.', 'ccs-wp-theme' );
	}
	if ( isset( $answers['who'] ) && 'two' === $answers['who'] ) {
		$notes[] = __( 'Tell us you’re arranging care for two people. We’ll plan it for both together.', 'ccs-wp-theme' );
	}
	if ( 'hospital' === $why ) {
		$notes[] = __( 'You may be able to get some free care after a hospital stay. Ask the ward or your GP surgery what’s available. We may be able to help with care after that.', 'ccs-wp-theme' );
	}
	if ( isset( $answers['nights'] ) && 'unsure' !== $answers['nights'] ) {
		// What to raise, not what is needed: deciding between a sleeping and
		// a waking night is an assessment, and this page is not one.
		$notes[] = __( 'Overnight care can mean a carer who sleeps in the home and gets up when needed, or one who stays awake all night. Tell us what the nights are like and we’ll talk through which fits.', 'ccs-wp-theme' );
	}
	$notes[] = $me
		? __( 'It may also be worth asking your council about a care needs assessment.', 'ccs-wp-theme' )
		: __( 'It may also be worth asking the council about a care needs assessment, and a carer’s assessment if you help look after them.', 'ccs-wp-theme' );
	return $notes;
}

/**
 * Conditions for the type-to-search question (Nov 2026, user: "a more
 * inclusive way of giving people the option"). Six radio buttons left out
 * most people; a dropdown of twenty is hard on a phone. So the question is
 * a text box with suggestions (a native datalist, no script), and whatever
 * is typed is matched here. Only conditions the site's service pages
 * already say we support are listed, each pointing to that service.
 * Anything else typed is not turned away: the result invites a free
 * consultation instead (see the template).
 *
 * label => [service slug, words that match it]. A word ending in a space or
 * under four letters must match as a whole word ("ms", "mnd", "peg ").
 *
 * @return array<string, array{0:string, 1:string[]}>
 */
function ccs_care_finder_conditions() {
	return array(
		__( 'Dementia', 'ccs-wp-theme' )                     => array( 'dementia-care', array( 'dementia', 'memory loss', 'memory problem' ) ),
		__( 'Alzheimer’s disease', 'ccs-wp-theme' )          => array( 'dementia-care', array( 'alzheimer', 'alzhiemer' ) ),
		__( 'Vascular dementia', 'ccs-wp-theme' )            => array( 'dementia-care', array( 'vascular dementia' ) ),
		__( 'Lewy body dementia', 'ccs-wp-theme' )           => array( 'dementia-care', array( 'lewy' ) ),
		__( 'Frontotemporal dementia', 'ccs-wp-theme' )      => array( 'dementia-care', array( 'frontotemporal', 'ftd' ) ),
		__( 'Parkinson’s disease', 'ccs-wp-theme' )          => array( 'parkinsons-care', array( 'parkinson' ) ),
		__( 'Stroke', 'ccs-wp-theme' )                       => array( 'stroke-care', array( 'stroke' ) ),
		__( 'Acquired brain injury', 'ccs-wp-theme' )        => array( 'brain-injury-care', array( 'brain injur', 'head injur', 'abi' ) ),
		__( 'Spinal cord injury', 'ccs-wp-theme' )           => array( 'spinal-injury-care', array( 'spinal cord', 'spinal injur', 'paraplegi', 'tetraplegi', 'quadriplegi' ) ),
		__( 'Cancer', 'ccs-wp-theme' )                       => array( 'cancer-care', array( 'cancer', 'tumour', 'tumor', 'chemo', 'leukaemia', 'lymphoma' ) ),
		__( 'Cerebral palsy', 'ccs-wp-theme' )               => array( 'cerebral-palsy-care', array( 'cerebral palsy' ) ),
		__( 'Learning disability', 'ccs-wp-theme' )          => array( 'disability-care', array( 'learning disab', 'learning difficult', 'down syndrome', 'down\'s', 'downs syndrome' ) ),
		__( 'Physical disability', 'ccs-wp-theme' )          => array( 'disability-care', array( 'physical disab', 'wheelchair' ) ),
		__( 'Autism', 'ccs-wp-theme' )                       => array( 'disability-care', array( 'autis', 'asd' ) ),
		__( 'Multiple sclerosis (MS)', 'ccs-wp-theme' )      => array( 'complex-care', array( 'multiple sclerosis', 'ms' ) ),
		__( 'Motor neurone disease (MND)', 'ccs-wp-theme' )  => array( 'complex-care', array( 'motor neuron', 'mnd', 'als' ) ),
		__( 'Epilepsy', 'ccs-wp-theme' )                     => array( 'complex-care', array( 'epilep', 'seizure' ) ),
		__( 'PEG or tube feeding', 'ccs-wp-theme' )          => array( 'complex-care', array( 'peg', 'tube fe', 'feeding tube' ) ),
		__( 'Tracheostomy', 'ccs-wp-theme' )                 => array( 'complex-care', array( 'trache', 'trachy' ) ),
		__( 'Ventilation support', 'ccs-wp-theme' )          => array( 'complex-care', array( 'ventilat' ) ),
		__( 'Catheter, stoma or wound care', 'ccs-wp-theme' ) => array( 'nursing-care', array( 'catheter', 'stoma ', 'wound' ) ),
	);
}

/**
 * Services for one condition, picked from the list or typed.
 *
 * Tightened on 7 Dec 2026, when the picker began offering some 700 condition
 * names instead of 21: a word now has to start a word in the text, so
 * "heatstroke" is not a stroke and "stomach ache" is not a stoma, and the
 * unfinished-word rule ("park", "demen") only applies to a single typed
 * word, so "brain tumour" is not a brain injury.
 *
 * @param string $text One condition.
 * @return array{services:string[], matched:bool}
 */
function ccs_care_finder_match_conditions( $text ) {
	$norm = static function ( $s ) {
		return preg_replace( '/[^a-z0-9\' ]+/', ' ', str_replace( '’', "'", strtolower( (string) $s ) ) );
	};
	$hay  = ' ' . $norm( $text ) . ' ';
	$bits = preg_split( '/\s+/', trim( $hay ) );
	// Names that contain one of our words and mean something else.
	$hay  = str_replace( array( 'wolff parkinson white' ), ' ', $hay );
	$typed = 1 === count( $bits ) && strlen( $bits[0] ) >= 4 ? $bits[0] : '';
	$out  = array();
	foreach ( ccs_care_finder_conditions() as $label => $row ) {
		$words = array_merge( array( strtolower( $label ) ), $row[1] );
		foreach ( $words as $raw ) {
			$word  = trim( $norm( $raw ) );
			// Whole word: anything under four letters, or written with a trailing space.
			$whole = strlen( $word ) < 4 || ' ' === substr( $raw, -1 );
			$hit   = preg_match( '/\b' . preg_quote( $word, '/' ) . ( $whole ? '\b' : '' ) . '/', $hay );
			if ( ! $hit && ! $whole && '' !== $typed ) {
				$hit = preg_match( '/\b' . preg_quote( $typed, '/' ) . '/', $word );
			}
			if ( $hit ) {
				$out[ $row[0] ] = true;
				break;
			}
		}
	}
	return array(
		'services' => array_keys( $out ),
		'matched'  => (bool) $out,
	);
}

/**
 * The conditions in the request: the ones added in the picker (conds[])
 * and anything left typed in the box (cond). Trimmed, capped, no repeats.
 *
 * @return string[]
 */
function ccs_care_finder_condition_items() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- read-only form, nothing is stored.
	$raw = isset( $_POST['conds'] ) ? (array) wp_unslash( $_POST['conds'] ) : array();
	if ( isset( $_POST['cond'] ) && is_string( $_POST['cond'] ) ) {
		$raw[] = wp_unslash( $_POST['cond'] );
	}
	// phpcs:enable
	$items = array();
	foreach ( $raw as $one ) {
		if ( ! is_string( $one ) ) {
			continue;
		}
		$one = sanitize_text_field( $one );
		$one = function_exists( 'mb_substr' ) ? mb_substr( $one, 0, 100 ) : substr( $one, 0, 100 );
		// A stray letter left in the box is not a condition.
		if ( strlen( $one ) >= 2 ) {
			$items[ strtolower( $one ) ] = $one;
		}
	}
	return array_slice( array_values( $items ), 0, 8 );
}

/**
 * Services for every condition given, and whether any of them has no page.
 *
 * @param string[] $items From ccs_care_finder_condition_items().
 * @return array{services:string[], unknown:bool}
 */
function ccs_care_finder_match_items( array $items ) {
	$services = array();
	$unknown  = false;
	foreach ( $items as $item ) {
		$match = ccs_care_finder_match_conditions( $item );
		if ( $match['matched'] ) {
			$services = array_merge( $services, $match['services'] );
		} else {
			$unknown = true;
		}
	}
	return array(
		'services' => array_values( array_unique( $services ) ),
		'unknown'  => $unknown,
	);
}

/**
 * Every name the picker can suggest: the conditions we have a page for,
 * and a wider list so nobody's condition is missing (client, 7 Dec 2026:
 * "there aren't any suggestions?").
 *
 * assets/data/conditions.json is the NHS website's Conditions A to Z as
 * at 7 Dec 2026, with its "see…" cross-references removed. It is reused
 * under the Open Government Licence v3.0. Because it is adapted, the page
 * carries the licence's standard attribution and does not name the NHS
 * (NHS website terms, section 3). To refresh it, copy the names again.
 *
 * @return string[]
 */
function ccs_care_finder_condition_names() {
	$names = array_keys( ccs_care_finder_conditions() );
	$file  = get_template_directory() . '/assets/data/conditions.json';
	if ( is_readable( $file ) ) {
		$more = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a file in the theme.
		if ( is_array( $more ) ) {
			$names = array_merge( $names, array_filter( $more, 'is_string' ) );
		}
	}
	$seen = array();
	foreach ( $names as $name ) {
		$seen[ strtolower( $name ) ] = $name;
	}
	$names = array_values( $seen );
	usort( $names, 'strcasecmp' );
	return $names;
}

/**
 * A rough weekly cost for the answers, from the published rates (client,
 * 10 Dec 2026, her Finding what fits campaign: the result gives the care,
 * an estimate and the working). Read from the fee schedule in the
 * Customizer, so it follows the rates. Never a quote: the template and the
 * email always say so.
 *
 * The rules, from the campaign's spec: a band from the fewest days at the
 * weekday rate to the most days at the weekend rate, low rounded down to
 * £10 and high up to £5. No figure at all where health needs were ticked
 * (a feeding tube, nursing tasks, end of life) or for a child: that care is
 * worked out together, and the NHS may pay for it.
 *
 * @param array<string, string|string[]> $answers From ccs_care_finder_answers().
 * @return array{health:bool, lines:array<int, array{0:string,1:string}>, working:string[], total?:string}|null
 *         Null when there is nothing to estimate.
 */
function ccs_care_finder_estimate( array $answers ) {
	$q     = ccs_care_finder_questions();
	$has   = static function ( $name, $value ) use ( $answers, $q ) {
		return isset( $answers[ $name ], $q[ $name ] ) && in_array( $value, (array) $answers[ $name ], true ) && ccs_care_finder_applies( $q[ $name ], $answers );
	};
	$extra = isset( $answers['extra'] ) ? (array) $answers['extra'] : array();
	if ( ( isset( $answers['who'] ) && 'child' === $answers['who'] ) || array_intersect( $extra, array( 'equip', 'nurse', 'end' ) ) ) {
		return array( 'health' => true, 'lines' => array(), 'working' => array() );
	}

	// The rates: the first group's daytime hourly rate, and the two nights.
	$money = static function ( $text ) {
		return (float) preg_replace( '/[^\d.]/', '', (string) $text );
	};
	$day   = null;
	$sleep = 0.0;
	$wake  = 0.0;
	foreach ( function_exists( 'ccs_fee_schedule' ) ? ccs_fee_schedule() : array() as $group => $rows ) {
		foreach ( $rows as $row ) {
			if ( preg_match( '/complex/i', $group . ' ' . $row['label'] ) ) {
				continue;
			}
			if ( ! $row['night'] && null === $day ) {
				$day = array( $money( $row['weekday'] ), $money( '' !== $row['weekend'] ? $row['weekend'] : $row['weekday'] ) );
			} elseif ( $row['night'] && preg_match( '/sleep/i', $row['label'] ) ) {
				$sleep = $money( $row['weekday'] );
			} elseif ( $row['night'] && preg_match( '/wak/i', $row['label'] ) ) {
				$wake = $money( $row['weekday'] );
			}
		}
	}
	if ( ! $day || ! $day[0] ) {
		return null;
	}

	$gbp  = static function ( $x, $dp = 0 ) {
		return '£' . number_format( $x, $dp );
	};
	$band = static function ( $lo, $hi ) use ( $gbp ) {
		$lo = floor( $lo / 10 ) * 10;
		$hi = ceil( $hi / 5 ) * 5;
		return $lo === $hi ? $gbp( $lo ) : sprintf( /* translators: 1: low, 2: high. */ __( '%1$s to %2$s', 'ccs-wp-theme' ), $gbp( $lo ), $gbp( $hi ) );
	};
	$hourly = sprintf(
		/* translators: 1: weekday hourly rate, 2: weekend hourly rate. */
		__( '%1$s an hour on weekdays and %2$s at weekends', 'ccs-wp-theme' ),
		$gbp( $day[0], 2 ),
		$gbp( $day[1], 2 )
	);
	$lines   = array();
	$working = array();
	$per     = __( 'a week', 'ccs-wp-theme' );
	// The figures behind each line, for one overall range in the result's
	// heading (answer first, client's pick of three sketches, 10 Dec 2026).
	// Lines in one group are alternatives (sleeping or waking nights);
	// groups add up (days plus nights).
	$nums = array();
	$add  = static function ( $group, $lo, $hi ) use ( &$nums ) {
		$nums[] = array( $group, floor( $lo / 10 ) * 10, ceil( $hi / 5 ) * 5 );
	};

	// Day and night, in shifts: someone there all the time.
	$round_clock = static function () use ( $day, $sleep, $wake, $gbp, $answers, &$nums ) {
		$days  = 15 * ( 5 * $day[0] + 2 * $day[1] );
		$night = isset( $answers['nights'] ) ? $answers['nights'] : 'unsure';
		$out   = array();
		if ( 'wake' !== $night && $sleep ) {
			$x      = round( ( $days + 7 * $sleep ) / 10 ) * 10;
			$nums[] = array( 'all', $x, $x );
			$out[]  = array( __( 'With a carer sleeping over at night', 'ccs-wp-theme' ), sprintf( /* translators: %s: amount. */ __( 'around %s', 'ccs-wp-theme' ), $gbp( $x ) ) );
		}
		if ( 'sleep' !== $night && $wake ) {
			$x      = round( ( $days + 7 * $wake ) / 10 ) * 10;
			$nums[] = array( 'all', $x, $x );
			$out[]  = array( __( 'With a carer awake all night', 'ccs-wp-theme' ), sprintf( /* translators: %s: amount. */ __( 'around %s', 'ccs-wp-theme' ), $gbp( $x ) ) );
		}
		return $out;
	};
	$nights_text = static function () use ( $sleep, $wake, $gbp, $answers ) {
		// Only the kind of night they chose; both when they weren't sure.
		$night = isset( $answers['nights'] ) ? $answers['nights'] : 'unsure';
		if ( 'sleep' === $night ) {
			/* translators: %s: sleep-in night rate. */
			return sprintf( __( 'Nights at %s with a carer sleeping over', 'ccs-wp-theme' ), $gbp( $sleep, 2 ) );
		}
		if ( 'wake' === $night ) {
			/* translators: %s: waking night rate. */
			return sprintf( __( 'Nights at %s with a carer awake all night', 'ccs-wp-theme' ), $gbp( $wake, 2 ) );
		}
		return sprintf(
			/* translators: 1: sleep-in night rate, 2: waking night rate. */
			__( 'Nights at %1$s with a carer sleeping over, or %2$s with a carer awake all night', 'ccs-wp-theme' ),
			$gbp( $sleep, 2 ),
			$gbp( $wake, 2 )
		);
	};

	if ( $has( 'why', 'carer' ) && isset( $answers['brk'] ) ) {
		if ( 'hours' === $answers['brk'] ) {
			$lines[]   = array( __( 'A break of a few hours', 'ccs-wp-theme' ), sprintf( /* translators: 1: weekday rate, 2: weekend rate. */ __( '%1$s to %2$s an hour', 'ccs-wp-theme' ), $gbp( $day[0], 2 ), $gbp( $day[1], 2 ) ) );
			$working[] = sprintf( /* translators: %s: hourly rates. */ __( 'Cover by the hour, at %s, with a visit of at least an hour.', 'ccs-wp-theme' ), $hourly );
		} elseif ( 'days' === $answers['brk'] ) {
			$lines[]   = array( __( 'A day or two of cover each week', 'ccs-wp-theme' ), $band( 8 * $day[0], 2 * 8 * $day[1] ) . ' ' . $per );
			$add( 'day', 8 * $day[0], 2 * 8 * $day[1] );
			$working[] = sprintf( /* translators: %s: hourly rates. */ __( 'One or two days a week, about eight hours each, at %s.', 'ccs-wp-theme' ), $hourly );
		} else {
			$lines     = $round_clock();
			$working[] = sprintf( /* translators: %s: hourly rates. */ __( 'Someone there from 7am to 10pm every day, at %s.', 'ccs-wp-theme' ), $hourly );
			$working[] = $nights_text() . '.';
		}
	} elseif ( $has( 'week', 'livein' ) ) {
		// We do not offer live-in care: day and night in shifts is what we do instead.
		$lines     = $round_clock();
		$working[] = sprintf( /* translators: %s: hourly rates. */ __( 'Carers in shifts from 7am to 10pm every day, at %s.', 'ccs-wp-theme' ), $hourly );
		$working[] = $nights_text() . ', every night.';
	} else {
		$days_map  = array( 'd12' => array( 1, 2 ), 'd34' => array( 3, 4 ), 'd56' => array( 5, 6 ), 'd7' => array( 7, 7 ) );
		$hours_map = array( 'h1' => 1, 'h3' => 3, 'h8' => 8 );
		if ( isset( $answers['visits'], $answers['hours'], $days_map[ $answers['visits'] ], $hours_map[ $answers['hours'] ] ) && ccs_care_finder_applies( $q['visits'], $answers ) ) {
			$d         = $days_map[ $answers['visits'] ];
			$h         = $hours_map[ $answers['hours'] ];
			$lines[]   = array( __( 'Daytime visits', 'ccs-wp-theme' ), $band( $d[0] * $h * $day[0], $d[1] * $h * $day[1] ) . ' ' . $per );
			$add( 'day', $d[0] * $h * $day[0], $d[1] * $h * $day[1] );
			$working[] = sprintf(
				/* translators: 1: days a week, 2: hours a visit, 3: hourly rates. */
				__( '%1$s a week, %2$s a visit, at %3$s.', 'ccs-wp-theme' ),
				$d[0] === $d[1] ? sprintf( /* translators: %d: days. */ _n( '%d day', '%d days', $d[0], 'ccs-wp-theme' ), $d[0] ) : sprintf( /* translators: 1: fewest, 2: most. */ __( '%1$d or %2$d days', 'ccs-wp-theme' ), $d[0], $d[1] ),
				sprintf( /* translators: %d: hours. */ _n( 'about %d hour', 'about %d hours', $h, 'ccs-wp-theme' ), $h ),
				$hourly
			);
		}
		$nights_map = array( 'n12' => array( 1, 2 ), 'n34' => array( 3, 4 ), 'n57' => array( 5, 7 ) );
		if ( isset( $answers['nightsweek'], $nights_map[ $answers['nightsweek'] ] ) && ccs_care_finder_applies( $q['nightsweek'], $answers ) ) {
			$n     = $nights_map[ $answers['nightsweek'] ];
			$night = isset( $answers['nights'] ) ? $answers['nights'] : 'unsure';
			if ( 'wake' !== $night && $sleep ) {
				$lines[] = array( __( 'Nights, with a carer sleeping over', 'ccs-wp-theme' ), $band( $n[0] * $sleep, $n[1] * $sleep ) . ' ' . $per );
				$add( 'night', $n[0] * $sleep, $n[1] * $sleep );
			}
			if ( 'sleep' !== $night && $wake ) {
				$lines[] = array( __( 'Nights, with a carer awake all night', 'ccs-wp-theme' ), $band( $n[0] * $wake, $n[1] * $wake ) . ' ' . $per );
				$add( 'night', $n[0] * $wake, $n[1] * $wake );
			}
			$working[] = sprintf(
				/* translators: 1: fewest nights, 2: most nights. */
				__( '%1$d to %2$d nights a week.', 'ccs-wp-theme' ),
				$n[0],
				$n[1]
			) . ' ' . $nights_text() . '.';
		}
	}
	if ( ! $lines ) {
		return null;
	}
	// One range for the heading: alternatives widen it, groups add up.
	$total = '';
	if ( $nums ) {
		$groups = array();
		foreach ( $nums as $one ) {
			$g              = $one[0];
			$groups[ $g ][0] = isset( $groups[ $g ] ) ? min( $groups[ $g ][0], $one[1] ) : $one[1];
			$groups[ $g ][1] = isset( $groups[ $g ][1] ) ? max( $groups[ $g ][1], $one[2] ) : $one[2];
		}
		$lo    = array_sum( array_column( $groups, 0 ) );
		$hi    = array_sum( array_column( $groups, 1 ) );
		$total = $lo === $hi ? $gbp( $lo ) : sprintf( /* translators: 1: low, 2: high. */ __( '%1$s to %2$s', 'ccs-wp-theme' ), $gbp( $lo ), $gbp( $hi ) );
	}
	return array( 'health' => false, 'lines' => $lines, 'working' => $working, 'total' => $total );
}

/**
 * The answers in the request, keeping only known values.
 *
 * @return array<string, string|string[]> name => value, or values for a tick-all question.
 */
function ccs_care_finder_answers() {
	$answers = array();
	foreach ( ccs_care_finder_questions() as $name => $q ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- read-only form, nothing is stored.
		$raw = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
		if ( ! empty( $q['multi'] ) ) {
			$values = array_values( array_intersect( array_keys( $q['options'] ), array_map( 'sanitize_key', (array) $raw ) ) );
			if ( $values ) {
				$answers[ $name ] = $values;
			}
			continue;
		}
		$value = is_string( $raw ) ? sanitize_key( $raw ) : '';
		if ( isset( $q['options'][ $value ] ) ) {
			$answers[ $name ] = $value;
		}
	}
	return $answers;
}

/**
 * The services the answers point to, most specific first. No repeats.
 *
 * @param array<string, string|string[]> $answers    From ccs_care_finder_answers().
 * @param string[]                       $cond_slugs From ccs_care_finder_match_items().
 * @return WP_Post[]
 */
function ccs_care_finder_services( array $answers, array $cond_slugs = array() ) {
	$questions = ccs_care_finder_questions();
	$slugs     = array();
	// Clinical needs and conditions first, then safety, then the rest.
	foreach ( array( 'extra', '', 'week', 'child', 'nights', 'why' ) as $name ) {
		if ( '' === $name ) {
			$slugs = array_merge( $slugs, $cond_slugs );
			continue;
		}
		// An answer on a branch the other answers do not lead to is ignored.
		if ( ! isset( $answers[ $name ], $questions[ $name ] ) || ! ccs_care_finder_applies( $questions[ $name ], $answers ) ) {
			continue;
		}
		foreach ( (array) $answers[ $name ] as $value ) {
			$slugs = array_merge( $slugs, (array) $questions[ $name ]['options'][ $value ][1] );
		}
	}
	// Palliative care leads whatever else was ticked: it is why the family is here.
	if ( in_array( 'palliative-care', $slugs, true ) ) {
		array_unshift( $slugs, 'palliative-care' );
	}
	$out = array();
	foreach ( $slugs as $slug ) {
		if ( '' === $slug || isset( $out[ $slug ] ) ) {
			continue;
		}
		$post = get_page_by_path( $slug, OBJECT, 'service' );
		if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
			$out[ $slug ] = $post;
		}
	}
	return array_values( $out );
}

/**
 * One short plain-English line under a service's own name in the results.
 *
 * @param WP_Post $service A service.
 * @return string Empty for a service added later without a line here.
 */
function ccs_care_finder_plain( WP_Post $service ) {
	$plain = array(
		'domiciliary-care'   => __( 'Everyday help at home', 'ccs-wp-theme' ),
		'personal-care'      => __( 'Help with washing and dressing', 'ccs-wp-theme' ),
		'companionship-care' => __( 'Company and getting out', 'ccs-wp-theme' ),
		'dementia-care'      => __( 'Support with dementia or memory loss', 'ccs-wp-theme' ),
		'continuous-care'    => __( '24/7 care, day and night', 'ccs-wp-theme' ),
		'respite-care'       => __( 'A break for family carers', 'ccs-wp-theme' ),
		'complex-care'       => __( 'Care for complex health needs', 'ccs-wp-theme' ),
		'nursing-care'       => __( 'Care overseen by nurses', 'ccs-wp-theme' ),
		'palliative-care'    => __( 'Care with a life-limiting illness', 'ccs-wp-theme' ),
	);
	return isset( $plain[ $service->post_name ] ) ? $plain[ $service->post_name ] : '';
}

/**
 * Why each service is in the results: the person's own answers that led to
 * it, by the same rules as ccs_care_finder_services(). At most two each.
 *
 * A condition is only repeated back when it is a name from our own list. This
 * also goes in an email, and words typed by a stranger must not.
 *
 * @param array<string, string|string[]> $answers From ccs_care_finder_answers().
 * @param string[]                       $items   From ccs_care_finder_condition_items().
 * @return array<string, string> service slug => one sentence.
 */
function ccs_care_finder_reasons( array $answers, array $items = array() ) {
	$questions = ccs_care_finder_questions();
	$chosen    = array();
	foreach ( array( 'extra', 'week', 'child', 'nights', 'why' ) as $name ) {
		if ( ! isset( $answers[ $name ], $questions[ $name ] ) || ! ccs_care_finder_applies( $questions[ $name ], $answers ) ) {
			continue;
		}
		foreach ( (array) $answers[ $name ] as $value ) {
			$option = $questions[ $name ]['options'][ $value ];
			foreach ( array_filter( (array) $option[1] ) as $slug ) {
				$chosen[ $slug ][] = $option[0];
			}
		}
	}
	$names = array();
	if ( $items ) {
		foreach ( ccs_care_finder_condition_names() as $known ) {
			$names[ strtolower( $known ) ] = $known;
		}
	}
	$typed = array();
	foreach ( $items as $item ) {
		$match = ccs_care_finder_match_conditions( $item );
		foreach ( $match['services'] as $slug ) {
			if ( isset( $names[ strtolower( $item ) ] ) ) {
				$chosen[ $slug ][] = $names[ strtolower( $item ) ];
			} else {
				$typed[ $slug ] = __( 'Because of the condition you told us about.', 'ccs-wp-theme' );
			}
		}
	}
	$out = array();
	foreach ( $chosen as $slug => $labels ) {
		$labels = array_unique( $labels );
		// "Dementia" adds nothing after "Dementia or memory loss".
		$labels = array_filter(
			$labels,
			static function ( $label ) use ( $labels ) {
				foreach ( $labels as $other ) {
					if ( $other !== $label && false !== stripos( $other, $label ) ) {
						return false;
					}
				}
				return true;
			}
		);
		$labels = array_slice( array_values( $labels ), 0, 2 );
		$out[ $slug ] = 2 === count( $labels )
			/* translators: 1 and 2: answers the person chose. */
			? sprintf( __( 'Because you chose “%1$s” and “%2$s”.', 'ccs-wp-theme' ), $labels[0], $labels[1] )
			/* translators: %s: an answer the person chose. */
			: sprintf( __( 'Because you chose “%s”.', 'ccs-wp-theme' ), $labels[0] );
	}
	return $out + $typed;
}

/**
 * Create the page once, under Resources. Never re-created if deleted.
 */
function ccs_ensure_care_finder_page() {
	if ( get_option( 'ccs_care_finder_page_v1' ) ) {
		return;
	}
	$parent = get_page_by_path( 'resources' );
	if ( ! $parent instanceof WP_Post ) {
		return; // Pages still being built on a new install; try again later.
	}
	if ( ! add_option( 'ccs_care_finder_page_v1', '1', '', 'yes' ) ) {
		return;
	}
	if ( get_page_by_path( 'resources/' . CCS_CARE_FINDER_SLUG ) ) {
		return;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_parent'  => $parent->ID,
			'post_title'   => __( 'Finding what fits', 'ccs-wp-theme' ),
			'post_name'    => CCS_CARE_FINDER_SLUG,
			'post_excerpt' => __( 'Answer a few short questions and see which kinds of care fit, then talk it through with us for free.', 'ccs-wp-theme' ),
			'post_content' => '',
			'meta_input'   => array(
				'ccs_page_intro' => __( 'A few short questions. You don’t need to know any care terms.', 'ccs-wp-theme' ),
			),
		),
		true
	);
	if ( ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wp_page_template', 'page-templates/template-care-finder.php' );
	}
}
add_action( 'init', 'ccs_ensure_care_finder_page', 41 );

/**
 * The finder no longer asks exactly four questions (7 Dec 2026), so the
 * page's stored intro and summary say "a few", once, and only where they
 * still hold the wording the theme gave them: the client's own edits stay.
 */
function ccs_care_finder_reword_intro() {
	if ( get_option( 'ccs_care_finder_intro_v2' ) ) {
		return;
	}
	$page = get_page_by_path( 'resources/' . CCS_CARE_FINDER_SLUG );
	if ( ! $page instanceof WP_Post ) {
		return;
	}
	update_option( 'ccs_care_finder_intro_v2', '1', true );
	if ( 'Four short questions. You don’t need to know any care terms.' === get_post_meta( $page->ID, 'ccs_page_intro', true ) ) {
		update_post_meta( $page->ID, 'ccs_page_intro', 'A few short questions. You don’t need to know any care terms.' );
	}
	if ( 'Answer four short questions and see which kinds of care fit, then talk it through with us for free.' === $page->post_excerpt ) {
		wp_update_post(
			array(
				'ID'           => $page->ID,
				'post_excerpt' => 'Answer a few short questions and see which kinds of care fit, then talk it through with us for free.',
			)
		);
	}
}
add_action( 'init', 'ccs_care_finder_reword_intro', 42 );

/**
 * Address of the page, or '' when it does not exist.
 *
 * @return string
 */
function ccs_care_finder_url() {
	$page = get_page_by_path( 'resources/' . CCS_CARE_FINDER_SLUG );
	return $page instanceof WP_Post && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}
