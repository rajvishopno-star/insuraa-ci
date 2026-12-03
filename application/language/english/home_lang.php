<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Homepage strings. ENGLISH IS THE SOURCE. Plan: docs/INSURAA_HOMEPAGE_REDESIGN_PLAN.md 2.2.
| Claims follow docs/solutions/INSURAA_SOLUTIONS_AUDIT_AND_PLAN.md 7.1 (verified features only).
| No prices, customer counts, ratings or data-location claims. Strings with <b>/<span>
| are output with t_html(); keep the same tags in every language.
*/

// Metadata (title kept as the ranking title; description <= 155 characters)
$lang['home.meta.title']       = 'Insurance Management Software for Indian Agents & Agencies | Insuraa';
$lang['home.meta.description'] = 'Manage Life & General policies, renewals, customers, sub-agents and commission in one place, with WhatsApp reminders and mobile apps. Book a free demo.';
$lang['home.meta.og_alt']      = 'Insuraa: insurance management software for agents and agencies in India';

// 1. Hero
$lang['home.hero.eyebrow']   = 'For Indian insurance agents, sub-agents and agencies';
$lang['home.hero.title']     = 'Insurance Management Software for <span>Agents and Agencies</span> in India';
$lang['home.hero.lead']      = 'No more missed renewals. No more policy PDFs lost in WhatsApp chats. Every policy, customer, renewal and commission in one place.';
$lang['home.hero.cta_demo']  = 'Book Free Demo';
$lang['home.hero.cta_video'] = 'Watch demo video';
$lang['home.hero.chips_label'] = 'Highlights';
$lang['home.hero.chip1']     = 'Web + Android & iOS apps';
$lang['home.hero.chip2']     = 'WhatsApp reminders';
$lang['home.hero.chip3']     = 'AI reads policy PDFs';
$lang['home.hero.chip4'] = 'Role-based access for your team';
$lang['home.hero.note']      = 'Built by Digitalks Techno LLP, Surat.';
$lang['home.hero.img_alt']   = 'Insuraa renewal screen with renewals due in 0–7, 8–15 and 16+ days, and the Insuraa Agent app on a phone (sample data)';
$lang['home.logos.title']    = 'Insurance agencies and advisors using Insuraa';
$lang['home.logos.link']     = 'See our customers';
$lang['home.logos.alt_suffix'] = 'logo';
$lang['home.logos.alt_default'] = 'Insuraa client logo';

// 2. What is Insuraa?
$lang['home.what.title']       = 'What is <b>Insuraa?</b>';
$lang['home.what.define_lead'] = 'Insuraa is insurance management software for insurance agents, sub-agents and agencies in India.';
$lang['home.what.define_rest'] = 'It keeps policies, customers, renewals, commission and reports in one web platform, with an agent app and a customer app for Android and iOS. Insuraa is built by Digitalks Techno LLP in Surat.';
$lang['home.what.lines_label'] = 'Insurance lines it supports';
$lang['home.what.line_life']   = 'Life';
$lang['home.what.line_health'] = 'Health';
$lang['home.what.line_motor']  = 'Motor';
$lang['home.what.line_fire']   = 'Fire';
$lang['home.what.line_marine'] = 'Marine';
$lang['home.what.line_travel'] = 'Travel';
$lang['home.what.line_home']   = 'Home';
$lang['home.what.way1_title']  = 'Web platform';
$lang['home.what.way1_text']   = 'For the office: customers, policies, renewals, commission and reports.';
$lang['home.what.way2_title']  = 'Insuraa Agent app';
$lang['home.what.way2_text']   = 'For agents in the field, on Android and iOS.';
$lang['home.what.way3_title']  = 'Customer app';
$lang['home.what.way3_text']   = 'Your customers see their policies and documents.';
$lang['home.what.note']        = 'Independent software. Not affiliated with LIC or any insurance company.';

