<?php
/**
 * Appearance → Care finder map: the care finder's questions as one page
 * you can read from top to bottom (client, 7 Dec 2026: "so we can visually
 * understand the map").
 *
 * One straight line down the page (23 Dec 2026, client: "overhaul and
 * rework", "it's so ugly"). Each question appears once, in the order it is
 * asked, with its answers folded inside it; answers that stop the questions
 * early sit in one column on the right. The line splits once, where the
 * questions depend on who the care is for.
 *
 * Earlier layouts drew the route as a tree, then as lanes of cards, then as
 * a route with every question listed again under it. All said the same thing
 * more than once.
 *
 * Nothing is typed in by hand: it is all read from
 * ccs_care_finder_questions() and ccs_care_finder_exit(), so it shows the
 * finder as it really behaves. Read-only.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CCS_Care_Finder_Map {

	const PAGE_SLUG = 'ccs-care-finder-map';

	/**
	 * Service titles by slug, looked up once.
	 *
	 * @var array<string, string>
	 */
	private $titles = array();

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ), 21 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	public function register_menu() {
		add_theme_page(
			__( 'Care finder map', 'ccs-wp-theme' ),
			__( 'Care finder map', 'ccs-wp-theme' ),
			'edit_pages',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * @param string $hook_suffix Current admin page.
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( 'appearance_page_' . self::PAGE_SLUG !== $hook_suffix ) {
			return;
		}
		$file = get_template_directory() . '/assets/css/admin-care-finder-map.css';
		wp_enqueue_style(
			'ccs-care-finder-map',
			get_template_directory_uri() . '/assets/css/admin-care-finder-map.css',
			array(),
			file_exists( $file ) ? (string) filemtime( $file ) : '1'
		);
		$script = get_template_directory() . '/assets/js/admin-care-finder-map.js';
		wp_enqueue_script(
			'ccs-care-finder-map',
			get_template_directory_uri() . '/assets/js/admin-care-finder-map.js',
			array(),
			file_exists( $script ) ? (string) filemtime( $script ) : '1',
			true
		);
	}

	/**
	 * What an early ending shows besides where it leads, where that isn't
	 * plain from its title.
	 *
	 * @return array<string, string>
	 */
	private function endings() {
		return array(
			'end' => __( 'Then our Palliative Care page', 'ccs-wp-theme' ),
			'out' => __( 'Links to Areas, the CQC and the council finder', 'ccs-wp-theme' ),
		);
	}

	/**
	 * Things an answer does besides naming a service: question => value => note.
	 *
	 * @return array<string, array<string, string>>
	 */
	private function effects() {
		return array(
			'who'    => array(
				'me'  => __( 'Rewords the questions to “you”', 'ccs-wp-theme' ),
				'two' => __( 'Adds a note about two people', 'ccs-wp-theme' ),
			),
			'why'    => array(
				'hospital' => __( 'Adds the free recovery care note', 'ccs-wp-theme' ),
				'planning' => __( 'Carries on, without asking how soon', 'ccs-wp-theme' ),
				'urgent'   => __( 'Shows 999 and 111 at once', 'ccs-wp-theme' ),
			),
			'soon'   => array(
				'days' => __( 'Says we can’t start within days, and who can help', 'ccs-wp-theme' ),
			),
			'week'   => array(
				'livein' => __( 'Says we don’t offer live-in care', 'ccs-wp-theme' ),
			),
			'nights' => array(
				'sleep' => __( 'Adds the overnight note', 'ccs-wp-theme' ),
				'wake'  => __( 'Adds the overnight note', 'ccs-wp-theme' ),
			),
			'extra'  => array(
				'equip' => __( 'No cost shown', 'ccs-wp-theme' ),
				'nurse' => __( 'No cost shown', 'ccs-wp-theme' ),
				'end'   => __( 'Phone number first, no cost shown', 'ccs-wp-theme' ),
			),
		);
	}

	/**
	 * A service's title, or its slug if the page is missing.
	 *
	 * @param string $slug Service slug.
	 * @return string
	 */
	private function service_title( $slug ) {
		if ( ! isset( $this->titles[ $slug ] ) ) {
			$post                  = get_page_by_path( $slug, OBJECT, 'service' );
			$this->titles[ $slug ] = $post instanceof WP_Post ? get_the_title( $post ) : $slug;
		}
		return $this->titles[ $slug ];
	}

	/**
	 * Answers that make a question appear, so one of its own answers can be
	 * tried: the first allowed answer to each question it depends on.
	 *
	 * @param string $name Question name.
	 * @return array<string, string|string[]>
	 */
	private function lead_in( $name ) {
		$questions = ccs_care_finder_questions();
		$answers   = array();
		$when      = isset( $questions[ $name ]['when'] ) ? $questions[ $name ]['when'] : array();
		foreach ( $when as $other => $values ) {
			$answers += $this->lead_in( $other );
			$answers[ $other ] = empty( $questions[ $other ]['multi'] ) ? $values[0] : array( $values[0] );
		}
		return $answers;
	}

	/**
	 * What a whole question is for, when its answers name no service.
	 *
	 * @return array<string, string>
	 */
	private function purposes() {
		$cost = __( 'Used for the rough weekly cost.', 'ccs-wp-theme' );
		return array(
			'nights'     => $cost,
			'visits'     => $cost,
			'hours'      => $cost,
			'nightsweek' => $cost,
			'brk'        => $cost,
		);
	}

	/**
	 * In words, when a question is asked, said whichever way is shorter: the
	 * answers it follows, or the answers that skip it. Leaves out the rules
	 * the map already shows: answers that stop the questions, and who the
	 * care is for, which is the fork.
	 *
	 * @param string $name Question name.
	 * @return string '' when it is always asked on its part of the route.
	 */
	private function when_note( $name ) {
		$questions = ccs_care_finder_questions();
		$when      = isset( $questions[ $name ]['when'] ) ? $questions[ $name ]['when'] : array();
		$shared    = isset( $questions['extra']['when'] ) ? $questions['extra']['when'] : array();
		$notes     = array();
		foreach ( $when as $other => $values ) {
			if ( 'who' === $other ) {
				continue;
			}
			$options = $questions[ $other ]['options'];
			$base    = isset( $shared[ $other ] ) ? $shared[ $other ] : array_map( 'strval', array_keys( $options ) );
			$skips   = array_values( array_diff( $base, $values ) );
			if ( ! $skips ) {
				continue;
			}
			$asked = count( $values ) <= count( $skips );
			if ( $asked ) {
				/* translators: %s: the answers that lead to this question. */
				$text = __( 'Asked after %s.', 'ccs-wp-theme' );
			} elseif ( ! empty( $questions[ $other ]['multi'] ) ) {
				/* translators: %s: the answers that skip this question when nothing else is ticked. */
				$text = __( 'Not asked if they only tick %s.', 'ccs-wp-theme' );
			} else {
				/* translators: %s: the answers that skip this question. */
				$text = __( 'Not asked after %s.', 'ccs-wp-theme' );
			}
			$labels = array();
			foreach ( $asked ? $values : $skips as $value ) {
				$labels[] = '“' . $options[ $value ][0] . '”';
			}
			$last    = array_pop( $labels );
			$notes[] = sprintf( $text, $labels ? implode( ', ', $labels ) . ' ' . __( 'or', 'ccs-wp-theme' ) . ' ' . $last : $last );
		}
		return implode( ' ', $notes );
	}

	/**
	 * How one answer ends the questions early, or ''.
	 *
	 * @param string $name  Question name.
	 * @param string $value Answer.
	 * @return string
	 */
	private function exit_of( $name, $value ) {
		$questions = ccs_care_finder_questions();
		return ccs_care_finder_exit( array( $name => empty( $questions[ $name ]['multi'] ) ? $value : array( $value ) ) + $this->lead_in( $name ) );
	}

	/**
	 * A short name for where an early ending leads, for the map's boxes.
	 *
	 * @return array<string, string>
	 */
	private function ending_titles() {
		return array(
			'pro'    => __( 'Referral information', 'ccs-wp-theme' ),
			'switch' => __( 'Switch to us', 'ccs-wp-theme' ),
			'urgent' => __( '999 and NHS 111', 'ccs-wp-theme' ),
			'end'    => __( 'GP, district nurse or hospice', 'ccs-wp-theme' ),
			'out'    => __( 'We might be too far away', 'ccs-wp-theme' ),
		);
	}

	/**
	 * Which kind of person a question is for: the "who" answers it is limited
	 * to, its own or those of the question it follows from. '' when it is
	 * asked of everyone.
	 *
	 * @param string $name Question name.
	 * @return string The who values, joined with commas.
	 */
	private function column( $name ) {
		$questions = ccs_care_finder_questions();
		$when      = isset( $questions[ $name ]['when'] ) ? $questions[ $name ]['when'] : array();
		$everyone  = isset( $questions['why']['when']['who'] ) ? $questions['why']['when']['who'] : array();
		if ( isset( $when['who'] ) && count( $when['who'] ) < count( $everyone ) ) {
			return implode( ',', $when['who'] );
		}
		foreach ( array_keys( $when ) as $other ) {
			if ( 'who' !== $other && '' !== $this->column( $other ) ) {
				return $this->column( $other );
			}
		}
		return '';
	}

	/**
	 * The map's steps, in order: each a question everyone is asked, or a fork
	 * holding the questions for each kind of person. Worked out from the
	 * questions themselves.
	 *
	 * @return array<int, array<string, mixed>> Steps: stage, and name or columns.
	 */
	private function steps() {
		$steps = array();
		foreach ( ccs_care_finder_questions() as $name => $question ) {
			$stage  = isset( $question['stage'] ) ? $question['stage'] : '';
			$column = $this->column( $name );
			if ( '' === $column ) {
				$steps[] = array(
					'stage' => $stage,
					'name'  => $name,
				);
				continue;
			}
			$last = count( $steps ) - 1;
			if ( $last < 0 || ! isset( $steps[ $last ]['columns'] ) ) {
				$steps[] = array(
					'stage'   => $stage,
					'columns' => array(),
				);
				++$last;
			}
			$steps[ $last ]['columns'][ $column ][] = $name;
		}
		return $steps;
	}

	/**
	 * One question, with its answers folded inside.
	 *
	 * @param string $name Question name.
	 */
	private function draw_question( $name ) {
		$questions = ccs_care_finder_questions();
		$question  = $questions[ $name ];
		$effects   = $this->effects();
		$endings   = $this->ending_titles();
		$purposes  = $this->purposes();
		$rows      = array();
		foreach ( $question['options'] as $value => $option ) {
			$services = array();
			foreach ( array_filter( (array) $option[1] ) as $slug ) {
				$services[] = $this->service_title( $slug );
			}
			$exit   = $this->exit_of( $name, (string) $value );
			$rows[] = array(
				'label'    => $option[0],
				'services' => $services,
				'effect'   => isset( $effects[ $name ][ $value ] ) ? $effects[ $name ][ $value ] : '',
				'stops'    => '' !== $exit && isset( $endings[ $exit ] ) ? $endings[ $exit ] : $exit,
			);
		}
		$note = trim( $this->when_note( $name ) . ' ' . ( isset( $purposes[ $name ] ) ? $purposes[ $name ] : '' ) );
		if ( 'child' === $name ) {
			$note = trim( $note . ' ' . __( 'No cost is shown for a child’s care.', 'ccs-wp-theme' ) );
		}
		$this->draw_box( $question['legend'], ! empty( $question['multi'] ) ? __( 'Tick any', 'ccs-wp-theme' ) : __( 'Choose one', 'ccs-wp-theme' ), $note, $rows );
	}

	/**
	 * A question's box.
	 *
	 * @param string                           $title The question.
	 * @param string                           $kind  How it is answered.
	 * @param string                           $note  When it is asked, or ''.
	 * @param array<int, array<string, mixed>> $rows  Answers: label, services, effect, stops.
	 */
	private function draw_box( $title, $kind, $note, array $rows ) {
		?>
		<details class="cfm-q">
			<summary>
				<span class="cfm-q__title"><?php echo esc_html( $title ); ?></span>
				<span class="cfm-q__kind"><?php echo esc_html( $kind ); ?></span>
				<?php if ( '' !== $note ) : ?>
					<span class="cfm-q__note"><?php echo esc_html( $note ); ?></span>
				<?php endif; ?>
			</summary>
			<ul class="cfm-answers">
				<?php foreach ( $rows as $row ) : ?>
					<li>
						<span class="cfm-answers__label"><?php echo esc_html( $row['label'] ); ?></span>
						<span class="cfm-answers__does">
							<?php foreach ( $row['services'] as $service ) : ?>
								<span class="cfm-service"><?php echo esc_html( $service ); ?></span>
							<?php endforeach; ?>
							<?php if ( '' !== $row['effect'] ) : ?>
								<span><?php echo esc_html( $row['effect'] ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $row['stops'] ) : ?>
								<?php /* translators: %s: where the answer leads. */ ?>
								<strong><?php echo esc_html( sprintf( __( 'Stops here: %s', 'ccs-wp-theme' ), $row['stops'] ) ); ?></strong>
							<?php endif; ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</details>
		<?php
	}

	/**
	 * The answers that stop the questions at this step, with where they lead.
	 *
	 * @param string $name Question name.
	 */
	private function draw_stops( $name ) {
		$questions = ccs_care_finder_questions();
		$titles    = $this->ending_titles();
		$details   = $this->endings();
		$stops     = array();
		foreach ( $questions[ $name ]['options'] as $value => $option ) {
			$exit = $this->exit_of( $name, (string) $value );
			if ( '' !== $exit ) {
				$stops[ $exit ] = $option[0];
			}
		}
		if ( ! $stops ) {
			return;
		}
		echo '<div class="cfm-stops"><p class="cfm-stops__head">' . esc_html__( 'Stops here', 'ccs-wp-theme' ) . '</p><dl>';
		foreach ( $stops as $exit => $label ) {
			echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( isset( $titles[ $exit ] ) ? $titles[ $exit ] : $exit );
			if ( isset( $details[ $exit ] ) ) {
				echo '<small>' . esc_html( $details[ $exit ] ) . '</small>';
			}
			echo '</dd></div>';
		}
		echo '</dl></div>';
	}

	/**
	 * The condition search, as the last question: conditions by the service
	 * they suggest.
	 */
	private function draw_conditions() {
		$by_service = array();
		foreach ( ccs_care_finder_conditions() as $label => $row ) {
			$by_service[ $row[0] ][] = $label;
		}
		$rows = array();
		foreach ( $by_service as $slug => $labels ) {
			$rows[] = array(
				'label'    => implode( ', ', $labels ),
				'services' => array( $this->service_title( $slug ) ),
				'effect'   => '',
				'stops'    => '',
			);
		}
		$rows[] = array(
			'label'    => __( 'Any other condition', 'ccs-wp-theme' ),
			'services' => array(),
			'effect'   => __( 'Invites a conversation', 'ccs-wp-theme' ),
			'stops'    => '',
		);
		$this->draw_box( __( 'Has a condition been diagnosed?', 'ccs-wp-theme' ), __( 'Search, optional', 'ccs-wp-theme' ), '', $rows );
	}

	/**
	 * The fork: a panel for each kind of person.
	 *
	 * @param array<string, string[]> $columns The who values => question names.
	 */
	private function draw_fork( array $columns ) {
		$questions = ccs_care_finder_questions();
		echo '<div class="cfm-fork">';
		foreach ( $columns as $who => $names ) {
			$labels = array();
			foreach ( explode( ',', (string) $who ) as $value ) {
				$labels[] = $questions['who']['options'][ $value ][0];
			}
			echo '<section class="cfm-panel"><h3>' . esc_html( implode( ' / ', $labels ) ) . '</h3>';
			foreach ( $names as $name ) {
				$this->draw_question( $name );
			}
			echo '</section>';
		}
		echo '</div>';
	}

	public function render_page() {
		if ( ! current_user_can( 'edit_pages' ) || ! function_exists( 'ccs_care_finder_questions' ) ) {
			return;
		}
		$url    = function_exists( 'ccs_care_finder_url' ) ? ccs_care_finder_url() : '';
		$stage  = '';
		$number = 0;
		?>
		<div class="wrap cfm">
			<h1><?php esc_html_e( 'Care finder map', 'ccs-wp-theme' ); ?></h1>
			<p class="cfm-intro">
				<?php esc_html_e( 'The questions in “Finding what fits”, in the order people are asked them. Click a question to see its answers and what each one does.', 'ccs-wp-theme' ); ?>
			</p>
			<p class="cfm-tools">
				<button type="button" class="button" data-cfm-toggle data-show="<?php esc_attr_e( 'Show all answers', 'ccs-wp-theme' ); ?>" data-hide="<?php esc_attr_e( 'Hide all answers', 'ccs-wp-theme' ); ?>" hidden><?php esc_html_e( 'Show all answers', 'ccs-wp-theme' ); ?></button>
				<?php if ( '' !== $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Open the care finder', 'ccs-wp-theme' ); ?></a>
				<?php endif; ?>
			</p>

			<div class="cfm-line">
				<?php foreach ( $this->steps() as $step ) : ?>
					<?php if ( $step['stage'] !== $stage ) : ?>
						<?php $stage = $step['stage']; ?>
						<h2 class="cfm-stage"><?php echo esc_html( $stage ); ?></h2>
					<?php endif; ?>
					<div class="cfm-step<?php echo isset( $step['columns'] ) ? ' cfm-step--fork' : ''; ?>">
						<span class="cfm-step__n"><?php echo (int) ++$number; ?></span>
						<?php
						if ( isset( $step['columns'] ) ) {
							$this->draw_fork( $step['columns'] );
						} else {
							$this->draw_question( $step['name'] );
							$this->draw_stops( $step['name'] );
						}
						?>
					</div>
				<?php endforeach; ?>
				<div class="cfm-step">
					<span class="cfm-step__n"><?php echo (int) ++$number; ?></span>
					<?php $this->draw_conditions(); ?>
				</div>
				<h2 class="cfm-stage"><?php esc_html_e( 'The result', 'ccs-wp-theme' ); ?></h2>
				<div class="cfm-step">
					<span class="cfm-step__n cfm-step__n--end" aria-hidden="true"></span>
					<div class="cfm-result">
						<h3><?php esc_html_e( 'Care that may fit', 'ccs-wp-theme' ); ?></h3>
						<ul>
							<li><?php esc_html_e( 'The services their answers point to', 'ccs-wp-theme' ); ?></li>
							<li><?php esc_html_e( 'A rough weekly cost, where we can give one', 'ccs-wp-theme' ); ?></li>
							<li><?php esc_html_e( '“Worth knowing” notes', 'ccs-wp-theme' ); ?></li>
							<li><?php esc_html_e( 'Print or save, Costs and funding, and Start again', 'ccs-wp-theme' ); ?></li>
						</ul>
					</div>
				</div>
			</div>
			<p class="description"><?php esc_html_e( 'This page is for reading only. If the care finder’s questions change, the map changes with them.', 'ccs-wp-theme' ); ?></p>
		</div>
		<?php
	}
}
