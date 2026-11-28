<?php

namespace Tests\Feature;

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
}