// 3. Without vs with
$lang['home.compare.eyebrow']   = 'The difference';
$lang['home.compare.title']     = 'Without Insuraa vs <b>with Insuraa</b>';
$lang['home.compare.lead']      = 'Your customers, insurers and products stay the same. What changes is how the daily work gets done.';
$lang['home.compare.col_task']  = 'Task';
$lang['home.compare.col_without'] = 'Without Insuraa';
$lang['home.compare.col_with']  = 'With Insuraa';
$lang['home.compare.r1_label']  = 'Policy records';
$lang['home.compare.r1_without'] = 'Excel sheets, a diary and policy PDFs scattered across WhatsApp chats';
$lang['home.compare.r1_with']   = 'One customer profile with every policy, document and family member';
$lang['home.compare.r2_label']  = 'Renewals';
$lang['home.compare.r2_without'] = 'Expiry dates checked by hand, and easy to miss';
$lang['home.compare.r2_with']   = 'Renewals grouped by due date: 0–7, 8–15 and 16+ days, plus expired';
$lang['home.compare.r3_label']  = 'Reminders and wishes';
$lang['home.compare.r3_without'] = 'One message at a time, and birthdays forgotten';
$lang['home.compare.r3_with']   = 'Renewal, installment, birthday and anniversary messages sent automatically on WhatsApp';
$lang['home.compare.r4_label']  = 'New policies';
$lang['home.compare.r4_without'] = 'Typed in field by field from the policy document';
$lang['home.compare.r4_with']   = 'Upload the policy PDF, AI fills in the details, you check and save';
$lang['home.compare.r5_label']  = 'Sub-agents and commission';
$lang['home.compare.r5_without'] = 'Shared logins, and commission added up by hand at month-end';
$lang['home.compare.r5_with']   = 'Role-based access and commission reports for each agent';
$lang['home.compare.r6_label']  = 'Customer questions';
$lang['home.compare.r6_without'] = 'A phone call for every policy copy or due date';
$lang['home.compare.r6_with']   = 'The customer app shows their policies and documents';
$lang['home.compare.footnote']  = 'Automatic WhatsApp messages need the WhatsApp Business API to be connected.';

// 4. How it works
$lang['home.how.eyebrow']  = 'How it works';
$lang['home.how.title']    = 'How Insuraa works in <b>3 steps</b>';
$lang['home.how.s1_title'] = 'Add your policies';
$lang['home.how.s1_text']  = 'Upload policy PDFs and let AI fill in the details, or import the Excel data you already have.';
$lang['home.how.s2_title'] = 'Insuraa keeps track';
$lang['home.how.s2_text']  = 'Renewal dates, premium installments, commission and customer details are organised for you.';
$lang['home.how.s3_title'] = 'Reminders and reports go out';
$lang['home.how.s3_text']  = 'WhatsApp reminders reach your customers, and the dashboard and app show what is due today.';

// 5. Core capabilities (tabs)
$lang['home.cap.eyebrow']   = 'What you can manage';
$lang['home.cap.title']     = 'Everything your agency runs on, <b>in one place</b>';
$lang['home.cap.lead']      = 'Six things agents and agency owners use every day. Each one has its own page with more detail.';
$lang['home.cap.tabs_label'] = 'Insuraa capabilities';
$lang['home.cap.sample_note'] = 'Screens show sample data.';
$lang['home.cap.also']      = 'Also in Insuraa: lead board, Health and Motor quotations, claim tracking, tasks, email messages and your agency website.';
$lang['home.cap.all_features'] = 'See all features';

$lang['home.cap.a_tab']    = 'Customers';
$lang['home.cap.a_title']  = 'Customers and policies';
$lang['home.cap.a_text']   = 'One profile per customer with every Life and General policy, family member and document. Policy history, the premium calendar and the client portfolio are one click away.';
$lang['home.cap.a_p1']     = 'Life, Health, Motor, Fire, Marine, Travel and Home policies';
$lang['home.cap.a_p2']     = 'Family members and documents on the profile';
$lang['home.cap.a_p3']     = 'Policy history and premium calendar';
$lang['home.cap.a_marker'] = 'Every policy of one customer, grouped by insurance type';
$lang['home.cap.a_alt']    = 'Insuraa customer profile listing life, health and motor policies, family members and policy documents (sample data)';
$lang['home.cap.a_link1']  = 'Insurance CRM';
$lang['home.cap.a_link2']  = 'Policy management';

