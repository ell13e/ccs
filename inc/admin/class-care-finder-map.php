<?php
/**
 * Appearance → Care finder map: the care finder's questions as one page
 * you can read from top to bottom (client, 7 Dec 2026: "so we can visually
 * understand the map").
 *
 * Two views (the client asked for branches back after the lanes alone):
 * "The routes", a tree that never repeats a branch, and under it every
 * question with what each answer does.
 *
 * The first layout drew every route as a full tree, in the manner
 * of an opportunity solution tree; it repeated whole branches (a child's
 * route is nearly the adult's) and the client called it "huge and really
 * tricky to comprehend". Here each question appears once, in the lane of
 * its stage, in the order it is asked. Each answer says what it does:
 * the service it suggests, any other effect, or where it ends early.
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
	}

	/**
	 * What an early ending shows, in a few words.
	 *
	 * @return array<string, string>
	 */
	private function endings() {
		return array(
			'pro'      => __( 'Link to Referral information', 'ccs-wp-theme' ),
			'switch'   => __( 'Link to Switch to us', 'ccs-wp-theme' ),
			'urgent'   => __( '999 and NHS 111, no services', 'ccs-wp-theme' ),
			'end'      => __( 'GP, district nurse and hospice, then Palliative Care', 'ccs-wp-theme' ),
			'out'      => __( 'Links to Areas, the CQC and the council finder', 'ccs-wp-theme' ),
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
				'end' => __( 'Phone number first', 'ccs-wp-theme' ),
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
	 * In words, when a question is asked, leaving out the rule every later
	 * question shares (that the route carries on at all): the answers to
	 * "What is happening" already say which of them end early.
	 *
	 * @param string $name Question name.
	 * @return string '' when it is always asked on a route that carries on.
	 */
	private function only_if( $name ) {
		$questions = ccs_care_finder_questions();
		$when      = isset( $questions[ $name ]['when'] ) ? $questions[ $name ]['when'] : array();
		$shared    = isset( $questions['extra']['when'] ) ? $questions['extra']['when'] : array();
		$parts     = array();
		foreach ( $when as $other => $values ) {
			if ( isset( $shared[ $other ] ) && $shared[ $other ] === $values ) {
				continue;
			}
			if ( count( $values ) === count( $questions[ $other ]['options'] ) - 1 && 'who' === $other ) {
				continue; // Everyone but a professional, who ends at once.
			}
			$labels = array();
			foreach ( $values as $value ) {
				$labels[] = '“' . $questions[ $other ]['options'][ $value ][0] . '”';
			}
			$parts[] = implode( ' ' . __( 'or', 'ccs-wp-theme' ) . ' ', $labels );
		}
		return $parts ? implode( ', ' . __( 'and', 'ccs-wp-theme' ) . ' ', $parts ) : '';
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
	 * The map as one line down the page (the client's mock-up, 9 Dec 2026):
	 * each question once, in order; answers that end early as boxes to its
	 * right; one fork where the questions depend on who the care is for,
	 * joining again below. Worked out from the questions themselves.
	 *
	 * @return array<int, array<string, mixed>> Rows: a question, or a fork of columns.
	 */
	private function spine() {
		$questions = ccs_care_finder_questions();
		$titles    = $this->ending_titles();
		$shared    = isset( $questions['extra']['when'] ) ? $questions['extra']['when'] : array();
		$rows      = array();
		$number    = 0;
		$letter    = 0;
		foreach ( $questions as $name => $question ) {
			$outs = array();
			foreach ( $question['options'] as $value => $option ) {
				$exit = ccs_care_finder_exit( $this->lead_in( $name ) + array( $name => empty( $question['multi'] ) ? $value : array( $value ) ) );
				if ( '' !== $exit ) {
					$outs[] = array( $option[0], isset( $titles[ $exit ] ) ? $titles[ $exit ] : $exit );
				}
			}
			// Answers that carry on but are not asked this question.
			$missed = array();
			foreach ( isset( $question['when'] ) ? $question['when'] : array() as $other => $values ) {
				foreach ( isset( $shared[ $other ] ) ? array_diff( $shared[ $other ], $values ) : array() as $value ) {
					$missed[] = '“' . $questions[ $other ]['options'][ $value ][0] . '”';
				}
			}
			$column = $this->column( $name );
			$node   = array(
				'legend' => $question['legend'],
				'outs'   => $outs,
				'missed' => implode( ', ', $missed ),
				'only'   => '' !== $column && ! isset( $question['when']['who'] ) ? $this->only_if( $name ) : '',
			);
			$last = count( $rows ) - 1;
			if ( '' === $column ) {
				$letter       = 0;
				$node['id']   = 'Q' . ( ++$number );
				$rows[]       = array( 'type' => 'question' ) + $node;
				continue;
			}
			if ( $last < 0 || 'fork' !== $rows[ $last ]['type'] ) {
				++$number;
				$rows[] = array(
					'type'    => 'fork',
					'columns' => array(),
				);
				$last   = count( $rows ) - 1;
			}
			$node['id']                             = 'Q' . $number . chr( 97 + $letter++ );
			$rows[ $last ]['columns'][ $column ][] = $node;
		}
		$rows[] = array(
			'type'   => 'question',
			'id'     => 'Q' . ( ++$number ),
			'legend' => __( 'Has a condition been diagnosed?', 'ccs-wp-theme' ),
			'outs'   => array(),
			'missed' => '',
			'only'   => '',
		);
		return $rows;
	}

	/**
	 * One question box.
	 *
	 * @param array<string, mixed> $node From spine().
	 */
	private function draw_question( array $node ) {
		echo '<div class="cfm-q"><span>' . esc_html( $node['id'] ) . '</span>' . esc_html( $node['legend'] ) . '</div>';
	}

	/**
	 * The spine, as rows.
	 *
	 * @param array<int, array<string, mixed>> $rows From spine().
	 */
	private function draw_spine( array $rows ) {
		$questions = ccs_care_finder_questions();
		$before    = '';
		foreach ( $rows as $at => $row ) {
			if ( 'fork' === $row['type'] ) {
				$next = isset( $rows[ $at + 1 ]['id'] ) ? $rows[ $at + 1 ]['id'] : '';
				echo '<div class="cfm-fork">';
				foreach ( $row['columns'] as $who => $nodes ) {
					$names = array();
					foreach ( explode( ',', (string) $who ) as $value ) {
						$names[] = $questions['who']['options'][ $value ][0];
					}
					echo '<div class="cfm-col"><p class="cfm-col__who">' . esc_html( count( $names ) > 1 ? __( 'Everyone else', 'ccs-wp-theme' ) : $names[0] ) . '</p>';
					foreach ( $nodes as $node ) {
						if ( '' !== $node['only'] ) {
							/* translators: 1: the answers that lead to this question, 2: the next question's number. */
							echo '<p class="cfm-col__if">' . esc_html( sprintf( __( 'Only after %1$s. Other answers go straight to %2$s.', 'ccs-wp-theme' ), $node['only'], $next ) ) . '</p>';
						}
						$this->draw_question( $node );
					}
					echo '</div>';
				}
				echo '</div>';
				$before = 'fork';
				continue;
			}
			$side = $row['outs'] ? 'left' : 'mid';
			echo '<div class="cfm-row cfm-row--' . esc_attr( $side ) . ( '' !== $before ? ' cfm-row--from-' . esc_attr( $before ) : '' ) . '">';
			$this->draw_question( $row );
			if ( $row['outs'] ) {
				echo '<ul class="cfm-outs">';
				foreach ( $row['outs'] as $out ) {
					echo '<li><small>' . esc_html( $out[0] ) . '</small><strong>' . esc_html( $out[1] ) . '</strong></li>';
				}
				echo '</ul>';
			}
			if ( '' !== $row['missed'] ) {
				/* translators: %s: the answer, or answers, that skip this question. */
				echo '<p class="cfm-note">' . esc_html( sprintf( __( 'Not asked after %s.', 'ccs-wp-theme' ), $row['missed'] ) ) . '</p>';
			}
			echo '</div>';
			$before = $side;
		}
		echo '<div class="cfm-row cfm-row--mid cfm-row--from-' . esc_attr( $before ) . '"><div class="cfm-q cfm-q--result"><span>' . esc_html__( 'Result', 'ccs-wp-theme' ) . '</span>' . esc_html__( 'Care that may fit', 'ccs-wp-theme' ) . '</div></div>';
	}

	public function render_page() {
		if ( ! current_user_can( 'edit_pages' ) || ! function_exists( 'ccs_care_finder_questions' ) ) {
			return;
		}
		$questions = ccs_care_finder_questions();
		$endings   = $this->endings();
		$effects   = $this->effects();
		$url       = function_exists( 'ccs_care_finder_url' ) ? ccs_care_finder_url() : '';

		// The lanes: stage => the questions in it, in the order asked.
		$lanes = array();
		foreach ( $questions as $name => $question ) {
			$lanes[ isset( $question['stage'] ) ? $question['stage'] : '' ][ $name ] = $question;
		}
		?>
		<div class="wrap cfm">
			<h1><?php esc_html_e( 'Care finder map', 'ccs-wp-theme' ); ?></h1>
			<p class="cfm-intro">
				<?php esc_html_e( 'How “Finding what fits” works, read from top to bottom. Each question appears once, in the order it is asked. Next to each answer is what it does: the service it suggests, anything else it changes, or where it ends early.', 'ccs-wp-theme' ); ?>
				<?php if ( '' !== $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Open the care finder', 'ccs-wp-theme' ); ?></a>
				<?php endif; ?>
			</p>
			<ul class="cfm-legend">
				<li><span class="cfm-tag cfm-tag--service"><?php esc_html_e( 'Suggests this service', 'ccs-wp-theme' ); ?></span></li>
				<li><span class="cfm-tag"><?php esc_html_e( 'Changes something else', 'ccs-wp-theme' ); ?></span></li>
				<li><span class="cfm-tag cfm-tag--exit"><?php esc_html_e( 'Ends early', 'ccs-wp-theme' ); ?></span></li>
			</ul>

			<h2 class="cfm-h"><?php esc_html_e( 'The route', 'ccs-wp-theme' ); ?></h2>
			<p class="cfm-sub"><?php esc_html_e( 'Every question in the order it is asked. Answers that end the questions early are the green boxes to the right, with where they lead.', 'ccs-wp-theme' ); ?></p>
			<div class="cfm-spine">
				<?php $this->draw_spine( $this->spine() ); ?>
			</div>

			<h2 class="cfm-h"><?php esc_html_e( 'Every question and answer', 'ccs-wp-theme' ); ?></h2>
			<p class="cfm-sub"><?php esc_html_e( 'Each question once, in the order it is asked, with what every answer does.', 'ccs-wp-theme' ); ?></p>
			<div class="cfm-flow">
				<?php $ccs_step = 0; ?>
				<?php foreach ( $lanes as $stage => $lane ) : ?>
					<?php ++$ccs_step; ?>
					<section class="cfm-lane">
						<h2 class="cfm-lane__name"><span><?php echo (int) $ccs_step; ?></span><?php echo esc_html( $stage ); ?></h2>
						<div class="cfm-lane__cards">
							<?php foreach ( $lane as $name => $question ) : ?>
								<?php $only = $this->only_if( $name ); ?>
								<div class="cfm-card">
									<p class="cfm-card__kind"><?php echo esc_html( ! empty( $question['multi'] ) ? __( 'Tick all that apply', 'ccs-wp-theme' ) : __( 'Choose one', 'ccs-wp-theme' ) ); ?></p>
									<h3 class="cfm-card__q"><?php echo esc_html( $question['legend'] ); ?></h3>
									<?php if ( '' !== $only ) : ?>
										<p class="cfm-card__only"><?php echo esc_html( __( 'Only asked after', 'ccs-wp-theme' ) . ' ' . $only ); ?></p>
									<?php endif; ?>
									<ul class="cfm-answers">
										<?php foreach ( $question['options'] as $value => $option ) : ?>
											<?php
											$exit = ccs_care_finder_exit( $this->lead_in( $name ) + array( $name => empty( $question['multi'] ) ? $value : array( $value ) ) );
											?>
											<li>
												<span class="cfm-answers__label"><?php echo esc_html( $option[0] ); ?></span>
												<span class="cfm-answers__tags">
													<?php foreach ( array_filter( (array) $option[1] ) as $slug ) : ?>
														<span class="cfm-tag cfm-tag--service"><?php echo esc_html( $this->service_title( $slug ) ); ?></span>
													<?php endforeach; ?>
													<?php if ( isset( $effects[ $name ][ $value ] ) ) : ?>
														<span class="cfm-tag"><?php echo esc_html( $effects[ $name ][ $value ] ); ?></span>
													<?php endif; ?>
													<?php if ( '' !== $exit && isset( $endings[ $exit ] ) ) : ?>
														<span class="cfm-tag cfm-tag--exit"><?php echo esc_html( __( 'Ends:', 'ccs-wp-theme' ) . ' ' . $endings[ $exit ] ); ?></span>
													<?php endif; ?>
												</span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endforeach; ?>
							<?php if ( isset( $lane['extra'] ) ) : ?>
								<div class="cfm-card">
									<p class="cfm-card__kind"><?php esc_html_e( 'Search, optional', 'ccs-wp-theme' ); ?></p>
									<h3 class="cfm-card__q"><?php esc_html_e( 'Has a condition been diagnosed?', 'ccs-wp-theme' ); ?></h3>
									<ul class="cfm-answers">
										<?php
										$ccs_by_service = array();
										foreach ( ccs_care_finder_conditions() as $label => $row ) {
											$ccs_by_service[ $row[0] ][] = $label;
										}
										?>
										<?php foreach ( $ccs_by_service as $slug => $labels ) : ?>
											<li>
												<span class="cfm-answers__label"><?php echo esc_html( implode( ', ', $labels ) ); ?></span>
												<span class="cfm-answers__tags"><span class="cfm-tag cfm-tag--service"><?php echo esc_html( $this->service_title( $slug ) ); ?></span></span>
											</li>
										<?php endforeach; ?>
										<li>
											<span class="cfm-answers__label"><?php esc_html_e( 'Any other condition', 'ccs-wp-theme' ); ?></span>
											<span class="cfm-answers__tags"><span class="cfm-tag"><?php esc_html_e( 'Invites a conversation', 'ccs-wp-theme' ); ?></span></span>
										</li>
									</ul>
								</div>
							<?php endif; ?>
						</div>
					</section>
				<?php endforeach; ?>

				<section class="cfm-lane cfm-lane--end">
					<h2 class="cfm-lane__name"><span><?php echo (int) ( $ccs_step + 1 ); ?></span><?php esc_html_e( 'How it ends', 'ccs-wp-theme' ); ?></h2>
					<div class="cfm-lane__cards">
						<div class="cfm-card cfm-card--result">
							<p class="cfm-card__kind"><?php esc_html_e( 'The usual result', 'ccs-wp-theme' ); ?></p>
							<h3 class="cfm-card__q"><?php esc_html_e( 'Care that may fit', 'ccs-wp-theme' ); ?></h3>
							<p><?php esc_html_e( 'Every service the answers suggested, the “Worth knowing” notes, Print or save, a link to Costs and funding, and Start again. Shown inside the questionnaire card.', 'ccs-wp-theme' ); ?></p>
						</div>
						<div class="cfm-card cfm-card--exit">
							<p class="cfm-card__kind"><?php esc_html_e( 'Ends early', 'ccs-wp-theme' ); ?></p>
							<h3 class="cfm-card__q"><?php esc_html_e( 'Answers that stop the questions', 'ccs-wp-theme' ); ?></h3>
							<ul class="cfm-ends">
								<?php foreach ( $endings as $ending ) : ?>
									<li><?php echo esc_html( $ending ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</section>
			</div>
			<p class="description"><?php esc_html_e( 'This page is read-only. The questions live in the theme (inc/care-finder.php); when they change, this map changes with them.', 'ccs-wp-theme' ); ?></p>
		</div>
		<?php
	}
}
