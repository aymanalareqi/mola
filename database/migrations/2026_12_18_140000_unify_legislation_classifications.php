<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array LOOKUPS = [
        'law_categories' => ['laws', 'law_category_id', 'legislation_categories', 'category_id'],
        'regulation_types' => ['regulations', 'regulation_type_id', 'legislation_document_types', 'document_type_id'],
        'agreement_categories' => ['agreements', 'agreement_category_id', 'legislation_categories', 'category_id'],
        'agreement_types' => ['agreements', 'agreement_type_id', 'legislation_document_types', 'document_type_id'],
        'treaty_categories' => ['treaties', 'treaty_category_id', 'legislation_categories', 'category_id'],
        'treaty_types' => ['treaties', 'treaty_type_id', 'legislation_document_types', 'document_type_id'],
    ];

    public function up(): void
    {
        $catalogCount = '(case when law_category_id is not null then 1 else 0 end
            + case when regulation_type_id is not null then 1 else 0 end
            + case when agreement_category_id is not null or agreement_type_id is not null then 1 else 0 end
            + case when treaty_category_id is not null or treaty_type_id is not null then 1 else 0 end)';

        if (DB::table('legal_documents')->whereRaw("$catalogCount > 1")
            ->orWhere(fn ($query) => $query->where('slug', 'constitution')->whereRaw("$catalogCount > 0"))->exists()) {
            throw new RuntimeException('Resolve conflicting legal document classifications before migrating.');
        }

        $this->createLookupTable('legislation_categories', true);
        $this->createLookupTable('legislation_document_types', true);

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->string('catalog', 24)->nullable()->index();
            $table->foreignId('category_id')->nullable()->constrained('legislation_categories')->restrictOnDelete();
            $table->foreignId('document_type_id')->nullable()->constrained('legislation_document_types')->restrictOnDelete();
            $table->foreign(['category_id', 'catalog'])->references(['id', 'catalog'])->on('legislation_categories')->restrictOnDelete();
            $table->foreign(['document_type_id', 'catalog'])->references(['id', 'catalog'])->on('legislation_document_types')->restrictOnDelete();
        });

        DB::transaction(function (): void {
            foreach (self::LOOKUPS as $oldTable => [$catalog, $oldColumn, $newTable, $newColumn]) {
                foreach (DB::table($oldTable)->lazyById() as $record) {
                    $id = DB::table($newTable)->insertGetId([
                        'catalog' => $catalog,
                        'name' => $record->name,
                        'created_at' => $record->created_at,
                        'updated_at' => $record->updated_at,
                    ]);

                    DB::table('legal_documents')->where($oldColumn, $record->id)->update([
                        'catalog' => $catalog,
                        $newColumn => $id,
                    ]);
                }
            }
        });

        Schema::table('legal_documents', function (Blueprint $table): void {
            foreach (self::LOOKUPS as [, $column]) {
                $table->dropForeign([$column]);
            }

            $table->dropColumn(array_column(self::LOOKUPS, 1));
        });

        foreach (array_keys(self::LOOKUPS) as $oldTable) {
            Schema::drop($oldTable);
        }
    }

    public function down(): void
    {
        foreach (array_keys(self::LOOKUPS) as $oldTable) {
            $this->createLookupTable($oldTable, false);
        }

        Schema::table('legal_documents', function (Blueprint $table): void {
            foreach (self::LOOKUPS as $oldTable => [, $column]) {
                $table->foreignId($column)->nullable()->constrained($oldTable)->restrictOnDelete();
            }
        });

        DB::transaction(function (): void {
            foreach (self::LOOKUPS as $oldTable => [$catalog, $oldColumn, $newTable, $newColumn]) {
                foreach (DB::table($newTable)->where('catalog', $catalog)->lazyById() as $record) {
                    $id = DB::table($oldTable)->insertGetId([
                        'name' => $record->name,
                        'created_at' => $record->created_at,
                        'updated_at' => $record->updated_at,
                    ]);

                    DB::table('legal_documents')->where('catalog', $catalog)->where($newColumn, $record->id)
                        ->update([$oldColumn => $id]);
                }
            }
        });

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->dropForeign(['category_id', 'catalog']);
            $table->dropForeign(['document_type_id', 'catalog']);
            $table->dropForeign(['category_id']);
            $table->dropForeign(['document_type_id']);
            $table->dropIndex(['catalog']);
            $table->dropColumn(['catalog', 'category_id', 'document_type_id']);
        });

        Schema::drop('legislation_document_types');
        Schema::drop('legislation_categories');
    }

    private function createLookupTable(string $name, bool $unified): void
    {
        Schema::create($name, function (Blueprint $table) use ($unified): void {
            $table->id();

            if ($unified) {
                $table->string('catalog', 24)->index();
                $table->unique(['id', 'catalog']);
            }

            $table->json('name');
            $table->timestamps();
        });
    }
};