$lang['home.cap.b_tab']    = 'Renewals';
$lang['home.cap.b_title']  = 'Renewals and premium calendar';
$lang['home.cap.b_text']   = 'Renewals are grouped by how soon they are due, so you know who to call this week. Expired policies have their own list.';
$lang['home.cap.b_p1']     = 'Due in 0–7, 8–15 and 16+ days';
$lang['home.cap.b_p2']     = 'A separate list of expired policies';
$lang['home.cap.b_p3']     = 'Premium calendar for installments';
$lang['home.cap.b_marker'] = 'Renewals due in the next 0–7 days';
$lang['home.cap.b_alt']    = 'Insuraa renewal list with renewals due in 0–7, 8–15 and 16+ days and each policy\'s end date (sample data)';
$lang['home.cap.b_link1']  = 'Renewal management';

$lang['home.cap.c_tab']    = 'WhatsApp';
$lang['home.cap.c_title']  = 'WhatsApp reminders and wishes';
$lang['home.cap.c_text']   = 'Switch on the messages you want and edit each template. Insuraa sends them through the WhatsApp Business API.';
$lang['home.cap.c_p1']     = 'Policy renewal and policy expired alerts';
$lang['home.cap.c_p2']     = 'Life insurance installment reminders';
$lang['home.cap.c_p3']     = 'Birthday, anniversary and lead reminders';
$lang['home.cap.c_marker'] = 'The six message templates, each switched on separately';
$lang['home.cap.c_alt']    = 'Insuraa WhatsApp message templates: birthday, anniversary, life insurance installment, policy renew, policy expired and lead reminder, all active';
$lang['home.cap.c_link1']  = 'WhatsApp automation';
$lang['home.cap.c_link2']  = 'WhatsApp for insurance agents';

$lang['home.cap.d_tab']    = 'AI extraction';
$lang['home.cap.d_title']  = 'AI policy extraction';
$lang['home.cap.d_text']   = 'Upload an insurer\'s policy document as a PDF or image. Insuraa reads it and fills in the policy details, so you check them instead of typing them.';
$lang['home.cap.d_flow_title'] = 'What happens to one policy document';
$lang['home.cap.d_f1_title'] = 'Upload';
$lang['home.cap.d_f1_text']  = 'PDF or image of the policy';
$lang['home.cap.d_f2_title'] = 'AI reads it';
$lang['home.cap.d_f2_text']  = 'Policy details are extracted';
$lang['home.cap.d_f3_title'] = 'You review';
$lang['home.cap.d_f3_text']  = 'Check the filled-in fields';
$lang['home.cap.d_f4_title'] = 'Saved';
$lang['home.cap.d_f4_text']  = 'To the customer\'s profile';
$lang['home.cap.d_fields_title'] = 'Fields Insuraa reads from the document';
$lang['home.cap.d_field1']  = 'Policy holder name';
$lang['home.cap.d_field2']  = 'Mobile number';
$lang['home.cap.d_field3']  = 'Email';
$lang['home.cap.d_field4']  = 'Address';
$lang['home.cap.d_field5']  = 'Date of birth';
$lang['home.cap.d_field6']  = 'Policy number';
$lang['home.cap.d_field7']  = 'Policy type';
$lang['home.cap.d_field8']  = 'Insurer';
$lang['home.cap.d_field9']  = 'Start date';
$lang['home.cap.d_field10'] = 'End date';
$lang['home.cap.d_field11'] = 'Premium amount';
$lang['home.cap.d_link1']  = 'How AI policy extraction works';

