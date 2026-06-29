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
    ];
}

/**
 * @return list<array{q: string, a: string}>
 */
function getChatbotFaqEntries(): array
{
    return [
        ['q' => 'How do I join a service?', 'a' => 'Go to Services, pick a programme, click Join Service, fill the form (18+), and submit for admin approval.'],
        ['q' => 'How do I track requests?', 'a' => 'Open My Requests to see Pending, Approved, or Rejected applications.'],
        ['q' => 'Forgot password?', 'a' => 'Login → Forgot Password → enter email → use the 6-digit code from your email.'],
        ['q' => 'How do I donate?', 'a' => 'Go to Donate, submit your pledge, and follow the offline payment instructions.'],
        ['q' => 'Update profile?', 'a' => 'Profile → Edit Profile, Change Password, or Update Photo.'],
        ['q' => 'Contact support?', 'a' => 'Use Contact Us, Support Centre, or the Feedback page.'],
    ];
}

function getChatbotPlatformOverview(): string
{
    return <<<'TEXT'
Community Connect is a Malaysian volunteering platform (UN SDG 11).
Pages: Dashboard, Services, My Requests, Profile, Donate, Events Calendar, FAQ, Support Centre, Contact Us.
Flow: browse service → join → admin approves/rejects → notifications update.
Categories: Cleaning, Health, Education, Workshop, Food Aid, Environment, Social Welfare, Donation, Arts & Culture.
TEXT;
}
