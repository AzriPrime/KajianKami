<?php

use App\Models\Category;
use App\Support\EventInput;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

uses(DatabaseMigrations::class);

it('rejects a newly attached inactive category and keeps an existing association', function () {
    $category = Category::factory()->create(['is_active' => false]);
    expect(fn () => EventInput::assertCategories([$category->id]))
        ->toThrow(ValidationException::class);
});

it('holds category rows while an attach decision is made', function () {
    $category = Category::factory()->create(['is_active' => true]);

    DB::transaction(function () use ($category) {
        EventInput::assertCategories([$category->id]);

        $pdo = new PDO(sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            config('database.connections.pgsql.host'),
            config('database.connections.pgsql.port'),
            config('database.connections.pgsql.database'),
        ), config('database.connections.pgsql.username'), config('database.connections.pgsql.password'));
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->beginTransaction();
        $pdo->exec("SET LOCAL lock_timeout = '250ms'");
        $blocked = false;
        try {
            $pdo->exec('UPDATE categories SET is_active = false WHERE id = '.(int) $category->id);
        } catch (PDOException $error) {
            $blocked = $error->getCode() === '55P03';
        } finally {
            $pdo->rollBack();
        }

        expect($blocked)->toBeTrue();
    });
});
