<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table): void {
            $table->ulid('id')->primary();

            $table->ulidMorphs('model');
            $table->uuid()->nullable()->unique();
            $table->string('collection_name');
            $table->string('name');
            $table->string('file_name');
            $table->string('mime_type')->nullable();
            $table->string('disk');
            $table->string('conversions_disk')->nullable();
            $table->unsignedBigInteger('size');
            $table->json('manipulations');
            $table->json('custom_properties');
            $table->json('generated_conversions');
            $table->json('responsive_images');
            $table->unsignedInteger('order_column')->nullable()->index();

            $table->nullableTimestamps();
        });

        $kod = DB::table('kods')->first();

        $mediaData = [
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => '7895ae82-685d-4fa0-bcdd-354b98ccb776',
                'collection_name' => 'qr-logos',
                'name' => 'matrix',
                'file_name' => 'matrix.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 13070,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2024-12-17 06:44:30',
                'updated_at' => '2024-12-17 06:44:30',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => '8eed06f3-94d2-423b-a8e2-072fe7b116de',
                'collection_name' => 'qr-logos',
                'name' => 'blackngold',
                'file_name' => 'blackngold.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 13542,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 2,
                'created_at' => '2024-12-17 06:46:27',
                'updated_at' => '2024-12-17 06:46:27',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => 'c043d2ce-0bb4-4d7a-be39-b24b7d94c5d0',
                'collection_name' => 'qr-logos',
                'name' => 'casio',
                'file_name' => 'casio.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 13623,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 3,
                'created_at' => '2024-12-17 06:46:38',
                'updated_at' => '2024-12-17 06:46:38',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => 'f23aaa2b-d61c-4890-a883-20d4b6fbbf2a',
                'collection_name' => 'qr-logos',
                'name' => 'foodie',
                'file_name' => 'foodie.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 11173,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 4,
                'created_at' => '2024-12-17 06:46:53',
                'updated_at' => '2024-12-17 06:46:53',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => '545b4e98-9c89-458f-ad50-0bace1cfcd6c',
                'collection_name' => 'qr-logos',
                'name' => 'limepurple',
                'file_name' => 'limepurple.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 13242,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 5,
                'created_at' => '2024-12-17 06:47:03',
                'updated_at' => '2024-12-17 06:47:03',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => '40ffadf5-f938-4850-8b65-81828a63d443',
                'collection_name' => 'qr-logos',
                'name' => 'magrove',
                'file_name' => 'magrove.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 11341,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 6,
                'created_at' => '2024-12-17 06:47:15',
                'updated_at' => '2024-12-17 06:47:15',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => 'bef1d811-a51a-47a0-817e-11dbaef8efd8',
                'collection_name' => 'qr-logos',
                'name' => 'radgrad',
                'file_name' => 'radgrad.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 12957,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 7,
                'created_at' => '2024-12-17 06:47:27',
                'updated_at' => '2024-12-17 06:47:27',
            ],
            [
                'id' => Str::lower(Str::ulid()),
                'model_type' => 'kod',
                'model_id' => $kod->id,
                'uuid' => '3b10a8cb-5c63-498a-8dcb-7c159abd2d7f',
                'collection_name' => 'qr-logos',
                'name' => 'white',
                'file_name' => 'white.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 20680,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '[]',
                'responsive_images' => '[]',
                'order_column' => 8,
                'created_at' => '2024-12-17 06:47:38',
                'updated_at' => '2024-12-17 06:47:38',
            ],
        ];

        DB::table('media')->insert($mediaData);
    }
};