$lang['home.cap.e_tab']    = 'Commission';
$lang['home.cap.e_title']  = 'Commission and reports';
$lang['home.cap.e_text']   = 'Record commission on every policy and see what each agent and sub-agent has earned. Reports cover the policy register, renewals, premiums and new versus renewal business.';
$lang['home.cap.e_p1']     = 'Commission by agent and sub-agent';
$lang['home.cap.e_p2']     = 'Policy register and business summary';
$lang['home.cap.e_p3']     = 'Reports exported to Excel';
$lang['home.cap.e_marker'] = 'Commission recorded for each policy and agent';
$lang['home.cap.e_alt']    = 'Insuraa agent commission report with company commission, agent commission and payment status for each policy (sample data)';
$lang['home.cap.e_link1']  = 'Commission management';
$lang['home.cap.e_link2']  = 'Reports';
$lang['home.cap.e_link3']  = 'Reports and dashboard';

$lang['home.cap.f_tab']    = 'Team';
$lang['home.cap.f_title']  = 'Agents, sub-agents and permissions';
$lang['home.cap.f_text']   = 'Add your agents and sub-agents and decide what each person can view, create, edit or manage.';
$lang['home.cap.f_p1']     = 'Roles for admin, staff, agents and sub-agents';
$lang['home.cap.f_p2']     = 'View, create, edit and manage rights per role';
$lang['home.cap.f_p3']     = 'The agent app for your team in the field';
$lang['home.cap.f_marker'] = 'Sub-agents see only what you allow';
$lang['home.cap.f_alt']    = 'Insuraa roles and permissions table for admin, staff, agent and sub-agent (example)';
$lang['home.cap.f_link1']  = 'Agency management';

// 6. Video
$lang['home.video.eyebrow'] = 'Product demo';
$lang['home.video.title']   = 'See Insuraa <b>in action</b>';
$lang['home.video.lead']    = 'A 10-minute walkthrough of adding customers and policies, tracking renewals and sending reminders.';
$lang['home.video.play']    = 'Play the Insuraa demo video (10 minutes, YouTube)';
$lang['home.video.thumb_alt'] = 'Insuraa renewal screen with a play button';
$lang['home.video.note']    = 'The video loads from YouTube when you press play.';
$lang['home.video.iframe_title'] = 'Insuraa demo video';
$lang['home.video.schema_description'] = 'A walkthrough of Insuraa insurance management software: managing customers and policies, tracking renewals and sending reminders.';

// 7. Apps
$lang['home.apps.eyebrow']    = 'Mobile apps';
$lang['home.apps.title']      = 'Apps for your agents <b>and your customers</b>';
$lang['home.apps.agent_title'] = 'Insuraa Agent app';
$lang['home.apps.agent_text']  = 'Customers, policies, renewals due, leads and commission on an agent\'s phone. Birthdays, renewals and vehicle PUC dates appear on the day\'s list.';
$lang['home.apps.agent_alt']   = 'Insuraa Agent app dashboard with policies, renewals, customers, leads and today\'s birthdays and renewals (sample data)';
$lang['home.apps.agent_link']  = 'About the agent app';
$lang['home.apps.customer_title'] = 'Customer app';
$lang['home.apps.customer_text']  = 'Your customers see their policies and documents and can contact your agency. It can carry your agency\'s own brand.';
$lang['home.apps.customer_alt']   = 'Insuraa customer app listing a customer\'s health, motor and life policies (sample data)';
$lang['home.apps.customer_link']  = 'About the customer app';
$lang['home.apps.google_play'] = 'Google Play';
$lang['home.apps.app_store']   = 'App Store';
$lang['home.apps.google_play_aria'] = 'Insuraa Agent app on Google Play';
$lang['home.apps.app_store_aria']   = 'Insuraa Agent app on the App Store';

