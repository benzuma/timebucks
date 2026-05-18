<?php

namespace Tests\Unit;

use App\Rules\NotPhpScript;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class NotPhpScriptTest extends TestCase
{
    public function test_it_rejects_php_file_extensions(): void
    {
        $validator = Validator::make([
            'attachment' => UploadedFile::fake()->createWithContent('shell.php', 'echo "bad";'),
        ], [
            'attachment' => ['file', new NotPhpScript],
        ]);

        $this->assertFalse($validator->passes());
        $this->assertSame('PHP scripts are not allowed.', $validator->errors()->first('attachment'));
    }

    public function test_it_rejects_disguised_php_extensions(): void
    {
        $validator = Validator::make([
            'attachment' => UploadedFile::fake()->createWithContent('photo.php.jpg', 'not actual php'),
        ], [
            'attachment' => ['file', 'mimes:jpg,jpeg,png', new NotPhpScript],
        ]);

        $this->assertFalse($validator->passes());
        $this->assertSame('PHP scripts are not allowed.', $validator->errors()->first('attachment'));
    }

    public function test_it_rejects_php_code_in_allowed_looking_files(): void
    {
        $validator = Validator::make([
            'attachment' => UploadedFile::fake()->createWithContent('photo.jpg', "<?php echo 'bad';"),
        ], [
            'attachment' => ['file', new NotPhpScript],
        ]);

        $this->assertFalse($validator->passes());
        $this->assertSame('PHP scripts are not allowed.', $validator->errors()->first('attachment'));
    }

    public function test_it_allows_non_php_uploads(): void
    {
        $validator = Validator::make([
            'attachment' => UploadedFile::fake()->createWithContent('receipt.pdf', '%PDF-1.4 safe content'),
        ], [
            'attachment' => ['file', new NotPhpScript],
        ]);

        $this->assertTrue($validator->passes());
    }

    public function test_it_rejects_php_scripts_inside_upload_arrays(): void
    {
        $validator = Validator::make([
            'attachments' => [
                UploadedFile::fake()->createWithContent('safe.jpg', 'safe content'),
                UploadedFile::fake()->createWithContent('shell.phtml', '<h1>bad</h1>'),
            ],
        ], [
            'attachments' => [new NotPhpScript],
        ]);

        $this->assertFalse($validator->passes());
        $this->assertSame('PHP scripts are not allowed.', $validator->errors()->first('attachments'));
    }
}
