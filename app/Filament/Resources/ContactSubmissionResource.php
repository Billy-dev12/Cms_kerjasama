<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactSubmissionResource\Pages;
use App\Filament\Resources\ContactSubmissionResource\RelationManagers;
use App\Models\ContactSubmission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;

class ContactSubmissionResource extends Resource
{
    protected static ?string $model = ContactSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('is_read')
                    ->label('Status')
                    ->boolean() // Tampilkan ikon centang/silang
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false), // Selalu tampil

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable(),

                TextColumn::make('message')
                    ->words(10) // Tampilkan 10 kata pertama
                    ->label('Isi Pesan Singkat'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Diterima')
                    ->sortable()
            ])
            ->filters([
                // Filter untuk melihat pesan yang belum dibaca
                TernaryFilter::make('is_read')
                    ->label('Status Baca')
                    ->trueLabel('Sudah Dibaca')
                    ->falseLabel('Belum Dibaca')
                    ->placeholder('Semua Pesan')
            ])
            // Hapus tindakan Edit/View standar karena ini hanyalah log
            ->actions([
                // Tambahkan aksi khusus untuk menandai pesan sudah dibaca (Opsional)
                // Atau biarkan kosong
            ])
            ->bulkActions([
                // Bulk action untuk menandai banyak pesan sudah dibaca
                \Filament\Tables\Actions\BulkAction::make('markAsRead')
                    ->label('Tandai Sudah Dibaca')
                    ->action(fn(\Illuminate\Support\Collection $records) => $records->each->update(['is_read' => true]))
                    ->icon('heroicon-o-envelope-open')
                    ->color('success')
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactSubmissions::route('/'),
            'create' => Pages\CreateContactSubmission::route('/create'),
            'edit' => Pages\EditContactSubmission::route('/{record}/edit'),
        ];
    }
}