// 8. Built for India + trust
$lang['home.india.eyebrow'] = 'Built for India';
$lang['home.india.title']   = 'Built for how <b>Indian insurance agencies</b> work';
$lang['home.india.p1_title'] = 'Life and General in one system';
$lang['home.india.p1_text']  = 'Life, Health, Motor and commercial policies from many insurers, kept together for each customer.';
$lang['home.india.p2_title'] = 'Your whole team';
$lang['home.india.p2_text']  = 'Agents, sub-agents and office staff, each with their own login and access.';
$lang['home.india.p3_title'] = 'WhatsApp first';
$lang['home.india.p3_text']  = 'Customers hear from you where they already are: renewal reminders and wishes on WhatsApp.';
$lang['home.india.p4_title'] = 'Customised when you need it';
$lang['home.india.p4_text']  = 'Custom workflows, report formats and modules on top of the standard platform.';
$lang['home.india.p4_link']  = 'What we customise';
$lang['home.india.who_title'] = 'Who uses Insuraa';
$lang['home.india.who1'] = 'Independent agents';
$lang['home.india.who2'] = 'Agencies & sub-agents';
$lang['home.india.who3'] = 'Life & LIC agents';
$lang['home.india.who4'] = 'Health insurance';
$lang['home.india.who5'] = 'Motor insurance';
$lang['home.india.who6'] = 'General & commercial';
$lang['home.india.trust_title'] = 'Your agency stays in control';
$lang['home.india.t2_title'] = 'Access by role';
$lang['home.india.t2_text']  = 'You decide what each admin, staff member, agent and sub-agent can see and change.';
$lang['home.india.t3_title'] = 'Your data, exportable';
$lang['home.india.t3_text']  = 'Export customer and policy records to Excel whenever you need them.';
$lang['home.india.t4_title'] = 'Built in India';
$lang['home.india.t4_text']  = 'Developed by Digitalks Techno LLP in Surat, Gujarat.';
$lang['home.india.link_customers'] = 'See our customers';
$lang['home.india.link_about'] = 'About Insuraa';
$lang['home.india.link_blog'] = 'Guides for insurance agents';

// 9. FAQ (visible text and FAQPage schema come from these same strings)
$lang['home.faq.title'] = 'Questions agents ask <b>about Insuraa</b>';
$lang['home.faq.intro'] = 'Short answers to what agents ask in every demo. Still have a question? Message us on WhatsApp.';
$lang['home.faq.q1'] = 'What is Insuraa and who is it for?';
$lang['home.faq.a1'] = 'Insuraa is insurance management software for insurance agents, sub-agents and agencies in India. It keeps policies, customers, renewals, commission and reports in one web platform, with an agent app and a customer app. It is built by Digitalks Techno LLP in Surat.';
$lang['home.faq.q2'] = 'Can I import my old Excel data?';
$lang['home.faq.a2'] = 'Yes. Insuraa\'s Excel Manager imports and exports customer, policy and report data in Excel format, so you can bring in the records you already keep. You can also upload policy PDFs and let AI policy extraction fill in the details for you.';
$lang['home.faq.q3'] = 'Can I send renewal reminders on WhatsApp?';
$lang['home.faq.a3'] = 'Yes. Once the WhatsApp Business API is connected, Insuraa sends renewal, policy expiry and life insurance installment reminders automatically, along with birthday and anniversary wishes. Each message type has its own template that you can edit and switch on or off.';
$lang['home.faq.q4'] = 'Does it work for Motor, Health and Life policies?';
$lang['home.faq.a4'] = 'Yes. Insuraa handles Life insurance and General insurance, including Health, Motor, Fire, Marine, Travel and Home policies. Motor policies keep vehicle details, NCB and OD/TP premium, and life policies keep installments and premium due dates.';
$lang['home.faq.q5'] = 'Can Insuraa read details from a policy PDF?';
$lang['home.faq.a5'] = 'Yes. Upload a policy document as a PDF or image and Insuraa reads details such as the policy holder, policy number, type, insurer, start and end dates and premium. You check the filled-in fields before saving, so nothing is saved without your review.';
$lang['home.faq.q6'] = 'Is there a mobile app?';
$lang['home.faq.a6'] = 'Yes. The Insuraa Agent app runs on Android and iOS and shows customers, policies, renewals due, leads and commission. There is also a customer app where your customers see their policies and documents. The web platform works in any modern browser.';
$lang['home.faq.q7'] = 'Can I add sub-agents and see their commission?';
$lang['home.faq.a7'] = 'Yes. Admins add agents and sub-agents and set role-based permissions for what each person can view, create, edit or manage. Commission reports show the commission recorded on each policy and the amount earned by each agent or sub-agent.';
$lang['home.faq.q8'] = 'Who can see my customers\' data in Insuraa?';
$lang['home.faq.a8'] = 'You decide. Admins set role-based permissions for what each admin, staff member, agent and sub-agent can view, create, edit or manage, so sub-agents see only what you allow. You can also export your customer and policy records to Excel whenever you need them.';

