<?php

namespace Tests\Unit;

use App\Support\MediaUrl;
use PHPUnit\Framework\TestCase;

class MediaUrlTest extends TestCase
{
    public function test_stored_paths_are_same_origin(): void
    {
        $this->assertSame('/storage/projects/a.png', MediaUrl::toUrl('projects/a.png'));
    }

    public function test_own_absolute_urls_are_normalized(): void
    {
        $this->assertSame(
            '/storage/certificates/b.png',
            MediaUrl::toUrl('http://localhost:8000/storage/certificates/b.png')
        );
    }

    public function test_external_and_public_paths_are_kept(): void
    {
        $this->assertSame('https://example.com/x.png', MediaUrl::toUrl('https://example.com/x.png'));
        $this->assertSame('/aset/logo.png', MediaUrl::toUrl('/aset/logo.png'));
        $this->assertSame('', MediaUrl::toUrl(null));
    }
}
