<?php

use Illuminate\Database\Migrations\Migration;
use Statamic\Facades\Entry;

// Adds a "What Teams Ask Before Switching" FAQ section to the feature pages, just above the final CTA.
// A page that already has an FAQ section is skipped, so CP edits are never overwritten.
return new class extends Migration
{
    private const HEADLINE = 'What Teams Ask Before Switching';

    public function up()
    {
        foreach ($this->faqs() as $uri => $items) {
            $entry = Entry::findByUri($uri);

            if (! $entry) {
                continue;
            }

            $sections = $entry->get('sections') ?? [];

            if (collect($sections)->contains('type', 'faq')) {
                continue;
            }

            $faq = [
                'type' => 'faq',
                'enabled' => true,
                'headline' => self::HEADLINE,
                'items' => array_map(fn ($qa) => ['question' => $qa[0], 'answer' => $qa[1]], $items),
            ];

            $ctaIndex = collect($sections)->search(fn ($s) => ($s['type'] ?? null) === 'final_cta');
            array_splice($sections, $ctaIndex === false ? count($sections) : $ctaIndex, 0, [$faq]);

            $entry->set('sections', $sections)->save();
        }
    }

    public function down()
    {
        foreach (array_keys($this->faqs()) as $uri) {
            $entry = Entry::findByUri($uri);

            if ($entry) {
                $sections = collect($entry->get('sections') ?? [])->reject(fn ($s) => ($s['type'] ?? null) === 'faq')->values()->all();
                $entry->set('sections', $sections)->save();
            }
        }
    }

    private function faqs(): array
    {
        return [
            '/meeting-automation' => [
                ['How does Project Console turn meeting transcripts into project tasks?', 'Project Console analyzes meeting transcripts to separate general discussion from concrete action items, owners, and deadlines, generating structured notes and draft tasks automatically. Every extracted item goes through a human review step before publishing so you can verify accuracy without taking notes during the call.'],
                ['Which meeting tools work with Project Console?', 'You can paste or upload transcripts from Zoom, Microsoft Teams, Google Meet, or any transcription service directly into Project Console. The system converts raw text into standardized meeting summaries, requirements documents, and trackable to-do lists in seconds.'],
                ['What counts as a "Document Processed" on the Starter and Pro plans?', 'A processed document is any meeting transcript, spreadsheet, or requirements file uploaded for AI extraction into tasks, notes, or reports. Reviewing, editing, and assigning the resulting tasks inside your Kanban boards or calendars does not count against your monthly limit.'],
            ],
            '/managing-tasks' => [
                ['Can we import existing project schedules and spreadsheets into Project Console?', 'Yes—you can import existing task lists and spreadsheets directly into Project Console to populate your Kanban boards and campaign calendars without rebuilding schedules by hand. Once imported, new tasks extracted from meetings and chat messages sync into the exact same timeline.'],
                ['How does Project Console help teams generate client status updates?', 'Because tasks, deadlines, and meeting notes live in one workspace, Project Console compiles current progress, upcoming milestones, and slipping items into formatted project reports on demand without manual copy-pasting.'],
                ['How is Project Console different from Asana, Monday, or Jira?', 'Traditional project management tools require weeks of configuration and manual ticket entry, whereas Project Console ingests existing meeting transcripts and spreadsheets to generate tasks and schedules automatically. It is built for teams that want human-in-the-loop AI assistance without hiring a dedicated implementation administrator.'],
            ],
            '/integrations' => [
                ['How does Project Console integrate with Slack and Microsoft Teams?', 'Project Console connects directly to Slack and Microsoft Teams so team members can create tasks, assign owners, and receive automated deadline reminders inside the chat channels they already use every day.'],
                ['Do team members have to leave Slack or Teams to see what is due next?', 'No—task assignments, status updates, and deadline notifications route directly to Slack or Microsoft Teams, while Project Console maintains the centralized Kanban board, calendar, and document history behind the scenes.'],
            ],
        ];
    }
};