// Final CTA band (homepage wording; shared buttons are in common_lang)
$lang['home.cta.title'] = 'See your own agency in Insuraa';
$lang['home.cta.text']  = 'Book a free demo. We will walk you through renewals, WhatsApp reminders and the apps using sample data.';

// Structured data (header.php JSON-LD), same facts as the visible page
$lang['home.schema.description'] = 'Insurance management software for insurance agents, sub-agents and agencies in India: policy management, AI policy extraction, renewal management, commission reports and WhatsApp automation.';
$lang['home.schema.feature1'] = 'Insurance CRM with one profile per customer';
$lang['home.schema.feature2'] = 'Life and General insurance policy management';
$lang['home.schema.feature3'] = 'AI policy extraction from PDF or image policy documents';
$lang['home.schema.feature4'] = 'Renewal buckets for 0-7, 8-15 and 16+ days and expired policies';
$lang['home.schema.feature5'] = 'Premium calendar';
$lang['home.schema.feature6'] = 'Agent and sub-agent commission reports';
$lang['home.schema.feature7'] = 'Role-based permissions for agents and sub-agents';
$lang['home.schema.feature8'] = 'WhatsApp API renewal reminders';
$lang['home.schema.feature9'] = 'Agent mobile app and customer mobile app';
$lang['home.vs.caption'] = 'One customer, three policies. Without Insuraa the details sit in five different places; with Insuraa they are on one record.';
$lang['home.vs.sheet_file'] = 'policies_final_v3.xlsx';
$lang['home.vs.sheet_c1'] = 'Customer';
$lang['home.vs.sheet_c2'] = 'Policy';
$lang['home.vs.sheet_c3'] = 'Expiry';
$lang['home.vs.diary_title'] = 'Renewals – March';
$lang['home.vs.diary_l1'] = 'Call Asha – health renewal';
$lang['home.vs.diary_l2'] = 'Rohan – when does the car policy end?';
$lang['home.vs.diary_l3'] = 'Find Kabir\'s policy PDF';
$lang['home.vs.chat_msg'] = 'Please send my policy copy again';
$lang['home.vs.chat_time'] = '11:42 pm';
$lang['home.vs.note_title'] = 'Commission – March';
$lang['home.vs.note_text'] = 'Added up by hand at month-end';
$lang['home.vs.calls'] = '3 missed calls';
$lang['home.vs.rec_meta'] = '3 policies · 4 family members';
$lang['home.vs.sample'] = 'Sample data';
$lang['home.vs.st1'] = 'Renews in 2 days';
$lang['home.vs.st2'] = 'Active';
$lang['home.vs.st3'] = 'Installment due 15 Mar';
$lang['home.vs.docs'] = 'Documents';
$lang['home.vs.doc1'] = 'Health policy.pdf';
$lang['home.vs.doc2'] = 'Motor policy.pdf';
$lang['home.vs.wa'] = 'Renewal reminder sent on WhatsApp';
$lang['home.vs.comm'] = 'Agent commission recorded';
