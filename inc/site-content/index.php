<?php
/**
 * The site's starting content: every page, service, area and article, the
 * photos they use and the three menus.
 *
 * The text of each one is in its own file beside this, by type and address:
 * page/faqs.php, service/respite-care.php and so on. The first line of those
 * files stops them being opened directly on the live site; the rest is the
 * text as WordPress stores it. {home} stands for the site's own address.
 *
 * This fills in a new site once (CCS_Theme_Activation). On a site that is
 * already set up, change the words in WordPress: edits here don't reach it.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'categories' => array(
		'from-the-team' => 'From the team',
		'news' => 'News',
	),
	'posts' => array(
		'page:privacy-policy' => array(
			'title' => 'Privacy Policy',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-content-page.php',
			),
		),
		'page:switch-to-us' => array(
			'title' => 'Switching your home care',
			'meta' => array(
				'_ccs_seo_phrase' => 'switching home care providers',
				'_wp_page_template' => 'page-templates/template-switch.php',
				'ccs_meta_description' => 'Changing home care provider? Talk to our Maidstone office first, before giving notice. We plan the start date around the care you have now.',
				'ccs_seo_title' => 'Switching home care providers in Kent',
			),
		),
		'page:costs-and-funding' => array(
			'title' => 'Costs and funding',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care costs per hour',
				'_wp_page_template' => 'page-templates/template-costs.php',
				'ccs_meta_description' => 'Home care from £36.38 an hour, sleep-in nights from £242.49 and waking nights from £323. What affects the price, and the ways care can be paid for.',
				'ccs_page_heading' => 'What home care costs',
				'ccs_page_intro' => 'Our published rates, what affects them, and the ways care can be paid for.',
				'ccs_seo_title' => 'Home care costs per hour in Kent',
			),
		),
		'location:ashford' => array(
			'title' => 'Home Care in Ashford',
			'excerpt' => 'A small, regular team matched to you, for Ashford and its neighbourhoods.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Ashford Kent',
				'location_areas_covered' => 'Kennington
Willesborough
Kingsnorth
Singleton
Repton Park',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Ashford',
				'location_latitude' => '51.1465',
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'William Harvey Hospital, Ashford',
						'group_contact' => '24-hour A&E, with an urgent treatment centre for minor injuries from 8am to midnight.
01233 633331',
					),
					array(
						'group_name' => 'Involve Kent carers’ support',
						'group_contact' => 'For anyone looking after a relative or friend in east Kent.
0330 320 4444',
					),
					array(
						'group_name' => 'Pilgrims Hospices',
						'group_contact' => 'Hospices in Ashford, Canterbury and Thanet.
01233 504 133',
					),
					array(
						'group_name' => 'Age UK Hythe, Lyminge and Ashford',
						'group_contact' => 'Information, advice and local services for older people.
01303 269602, Monday to Friday, 9am to 3:30pm',
					),
				),
				'location_longitude' => '0.875',
				'location_postcode_area' => 'TN',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Ashford',
			),
		),
		'location:herne-bay' => array(
			'title' => 'Home Care in Herne Bay',
			'excerpt' => 'Always carers you know, in Herne Bay and along the north Kent coast.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Herne Bay',
				'location_areas_covered' => 'Herne
Beltinge
Greenhill
Studd Hill
Hampton',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Herne Bay',
				'location_latitude' => '51.373',
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Herne Bay Urgent Treatment Centre',
						'group_contact' => 'At Queen Victoria Memorial Hospital. For minor injuries and illness, daily 8am to 8pm. The nearest 24-hour A&E departments are in Margate and Ashford.
01227 594756',
					),
					array(
						'group_name' => 'Involve Kent carers’ support',
						'group_contact' => 'For anyone looking after a relative or friend in east Kent.
0330 320 4444',
					),
					array(
						'group_name' => 'Pilgrims Hospices',
						'group_contact' => 'Hospices in Ashford, Canterbury and Thanet.
01233 504 133',
					),
					array(
						'group_name' => 'Age UK Herne Bay and Whitstable',
						'group_contact' => 'Information, advice and local services for older people.
01227 749570',
					),
				),
				'location_longitude' => '1.128',
				'location_postcode_area' => 'CT',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Herne Bay',
			),
		),
		'location:whitstable' => array(
			'title' => 'Home Care in Whitstable',
			'excerpt' => 'Carers you get to know, in Whitstable, Tankerton and Chestfield.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Whitstable',
				'location_areas_covered' => 'Tankerton
Chestfield
Swalecliffe
Seasalter',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Whitstable',
				'location_latitude' => '51.3604',
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Estuary View Urgent Treatment Centre, Whitstable',
						'group_contact' => 'For minor injuries and illness, daily 8am to 8pm. The nearest 24-hour A&E departments are in Margate and Ashford.
01227 284309',
					),
					array(
						'group_name' => 'Involve Kent carers’ support',
						'group_contact' => 'For anyone looking after a relative or friend in east Kent.
0330 320 4444',
					),
					array(
						'group_name' => 'Pilgrims Hospices',
						'group_contact' => 'Hospices in Ashford, Canterbury and Thanet.
01233 504 133',
					),
					array(
						'group_name' => 'Age UK Herne Bay and Whitstable',
						'group_contact' => 'Information, advice and local services for older people.
01227 749570',
					),
				),
				'location_longitude' => '1.025',
				'location_postcode_area' => 'CT',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Whitstable',
			),
		),
		'location:paddock-wood' => array(
			'title' => 'Home Care in Paddock Wood',
			'excerpt' => 'A consistent, matched team of carers for Paddock Wood and the villages nearby.',
			'meta' => array(
				'_ccs_seo_phrase' => 'care at home Paddock Wood',
				'location_areas_covered' => 'Five Oak Green
Brenchley
Matfield',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Paddock Wood',
				'location_latitude' => '51.1822',
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Tunbridge Wells Hospital, Pembury',
						'group_contact' => 'Has an emergency department (A&E).
01892 823535',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Hospice in the Weald',
						'group_contact' => 'Maidstone Road, Pembury. Advice by phone 24 hours a day on 01892 820515.
01892 820500',
					),
					array(
						'group_name' => 'Age UK Tunbridge Wells',
						'group_contact' => 'Information, advice and local services for older people.
01892 522591',
					),
				),
				'location_longitude' => '0.3889',
				'location_postcode_area' => 'TN',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Paddock Wood',
			),
		),
		'location:thanet' => array(
			'title' => 'Home Care in Thanet: Margate, Ramsgate and Broadstairs',
			'excerpt' => 'Carers across Thanet, in Margate, Ramsgate, Broadstairs and the towns between them.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Thanet',
				'location_areas_covered' => 'Margate
Ramsgate
Broadstairs
Cliftonville
Westgate-on-Sea
Birchington
Minster',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Margate, Ramsgate and Broadstairs',
				'location_latitude' => '51.36',
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Queen Elizabeth The Queen Mother Hospital, Margate',
						'group_contact' => '24-hour A&E, with an urgent treatment centre for minor injuries from 8am to midnight.
01843 225544',
					),
					array(
						'group_name' => 'Involve Kent carers’ support',
						'group_contact' => 'For anyone looking after a relative or friend in east Kent.
0330 320 4444',
					),
					array(
						'group_name' => 'Pilgrims Hospices',
						'group_contact' => 'Hospices in Ashford, Canterbury and Thanet.
01233 504 133',
					),
					array(
						'group_name' => 'Age UK Thanet',
						'group_contact' => 'Information, advice and local services for older people.
01843 223881',
					),
				),
				'location_longitude' => '1.39',
				'location_postcode_area' => 'CT',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Thanet',
			),
		),
		'location:medway' => array(
			'title' => 'Home Care in Medway',
			'excerpt' => 'Carers across Medway, in Chatham, Gillingham, Rochester, Strood and Rainham.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Medway',
				'location_areas_covered' => 'Chatham
Gillingham
Rochester
Strood
Rainham
Walderslade',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Medway',
				'location_latitude' => '51.379',
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Medway Council adult social care',
						'group_contact' => 'To ask for a care needs assessment. Medway has its own council, separate from Kent County Council.
01634 334 466, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Medway Maritime Hospital, Gillingham',
						'group_contact' => 'Emergency department open 24 hours a day.
01634 830000',
					),
					array(
						'group_name' => 'Carers First Medway',
						'group_contact' => 'For unpaid carers supporting someone in Medway.
0300 303 1555',
					),
					array(
						'group_name' => 'Wisdom Hospice',
						'group_contact' => 'High Bank, Rochester.
01634 984024, 9am to 5pm',
					),
					array(
						'group_name' => 'Age UK advice line',
						'group_contact' => 'Advice for older people, their families and carers.
0800 169 6565',
					),
				),
				'location_longitude' => '0.528',
				'location_postcode_area' => 'ME',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Medway',
			),
		),
		'service:companionship-care' => array(
			'title' => 'Companionship Care',
			'excerpt' => 'A regular visit from a carer you get to know, for a cup of tea and a chat, a walk or a trip out, and help with shopping and appointments.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'How do you match companions?',
						'answer' => 'During your free assessment, we learn about your personality, hobbies, and background so we can introduce someone we think you’ll enjoy spending time with.',
					),
					array(
						'question' => 'Can companionship be combined with housework?',
						'answer' => 'Yes, visits can include a mix of social time, light housekeeping, and meal preparation. Our carers help keep things tidy, but they are not professional cleaners.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:palliative-care' => array(
			'title' => 'Palliative Care',
			'excerpt' => 'Care at home for someone with a life-limiting illness: help with washing, moving and staying comfortable, alongside your nurses and doctors, and support for the family.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Is palliative care only for the final days of life?',
						'answer' => 'Not necessarily. It may begin much earlier. Your GP or hospice team can explain what it could mean for you.',
					),
					array(
						'question' => 'Who decides on medicines and treatment?',
						'answer' => 'Your GP, nurses and hospice team. They plan your treatment and prescribe your medicines; our care workers follow that plan and tell them about any changes they notice.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
				'service_meta_description' => 'Palliative care at home in Kent for someone with a life-limiting illness: help with washing, moving and staying comfortable, and support for the family.',
				'service_seo_title' => 'Palliative and end of life care at home in Kent',
			),
		),
		'service:overnight-care' => array(
			'title' => 'Overnight Care',
			'excerpt' => 'A carer in your home through the night. They can sleep there and get up when you need them, or stay awake all night to help with the toilet, turning or medication.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'What do we need to provide for a sleeping night carer?',
						'answer' => 'Just a private, comfortable bed and access to bathroom facilities.',
					),
					array(
						'question' => 'Can we book overnight care just a few nights a week?',
						'answer' => 'Yes. Overnight care can be arranged as a one-off, a few nights a week to give family carers a break, or every night.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:continuous-care' => array(
			'title' => 'Continuous Care',
			'excerpt' => 'Care around the clock, where overnight care covers the night alone. A small team of carers takes it in shifts, so someone is with you day and night.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'How does continuous care compare to a care home?',
						'answer' => 'Unlike a care home where staff divide their time between many residents, continuous care offers dedicated 1-to-1 attention built entirely around your personal timetable.',
					),
					array(
						'question' => 'What’s the difference between 24-hour care and live-in care?',
						'answer' => 'They sound alike, but they work very differently. With 24-hour care, a small team of carers takes turns in shifts, so someone is with you day and night. At night they can stay awake, or sleep in your home and get up if you need them. Every shift is paid, which is why it can cost more. This is the care we provide. With live-in care, one carer moves into the home for a week or more. They aren’t working all 24 hours: they work for part of each day, around your routine, and need a proper break each day and a full night’s sleep. The family provides a private bedroom and usually meals. We don’t offer live-in care. Which suits you depends on the help needed, and a GP or social worker can advise. We’re happy to talk it through with you, even if what you need turns out to be something we don’t provide.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:disability-care' => array(
			'title' => 'Disability Care',
			'excerpt' => 'Support for children and adults with a physical disability, a learning disability or autism: personal care, help with moving and equipment, daily routines and getting out.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Do you support communication aids or Makaton?',
						'answer' => 'Yes. We tailor our communication to your exact preferences, including assistive technology, visual aids, and non-verbal cues.',
					),
					array(
						'question' => 'Can my family be involved in creating my care plan?',
						'answer' => 'Yes, as much or as little as you choose. You are always at the centre of every decision.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:personal-care' => array(
			'title' => 'Personal Care',
			'excerpt' => 'Help with washing, dressing and getting ready for the day, given with patience and respect for how you like things done.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Can I request a female or male care worker?',
						'answer' => 'Yes. Tell us what you’d prefer, and we’ll do our best to match it.',
					),
					array(
						'question' => 'Are your care workers trained in safe moving and handling?',
						'answer' => 'Yes. All staff complete accredited moving, handling, and hoist training before supporting people.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:elderly-care' => array(
			'title' => 'Elderly Care',
			'excerpt' => 'Care at home for older people, from a little help each week to support every day, so home stays home.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'My parent is reluctant to accept help, how do we start?',
						'answer' => 'Some families start with a weekly visit for company or housework, so trust can build first. If you’re worried about their health or safety, a GP or the council can advise.',
					),
					array(
						'question' => 'Can family members stay updated on visits?',
						'answer' => 'Yes. With your loved one’s consent, we provide clear communication and regular care plan updates.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
				'service_seo_title' => 'Elderly care at home in Kent',
			),
		),
		'service:long-term-care' => array(
			'title' => 'Long-term Care',
			'excerpt' => 'Ongoing care at home for a condition that is not going away, from carers who stay with you as needs change.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'What happens if my needs become more complex over time?',
						'answer' => 'Because we offer everything from everyday visiting care to specialist condition-led and continuous care, you may be able to stay with us as things change. We’d talk it through with you first.',
					),
					array(
						'question' => 'How often is my care plan reviewed?',
						'answer' => 'Your care plan is a live document. As your needs change, we update it with you, and you can ask for a review at any time.',
					),
					array(
						'question' => 'What is a care plan, and why does it matter?',
						'answer' => 'It is more than paperwork. Your care plan sets out how you like things done, your routines, your health needs and what matters to you, so every carer who visits knows you and supports you the same way, without you having to explain yourself each time.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:younger-adults-care' => array(
			'title' => 'Support for Younger Adults',
			'excerpt' => 'Care and support for adults of working age, built around the life you want to lead, at home and out and about.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Can I use Direct Payments or a Personal Health Budget?',
						'answer' => 'You may be able to. Ask the council or NHS team that arranges it what it can be used for. For help at work, see Access to Work on GOV.UK.',
					),
					array(
						'question' => 'Can I choose who supports me?',
						'answer' => 'Yes. We involve you directly in matching your support workers so you feel completely comfortable.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:dementia-care' => array(
			'title' => 'Dementia Care',
			'excerpt' => 'Care at home for people living with dementia, from familiar carers who keep to the routines that help.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'What if my loved one becomes anxious or refuses care?',
						'answer' => 'Our dementia-trained care workers use calm validation, distraction, and unhurried communication techniques to help someone feel calmer. If the changes are new or worrying, speak to their GP.',
					),
					array(
						'question' => 'Do you support all types of dementia?',
						'answer' => 'Yes, including Alzheimer’s disease, vascular dementia, Lewy body dementia, and frontotemporal dementia.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
				'service_seo_title' => 'Dementia care at home in Kent',
			),
		),
		'service:stroke-care' => array(
			'title' => 'Stroke Care',
			'excerpt' => 'Support at home after a stroke, helping with daily life and with the exercises and routines set by your therapists.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Can care start the day my loved one leaves hospital?',
						'answer' => 'It depends on finding the right carers, so tell us as early as you can. We can speak to the hospital discharge team, and the ward can tell you what other help may be available.',
					),
					array(
						'question' => 'Can we reduce care hours as recovery progresses?',
						'answer' => 'Usually, yes. We review your care plan with you as things change, and your stroke team can advise on your recovery.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:parkinsons-care' => array(
			'title' => 'Parkinson’s Care',
			'excerpt' => 'Care at home for people living with Parkinson’s, with visits planned around the times medication is prescribed and support that changes as the condition does.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Can visit times be matched strictly to medication schedules?',
						'answer' => 'We plan visits around medication times as closely as we can. Ask your Parkinson’s nurse or pharmacist what to do if a dose is ever late.',
					),
					array(
						'question' => 'Do you work alongside Parkinson’s Nurse Specialists?',
						'answer' => 'Yes. With your consent, we communicate closely with your Parkinson’s nurse, GP, and physiotherapist.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:cancer-care' => array(
			'title' => 'Cancer Care',
			'excerpt' => 'Care at home during and after cancer treatment, for the practical things and for the days when energy is low.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Can cancer care be flexible around good days and bad days?',
						'answer' => 'Yes. We understand treatment side effects vary, so our care workers adapt each visit to how you are feeling that day.',
					),
					array(
						'question' => 'Are your care workers trained in infection control?',
						'answer' => 'Yes. Our carers are trained in infection prevention and follow our hygiene procedures. Your cancer team can advise on any extra precautions.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:nursing-care' => array(
			'title' => 'Nursing Care',
			'excerpt' => 'Clinical care at home, planned and overseen by nurses, for people whose health needs go beyond everyday support.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Do you work alongside NHS District Nurses?',
						'answer' => 'Yes. Many of the people we support receive daily personal care from Continuity of Care Services while their NHS District Nurse visits for specific clinical procedures, and we coordinate closely with them.',
					),
					array(
						'question' => 'How do I know if I need nursing care or personal care?',
						'answer' => 'We can talk through what help you’re looking for in a free consultation. For advice on your health needs, ask your GP or nurse.',
					),
					array(
						'question' => 'How can nursing care be paid for?',
						'answer' => 'Some people with complex health needs may get funding from the NHS through Continuing Healthcare (CHC). The NHS decides this after an assessment, so ask your GP, nurse or social worker. Your council can tell you whether it may help with other care. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:cerebral-palsy-care' => array(
			'title' => 'Cerebral Palsy Care',
			'excerpt' => 'Support at home for children and adults with cerebral palsy, shaped around what each person can do and wants to do.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Do you support adults transitioning from children’s services?',
						'answer' => 'Yes. We work closely with young adults and their families to support the move into adult life.',
					),
					array(
						'question' => 'Will my care team be trained on my specific mobility equipment?',
						'answer' => 'Yes. Every care worker is trained specifically on your equipment and transfer plans before supporting you.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:spinal-injury-care' => array(
			'title' => 'Spinal Injury Care',
			'excerpt' => 'Care at home after a spinal injury, from carers trained for the clinical and practical help it calls for.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Do you work with case managers?',
						'answer' => 'Yes. We regularly partner with specialist SCI case managers, NHS spinal units, and multidisciplinary rehabilitation teams.',
					),
					array(
						'question' => 'Can my care worker drive my adapted vehicle?',
						'answer' => 'Yes, where required, we can match you with care workers who hold a clean UK driving licence and are insured to drive your WAV.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:brain-injury-care' => array(
			'title' => 'Brain Injury Care',
			'excerpt' => 'Support at home after a brain injury, patient and consistent, working with the rehabilitation team’s plan.',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'How do you handle behavioural or emotional changes after a brain injury?',
						'answer' => 'Our teams are trained in positive, non-confrontational de-escalation and cognitive support strategies tailored to each individual’s triggers.',
					),
					array(
						'question' => 'Do you support family members too?',
						'answer' => 'Yes. Brain injury affects the whole family, and our respite and structured daily support help relatives step back into being family members rather than full-time carers.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'page:home' => array(
			'title' => 'Home',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Maidstone',
				'_wp_page_template' => 'page-templates/template-homepage.php',
				'ccs_meta_description' => 'Home care for children and adults in Maidstone and across Kent. A small, matched team of carers you\'ll get to know. CQC regulated.',
				'ccs_seo_title' => 'Home Care in Maidstone & Kent',
			),
		),
		'page:resources' => array(
			'title' => 'Resources',
		),
		'page:about-home-care-maidstone' => array(
			'title' => 'About Home Care Maidstone',
			'photo' => 'assets/images/site-photos-extra/client-summer-party-laineys-care-farm.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'Continuity of Care Services',
				'_wp_page_template' => 'page-templates/template-about.php',
				'ccs_meta_description' => 'Continuity of Care Services: family-run home care in Maidstone, rated Good by the CQC, with a small, matched team for adults and children across Kent.',
				'ccs_page_heading' => 'About us',
				'ccs_page_intro' => 'We\'re a Kent home care provider built around one idea: you should know the people who come into your home, and they should know you.',
				'ccs_seo_title' => 'About us: family-run home care in Maidstone',
			),
		),
		'page:home-care-services-kent' => array(
			'title' => 'Home Care Services Kent',
			'photo' => 'assets/images/site-photos/services-hero-desktop.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care in Kent',
				'_wp_page_template' => 'page-templates/template-services.php',
				'ccs_meta_description' => 'Home care in Kent from a small, matched team: everyday help, respite, overnight, nursing and complex care across Maidstone and Kent. Rated Good by the CQC.',
				'ccs_page_heading' => 'Home care services in Kent',
				'ccs_page_intro' => 'From everyday help at home to complex and specialist care, across Maidstone and Kent.',
				'ccs_seo_title' => 'Home care services in Kent',
			),
		),
		'page:who-youll-meet' => array(
			'title' => 'Who You\'ll Meet',
			'photo' => 'assets/images/site-photos-extra/caregiver-supporting-patient.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'Continuity of Care Services team',
				'_wp_page_template' => 'page-templates/template-team.php',
				'ccs_meta_description' => 'Meet the real people behind your care — our Kent-based team, from registered manager to field care supervisors. Real names, real photos.',
				'ccs_page_heading' => 'Who you\'ll meet',
				'ccs_page_intro' => 'The people behind your care, with real names and real faces. You should know who is walking through your door.',
				'ccs_seo_title' => 'Who You\'ll Meet',
			),
		),
		'page:contact-us' => array(
			'title' => 'Contact Us',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-contact.php',
				'ccs_meta_description' => 'Get in touch with Continuity of Care Services. Call 01622 809 881 or book a free care consultation online — Maidstone and Kent.',
				'ccs_page_heading' => 'Contact us',
				'ccs_page_intro' => 'Tell us what you need and we\'ll arrange a call or a visit. No pressure, no obligation.',
				'ccs_seo_title' => 'Contact Us',
			),
		),
		'page:news-and-updates' => array(
			'title' => 'News &amp; Updates',
		),
		'page:cqc-and-our-care' => array(
			'title' => 'CQC and Our Care',
			'photo' => 'assets/images/site-photos/client-easter-activity.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'Continuity of Care Services CQC',
				'_wp_page_template' => 'page-templates/template-cqc.php',
				'ccs_meta_description' => 'Continuity of Care Services is rated Good by the CQC (report published 6 December 2023). See our rating for each of the five questions and the full report.',
				'ccs_seo_title' => 'Continuity of Care Services: CQC rated Good',
			),
		),
		'page:getting-started' => array(
			'title' => 'Getting Started',
			'meta' => array(
				'_ccs_seo_phrase' => 'how to arrange home care',
				'_wp_page_template' => 'page-templates/template-getting-started.php',
				'ccs_meta_description' => 'How to arrange home care: a free call to our Maidstone office, a free visit at home, a care plan written with you, and your carers introduced first.',
				'ccs_seo_title' => 'How to arrange home care in Maidstone and Kent',
			),
		),
		'page:careers' => array(
			'title' => 'Careers',
			'photo' => 'assets/images/site-photos/team-celebration-flowers-party-hats.webp',
			'share_photo' => 'assets/images/share/share-careers.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'care jobs Maidstone',
				'_wp_page_template' => 'page-templates/template-careers.php',
				'ccs_meta_description' => 'Care jobs in Maidstone and Kent with paid training, paid travel time and the same people each week. No experience needed. See our current vacancies.',
				'ccs_page_heading' => 'Care jobs in Maidstone and Kent',
				'ccs_page_intro' => 'Flexible hours, proper training, and enough time to do the job well.',
				'ccs_seo_title' => 'Care jobs in Maidstone and Kent',
			),
		),
		'page:terms-and-conditions' => array(
			'title' => 'Terms &amp; Conditions',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-content-page.php',
			),
		),
		'page:accessibility-statement' => array(
			'title' => 'Accessibility Statement',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-content-page.php',
			),
		),
		'page:cookies' => array(
			'title' => 'Cookie Policy',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-content-page.php',
			),
		),
		'service:domiciliary-care' => array(
			'title' => 'Domiciliary Care',
			'excerpt' => 'Unhurried help with everyday tasks at home in Maidstone and across Kent, from carers who come back to you visit after visit.',
			'photo' => 'assets/images/site-photos-extra/domiciliary-care-birthday-at-home.webp',
			'share_photo' => 'assets/images/share/share-domiciliary-care.webp',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Is domiciliary care the same as home care?',
						'answer' => 'Yes. Domiciliary care is the formal term used by the NHS, local authorities, and the CQC for visiting home care.',
					),
					array(
						'question' => 'Can domiciliary care be increased if my needs change?',
						'answer' => 'Usually, yes. We review your care plan with you, and can talk through more visits, overnight care or continuous care.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'service:respite-care' => array(
			'title' => 'Respite Care',
			'excerpt' => 'Respite care in Maidstone and across Kent, for a few hours or a few days. A carer steps in so you can rest, and meets the person you care for beforehand.',
			'photo' => 'assets/images/site-photos-extra/respite-care-day-out-at-the-castle.webp',
			'share_photo' => 'assets/images/share/share-respite-care.webp',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'How much notice do you need for respite care?',
						'answer' => 'We recommend getting in touch as early as you can. We match carers to the person they will support and introduce them before your break, and that takes time.',
					),
					array(
						'question' => 'Can I get help paying for respite care?',
						'answer' => 'You may be able to. It’s worth asking your local council about a carer’s assessment, and what help it offers with breaks.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
				'service_meta_description' => 'Respite care at home in Maidstone and Kent, for a few hours or a few days. A carer steps in so you can rest, and meets the person you care for beforehand.',
			),
		),
		'service:complex-care' => array(
			'title' => 'Complex Care',
			'excerpt' => 'Complex care at home in Maidstone and across Kent, including epilepsy care, PEG feeding and mobility support. A trained team works closely with your family and your healthcare team.',
			'photo' => 'assets/images/site-photos/ccs-complex-care-maidstone-24-7.webp',
			'meta' => array(
				'service_faqs' => array(
					array(
						'question' => 'Do you support people with motor neurone disease?',
						'answer' => 'Yes. As motor neurone disease progresses, care often moves from everyday help to complex care, such as support with feeding tubes and breathing equipment. We plan it with you and your specialist team, and change it as your needs change.',
					),
					array(
						'question' => 'How are care workers trained for complex care?',
						'answer' => 'Every care worker undergoes bespoke clinical training specific to the person, and competency sign-off by a qualified clinical lead before working independently.',
					),
					array(
						'question' => 'Can complex care be funded through Continuing Healthcare (CHC)?',
						'answer' => 'It may be. The NHS decides after an assessment, and not everyone qualifies. Your GP, nurse or social worker is the best person to ask.',
					),
					array(
						'question' => 'How can care be paid for?',
						'answer' => 'Some people pay for their own care. Others may get help from their council, or through Continuing Healthcare (CHC), which is funding from the NHS. The council or the NHS decides, so it’s worth asking them what you might qualify for. Our Costs page lists every rate.',
					),
				),
			),
		),
		'location:maidstone' => array(
			'title' => 'Home Care in Maidstone',
			'excerpt' => 'Home care in Maidstone from a locally based team who know the town and the villages around it, and always with carers you know.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home help Maidstone',
				'ccs_meta_description' => 'Home help and care at home in Maidstone, Bearsted, Loose, Barming, Coxheath and Detling, from a team based in the town, always with carers you know.',
				'ccs_seo_title' => 'Home help and care at home in Maidstone',
				'location_areas_covered' => 'Bearsted
Loose
Barming
Coxheath
Detling
Grove Green
Penenden Heath
Otham',
				'location_county' => 'Kent',
				'location_latitude' => '51.2704',
				'location_local_hospitals' => array(
					array(
						'hospital_name' => 'Maidstone Hospital',
						'hospital_phone' => '',
						'hospital_address' => '',
					),
				),
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Maidstone Hospital',
						'group_contact' => 'Has an emergency department (A&E).
01622 729000',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Heart of Kent Hospice',
						'group_contact' => 'Preston Hall, Aylesford.
01622 792200',
					),
					array(
						'group_name' => 'Age UK Maidstone, Sevenoaks and Tonbridge',
						'group_contact' => 'Information, advice and local services for older people.
01622 753618',
					),
				),
				'location_longitude' => '0.5227',
				'location_postcode_area' => 'ME',
				'location_town' => 'Maidstone',
			),
		),
		'location:west-malling' => array(
			'title' => 'Home Care in West Malling',
			'excerpt' => 'Carers for West Malling and the villages around it, from a team based just down the road in Maidstone.',
			'meta' => array(
				'_ccs_seo_phrase' => 'care at home West Malling',
				'location_areas_covered' => 'Kings Hill
Offham
Leybourne
Ditton
East Malling
Larkfield',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in West Malling',
				'location_latitude' => '51.287',
				'location_local_hospitals' => array(
					array(
						'hospital_name' => 'Maidstone Hospital',
						'hospital_phone' => '',
						'hospital_address' => '',
					),
				),
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Maidstone Hospital',
						'group_contact' => 'Has an emergency department (A&E).
01622 729000',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Heart of Kent Hospice',
						'group_contact' => 'Preston Hall, Aylesford.
01622 792200',
					),
					array(
						'group_name' => 'Age UK Maidstone, Sevenoaks and Tonbridge',
						'group_contact' => 'Information, advice and local services for older people.
01622 753618',
					),
				),
				'location_longitude' => '0.409',
				'location_postcode_area' => 'ME',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'West Malling',
			),
		),
		'location:aylesford' => array(
			'title' => 'Home Care in Aylesford',
			'excerpt' => 'Home care in Aylesford and along the Medway villages, with carers you get to know.',
			'meta' => array(
				'_ccs_seo_phrase' => 'care at home Aylesford',
				'location_areas_covered' => 'Eccles
Ditton
Wouldham
Blue Bell Hill
Walderslade
Larkfield',
				'location_county' => 'Kent',
				'location_latitude' => '51.3009',
				'location_local_hospitals' => array(
					array(
						'hospital_name' => 'Maidstone Hospital',
						'hospital_phone' => '',
						'hospital_address' => '',
					),
				),
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Maidstone Hospital',
						'group_contact' => 'Has an emergency department (A&E).
01622 729000',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Heart of Kent Hospice',
						'group_contact' => 'Preston Hall, Aylesford.
01622 792200',
					),
					array(
						'group_name' => 'Age UK Maidstone, Sevenoaks and Tonbridge',
						'group_contact' => 'Information, advice and local services for older people.
01622 753618',
					),
				),
				'location_longitude' => '0.4707',
				'location_postcode_area' => 'ME',
				'location_town' => 'Aylesford',
			),
		),
		'location:snodland' => array(
			'title' => 'Home Care in Snodland',
			'excerpt' => 'Carers for Snodland and the villages along the Medway, from a small, consistent local team.',
			'meta' => array(
				'_ccs_seo_phrase' => 'care at home Snodland',
				'location_areas_covered' => 'Halling
Wouldham
Birling
Ryarsh
Burham',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Snodland',
				'location_latitude' => '51.3327',
				'location_local_hospitals' => array(
					array(
						'hospital_name' => 'Maidstone Hospital',
						'hospital_phone' => '',
						'hospital_address' => '',
					),
				),
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Maidstone Hospital and Medway Maritime Hospital',
						'group_contact' => 'Both have an emergency department (A&E). Medway Maritime is in Gillingham.
Maidstone 01622 729000
Medway Maritime 01634 830000',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Heart of Kent Hospice',
						'group_contact' => 'Preston Hall, Aylesford.
01622 792200',
					),
					array(
						'group_name' => 'Age UK Maidstone, Sevenoaks and Tonbridge',
						'group_contact' => 'Information, advice and local services for older people.
01622 753618',
					),
				),
				'location_longitude' => '0.4479',
				'location_postcode_area' => 'ME',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Snodland',
			),
		),
		'location:tonbridge' => array(
			'title' => 'Home Care in Tonbridge',
			'excerpt' => 'A consistent, matched team of carers for Tonbridge and the surrounding villages.',
			'meta' => array(
				'_ccs_seo_phrase' => 'care at home Tonbridge',
				'location_areas_covered' => 'Hildenborough
Leigh
Hadlow
East Peckham
Tudeley
Higham',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Tonbridge',
				'location_latitude' => '51.1931',
				'location_local_hospitals' => array(
					array(
						'hospital_name' => 'Tunbridge Wells Hospital',
						'hospital_phone' => '',
						'hospital_address' => '',
					),
				),
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Tunbridge Wells Hospital, Pembury',
						'group_contact' => 'Has an emergency department (A&E).
01892 823535',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Hospice in the Weald',
						'group_contact' => 'Maidstone Road, Pembury. Advice by phone 24 hours a day on 01892 820515.
01892 820500',
					),
					array(
						'group_name' => 'Age UK Maidstone, Sevenoaks and Tonbridge',
						'group_contact' => 'Information, advice and local services for older people.
01622 753618',
					),
				),
				'location_longitude' => '0.2748',
				'location_postcode_area' => 'TN',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Tonbridge',
			),
		),
		'location:tunbridge-wells' => array(
			'title' => 'Home Care in Tunbridge Wells',
			'excerpt' => 'Carers you’ll get to know, for Royal Tunbridge Wells and the villages around it.',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care Tunbridge Wells',
				'location_areas_covered' => 'Southborough
Rusthall
Pembury
Speldhurst
Langton Green
Sherwood',
				'location_county' => 'Kent',
				'location_heading' => 'Care at home in Tunbridge Wells',
				'location_latitude' => '51.1324',
				'location_local_hospitals' => array(
					array(
						'hospital_name' => 'Tunbridge Wells Hospital',
						'hospital_phone' => '',
						'hospital_address' => '',
					),
				),
				'location_local_support_groups' => array(
					array(
						'group_name' => 'Kent County Council adult social care',
						'group_contact' => 'To ask for a care needs assessment.
03000 41 61 61, Monday to Friday, 9am to 5pm',
					),
					array(
						'group_name' => 'Tunbridge Wells Hospital, Pembury',
						'group_contact' => 'Has an emergency department (A&E).
01892 823535',
					),
					array(
						'group_name' => 'Imago Kent Carers Support',
						'group_contact' => 'For anyone looking after a relative or friend. Commissioned by Kent County Council and the NHS.
0300 011 1965, Monday to Friday, 8:30am to 5pm',
					),
					array(
						'group_name' => 'Hospice in the Weald',
						'group_contact' => 'Maidstone Road, Pembury. Advice by phone 24 hours a day on 01892 820515.
01892 820500',
					),
					array(
						'group_name' => 'Age UK Tunbridge Wells',
						'group_contact' => 'Information, advice and local services for older people.
01892 522591',
					),
				),
				'location_longitude' => '0.2637',
				'location_postcode_area' => 'TN',
				'location_services' => 'respite-care,complex-care',
				'location_town' => 'Tunbridge Wells',
			),
		),
		'post:proud-to-be-a-nurse-maidstone' => array(
			'title' => 'Why I am proud to be a nurse',
			'excerpt' => 'Thirty-five years of dedicated care have led to a profound reflection on the privilege of shared compassion and experiencing life-changing moments.',
			'date' => '2021-05-13 09:00:00',
			'category' => 'from-the-team',
			'photo' => 'assets/images/site-photos-extra/article-nurse-training-session.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'nurse in home care',
			),
		),
		'post:the-right-person-makes-the-difference' => array(
			'title' => 'The right person makes the difference',
			'excerpt' => 'Human beings, by nature, are a social species. While some individuals enjoy solitude (myself included), extended periods without social interaction can strain both mental and physical well-being.',
			'date' => '2021-06-08 09:00:00',
			'category' => 'from-the-team',
			'photo' => 'assets/images/site-photos-extra/article-friends-on-the-sofa.webp',
		),
		'post:end-of-life-care-experience' => array(
			'title' => 'My first experience of end of life care',
			'excerpt' => 'Back in 2013 I had just started in the care industry working for a company and was approached by a lady who worked at the NHS to support a lady in her own home who was very poorly.',
			'date' => '2021-06-08 10:00:00',
			'category' => 'from-the-team',
			'photo' => 'assets/images/site-photos-extra/caregiver-supporting-patient.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'end of life care experience',
			),
		),
		'post:stay-safe-online-shopping-tips' => array(
			'title' => 'Stay Safe While Shopping Online',
			'excerpt' => 'As Black Friday and the holiday shopping season approach, online scams are on the rise.',
			'date' => '2024-11-27 12:43:42',
			'category' => 'news',
			'photo' => 'assets/images/site-photos-extra/cyber-safe-with-ccs.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'online scams older people',
			),
		),
		'post:signs-elderly-parent-needs-help' => array(
			'title' => 'Noticed changes in a parent over Christmas? Signs they may need help at home',
			'excerpt' => 'Spent Christmas with a parent and noticed things have changed? The signs they may need help at home, and what to do next.',
			'date' => '-2 minutes',
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'signs elderly parent needs help',
				'ccs_meta_description' => 'Spent Christmas with a parent and noticed things have changed? The signs they may need help at home, and what to do next, from a free assessment to a chat.',
				'ccs_seo_title' => 'Signs an elderly parent needs help at home',
			),
		),
		'post:home-care-or-care-home' => array(
			'title' => 'Home care or a care home? How to decide what’s right',
			'excerpt' => 'What home care and care homes each offer, when each fits, how the costs may differ, and questions that help families decide.',
			'date' => '2027-01-04 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care or care home',
				'ccs_meta_description' => 'Home care or a care home? What each offers, when each fits, how the costs may differ, and the questions that help families decide.',
				'ccs_seo_title' => 'Home care or care home? How to decide',
			),
		),
		'post:health-and-social-care-jobs' => array(
			'title' => 'What jobs can you get with a health and social care qualification?',
			'excerpt' => 'The jobs a health and social care level 2 or level 3 leads to, how far you can progress, and how to start in care without a qualification.',
			'date' => '2027-01-11 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'health and social care level 3 jobs',
				'ccs_meta_description' => 'Studying health and social care? The jobs a level 2 or level 3 leads to, how far you can progress, and how to start in care without a qualification.',
				'ccs_seo_title' => 'Health and social care level 2 and 3 jobs',
			),
		),
		'post:how-much-does-home-care-cost' => array(
			'title' => 'How much does home care cost in Kent? Real examples, and help with paying',
			'excerpt' => 'What home care costs in a typical week, worked out from our published rates, and who to ask about help with paying.',
			'date' => '2027-02-01 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'how much does home care cost',
				'ccs_meta_description' => 'What home care costs in a typical week, from our published rates, and who to ask about help with paying: the council, the NHS and GOV.UK.',
				'ccs_seo_title' => 'How much does home care cost in Kent?',
			),
		),
		'post:finding-a-carer' => array(
			'title' => 'Finding a carer: how to choose a home care agency, and the questions to ask',
			'excerpt' => 'What to check first, the questions worth asking a home care agency, what good care looks like according to the CQC, and what to do if things go wrong.',
			'date' => '2027-03-01 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'finding a carer',
				'ccs_meta_description' => 'How to find a good home care agency: what to check first, the questions worth asking, what good care looks like according to the CQC, and what to do if things go wrong.',
				'ccs_seo_title' => 'Finding a carer: how to choose a home care agency',
			),
		),
		'post:how-to-get-respite-care' => array(
			'title' => 'How to get a break from caring: respite care, a carer’s assessment and a break away',
			'excerpt' => 'If you look after someone, you can ask for help. How a carer’s assessment works, the kinds of respite care, help with the cost, and planning a summer break.',
			'date' => '2027-04-05 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'how to get respite care',
				'ccs_meta_description' => 'If you look after someone, you can ask for help. How a carer\'s assessment works, the kinds of respite care, help with the cost, and planning a summer break.',
				'ccs_seo_title' => 'How to get respite care: a guide for family carers',
			),
		),
		'post:after-a-dementia-diagnosis' => array(
			'title' => 'After a dementia diagnosis: what to do next, and where to find help in Kent',
			'excerpt' => 'Support in Kent after a dementia diagnosis, planning ahead with a lasting power of attorney, money that may help, and help at home.',
			'date' => '2027-05-10 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'what to do after a dementia diagnosis',
				'ccs_meta_description' => 'Just had a dementia diagnosis in the family? Support in Kent, planning ahead with a lasting power of attorney, where to ask about money, and care at home.',
				'ccs_seo_title' => 'What to do after a dementia diagnosis: a family guide',
			),
		),
		'post:hot-weather-older-people' => array(
			'title' => 'Keeping an older relative safe in hot weather',
			'excerpt' => 'How to keep a home cool, prevent dehydration, spot heat exhaustion and heatstroke, and get heat-health alerts for someone over 65.',
			'date' => '2027-06-07 09:00:00',
			'planned' => true,
			'category' => 'from-the-team',
			'meta' => array(
				'_ccs_seo_phrase' => 'how to keep elderly cool in hot weather',
				'ccs_meta_description' => 'How to keep elderly relatives cool in hot weather: keeping the home cool, drinks, the signs of heat exhaustion and heatstroke, and heat-health alerts.',
				'ccs_seo_title' => 'How to keep elderly people cool in hot weather',
			),
		),
		'post:casey-report-care-at-home' => array(
			'title' => 'Bedtime at 7.20pm: what the Casey Commission found about care at home',
			'excerpt' => 'One family’s story from the Casey Commission’s report, four things it found about care at home, and five questions to ask any care company.',
			'date' => '-1 minute',
			'category' => 'from-the-team',
			'photo' => 'assets/images/site-photos/carer-with-older-gentleman-selfie.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'casey commission',
				'ccs_meta_description' => 'One family’s story from the Casey Commission’s report, four things it found about home care, and five questions to ask any care company.',
				'ccs_seo_title' => 'Casey Commission report: what it found about care at home',
			),
		),
		'post:why-care-keelies-story' => array(
			'title' => 'Why care? Keelie’s story',
			'excerpt' => 'What started as “an easy job” became her passion and her career. Our Care Manager on why care is so much more than people think.',
			'category' => 'from-the-team',
			'photo' => 'assets/images/site-photos-extra/keelie-straw-care-farm.webp',
		),
		'page:care-guides' => array(
			'title' => 'Care Guides',
			'parent' => 'resources',
			'photo' => 'assets/images/site-photos-extra/client-creative-activity-autumn-leaves.webp',
			'share_photo' => 'assets/images/share/share-care-guides.webp',
		),
		'page:faqs' => array(
			'title' => 'FAQs',
			'parent' => 'resources',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care questions',
				'_wp_page_template' => 'page-templates/template-faqs.php',
			),
		),
		'page:referral-information' => array(
			'title' => 'Referral Information',
			'parent' => 'resources',
			'meta' => array(
				'_ccs_seo_phrase' => 'home care referrals Kent',
			),
		),
		'page:professional-development' => array(
			'title' => 'Professional Development',
			'parent' => 'careers',
			'meta' => array(
				'_ccs_seo_phrase' => 'paid carer training Kent',
				'ccs_meta_description' => 'Fully funded, paid training: the Care Certificate, health and social care qualifications and clinical skills, with our own training academy in Maidstone.',
				'ccs_seo_title' => 'Paid carer training and career progression',
			),
		),
		'page:current-vacancies' => array(
			'title' => 'Current Vacancies',
			'parent' => 'careers',
			'photo' => 'assets/images/site-photos/careers-midkent-college-fair.webp',
			'share_photo' => 'assets/images/share/share-current-vacancies.webp',
			'meta' => array(
				'_ccs_seo_phrase' => 'care assistant jobs Kent',
				'ccs_page_heading' => 'Current care vacancies',
				'_wp_page_template' => 'page-templates/template-current-vacancies.php',
				'ccs_meta_description' => 'Carer and care assistant vacancies in Maidstone and across Kent. No experience needed: we pay for your Care Certificate training, and refund your DBS check after successful probation.',
				'ccs_seo_title' => 'Care assistant jobs in Maidstone and Kent',
			),
		),
		'page:working-with-us' => array(
			'title' => 'Working with us',
			'parent' => 'careers',
			'meta' => array(
				'_ccs_seo_phrase' => 'working as a carer',
				'ccs_meta_description' => 'What it\'s like to be a carer here: paid travel time, enhanced weekend rates, the same people each week, and shadow shifts until you\'re ready to work alone.',
				'ccs_seo_title' => 'Working as a carer in Kent: pay and support',
			),
		),
		'page:which-care' => array(
			'title' => 'Finding what fits',
			'parent' => 'resources',
			'excerpt' => 'Answer a few short questions and see which kinds of care fit, then talk it through with us for free.',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-care-finder.php',
				'ccs_page_intro' => 'A few short questions. You don’t need to know any care terms.',
			),
		),
		'page:victoria-walker' => array(
			'title' => 'Victoria Walker',
			'parent' => 'who-youll-meet',
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_team_member' => 'victoria-walker',
			),
		),
		'page:amanda-carter' => array(
			'title' => 'Amanda Carter',
			'parent' => 'who-youll-meet',
			'order' => 1,
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_team_member' => 'amanda-carter',
			),
		),
		'page:nikki-mackay' => array(
			'title' => 'Nikki Mackay',
			'parent' => 'who-youll-meet',
			'order' => 2,
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_team_member' => 'nikki-mackay',
			),
		),
		'page:keelie-varney' => array(
			'title' => 'Keelie Varney',
			'parent' => 'who-youll-meet',
			'order' => 3,
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_team_member' => 'keelie-varney',
			),
		),
		'page:shayna-rae-fuller' => array(
			'title' => 'Shayna-Rae Fuller',
			'parent' => 'who-youll-meet',
			'order' => 4,
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_meta_description' => 'Shayna-Rae Fuller is a Field Care Supervisor at Continuity of Care Services, a home care provider in Maidstone, Kent.',
				'ccs_team_member' => 'shayna-rae-fuller',
			),
		),
		'page:jacqueline-ellis' => array(
			'title' => 'Jacqueline Ellis',
			'parent' => 'who-youll-meet',
			'order' => 5,
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_meta_description' => 'Jacqueline Ellis is a Field Care Supervisor at Continuity of Care Services, a home care provider in Maidstone, Kent.',
				'ccs_team_member' => 'jacqueline-ellis',
			),
		),
		'page:magdalena-zoledz' => array(
			'title' => 'Magdalena Zoledz',
			'parent' => 'who-youll-meet',
			'order' => 6,
			'meta' => array(
				'_wp_page_template' => 'page-templates/template-team-member.php',
				'ccs_team_member' => 'magdalena-zoledz',
			),
		),
	),
	'photos' => array(
		'assets/images/site-photos-extra/client-summer-party-laineys-care-farm.webp' => array(
			'title' => 'About Home Care Maidstone',
		),
		'assets/images/site-photos/services-hero-desktop.webp' => array(
			'title' => 'Home Care Services Kent',
		),
		'assets/images/site-photos-extra/caregiver-supporting-patient.webp' => array(
			'title' => 'Who You&#8217;ll Meet',
		),
		'assets/images/site-photos/client-easter-activity.webp' => array(
			'title' => 'CQC and Our Care',
		),
		'assets/images/site-photos/team-celebration-flowers-party-hats.webp' => array(
			'title' => 'Careers',
		),
		'assets/images/share/share-careers.webp' => array(
			'title' => 'Members of the team chatting and laughing together on the sofas',
		),
		'assets/images/site-photos-extra/domiciliary-care-birthday-at-home.webp' => array(
			'title' => 'Domiciliary Care',
		),
		'assets/images/share/share-domiciliary-care.webp' => array(
			'title' => 'A smiling carer taking a selfie with an older gentleman in a cardigan and tie',
		),
		'assets/images/site-photos-extra/respite-care-day-out-at-the-castle.webp' => array(
			'title' => 'Respite Care',
		),
		'assets/images/share/share-respite-care.webp' => array(
			'title' => 'Two women in red life jackets hugging and smiling on a boat',
		),
		'assets/images/site-photos/ccs-complex-care-maidstone-24-7.webp' => array(
			'title' => 'Complex Care',
		),
		'assets/images/site-photos-extra/article-nurse-training-session.webp' => array(
			'title' => 'Why I am proud to be a nurse',
		),
		'assets/images/site-photos-extra/article-friends-on-the-sofa.webp' => array(
			'title' => 'The right person makes the difference',
		),
		'assets/images/site-photos-extra/cyber-safe-with-ccs.webp' => array(
			'title' => 'Stay Safe While Shopping Online',
		),
		'assets/images/site-photos/carer-with-older-gentleman-selfie.webp' => array(
			'title' => 'A carer and an older gentleman',
			'alt' => 'A carer and an older gentleman smiling together at the camera',
		),
		'assets/images/site-photos-extra/keelie-straw-care-farm.webp' => array(
			'title' => 'Keelie at the care farm',
		),
		'assets/images/site-photos-extra/client-creative-activity-autumn-leaves.webp' => array(
			'title' => 'Care Guides',
		),
		'assets/images/share/share-care-guides.webp' => array(
			'title' => 'A hand writing notes on a large sheet of paper with a marker pen',
		),
		'assets/images/site-photos/careers-midkent-college-fair.webp' => array(
			'title' => 'Careers: MidKent College careers stand',
			'alt' => 'Magdalena and Keelie from our team at the Continuity of Care Services careers stand at MidKent College',
		),
		'assets/images/share/share-current-vacancies.webp' => array(
			'title' => 'Members of the team gathered round a care bed during a training session',
		),
	),
	'menus' => array(
		'careers' => array(
			array(
				'label' => '',
				'to' => 'page:careers',
			),
			array(
				'label' => 'Development',
				'to' => 'page:professional-development',
			),
			array(
				'label' => 'Vacancies',
				'to' => 'page:current-vacancies',
			),
			array(
				'label' => '',
				'to' => 'page:working-with-us',
			),
		),
		'footer' => array(
			array(
				'label' => '',
				'to' => 'page:about-home-care-maidstone',
			),
			array(
				'label' => '',
				'to' => 'page:home-care-services-kent',
			),
			array(
				'label' => '',
				'to' => 'page:careers',
			),
			array(
				'label' => '',
				'to' => 'page:faqs',
			),
			array(
				'label' => '',
				'to' => 'page:contact-us',
			),
			array(
				'label' => '',
				'to' => 'page:privacy-policy',
			),
			array(
				'label' => '',
				'to' => 'page:terms-and-conditions',
			),
			array(
				'label' => '',
				'to' => 'page:cookies',
			),
			array(
				'label' => '',
				'to' => 'page:accessibility-statement',
			),
		),
		'primary' => array(
			array(
				'label' => 'Our services',
				'to' => 'page:home-care-services-kent',
				'class' => 'nav-mega nav-mega--services',
			),
			array(
				'label' => 'Types of care',
				'url' => '{home}/services/#everyday',
				'under' => 'Our services',
				'class' => 'nav-heading nav-heading--everyday',
			),
			array(
				'label' => 'Companionship care',
				'to' => 'service:companionship-care',
				'under' => 'Our services',
				'desc' => 'Company, outings and a chat',
				'class' => 'nav-icon-people nav-col-1',
			),
			array(
				'label' => 'Complex care',
				'to' => 'service:complex-care',
				'under' => 'Our services',
				'desc' => 'Clinical care, day and night',
				'class' => 'nav-icon-pulse nav-col-1',
			),
			array(
				'label' => 'Continuous care',
				'to' => 'service:continuous-care',
				'under' => 'Our services',
				'desc' => 'Care around the clock',
				'class' => 'nav-icon-clock nav-col-1',
			),
			array(
				'label' => 'Domiciliary care',
				'to' => 'service:domiciliary-care',
				'under' => 'Our services',
				'desc' => 'Everyday help at home',
				'class' => 'nav-icon-home nav-col-1',
			),
			array(
				'label' => 'Elderly care',
				'to' => 'service:elderly-care',
				'under' => 'Our services',
				'class' => 'nav-icon-cup nav-col-1',
			),
			array(
				'label' => 'Long-term care',
				'to' => 'service:long-term-care',
				'under' => 'Our services',
				'class' => 'nav-icon-clock nav-col-1',
			),
			array(
				'label' => 'Nursing care',
				'to' => 'service:nursing-care',
				'under' => 'Our services',
				'class' => 'nav-icon-badge nav-col-2',
			),
			array(
				'label' => 'Overnight care',
				'to' => 'service:overnight-care',
				'under' => 'Our services',
				'desc' => 'Someone there through the night',
				'class' => 'nav-icon-moon nav-col-2',
			),
			array(
				'label' => 'Palliative care',
				'to' => 'service:palliative-care',
				'under' => 'Our services',
				'desc' => 'Comfort and support at home',
				'class' => 'nav-icon-heart nav-col-2',
			),
			array(
				'label' => 'Personal care',
				'to' => 'service:personal-care',
				'under' => 'Our services',
				'class' => 'nav-icon-shirt nav-col-2',
			),
			array(
				'label' => 'Respite care',
				'to' => 'service:respite-care',
				'under' => 'Our services',
				'desc' => 'A break for family carers',
				'class' => 'nav-icon-cup nav-col-2',
			),
			array(
				'label' => 'Support for younger adults',
				'to' => 'service:younger-adults-care',
				'under' => 'Our services',
				'class' => 'nav-icon-people nav-col-2',
			),
			array(
				'label' => 'Conditions we support',
				'url' => '{home}/services/#condition',
				'under' => 'Our services',
				'class' => 'nav-heading nav-heading--condition',
			),
			array(
				'label' => 'Brain injury care',
				'to' => 'service:brain-injury-care',
				'under' => 'Our services',
				'class' => 'nav-icon-pulse nav-col-3',
			),
			array(
				'label' => 'Cancer care',
				'to' => 'service:cancer-care',
				'under' => 'Our services',
				'class' => 'nav-icon-heart nav-col-3',
			),
			array(
				'label' => 'Cerebral palsy care',
				'to' => 'service:cerebral-palsy-care',
				'under' => 'Our services',
				'class' => 'nav-icon-shield nav-col-3',
			),
			array(
				'label' => 'Dementia care',
				'to' => 'service:dementia-care',
				'under' => 'Our services',
				'class' => 'nav-icon-heart nav-col-3',
			),
			array(
				'label' => 'Disability care',
				'to' => 'service:disability-care',
				'under' => 'Our services',
				'desc' => 'Support for children and adults',
				'class' => 'nav-icon-shield nav-col-4',
			),
			array(
				'label' => 'Parkinson’s care',
				'to' => 'service:parkinsons-care',
				'under' => 'Our services',
				'class' => 'nav-icon-shield nav-col-4',
			),
			array(
				'label' => 'Spinal injury care',
				'to' => 'service:spinal-injury-care',
				'under' => 'Our services',
				'class' => 'nav-icon-pulse nav-col-4',
			),
			array(
				'label' => 'Stroke care',
				'to' => 'service:stroke-care',
				'under' => 'Our services',
				'class' => 'nav-icon-pulse nav-col-4',
			),
			array(
				'label' => '',
				'to' => 'page:costs-and-funding',
				'under' => 'Our services',
				'desc' => 'Our rates and ways to pay',
				'class' => 'nav-secondary',
			),
			array(
				'label' => 'Getting started',
				'to' => 'page:getting-started',
				'under' => 'Our services',
				'desc' => 'How care begins',
				'class' => 'nav-secondary',
			),
			array(
				'label' => 'Areas',
				'archive' => 'location',
				'class' => 'nav-mega nav-mega--areas',
			),
			array(
				'label' => 'Maidstone',
				'to' => 'location:maidstone',
				'under' => 'Areas',
			),
			array(
				'label' => 'Ashford',
				'to' => 'location:ashford',
				'under' => 'Areas',
			),
			array(
				'label' => 'Aylesford',
				'to' => 'location:aylesford',
				'under' => 'Areas',
			),
			array(
				'label' => 'Herne Bay',
				'to' => 'location:herne-bay',
				'under' => 'Areas',
			),
			array(
				'label' => 'Medway',
				'to' => 'location:medway',
				'under' => 'Areas',
			),
			array(
				'label' => 'Paddock Wood',
				'to' => 'location:paddock-wood',
				'under' => 'Areas',
			),
			array(
				'label' => 'Snodland',
				'to' => 'location:snodland',
				'under' => 'Areas',
			),
			array(
				'label' => 'Thanet',
				'to' => 'location:thanet',
				'under' => 'Areas',
			),
			array(
				'label' => 'Tonbridge',
				'to' => 'location:tonbridge',
				'under' => 'Areas',
			),
			array(
				'label' => 'Tunbridge Wells',
				'to' => 'location:tunbridge-wells',
				'under' => 'Areas',
			),
			array(
				'label' => 'West Malling',
				'to' => 'location:west-malling',
				'under' => 'Areas',
			),
			array(
				'label' => 'Whitstable',
				'to' => 'location:whitstable',
				'under' => 'Areas',
			),
			array(
				'label' => 'About us',
				'to' => 'page:about-home-care-maidstone',
			),
			array(
				'label' => 'Who you’ll meet',
				'to' => 'page:who-youll-meet',
				'under' => 'About us',
				'desc' => 'The team behind your care',
			),
			array(
				'label' => 'CQC and our care',
				'to' => 'page:cqc-and-our-care',
				'under' => 'About us',
				'desc' => 'Our rating and inspection report',
			),
			array(
				'label' => '',
				'to' => 'page:resources',
			),
			array(
				'label' => '',
				'to' => 'page:which-care',
				'under' => 'Resources',
			),
			array(
				'label' => 'Care guides',
				'to' => 'page:care-guides',
				'under' => 'Resources',
				'desc' => 'Practical guides for families',
			),
			array(
				'label' => '',
				'to' => 'page:faqs',
				'under' => 'Resources',
				'desc' => 'Answers to common questions',
			),
			array(
				'label' => 'Referral information',
				'to' => 'page:referral-information',
				'under' => 'Resources',
				'desc' => 'For professionals referring to us',
			),
			array(
				'label' => 'News and updates',
				'to' => 'page:news-and-updates',
				'under' => 'Resources',
				'desc' => 'Articles and advice',
			),
			array(
				'label' => '',
				'to' => 'page:careers',
			),
			array(
				'label' => 'Contact us',
				'to' => 'page:contact-us',
			),
		),
	),
);
