<?php

declare(strict_types=1);

/** Community Connect knowledge used in the AI system prompt. */

function getChatbotQuickPrompts(): array
{
    return [
        'How do I join a volunteer service?',
        'What is the status of my requests?',
        'What programmes are available?',
        'How can I donate?',
        'What is SignBridge?',
    ];
}

/**
 * @return list<array{q: string, a: string}>
 */
function getChatbotFaqEntries(): array
{
    return [
        ['q' => 'How do I join a service?', 'a' => 'Go to Services, pick a programme, click Join Service, fill the form (18+), and submit for admin approval.'],
        ['q' => 'How do I track requests?', 'a' => 'Open My Requests to see Pending, Approved, or Rejected applications. Notifications also update when your status changes.'],
        ['q' => 'Service reminders?', 'a' => 'Approved services trigger reminders in Notifications before the event (configurable in Settings).'],
        ['q' => 'Forgot password?', 'a' => 'Login → Forgot Password → enter email → use the 6-digit code from your email.'],
        ['q' => 'How do I donate?', 'a' => 'Go to Donate, submit your pledge, and follow the offline payment instructions.'],
        ['q' => 'Update profile?', 'a' => 'Profile → Edit Profile, Change Password, or Update Photo.'],
        ['q' => 'Contact support?', 'a' => 'Use Contact Us, Support Centre, or the Feedback page.'],
        ['q' => 'What is SignBridge?', 'a' => 'SignBridge is a two-way sign-language interpreter. Open SignBridge from the sidebar: sign into the camera for text and speech, or type/speak to see the avatar sign back.'],
    ];
}

function getChatbotPlatformOverview(): string
{
    return <<<'TEXT'
Community Connect is a Malaysian volunteering platform (UN SDG 11).
Pages: Dashboard, Services, My Requests, SignBridge, Profile, Donate, Events Calendar, FAQ, Support Centre, Contact Us.
SignBridge: bidirectional sign interpreter (webcam sign → text/speech, speech/text → signing avatar), with confidence clarification and optional calibration.
Flow: browse service → join → admin approves/rejects → notifications update.
Categories: Cleaning, Health, Education, Workshop, Food Aid, Environment, Social Welfare, Donation, Arts & Culture.
TEXT;
}

/**
 * Page labels the AI may suggest (→ Label) and the chat UI turns into links.
 *
 * @return array<string, string>
 */
function getChatbotPageLinks(): array
{
    return [
        'Dashboard'       => 'user_dashboard.php',
        'Services'        => 'services.php',
        'Browse Services' => 'services.php',
        'My Requests'     => 'user_requests.php',
        'Profile'         => 'user_profile.php',
        'My Profile'      => 'user_profile.php',
        'Donate'          => 'donate.php',
        'Support Centre'  => 'support_centre.php',
        'FAQ'             => 'faq.php',
        'Contact Us'      => 'contact_us.php',
        'Events Calendar' => 'events_calendar.php',
        'Feedback'        => 'user_feedback.php',
        'Forgot Password' => '../auth/forgot_password.php',
        'Notifications'   => 'user_notifications.php',
        'Privacy Policy'  => 'privacy_policy.php',
        'About Us'        => 'about.php',
        'Change Password' => 'user_change_password.php',
        'Settings'        => 'user_settings.php',
        'Guidelines'      => 'community_guidelines.php',
        'SignBridge'      => 'signbridge.php',
        'Sign Language'   => 'signbridge.php',
        'Interpreter'     => 'signbridge.php',
        'Community News'  => 'community_news.php',
    ];
}
