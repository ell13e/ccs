<?php
/**
 * Service page copy (Nov 2026), from the client's copy pack
 * ("home_care_website_copy.md"), one entry per service: the page's heading,
 * opening paragraphs, its sections (a heading with paragraphs and items, an
 * item being a lead-in and a line, or a line alone) and its questions.
 *
 * Generated from the pack, with these changes only: the company name, area
 * and phone number filled in; dashes turned into commas (house style);
 * every line that mentions live-in care removed (the client does not provide
 * it); and paragraphs that quote another organisation word for word, or give
 * a funding figure, left out until someone has checked them against the
 * source. Edit the wording here.
 *
 * Sources (24 Nov 2026, client: "how could you have missed where Macmillan
 * Cancer Support actually says this?"). Six sentences credited another
 * organisation with no link to where it says so. Each was checked against the
 * organisation's own page and now links to it; a paragraph may hold a plain
 * <a href> for this (the templates print these strings through wp_kses).
 * - Overnight care: Macmillan's page on taking a break from caring does not
 *   say what the sentence credited it with, so the sentence now stands as our
 *   own and points to that page as further advice.
 * - Cancer care: Macmillan's page names the professionals but not "home care
 *   teams working hand-in-hand", so the sentence now says what the page says
 *   and what our carers do as two separate things.
 * - Elderly care: Age UK and the NHS both say a free council needs assessment
 *   is the first step; both linked.
 * - Cerebral palsy care: Regulation 9 links to the regulation itself.
 * - Not linked, because cqc.org.uk refused every attempt to read it: "As the
 *   CQC outlines" (domiciliary care) and "CQC guidance on person-centred care"
 *   (disability care). Add the links once someone has opened those pages.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Copy for one service, or an empty array.
 *
 * @param string $slug Service slug.
 * @return array
 */
