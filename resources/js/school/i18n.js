import { createI18n } from 'vue-i18n';

/**
 * Public-site i18n.
 *
 * The school name is intentionally Khmer-first ("អេស អាយ ធី អេស") and the
 * English form is a transliteration ("SITS") — both are wired into the i18n
 * messages so they update with the rest of the UI when the locale changes.
 */

const SCHOOL_NAME_KH = 'អេស អាយ ធី អេស';
const SCHOOL_NAME_EN = 'SITS';
const SCHOOL_TAGLINE_KH = 'សាលាគុណភាព សម្រាប់អនាគតរបស់កុមារកម្ពុជា';
const SCHOOL_TAGLINE_EN = 'A modern school shaping tomorrow’s leaders';

export const messages = {
    en: {
        meta: {
            school_name: SCHOOL_NAME_EN,
            school_name_full: 'SITS School',
            school_tagline: SCHOOL_TAGLINE_EN,
            footer_address: 'Phnom Penh, Cambodia',
            footer_phone: '+855 12 345 678',
            footer_email: "hello{'@'}sits.edu.kh",
        },
        nav: {
            home: 'Home',
            about: 'About',
            programs: 'Programs',
            admissions: 'Admissions',
            news: 'News',
            contact: 'Contact',
            apply: 'Apply now',
            student_portal: 'Student portal',
        },
        common: {
            learn_more: 'Learn more',
            read_more: 'Read more',
            apply_now: 'Apply now',
            language: 'Language',
            english: 'English',
            khmer: 'ខ្មែរ',
            menu: 'Menu',
            close: 'Close',
            back_to_home: 'Back to home',
        },
        home: {
            hero_eyebrow: 'Welcome to',
            hero_cta_primary: 'Apply for 2026 – 2027',
            hero_cta_secondary: 'Discover our programs',
            stats: {
                students: 'Students',
                teachers: 'Teachers',
                programs: 'Programs',
                years: 'Years of excellence',
            },
            why_title: 'Why choose us',
            why_subtitle: 'A bilingual, future-ready education for every child.',
            pillars: {
                bilingual: {
                    title: 'Bilingual Khmer-English',
                    text: 'Every classroom is taught in both Khmer and English, so students graduate fluent and culturally grounded.',
                },
                stem: {
                    title: 'STEAM-first curriculum',
                    text: 'Science, technology, engineering, arts and mathematics woven into projects from kindergarten upward.',
                },
                community: {
                    title: 'A caring community',
                    text: 'Small class sizes, dedicated mentors and a strong family network so no student is ever lost in the crowd.',
                },
                campus: {
                    title: 'Modern campus',
                    text: 'Bright classrooms, science and computer labs, library, sports field and creative arts studio.',
                },
            },
            programs_title: 'Our programs',
            programs_subtitle: 'A complete learning journey from age 3 to university.',
            programs_cta: 'Explore programs',
            news_title: 'Latest news',
            news_subtitle: 'Stories from our classrooms and community.',
            news_cta: 'See all news',
            cta_title: 'Join the SITS family',
            cta_subtitle: 'Applications for the 2026–2027 academic year are open.',
        },
        about: {
            title: 'About our school',
            subtitle: 'Built around children, families and Cambodia.',
            mission_label: 'Our mission',
            mission_body:
                'To nurture confident, curious and kind students who are equally at home in Khmer and English, ready to lead Cambodia into the future.',
            vision_label: 'Our vision',
            vision_body:
                'A Cambodian school of international quality — where every child discovers their voice, their gift and their place in the world.',
            values_label: 'Our values',
            values: {
                excellence: 'Excellence in every lesson',
                kindness: 'Kindness as a daily practice',
                identity: 'Pride in Khmer identity',
                curiosity: 'Curiosity that never sleeps',
            },
            history_title: 'Our story',
            history_body:
                'Founded by a team of Cambodian and international educators, SITS opened its first classroom with the simple belief that Cambodian children deserve a school as ambitious as they are. Today we serve hundreds of students across early-years, primary and secondary.',
        },
        programs: {
            title: 'Programs',
            subtitle: 'A continuous learning pathway from age 3 to graduation.',
            items: {
                early: {
                    title: 'Early Years (3–5)',
                    text: 'Play-based learning in Khmer and English with a focus on language, social skills and motor development.',
                },
                primary: {
                    title: 'Primary (6–11)',
                    text: 'Strong literacy and numeracy in both languages, with weekly STEAM, art, music and physical education.',
                },
                lower_secondary: {
                    title: 'Lower Secondary (12–14)',
                    text: 'Cambridge-aligned core subjects plus electives in coding, robotics, design and Khmer literature.',
                },
                upper_secondary: {
                    title: 'Upper Secondary (15–17)',
                    text: 'IGCSE-style preparation alongside the Cambodian national programme. University and career mentoring built in.',
                },
                enrichment: {
                    title: 'After-school enrichment',
                    text: 'Football, traditional dance, art studio, robotics club, debate, English club and Khmer literature circle.',
                },
                summer: {
                    title: 'Summer academy',
                    text: 'Three-week immersive programmes in English, mathematics and creative arts during the long break.',
                },
            },
        },
        admissions: {
            title: 'Admissions',
            subtitle: 'How to join the SITS family.',
            steps_title: 'Application steps',
            steps: {
                inquire: { title: 'Inquire', text: 'Send us a short note about your child — age, current school, interests.' },
                visit: { title: 'Visit campus', text: 'Tour the campus, meet teachers and see classes in action.' },
                assess: { title: 'Friendly assessment', text: 'A short age-appropriate conversation and writing sample.' },
                offer: { title: 'Offer & enrol', text: 'You receive an offer letter, complete enrolment and join us.' },
            },
            fees_title: 'Tuition & fees',
            fees_body:
                'Annual tuition varies by programme. We offer 5%, 10% and 15% sibling discounts, and a needs-based scholarship for top applicants. Contact admissions for the full fee schedule.',
            documents_title: 'Required documents',
            documents: {
                id: "Child's birth certificate or ID",
                photo: 'Two recent passport photos',
                report: 'Most recent school report (if applicable)',
                parent: "Parent or guardian's ID",
            },
        },
        news: {
            title: 'News & events',
            subtitle: 'Stories from inside and around the school.',
            sample: {
                a: {
                    title: 'Open House for the 2026–2027 academic year',
                    excerpt:
                        'Tour the campus, meet our teachers and ask anything about life at SITS. All families welcome.',
                    date: '12 April 2026',
                },
                b: {
                    title: 'Robotics team wins national silver medal',
                    excerpt:
                        'Our Grade 9 robotics team took silver at the National Schools Robotics Challenge in Phnom Penh.',
                    date: '03 March 2026',
                },
                c: {
                    title: 'New STEAM lab opens',
                    excerpt:
                        'A new, light-filled STEAM lab gives students hands-on access to electronics, 3D printing and more.',
                    date: '15 February 2026',
                },
            },
        },
        contact: {
            title: 'Contact us',
            subtitle: 'We would love to hear from you.',
            form: {
                name: 'Your name',
                email: 'Email',
                phone: 'Phone',
                message: 'Message',
                submit: 'Send message',
                placeholder_message: 'How can we help?',
                success: 'Thanks — we will be in touch shortly.',
            },
            details_title: 'School details',
            address_label: 'Address',
            phone_label: 'Phone',
            email_label: 'Email',
            hours_label: 'Office hours',
            hours_value: 'Monday – Friday · 7:30 – 17:00',
            map_label: 'Find us',
        },
        not_found: {
            title: 'Page not found',
            subtitle: 'The page you were looking for does not exist.',
        },
    },

    kh: {
        meta: {
            school_name: SCHOOL_NAME_KH,
            school_name_full: 'សាលា ' + SCHOOL_NAME_KH,
            school_tagline: SCHOOL_TAGLINE_KH,
            footer_address: 'រាជធានីភ្នំពេញ ប្រទេសកម្ពុជា',
            footer_phone: '+៨៥៥ ១២ ៣៤៥ ៦៧៨',
            footer_email: "hello{'@'}sits.edu.kh",
        },
        nav: {
            home: 'ទំព័រដើម',
            about: 'អំពីសាលា',
            programs: 'កម្មវិធីសិក្សា',
            admissions: 'ការចុះឈ្មោះ',
            news: 'ព័ត៌មាន',
            contact: 'ទំនាក់ទំនង',
            apply: 'ចុះឈ្មោះឥឡូវនេះ',
            student_portal: 'ផ្ទាំងសិស្ស',
        },
        common: {
            learn_more: 'ស្វែងយល់បន្ថែម',
            read_more: 'អានបន្ថែម',
            apply_now: 'ចុះឈ្មោះឥឡូវនេះ',
            language: 'ភាសា',
            english: 'English',
            khmer: 'ខ្មែរ',
            menu: 'ម៉ឺនុយ',
            close: 'បិទ',
            back_to_home: 'ត្រឡប់ទៅទំព័រដើម',
        },
        home: {
            hero_eyebrow: 'សូមស្វាគមន៍មកកាន់',
            hero_cta_primary: 'ចុះឈ្មោះឆ្នាំ ២០២៦ – ២០២៧',
            hero_cta_secondary: 'មើលកម្មវិធីសិក្សា',
            stats: {
                students: 'សិស្ស',
                teachers: 'លោកគ្រូ អ្នកគ្រូ',
                programs: 'កម្មវិធីសិក្សា',
                years: 'ឆ្នាំនៃភាពឆ្នើម',
            },
            why_title: 'ហេតុអ្វីត្រូវជ្រើសរើសយើង',
            why_subtitle: 'ការអប់រំទ្វេភាសា និងប្រកបដោយគុណភាពសម្រាប់សិស្សគ្រប់រូប។',
            pillars: {
                bilingual: {
                    title: 'ទ្វេភាសា ខ្មែរ – អង់គ្លេស',
                    text: 'រាល់ថ្នាក់រៀនយើងបង្រៀនទាំងភាសាខ្មែរ និងភាសាអង់គ្លេស ដើម្បីឲ្យសិស្សស្ទាត់ជំនាញទាំងពីរ និងថែរក្សាអត្តសញ្ញាណជាតិ។',
                },
                stem: {
                    title: 'កម្មវិធី STEAM ជាមូលដ្ឋាន',
                    text: 'វិទ្យាសាស្ត្រ បច្ចេកវិទ្យា វិស្វកម្ម សិល្បៈ និងគណិតវិទ្យា ត្រូវបានតម្បាញ់ចូលជាមួយគម្រោងសិក្សា ចាប់ពីថ្នាក់មត្តេយ្យឡើងទៅ។',
                },
                community: {
                    title: 'សហគមន៍ដែលយកចិត្តទុកដាក់',
                    text: 'ថ្នាក់តូច មានគ្រូជំនួយ និងបណ្តាញគ្រួសារដ៏រឹងមាំ ដើម្បីកុំឲ្យសិស្សណាម្នាក់ត្រូវបាត់បង់ក្នុងហ្វូងមនុស្ស។',
                },
                campus: {
                    title: 'បរិវេណសាលាទំនើប',
                    text: 'ថ្នាក់រៀនភ្លឺច្បាស់ បន្ទប់ពិសោធន៍ បន្ទប់កុំព្យូទ័រ បណ្ណាល័យ ទីលានកីឡា និងស្ទូឌីយ៉ូសិល្បៈ។',
                },
            },
            programs_title: 'កម្មវិធីសិក្សារបស់យើង',
            programs_subtitle: 'ដំណើរសិក្សាពេញលេញពីអាយុ ៣ ឆ្នាំ ដល់សកលវិទ្យាល័យ។',
            programs_cta: 'មើលកម្មវិធីសិក្សា',
            news_title: 'ព័ត៌មានថ្មីៗ',
            news_subtitle: 'រឿងរ៉ាវពីថ្នាក់រៀន និងសហគមន៍របស់យើង។',
            news_cta: 'មើលព័ត៌មានទាំងអស់',
            cta_title: 'ចូលរួមជាមួយ ' + SCHOOL_NAME_KH,
            cta_subtitle: 'ការទទួលពាក្យសម្រាប់ឆ្នាំសិក្សា ២០២៦ – ២០២៧ បានបើករួចរាល់ហើយ។',
        },
        about: {
            title: 'អំពីសាលារបស់យើង',
            subtitle: 'បង្កើតឡើងជុំវិញកុមារ គ្រួសារ និងប្រទេសកម្ពុជា។',
            mission_label: 'បេសកកម្ម',
            mission_body:
                'ដើម្បីបណ្តុះបណ្តាលសិស្សដែលមានទំនុកចិត្ត ការចង់ដឹង និងចិត្តល្អ ដែលអាចប្រើភាសាខ្មែរ និងភាសាអង់គ្លេសបានស្មើគ្នា ហើយត្រៀមខ្លួនដឹកនាំប្រទេសកម្ពុជាទៅអនាគត។',
            vision_label: 'ចក្ខុវិស័យ',
            vision_body:
                'សាលាកម្ពុជាមួយដែលមានគុណភាពអន្តរជាតិ — ដែលកុមារគ្រប់រូបអាចស្វែងរកសំឡេង អំណោយ និងទីកន្លែងរបស់ខ្លួននៅក្នុងពិភពលោក។',
            values_label: 'តម្លៃរបស់យើង',
            values: {
                excellence: 'ភាពឆ្នើមក្នុងមេរៀននីមួយៗ',
                kindness: 'ការប្រព្រឹត្តដោយចិត្តល្អជារៀងរាល់ថ្ងៃ',
                identity: 'មោទនភាពនឹងអត្តសញ្ញាណខ្មែរ',
                curiosity: 'ការចង់ដឹងមិនចេះចប់',
            },
            history_title: 'រឿងរ៉ាវរបស់យើង',
            history_body:
                'បង្កើតឡើងដោយក្រុមគ្រូបង្រៀនកម្ពុជា និងអន្តរជាតិ ' +
                SCHOOL_NAME_KH +
                ' បានបើកថ្នាក់រៀនទីមួយដោយជំនឿ​សាមញ្ញមួយថា កុមារកម្ពុជាសមនឹងទទួលបានសាលាដែលមានមហិច្ឆតាដូចពួកគេ។ សព្វថ្ងៃ យើងបម្រើសិស្សរាប់រយនាក់ពីថ្នាក់មត្តេយ្យ បឋមសិក្សា និងមធ្យមសិក្សា។',
        },
        programs: {
            title: 'កម្មវិធីសិក្សា',
            subtitle: 'ផ្លូវសិក្សាជាប់លាប់ពីអាយុ ៣ ឆ្នាំ ដល់ការបញ្ចប់ការសិក្សា។',
            items: {
                early: {
                    title: 'មត្តេយ្យសិក្សា (៣ – ៥ ឆ្នាំ)',
                    text: 'រៀនតាមរយៈការលេងជាភាសាខ្មែរ និងអង់គ្លេស ដោយផ្តោតលើភាសា ជំនាញសង្គម និងចលនា។',
                },
                primary: {
                    title: 'បឋមសិក្សា (៦ – ១១ ឆ្នាំ)',
                    text: 'ការអាន សរសេរ និងគណិតវិទ្យាដ៏រឹងមាំទាំងពីរភាសា ជាមួយ STEAM សិល្បៈ តន្ត្រី និងកីឡា។',
                },
                lower_secondary: {
                    title: 'មធ្យមសិក្សាបឋមភូមិ (១២ – ១៤ ឆ្នាំ)',
                    text: 'មុខវិជ្ជាស្នូលតាមលំនាំ Cambridge និងមុខវិជ្ជាជម្រើស ដូចជា Coding, Robotics, Design និងអក្សរសាស្ត្រខ្មែរ។',
                },
                upper_secondary: {
                    title: 'មធ្យមសិក្សាទុតិយភូមិ (១៥ – ១៧ ឆ្នាំ)',
                    text: 'ការត្រៀមបាក់ឌុបតាមលំនាំ IGCSE ស្របជាមួយកម្មវិធីជាតិ និងការណែនាំអាជីព និងសកលវិទ្យាល័យ។',
                },
                enrichment: {
                    title: 'សកម្មភាពក្រោយម៉ោងរៀន',
                    text: 'បាល់ទាត់ របាំប្រពៃណី ស្ទូឌីយ៉ូសិល្បៈ ក្លឹប Robotics ការពិភាក្សា ក្លឹបអង់គ្លេស និងក្លឹបអក្សរសាស្ត្រខ្មែរ។',
                },
                summer: {
                    title: 'សាលារដូវក្តៅ',
                    text: 'កម្មវិធីបីសប្តាហ៍សម្រាប់រដូវវិស្សមកាល — ភាសាអង់គ្លេស គណិតវិទ្យា និងសិល្បៈច្នៃប្រឌិត។',
                },
            },
        },
        admissions: {
            title: 'ការចុះឈ្មោះ',
            subtitle: 'របៀបចូលរួមជាមួយគ្រួសារ ' + SCHOOL_NAME_KH + '។',
            steps_title: 'ដំណាក់កាលនៃការដាក់ពាក្យ',
            steps: {
                inquire: { title: 'សួរនាំ', text: 'ផ្ញើសារដ៏ខ្លីមួយប្រាប់យើងអំពីកូនរបស់អ្នក — អាយុ សាលាបច្ចុប្បន្ន និងចំណាប់អារម្មណ៍។' },
                visit: { title: 'មកមើលសាលា', text: 'ដើរទស្សនាបរិវេណ ជួបនឹងគ្រូ និងមើលថ្នាក់រៀននៅពេលរៀន។' },
                assess: { title: 'ការសម្ភាសន៍សាមញ្ញ', text: 'ការសន្ទនាខ្លី និងគំរូការសរសេរសមស្របនឹងអាយុរបស់កូន។' },
                offer: { title: 'ការទទួលយក & ចុះឈ្មោះ', text: 'អ្នកនឹងទទួលបានសំបុត្រទទួលយក បំពេញការចុះឈ្មោះ និងចូលរួមជាមួយយើង។' },
            },
            fees_title: 'តម្លៃសិក្សា',
            fees_body:
                'តម្លៃប្រចាំឆ្នាំខុសគ្នាតាមកម្មវិធី។ យើងមានការបញ្ចុះតម្លៃ ៥% ១០% និង ១៥% សម្រាប់បងប្អូនបង្កើត និងអាហារូបករណ៍សម្រាប់សិស្សពូកែ។ សូមទាក់ទងផ្នែកចុះឈ្មោះសម្រាប់តារាងពេញលេញ។',
            documents_title: 'ឯកសារចាំបាច់',
            documents: {
                id: 'សំបុត្រកំណើត ឬ អត្តសញ្ញាណបណ្ណរបស់កូន',
                photo: 'រូបថត ៤ × ៦ ចំនួន ២ សន្លឹក',
                report: 'លទ្ធផលសិក្សាចុងក្រោយបង្អស់ (បើមាន)',
                parent: 'អត្តសញ្ញាណបណ្ណរបស់មាតាបិតា ឬ អាណាព្យាបាល',
            },
        },
        news: {
            title: 'ព័ត៌មាន & ព្រឹត្តិការណ៍',
            subtitle: 'រឿងរ៉ាវពីខាងក្នុង និងជុំវិញសាលា។',
            sample: {
                a: {
                    title: 'ថ្ងៃបើកទ្វារសម្រាប់ឆ្នាំសិក្សា ២០២៦ – ២០២៧',
                    excerpt:
                        'ដើរមើលបរិវេណសាលា ជួបនឹងគ្រូ និងសួរអំពីជីវិតនៅ ' + SCHOOL_NAME_KH + '។ គ្រួសារទាំងអស់ត្រូវបានស្វាគមន៍។',
                    date: '១២ មេសា ២០២៦',
                },
                b: {
                    title: 'ក្រុម Robotics ឈ្នះមេដាយប្រាក់ថ្នាក់ជាតិ',
                    excerpt:
                        'ក្រុម Robotics ថ្នាក់ទី ៩ របស់យើងបានឈ្នះមេដាយប្រាក់ក្នុងការប្រកួត Robotics ថ្នាក់ជាតិ នៅភ្នំពេញ។',
                    date: '៣ មីនា ២០២៦',
                },
                c: {
                    title: 'បន្ទប់ STEAM ថ្មីបើកដំណើរការ',
                    excerpt:
                        'បន្ទប់ STEAM ថ្មីដ៏ភ្លឺច្បាស់ ផ្តល់ឲ្យសិស្សនូវការប្រើប្រាស់អេឡិកត្រូនិច 3D printing និងច្រើនទៀតដោយផ្ទាល់។',
                    date: '១៥ កុម្ភៈ ២០២៦',
                },
            },
        },
        contact: {
            title: 'ទំនាក់ទំនងយើង',
            subtitle: 'យើងរង់ចាំសម្តីរបស់អ្នក។',
            form: {
                name: 'ឈ្មោះរបស់អ្នក',
                email: 'អ៊ីម៉ែល',
                phone: 'លេខទូរស័ព្ទ',
                message: 'សារ',
                submit: 'ផ្ញើសារ',
                placeholder_message: 'តើយើងអាចជួយអ្នកដោយរបៀបណា?',
                success: 'អរគុណ — យើងនឹងទាក់ទងអ្នកក្នុងពេលឆាប់ៗ។',
            },
            details_title: 'ព័ត៌មានសាលា',
            address_label: 'អាសយដ្ឋាន',
            phone_label: 'លេខទូរស័ព្ទ',
            email_label: 'អ៊ីម៉ែល',
            hours_label: 'ម៉ោងធ្វើការ',
            hours_value: 'ច័ន្ទ – សុក្រ · ៧:៣០ – ១៧:០០',
            map_label: 'ទីតាំងសាលា',
        },
        not_found: {
            title: 'រកមិនឃើញទំព័រនេះ',
            subtitle: 'ទំព័រដែលអ្នកកំពុងស្វែងរក មិនមាននៅឡើយទេ។',
        },
    },
};

const initialLocale = (() => {
    const fromHtml = (document.documentElement.getAttribute('lang') || '').toLowerCase();
    if (fromHtml === 'kh' || fromHtml === 'en') {
        return fromHtml;
    }
    const fromStorage = (window.localStorage.getItem('sits.locale') || '').toLowerCase();
    return fromStorage === 'kh' || fromStorage === 'en' ? fromStorage : 'kh';
})();

const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: initialLocale,
    fallbackLocale: 'en',
    messages,
});

export async function setLocale(locale) {
    if (locale !== 'en' && locale !== 'kh') {
        return;
    }
    i18n.global.locale.value = locale;
    document.documentElement.setAttribute('lang', locale);
    document.body.classList.toggle('locale-kh', locale === 'kh');
    window.localStorage.setItem('sits.locale', locale);

    // Best-effort: also persist to server so Laravel-rendered pages match.
    if (window.axios) {
        try {
            await window.axios.post('/locale', { locale });
        } catch (e) {
            /* ignore — public site keeps working without server state */
        }
    }

    document.dispatchEvent(new CustomEvent('locale:changed', { detail: { locale } }));
}

export const SCHOOL_NAME = { en: SCHOOL_NAME_EN, kh: SCHOOL_NAME_KH };

export default i18n;
