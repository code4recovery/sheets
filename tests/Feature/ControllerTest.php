<?php

namespace Tests\Feature;

use App\Http\Controllers\AirtableController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ControllerTest extends TestCase
{
    public function test_regular_import_includes_group_id_when_present()
    {
        Http::fake([
            'sheets.googleapis.com/*' => Http::response([
                'values' => [
                    ['Slug', 'Name', 'Group ID'],
                    ['meeting-slug', 'Meeting Name', 'group-42'],
                ],
            ]),
        ]);

        [$rows] = Controller::fetch('sheet-id');

        $this->assertSame('group-42', $rows[0]['group_id']);
    }

    public function test_aasfmarin_import_keeps_group_id_out_of_notes()
    {
        $row = (object) [
            'fields' => (object) [
                'Open Source Record' => (object) ['url' => 'https://example.com/record'],
                'name' => 'Meeting Name',
                'day' => 'Monday',
                'time' => '7:00 PM',
                'address' => '123 Main St',
                'notes' => 'Existing notes',
                'GSO_ID' => '12345',
            ],
        ];

        $meetings = AirtableController::convert([$row]);

        $this->assertSame('Existing notes', $meetings[0]['notes']);
        $this->assertSame('000012345', $meetings[0]['group_id']);
    }
}