function ccs_service_copy( $slug ) {
	static $copy = null;
	if ( null === $copy ) {
		$copy = array(
			'domiciliary-care' => array(
				'title' => 'Compassionate, Regulated Domiciliary Care',
				'intro' => array(
					'Domiciliary care simply means receiving professional care and support in your own home, rather than moving into a residential care home. At Continuity of Care Services, our visiting care workers deliver reliable, compassionate support that keeps you connected to your home, family, and community.',
				),
				'sections' => array(
					array(
						'heading' => 'Why Choose Domiciliary Care?',
						'paras' => array(),
						'items' => array(
							array(
								'Stay in familiar surroundings',
								'Keep your own home, garden, pets, and neighbourhood.',
							),
							array(
								'Flexible visiting schedules',
								'Visits planned around the support you want.',
							),
							array(
								'Regulated peace of mind',
								'We’re registered with the Care Quality Commission (CQC), the independent regulator of care services in England.',
							),
						),
					),
					array(
						'heading' => 'How We Support You',
						'paras' => array(
							'From personal care and mobility assistance to companionship and domestic help, our fully vetted, trained care workers visit at pre-agreed times to support your wellbeing with warmth and professionalism.',
						),
						'items' => array(),
					),
				),
				'faqs' => array(
					array(
						'Is domiciliary care the same as home care?',
						'Yes. Domiciliary care is the formal term used by the NHS, local authorities, and the CQC for visiting home care.',
					),
					array(
						'Can domiciliary care be increased if my needs change?',
						'Usually, yes. We review your care plan with you, and can talk through more visits, overnight care or continuous care.',
					),
				),
			),
			'respite-care' => array(
				'title' => 'Respite Care at Home: Supporting You While You Take a Break',
				'intro' => array(
					// Answers the search first (SEO map, Nov 2026: "what is respite care" is searched 1k–10k times a month). Client approved 30 Nov 2026.
					'Respite care means someone steps in for a while, so the person who usually provides care can take a break.',
					'Caring for a loved one is deeply rewarding, but it can also be exhausting. Taking time to rest isn’t selfish, and it may help you both.',
				),
				'sections' => array(
					array(
						'heading' => 'Flexible Short-Term Support',
						'paras' => array(
							'Whether you need a few hours off each week, cover for a family holiday, or temporary support while you recover from illness, Continuity of Care Services steps in smoothly so your loved one can remain in their own home without the disruption of a temporary care home stay.',
						),
						'items' => array(
							array(
								'Regular weekly breaks',
								'Scheduled visits so you can attend appointments, work, or simply recharge.',
							),
							array(
								'Seamless handovers',
								'We learn your loved one’s exact routines, preferences, and likes before you step away.',
							),
						),
					),
					// Restwell Retreats has its own section on this page: template-parts/restwell-feature.php.
				),
				'faqs' => array(
					array(
						'How much notice do you need for respite care?',
						// Dec 2026: no promise of short-notice cover; carers are matched first.
						'We recommend getting in touch as early as you can. We match carers to the person they will support and introduce them before your break, and that takes time.',
					),
					array(
						'Can I get help paying for respite care?',
						'You may be able to. It’s worth asking your local council about a carer’s assessment, and what help it offers with breaks.',
					),
				),
			),
			'companionship-care' => array(
				'title' => 'Companionship Care: Friendship, Conversation, and Connection',
				'intro' => array(
					'Good care is about much more than practical tasks, it is about emotional wellbeing, laughter, and staying connected to the world around you. Our companionship care matches you with a friendly, compatible care worker who shares your interests and brings warmth to your week.',
				),
				'sections' => array(
					array(
						'heading' => 'What Our Companions Can Help With',
						'paras' => array(),
						'items' => array(
							array(
								'Meaningful company',
								'A cup of tea, a good chat, board games, reading, or reminiscing.',
							),
							array(
								'Getting out and about',
								'Accompanied walks, coffee shop trips, garden centre visits, or social clubs.',
							),
							array(
								'Hobbies and technology',
								'Help with crafts, gardening, or video-calling family members.',
							),
							array(
								'Practical errands',
								'Accompanying you to GP appointments, hairdressers, or weekly food shopping.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'How do you match companions?',
						'During your free assessment, we learn about your personality, hobbies, and background so we can introduce someone we think you’ll enjoy spending time with.',
					),
					array(
						'Can companionship be combined with housework?',
						'Yes, visits can include a mix of social time, light housekeeping, and meal preparation. Our carers help keep things tidy, but they are not professional cleaners.',
					),
				),
			),
			'overnight-care' => array(
				'title' => 'Reassuring Overnight Care at Home',
				'intro' => array(
					'Night-time can be the most anxious period for people with care needs and their families, whether due to mobility difficulties, confusion, medication schedules, or the fear of falling. With overnight care, a carer is in the home if help is needed.',
					'It can help someone stay in their own surroundings through the night, while family get a chance to rest. Macmillan Cancer Support has advice for carers on <a href="https://www.macmillan.org.uk/cancer-information-and-support/supporting-someone/practical-support-for-carers/taking-a-break-from-caring">taking a break from caring</a>.',
				),
				'sections' => array(
					array(
						'heading' => 'Two Types of Overnight Care',
						'paras' => array(),
						'items' => array(
							array(
								'Sleeping Night Care',
								'A care worker sleeps at your home and is on hand if you need occasional assistance (typically up to two brief wake-ups per night) for reassurance or help to the bathroom.',
							),
							array(
								'Waking Night Care',
								'A care worker stays awake and alert all night. This may suit people who need help more than twice a night, or someone awake with them throughout: regular repositioning, frequent personal care, time-critical medication, or supervision due to dementia or complex clinical needs.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'What do we need to provide for a sleeping night carer?',
						'Just a private, comfortable bed and access to bathroom facilities.',
					),
					array(
						'Can we book overnight care just a few nights a week?',
						'Yes. Overnight care can be arranged as a one-off, a few nights a week to give family carers a break, or every night.',
					),
				),
			),
			'continuous-care' => array(
				'title' => 'Continuous Care: Round-the-Clock Support in Your Own Home',
				'intro' => array(
					'Our continuous care service provides dedicated, one-to-one support in your own home, allowing you to maintain your routines, keep beloved pets, welcome visitors whenever you choose, and remain part of your local community.',
				),
				'sections' => array(
					array(
						'heading' => 'How Continuous Care Works',
						'paras' => array(),
						'items' => array(
							array(
								'24-hour rotational care',
								'For higher or complex needs requiring constant awake supervision, a small team of care workers operates on a structured day-and-night shift rota.',
							),
							array(
								'Couples care',
								'Continuous care can support two people together, so couples may be able to stay at home.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'How does continuous care compare to a care home?',
						'Unlike a care home where staff divide their time between many residents, continuous care offers dedicated 1-to-1 attention built entirely around your personal timetable.',
					),
					// Client, 18 Dec 2026 (docs/drafts/2026-12-costs-livein-casey.md). We do not offer live-in care.
					array(
						'What’s the difference between 24-hour care and live-in care?',
						'They sound alike, but they work very differently. With 24-hour care, a small team of carers takes turns in shifts, so someone is with you day and night. At night they can stay awake, or sleep in your home and get up if you need them. Every shift is paid, which is why it can cost more. This is the care we provide. With live-in care, one carer moves into the home for a week or more. They aren’t working all 24 hours: they work for part of each day, around your routine, and need a proper break each day and a full night’s sleep. The family provides a private bedroom and usually meals. We don’t offer live-in care. Which suits you depends on the help needed, and a GP or social worker can advise. We’re happy to talk it through with you, even if what you need turns out to be something we don’t provide.',
					),
				),
			),
			'palliative-care' => array(
				'title' => 'Palliative Care at Home, at Your Pace',
				'intro' => array(
					'Being diagnosed with a serious or life-limiting illness brings emotional and practical challenges for the whole family. Our carers help you stay comfortable at home, and keep doing the things that matter to you.',
				),
				'sections' => array(
					array(
						'heading' => 'Working Together Around You',
						'paras' => array(
							'Our specially trained care workers work closely with your GP, district nurses, occupational therapists, and local hospice team, and follow the care and medication they prescribe:',
						),
						'items' => array(
							array(
								'',
								'Sensitive personal care and comfort positioning',
							),
							array(
								'',
								'Support with symptom management and medication routines',
							),
							array(
								'',
								'Emotional support and practical respite for family members',
							),
							array(
								'',
								'Companionship from carers you get to know',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Is palliative care only for the final days of life?',
						'Not necessarily. It may begin much earlier. Your GP or hospice team can explain what it could mean for you.',
					),
					array(
						// Dec 2026: replaced "Can palliative care be arranged quickly?" (no fast-track promise).
						'Who decides on medicines and treatment?',
						'Your GP, nurses and hospice team. They plan your treatment and prescribe your medicines; our care workers follow that plan and tell them about any changes they notice.',
					),
				),
			),
			'personal-care' => array(
				'title' => 'Personal Care Delivered With Dignity and Respect',
				'intro' => array(
					'Asking for help with intimate daily routines can feel daunting. At Continuity of Care Services, our care workers are trained to deliver personal care with warmth, discretion, and complete respect for your privacy and independence.',
				),
				'sections' => array(
					array(
						'heading' => 'How We Can Help',
						'paras' => array(
							// Client, Dec 2026: make clear it is not a stream of different people.
							'Personal care comes from the same small team of carers, people you know, not someone new each visit.',
						),
						'items' => array(
							array(
								'',
								'Bathing, showering, bed baths, and personal grooming',
							),
							array(
								'',
								'Hair care, shaving, and oral hygiene',
							),
							array(
								'',
								'Getting dressed and undressed comfortably',
							),
							array(
								'',
								'Discreet continence and stoma care',
							),
							array(
								'',
								'Assistance with eating, drinking, and medication prompts',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Can I request a female or male care worker?',
						'Yes. Tell us what you’d prefer, and we’ll do our best to match it.',
					),
					array(
						'Are your care workers trained in safe moving and handling?',
						'Yes. All staff complete accredited moving, handling, and hoist training before supporting clients.',
					),
				),
			),
			'elderly-care' => array(
				'title' => 'Empowering Elderly Care in the Comfort of Home',
				'intro' => array(
					'Growing older shouldn’t mean giving up your independence or leaving the home where your memories live. Our elderly care services are designed to help older adults stay active and do things on their own terms.',
				),
				'sections' => array(
					array(
						'heading' => 'Tailored to Your Stage of Life',
						'paras' => array(
							'We never take a one-size-fits-all approach. Whether you need a little help with heavier chores, reassurance moving around, or more comprehensive daily care, we build a plan that promotes your strengths:',
						),
						'items' => array(
							array(
								'Support with moving around',
								'Safe transfers, home hazard awareness, and gentle encouragement to stay active.',
							),
							array(
								'Nutrition and wellbeing',
								'Freshly prepared meals, reminders to drink, and medication prompts.',
							),
							array(
								'Social connection',
								'Companionship visits and support to stay involved in local community groups.',
							),
						),
					),
					array(
						'heading' => 'Help From Your Council',
						'paras' => array(
							'Both <a href="https://www.ageuk.org.uk/information-advice/care/arranging-care/care-needs-assessment/">Age UK</a> and <a href="https://www.nhs.uk/social-care-and-support/help-from-social-services-and-charities/getting-a-needs-assessment/">the NHS</a> suggest asking your council about a care needs assessment. The council can tell you how it works and what help may be available. We can support you alongside council services, or on our own.',
						),
						'items' => array(),
					),
				),
				'faqs' => array(
					array(
						'My parent is reluctant to accept help, how do we start?',
						'Some families start with a weekly visit for company or housework, so trust can build first. If you’re worried about their health or safety, a GP or the council can advise.',
					),
					array(
						'Can family members stay updated on visits?',
						'Yes. With your loved one’s consent, we provide clear communication and regular care plan updates.',
					),
				),
			),
			'long-term-care' => array(
				'title' => 'Long-Term Care That Adapts With You',
				'intro' => array(
					'When you or a loved one need ongoing support over months or years, consistency and trust are everything. Our long-term care service pairs you with a dedicated team of care workers who get to know your life, preferences, and goals inside out.',
				),
				'sections' => array(
					array(
						'heading' => 'The Benefits of Long-Term Home Care',
						'paras' => array(),
						'items' => array(
							array(
								'Small, consistent care teams',
								'Familiar faces who get to know what’s usual for you.',
							),
							array(
								'Seamless scaling',
								'Easily increase or decrease hours without changing providers.',
							),
							array(
								'Joined-up healthcare',
								'We liaise with your GP, pharmacist, and community health teams to keep your care coordinated.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'What happens if my needs become more complex over time?',
						'Because we offer everything from everyday visiting care to specialist condition-led and continuous care, you may be able to stay with us as things change. We’d talk it through with you first.',
					),
					array(
						'How often is my care plan reviewed?',
						'Your care plan is a live document. As your needs change, we update it with you, and you can ask for a review at any time.',
					),
					array(
						'What is a care plan, and why does it matter?',
						'It is more than paperwork. Your care plan sets out how you like things done, your routines, your health needs and what matters to you, so every carer who visits knows you and supports you the same way, without you having to explain yourself each time.',
					),
				),
			),
			'younger-adults-care' => array(
				'title' => 'Independent Living Support for Younger Adults',
				'intro' => array(
					'Care for working-age adults (18–65) should never feel clinical or restrictive. Whether you are living with a physical disability, a long-term health condition, a learning disability, or recovering from an injury, our support is built around your ambitions, autonomy, and lifestyle.',
				),
				'sections' => array(
					array(
						'heading' => 'Living Life on Your Terms',
						'paras' => array(
							'We focus on enabling you to achieve your personal goals, rather than simply completing tasks:',
						),
						'items' => array(
							array(
								'Education and employment',
								'Morning routines, travel support, and workplace or university assistance.',
							),
							array(
								'Social life and hobbies',
								'Going to gigs, the gym, sports, pubs, or visiting friends.',
							),
							array(
								'Independent living skills',
								'Budgeting, cooking, running a home, and managing appointments.',
							),
							array(
								'Personal and clinical care',
								'Discreet support tailored to your schedule.',
							),
						),
					),
					array(
						'heading' => 'Person-Centred & Positive Support',
						'paras' => array(
							'In line with CQC guidance on person-centred care, and Positive Behaviour Support (PBS) principles where relevant for autistic people or adults with a learning disability, we match you with enthusiastic, like-minded personal assistants who respect your privacy, choices, and right to independence.',
							// Client, 18 Dec 2026: staff on packages that need it are NAPPI-trained. "Behaviour that challenges" is the term NICE uses.
							'Sometimes behaviour that challenges is a person’s way of telling us something is wrong. Where someone’s support calls for it, the carers on their team are trained by <a href="https://www.nappiuk.com/">NAPPI UK</a> in Positive Behaviour Support, which focuses on understanding what lies behind the behaviour and avoiding restrictive practice.',
						),
						'items' => array(),
					),
				),
				'faqs' => array(
					array(
						'Can I use Direct Payments or a Personal Health Budget?',
						'You may be able to. Ask the council or NHS team that arranges it what it can be used for. For help at work, see Access to Work on GOV.UK.',
					),
					array(
						'Can I choose who supports me?',
						'Yes. We involve you directly in matching your support workers so you feel completely comfortable.',
					),
				),
			),
			'complex-care' => array(
				'title' => 'Clinically Led Complex Care in Your Own Home',
				'intro' => array(
					'Living with a complex medical condition shouldn’t mean spending your life in a hospital ward or institutional setting. Our complex care service brings high-acuity, clinically overseen support directly into your home, so you can be at home with your family.',
				),
				'sections' => array(
					array(
						// Was "Complex Care Competencies": training language, and it read as a claim about staff sign-off (client agreed the change, Nov 2026).
						'heading' => 'Complex Care We Provide',
						'paras' => array(),
						'items' => array(
							array(
								'',
								'Tracheostomy and airway management',
							),
							array(
								'',
								'Enteral feeding (PEG / RIG / NG tubes)',
							),
							array(
								'',
								'Complex bowel, stoma, and catheter care',
							),
							array(
								'',
								'Epilepsy and seizure management, including buccal midazolam',
							),
							array(
								'',
								'Ventilator support and respiratory care',
							),
							array(
								'',
								'Complex moving, handling, and pressure area care',
							),
						),
					),
				),
				'faqs' => array(
					array(
						// Client, Dec 2026: MND is in the conditions list, which points here.
						'Do you support people with motor neurone disease?',
						'Yes. As motor neurone disease progresses, care often moves from everyday help to complex care, such as support with feeding tubes and breathing equipment. We plan it with you and your specialist team, and change it as your needs change.',
					),
					array(
						'How are care workers trained for complex care?',
						'Every care worker undergoes bespoke, client-specific clinical training and competency sign-off by a qualified clinical lead before working independently.',
					),
					array(
						'Can complex care be funded through Continuing Healthcare (CHC)?',
						'It may be. The NHS decides after an assessment, and not everyone qualifies. Your GP, nurse or social worker is the best person to ask.',
					),
				),
			),
			'disability-care' => array(
				'title' => 'Empowering Disability Care Built Around Your Rights',
				'intro' => array(
					'Our disability care service is rooted in empowerment, equality, and removing everyday barriers. Whether you live with a physical disability, sensory impairment, or learning disability, we work with you, never for you, to support the life you want to lead.',
					'Guided by CQC person-centred care standards and Positive Behaviour Support (PBS) frameworks where applicable, our teams focus on your abilities, communication preferences, and personal goals.',
				),
				'sections' => array(
					array(
						'heading' => 'How We Support You',
						'paras' => array(),
						'items' => array(
							array(
								'Physical disability support',
								'Safe transfers, hoist and equipment use, personal care, and accessible outings.',
							),
							array(
								'Sensory impairment support',
								'Adapting communication, guiding, and keeping home environments safely organised.',
							),
							array(
								'Learning disability support',
								'Encouraging independence, daily routines, community participation, and emotional wellbeing.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Do you support communication aids or Makaton?',
						'Yes. We tailor our communication to your exact preferences, including assistive technology, visual aids, and non-verbal cues.',
					),
					array(
						'Can my family be involved in creating my care plan?',
						'Yes, as much or as little as you choose. You are always at the centre of every decision.',
					),
				),
			),
			'dementia-care' => array(
				'title' => 'Specialist Dementia Care in Familiar Surroundings',
				'intro' => array(
					'For someone living with dementia or Alzheimer’s, familiar surroundings, cherished belongings and predictable routines can be a comfort. Support at home can help keep those things in place.',
				),
				'sections' => array(
					array(
						'heading' => 'Our Dementia-Friendly Approach',
						'paras' => array(),
						'items' => array(
							array(
								'Consistency of faces',
								'A small, dedicated team of dementia-trained care workers, so faces become familiar.',
							),
							array(
								'Calm, reassuring routines',
								'Gentle prompts for washing, dressing, eating, and hydration.',
							),
							array(
								'Memory-focused engagement',
								'Activities, music, and conversation tailored to your loved one’s life story.',
							),
							array(
								'Home safety & wandering support',
								'Someone there overnight, where that’s part of the care plan.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'What if my loved one becomes anxious or refuses care?',
						'Our dementia-trained care workers use calm validation, distraction, and unhurried communication techniques to help someone feel calmer. If the changes are new or worrying, speak to their GP.',
					),
					array(
						'Do you support all types of dementia?',
						'Yes, including Alzheimer’s disease, vascular dementia, Lewy body dementia, and frontotemporal dementia.',
					),
				),
			),
			'stroke-care' => array(
				'title' => 'Rebuilding Confidence With Stroke Care at Home',
				'intro' => array(
					'Returning home after a stroke is a major milestone, but it can also feel overwhelming for both the survivor and their family. Our stroke care service provides patient, encouraging support that complements your NHS rehabilitation.',
				),
				'sections' => array(
					array(
						'heading' => 'How We Support Stroke Recovery',
						'paras' => array(),
						'items' => array(
							array(
								'Rehabilitation encouragement',
								'Assisting with daily physiotherapy and occupational therapy exercises set by your NHS team.',
							),
							array(
								'Mobility and personal care',
								'Safe transfers, help with one-sided weakness, and regaining independence with daily tasks.',
							),
							array(
								'Communication patience',
								'Supporting individuals experiencing aphasia or speech difficulties without rushing.',
							),
							array(
								'Medication and meals',
								'Medication prompts and nutritious meal preparation (including modified diets if advised by a speech and language therapist).',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Can care start the day my loved one leaves hospital?',
						'It depends on finding the right carers, so tell us as early as you can. We can speak to the hospital discharge team, and the ward can tell you what other help may be available.',
					),
					array(
						'Can we reduce care hours as recovery progresses?',
						'Usually, yes. We review your care plan with you as things change, and your stroke team can advise on your recovery.',
					),
				),
			),
			'parkinsons-care' => array(
				'title' => 'Flexible, Informed Parkinson’s Care at Home',
				'intro' => array(
					'Living with Parkinson’s means symptoms can fluctuate from day to day, and even hour to hour. Our Parkinson’s care is built around flexibility, empathy, and a deep understanding of the condition.',
				),
				'sections' => array(
					array(
						'heading' => 'What Makes Our Parkinson’s Care Different',
						'paras' => array(),
						'items' => array(
							array(
								'Time-critical medication support',
								'We plan visits around the times your medication is prescribed.',
							),
							array(
								'Moving around',
								'Patient assistance with freezing episodes, transfers and living aids.',
							),
							array(
								'Swallowing and nutrition',
								'Unhurried mealtimes and hydration support tailored to your needs.',
							),
							array(
								'Emotional wellbeing',
								'Companionship and encouragement to stay active and do things you enjoy.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Can visit times be matched strictly to medication schedules?',
						'We plan visits around medication times as closely as we can. Ask your Parkinson’s nurse or pharmacist what to do if a dose is ever late.',
					),
					array(
						'Do you work alongside Parkinson’s Nurse Specialists?',
						'Yes. With your consent, we communicate closely with your Parkinson’s nurse, GP, and physiotherapist.',
					),
				),
			),
			'cancer-care' => array(
				'title' => 'Compassionate Cancer Care in the Comfort of Home',
				'intro' => array(
					'Whether you are undergoing chemotherapy or radiotherapy, recovering from surgery, or living with advanced cancer, having practical and emotional support at home takes a huge weight off you and your family.',
					'As Macmillan Cancer Support explains in its guide to <a href="https://www.macmillan.org.uk/cancer-information-and-support/treatment/if-you-have-an-advanced-cancer/end-of-life/being-cared-for-at-home">being cared for at home</a>, GPs, district nurses, occupational therapists and physiotherapists can all be involved in helping someone stay at home. Our carers work alongside them, helping with personal care, mobility and daily tasks.',
				),
				'sections' => array(
					array(
						'heading' => 'How We Can Help You',
						'paras' => array(),
						'items' => array(
							array(
								'During treatment',
								'Help on tired days, preparing gentle meals when appetite is low, keeping the house tidy, and attending hospital appointments.',
							),
							array(
								'Personal care and comfort',
								'Sensitive help with washing, dressing, and rest routines.',
							),
							array(
								'Family respite',
								'Stepping in so partners and family members can rest and simply spend quality time together, rather than being full-time carers.',
							),
							array(
								'Palliative care',
								'Care that can carry on if your needs change. Your GP or nurse can tell you about NHS funding.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Can cancer care be flexible around good days and bad days?',
						'Yes. We understand treatment side effects vary, so our care workers adapt each visit to how you are feeling that day.',
					),
					array(
						'Are your care workers trained in infection control?',
						'Yes. Our carers are trained in infection prevention and follow our hygiene procedures. Your cancer team can advise on any extra precautions.',
					),
				),
			),
			'nursing-care' => array(
				'title' => 'Clinically Overseen Nursing Care at Home',
				'intro' => array(
					'When a health condition requires clinical skill alongside daily personal care, having registered nursing oversight at home can be reassuring.',
				),
				'sections' => array(
					array(
						// Two labelled points (client, Nov 2026: as two long ticked sentences it "looks a bit complex"). Same facts, shorter, and "RN" spelt out.
						'heading' => 'Personal Care or Nursing Care?',
						'paras' => array(),
						'items' => array(
							array(
								'Personal care',
								'Everyday support such as washing, dressing, mobility and medication prompts, from trained care assistants.',
							),
							array(
								'Nursing care',
								'Clinical tasks such as wound management, PEG feeding, complex medication or airway care, from a registered nurse or from complex care workers a nurse has trained and signed off.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Do you work alongside NHS District Nurses?',
						'Yes. Many of our clients receive daily personal care from Continuity of Care Services while their NHS District Nurse visits for specific clinical procedures, and we coordinate closely with them.',
					),
					array(
						'How do I know if I need nursing care or personal care?',
						'We can talk through what help you’re looking for in a free consultation. For advice on your health needs, ask your GP or nurse.',
					),
					// One funding question (client, Nov 2026: "combine?"). It joins what was a section of its own, "Understanding NHS funding for nursing care", to the general answer every service page ends on, which this replaces here. Same facts as both.
					array(
						'How can nursing care be paid for?',
						'Some people with complex health needs may get funding from the NHS through Continuing Healthcare (CHC). The NHS decides this after an assessment, so ask your GP, nurse or social worker. Your council can tell you whether it may help with other care. Our Costs page lists every rate.',
					),
				),
			),
			'cerebral-palsy-care' => array(
				'title' => 'Person-Centred Cerebral Palsy Care at Home',
				'intro' => array(
					'Cerebral palsy affects every person differently, from subtle movement challenges to complex physical and communication needs. We reject one-size-fits-all care, designing lifelong, empowering support around your individual strengths and aspirations.',
				),
				'sections' => array(
					array(
						'heading' => 'Coordinated, Empowering Support',
						'paras' => array(
							'In line with CQC <a href="https://www.legislation.gov.uk/uksi/2014/2936/regulation/9">Regulation 9 (Person-centred care)</a> and NHS multidisciplinary principles, we coordinate closely with your physiotherapists, occupational therapists, and speech and language therapists to support:',
						),
						'items' => array(
							array(
								'Safe mobility and posture',
								'Help with hoists, standing frames, wheelchairs, and splints.',
							),
							array(
								'Communication',
								'Respecting your communication methods, including AAC devices and eye-gaze technology.',
							),
							array(
								'Personal care and nutrition',
								'Discreet personal care, assistance with eating, or PEG feeding where required.',
							),
							array(
								'Active living',
								'Supporting work, study, travel, hobbies, and social independence.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Do you support adults transitioning from children’s services?',
						'Yes. We work closely with young adults and their families to support the move into adult life.',
					),
					array(
						'Will my care team be trained on my specific mobility equipment?',
						'Yes. Every care worker is trained specifically on your equipment and transfer plans before supporting you.',
					),
				),
			),
			'spinal-injury-care' => array(
				'title' => 'Specialist Spinal Injury Care for Active Living at Home',
				'intro' => array(
					'Returning home after a spinal cord injury (SCI) requires both clinical precision and a positive, enabling mindset. Our specialist spinal injury teams give you trained support, so you can focus on living an active, independent life.',
				),
				'sections' => array(
					array(
						'heading' => 'Clinical Competencies We Support',
						'paras' => array(
							'Our care workers receive bespoke, clinically signed-off training tailored to your exact level of injury:',
						),
						'items' => array(
							array(
								'Bowel and bladder management',
								'Catheter care, intermittent catheterisation, and established bowel routines.',
							),
							array(
								'Autonomic dysreflexia',
								// Client, Dec 2026: named as a condition we support, so said in plain words here.
								'Your carers learn your usual triggers and the plan your clinical team has set for an episode, and follow it. Your spinal team can explain the condition and its signs.',
							),
							array(
								'Skin integrity and positioning',
								'Regular turning schedules and vigilant pressure-area care.',
							),
							array(
								'Respiratory and mobility support',
								'Assisting with ventilators, cough assist devices, transfers, and physiotherapy exercises.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'Do you work with case managers?',
						'Yes. We regularly partner with specialist SCI case managers, NHS spinal units, and multidisciplinary rehabilitation teams.',
					),
					array(
						'Can my care worker drive my adapted vehicle?',
						'Yes, where required, we can match you with care workers who hold a clean UK driving licence and are insured to drive your WAV.',
					),
				),
			),
			'brain-injury-care' => array(
				'title' => 'Tailored Brain Injury Care & Rehabilitation at Home',
				'intro' => array(
					'Adjusting to life after a traumatic or acquired brain injury (ABI) takes time, structure, and specialist understanding. Whether you are transitioning home from a neurorehabilitation unit or managing long-term cognitive and physical effects, we walk alongside you every step of the way.',
				),
				'sections' => array(
					array(
						'heading' => 'How We Support ABI Survivors',
						'paras' => array(),
						'items' => array(
							array(
								'Structured daily routines',
								'Your rehabilitation team plans your routines; we help you follow them each day, with gentle prompting and memory strategies.',
							),
							array(
								'Fatigue management',
								'Pacing the day around your energy, in line with your rehabilitation team’s advice.',
							),
							array(
								'Community reintegration',
								'Rebuilding confidence with shopping, public transport, hobbies, and socialising.',
							),
							array(
								'Rehab teamwork',
								'Working hand-in-hand with neuro-physiotherapists, occupational therapists, neuropsychologists, case managers and any other multidisciplinary teams, to support the goals you’ve set.',
							),
						),
					),
				),
				'faqs' => array(
					array(
						'How do you handle behavioural or emotional changes after a brain injury?',
						'Our teams are trained in positive, non-confrontational de-escalation and cognitive support strategies tailored to each individual’s triggers.',
					),
					array(
						'Do you support family members too?',
						'Yes. Brain injury affects the whole family, and our respite and structured daily support help relatives step back into being family members rather than full-time carers.',
					),
				),
			),
		);
	}
	return isset( $copy[ $slug ] ) ? $copy[ $slug ] : array();
}

/**
 * Sentence case for a heading from the pack (house style), keeping acronyms
 * and names: "Two Types of Overnight Care" becomes "Two types of overnight care".
 *
 * @param string $text Heading.
 * @return string
 */
function ccs_sentence_case( $text ) {
	$keep  = array( 'CQC', 'NHS', 'GP', 'GPs', 'ABI', 'PEG', 'RIG', 'NG', 'Parkinson’s', 'Alzheimer’s', 'Kent', 'Maidstone', 'Continuity', 'Makaton', 'I' );
	$words = explode( ' ', (string) $text );
	foreach ( $words as $i => $word ) {
		$bare = trim( $word, '.,:;?!()&' );
		if ( in_array( $bare, $keep, true ) || ( strlen( $bare ) > 1 && strtoupper( $bare ) === $bare && preg_match( '/[A-Z]/', $bare ) ) ) {
			continue;
		}
		$words[ $i ] = 0 === $i ? $word : mb_strtolower( $word );
	}
	return implode( ' ', $words );
}
