<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\VisaDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('public');
});

describe('List Documents', function (): void {
    it('returns empty collections when user has no documents', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/documents');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'documents' => [
                        'identity' => [],
                        'photos' => [],
                        'supporting' => [],
                    ],
                    'total' => 0,
                ],
            ]);
    });

    it('returns documents grouped by collection', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $document = VisaDocument::query()->create(['user_id' => $user->id]);
        $document->addMedia(UploadedFile::fake()->create('passport.jpg', 100, 'image/jpeg'))
            ->toMediaCollection('identity');
        $document->addMedia(UploadedFile::fake()->create('photo.png', 100, 'image/png'))
            ->toMediaCollection('photos');

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/documents');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'total' => 2,
                ],
            ])
            ->assertJsonCount(1, 'data.documents.identity')
            ->assertJsonCount(1, 'data.documents.photos')
            ->assertJsonCount(0, 'data.documents.supporting');
    });

    it('does not return documents from another user', function (): void {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $otherDocument = VisaDocument::query()->create(['user_id' => $otherUser->id]);
        $otherDocument->addMedia(UploadedFile::fake()->create('passport.jpg', 100, 'image/jpeg'))
            ->toMediaCollection('identity');

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/documents');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'total' => 0,
                ],
            ]);
    });

    it('fails without authentication', function (): void {
        $this->getJson('/api/v1/documents')->assertStatus(401);
    });
});

describe('Upload Document', function (): void {
    it('uploads a file successfully', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('passport.jpg', 100, 'image/jpeg'),
                'category' => 'identity',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'name',
                    'file_name',
                    'mime_type',
                    'size',
                    'human_readable_size',
                    'url',
                    'thumb_url',
                    'collection_name',
                    'created_at',
                ],
            ])
            ->assertJson([
                'success' => true,
                'data' => [
                    'collection_name' => 'identity',
                ],
            ]);

        $this->assertDatabaseHas('visa_documents', ['user_id' => $user->id]);
    });

    it('uploads a pdf file', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
                'category' => 'supporting',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'collection_name' => 'supporting',
                ],
            ]);
    });

    it('reuses existing visa document for same user', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('file1.jpg', 100, 'image/jpeg'),
                'category' => 'identity',
            ]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('file2.jpg', 100, 'image/jpeg'),
                'category' => 'photos',
            ]);

        expect(VisaDocument::query()->where('user_id', $user->id)->count())->toBe(1);
    });

    it('fails without a file', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'category' => 'identity',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('file');
    });

    it('fails with invalid mime type', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('file.txt', 100, 'text/plain'),
                'category' => 'identity',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('file');
    });

    it('fails with file exceeding 4MB', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('large.jpg', 5000, 'image/jpeg'),
                'category' => 'identity',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('file');
    });

    it('fails with invalid category', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
                'category' => 'invalid_category',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('category');
    });

    it('fails without category', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/documents', [
                'file' => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('category');
    });

    it('fails without authentication', function (): void {
        $this->postJson('/api/v1/documents', [
            'file' => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
            'category' => 'identity',
        ])->assertStatus(401);
    });
});

describe('Delete Document', function (): void {
    it('deletes a media file', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $document = VisaDocument::query()->create(['user_id' => $user->id]);
        $media = $document->addMedia(UploadedFile::fake()->create('passport.jpg', 100, 'image/jpeg'))
            ->toMediaCollection('identity');

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/v1/documents/'.$media->uuid);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('media', ['uuid' => $media->uuid]);
    });

    it('returns 404 for non-existent media', function (): void {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/v1/documents/00000000-0000-0000-0000-000000000000');

        $response->assertStatus(404);
    });

    it('fails without authentication', function (): void {
        $this->deleteJson('/api/v1/documents/00000000-0000-0000-0000-000000000000')->assertStatus(401);
    });
});
