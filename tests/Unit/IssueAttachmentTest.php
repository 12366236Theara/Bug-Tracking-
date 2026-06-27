<?php

namespace Tests\Unit;

use App\Models\IssueAttachment;
use PHPUnit\Framework\TestCase;

class IssueAttachmentTest extends TestCase
{
    public function test_it_detects_image_attachments()
    {
        $imageAttachment = new IssueAttachment(['file_type' => 'image/png']);
        $pdfAttachment = new IssueAttachment(['file_type' => 'application/pdf']);

        $this->assertTrue($imageAttachment->isImage());
        $this->assertFalse($pdfAttachment->isImage());
    }
}
