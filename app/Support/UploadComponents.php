<?php

namespace App\Support;

use App\Rules\SafeUpload;
use App\Services\UploadGuard;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class UploadComponents
{
    public static function configure(): void
    {
        FileUpload::configureUsing(function (FileUpload $component) {
            $video = $component->getName() === 'video_path';
            $component->maxSize(5120)->maxFiles(10)->acceptedFileTypes($video ? ['video/mp4'] : UploadGuard::IMAGE_MIMES)
                ->preserveFilenames(false)->rules([new SafeUpload(imagesOnly: !$video)])
                ->saveUploadedFileUsing(function (TemporaryUploadedFile $file, FileUpload $component) use ($video): string {
                    $extension = app(UploadGuard::class)->check($file, imagesOnly: !$video, sanitizeImage: true);
                    if ($video && $extension !== 'mp4') {
                        throw \Illuminate\Validation\ValidationException::withMessages([$component->getStatePath() => 'Upload an MP4 video file.']);
                    }

                    return $file->storeAs($component->getDirectory() ?? '', Str::random(40).'.'.$extension, $component->getDiskName());
                });
        }, isImportant: true);

        foreach ([RichEditor::class, MarkdownEditor::class] as $editor) {
            $editor::configureUsing(function ($component) {
                $component->fileAttachmentsDisk('public')->fileAttachmentsDirectory('editor-images')
                    ->saveUploadedFileAttachmentsUsing(function (TemporaryUploadedFile $file): string {
                        $extension = app(UploadGuard::class)->check($file, imagesOnly: true, sanitizeImage: true);

                        return $file->storeAs('editor-images', Str::random(40).'.'.$extension, 'public');
                    });
            }, isImportant: true);
        }
    }
}
